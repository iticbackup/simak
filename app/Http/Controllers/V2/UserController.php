<?php

namespace App\Http\Controllers\V2;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use App\Imports\UsersImport;
use App\Models\User;
use App\Models\BiodataKaryawan;
use Spatie\Permission\Models\Role;
use \Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;

use App\Mail\ResetPasswordMail;

use DB;
use Hash;
use Cache;
use DataTables;
use Validator;
use Mail;

class UserController extends Controller
{
    function __construct(
        User $user,
        Role $role,
        BiodataKaryawan $biodata_karyawan
    ){
        $this->user = $user;
        $this->role = $role;
        $this->biodata_karyawan = $biodata_karyawan;
        $this->middleware('permission:user-list', ['only' => ['index','detail']]);
        $this->middleware('permission:user-store', ['only' => ['simpan']]);
        $this->middleware('permission:user-edit', ['only' => ['edit','update']]);
        $this->middleware('permission:user-delete', ['only' => ['delete']]);
        // $this->middleware('permission:user-management-delete', ['only' => ['edit','update']]);
    }

    public function b_index()
    {
        $data['users'] = $this->user->select(
                                        'id',
                                        'id_generate',
                                        'nik',
                                        'name',
                                        'email',
                                        'no_telp',
                                        'departemen',
                                        'last_seen'
                                    )
                                    ->with('roles')
                                    ->get();

        $data['roles'] = $this->role->pluck('name','name')->all();

        $data['names'] = $this->biodata_karyawan->whereNotIn('nik',['1000001','1000002','1000003'])
                                                ->where('status_karyawan','!=','R')
                                                // ->orWhere('status_karyawan',null)
                                                ->get();

        return view('backend.users.v2.index',$data);
    }

    public function b_simpan(Request $request)
    {
        // 1. Validasi input awal
        $validator = Validator::make($request->all(), [
            'name'       => 'required|string',
            'departemen' => 'required|string',
            'roles'      => 'required|array|min:1',
            'roles.*'    => 'required|string|distinct|exists:roles,name',
        ], [
            'name.required'       => 'Nama Karyawan wajib diisi.',
            'departemen.required' => 'Departemen wajib diisi.',
            'roles.required'      => 'Roles User wajib diisi.',
            'roles.array'         => 'Format Roles tidak valid.',
            'roles.min'           => 'Pilih minimal satu Role.',
            'roles.*.exists'      => 'Role yang dipilih tidak tersedia.',
            'roles.*.distinct'    => 'Role tidak boleh dipilih berulang.',
        ]);

        if ($validator->fails()) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'message' => $validator->errors()->first(),
                    'errors'  => $validator->errors(),
                ], 422);
            }

            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // 2. Cari karyawan berdasarkan nama
        $karyawanQuery = $this->biodata_karyawan
            ->where('nama', trim($request->name))
            ->whereNotIn('nik', ['1000001', '1000002', '1000003'])
            ->where('status_karyawan', '!=', 'R');

        $jumlahKaryawan = (clone $karyawanQuery)->count();

        if ($jumlahKaryawan === 0) {
            $message = 'Data karyawan tidak ditemukan.';

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'message' => $message,
                ], 422);
            }

            return redirect()->back()
                ->withErrors(['name' => $message])
                ->withInput();
        }

        // Mencegah kesalahan apabila nama karyawan sama
        if ($jumlahKaryawan > 1) {
            $message = 'Nama karyawan ditemukan lebih dari satu. Silakan pilih berdasarkan NIK.';

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'message' => $message,
                ], 422);
            }

            return redirect()->back()
                ->withErrors(['name' => $message])
                ->withInput();
        }

        $cekKaryawan = $karyawanQuery
            ->select('nik', 'nama', 'email')
            ->first();

        // 3. Pastikan NIK belum terdaftar
        $userExists = $this->user
            ->where('nik', $cekKaryawan->nik)
            ->exists();

        if ($userExists) {
            $message = 'User dengan NIK '.$cekKaryawan->nik.' sudah terdaftar.';

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'message' => $message,
                ], 422);
            }

            return redirect()->back()
                ->withErrors(['nik' => $message])
                ->withInput();
        }

        // 4. Simpan User dan Role dalam transaksi
        try {

            $user = DB::transaction(function () use ($request, $cekKaryawan) {

                $user = $this->user->create([
                    'id_generate' => Str::uuid()->toString(),
                    'nik'         => $cekKaryawan->nik,
                    'name'        => $cekKaryawan->nama,
                    'email'       => $cekKaryawan->email,
                    'departemen'  => $request->departemen,
                    'password'    => Hash::make($cekKaryawan->nik),
                ]);

                // Assign Role
                $user->assignRole($request->input('roles'));

                return $user;
            });

            // 5. Response AJAX
            if ($request->ajax() || $request->wantsJson()) {

                return response()->json([
                    'success' => true,
                    'message' => 'User berhasil ditambahkan!',
                    'user'    => [
                        'id'         => $user->id,
                        'id_generate'=> $user->id_generate,
                        'nik'        => $user->nik,
                        'name'       => $user->name,
                        'email'      => $user->email,
                        'departemen' => $user->departemen,
                        'no_telp'    => $user->no_telp,
                        'last_seen'  => $user->last_seen,
                    ],
                    'roles' => $user->getRoleNames()->values(),
                ], 201);
            }

            return redirect()->back()
                ->with('success', 'User berhasil ditambahkan!');

        } catch (\Throwable $e) {

            report($e);

            $message = 'Terjadi kesalahan saat menyimpan data user.';

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $message,
                ], 500);
            }

            return redirect()->back()
                ->with('error', $message)
                ->withInput();
        }
    }

    public function update(Request $request, $id)
    {
        try {

            $validated = $request->validate([
                'name' => 'required|string|max:255',

                'departemen' => [
                    'required',
                    'in:Direktur,HRD,Marketing,Purchasing,PPIC,Produksi,Finance,Corsec,IT,Satpam'
                ],

                'roles' => 'required|array|min:1',
                'roles.*' => 'required|string'
            ]);

            $user = User::findOrFail($id);

            // Update data user
            $user->update([
                'name' => $validated['name'],
                'departemen' => $validated['departemen']
            ]);

            // Update roles menggunakan Spatie Permission
            $user->syncRoles($validated['roles']);

            // Ambil data terbaru
            $user->refresh();

            return response()->json([
                'success' => true,
                'message' => 'Data user berhasil diperbarui!',

                'user' => [
                    'id' => $user->id,
                    'id_generate' => $user->id_generate,
                    'nik' => $user->nik,
                    'name' => $user->name,
                    'email' => $user->email,
                    'no_telp' => $user->no_telp,
                    'departemen' => $user->departemen
                ],

                'roles' => $user->getRoleNames()->values()

            ], 200);

        } catch (\Illuminate\Validation\ValidationException $e) {

            throw $e;

        } catch (\Throwable $e) {

            \Log::error('Update User Error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui data user.'
            ], 500);
        }
    }

    public function delete($generate)
    {
        $user = $this->user->where('id_generate',$generate)->first();
        if (empty($user)) {
            return redirect()->back()->with('error','Akun Tidak Ditemukan');
        }
        $user->delete();
        return redirect()->route('b_user.index')->with('success','User Deleted successfully');
    }

    public function import_user(Request $request)
    {
        // dd($request->all());
        $this->validate($request, [
            'file' => 'required|mimes:csv,xls,xlsx'
        ]);

        $file = $request->file('file');

        // membuat nama file unik
        $nama_file = $file->hashName();
        // dd($nama_file);

        // //temporary file
        $path = $file->move('excel/',$nama_file);

        // import data
        $import = Excel::import(new UsersImport(), public_path('excel/'.$nama_file));

        //remove from server
        \File::delete(public_path('excel/'.$nama_file));

        if($import) {
            //redirect
            return redirect()->route('user')->with(['success' => 'Data Berhasil Diimport!']);
        } else {
            //redirect
            return redirect()->route('user')->with(['error' => 'Data Gagal Diimport!']);
        }
    }

    public function reset_password($generate)
    {
        $user = $this->user->where('id_generate',$generate)->first();

        if (empty($user)) {
            return response()->json([
                'success' => false,
                'message_title' => 'Gagal!',
                'error' => 'User Tidak Ditemukan'
            ]);
        }

        $kode_reset = rand(10000000,99999999);
        $input['password'] = Hash::make($kode_reset);

        Mail::to(strtolower($user->email))
                ->send(new ResetPasswordMail($user->name,$kode_reset));

        if (Mail::failures()) {
            return response()->json([
                'success' => false,
                'message_title' => 'Gagal Terkirim',
                'error' => Mail::failures()
            ]);
        }

        $user->update($input);

        if ($user) {
            $message_title="Berhasil !";
            $message_content="User ".$user->name." Berhasil Direset. Silahkan Cek Notifikasi Melalui Email.";
            $message_type="success";
            $message_succes = true;
        }

        $array_message = array(
            'success' => $message_succes,
            'message_title' => $message_title,
            'message_content' => $message_content,
            'message_type' => $message_type,
        );
        return response()->json($array_message);
    }
}
