<?php

namespace App\Http\Controllers\V2;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

use DB;
use Validator;
use DataTables;

class RoleController extends Controller
{
    public function __construct(
        protected Role $role,
        protected Permission $permission
    ) {}

    private function groupPermissions(): array
    {
        $permissions = $this->permission
            ->select('id', 'name')
            ->orderBy('id', 'asc')
            ->get();

        $grouped = [];
        foreach ($permissions as $per) {
            $dashPos = strpos($per->name, '-');
            $key = $dashPos !== false ? substr($per->name, 0, $dashPos) : 'general';
            $grouped[$key][] = $per;
        }

        return $grouped;
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = $this->role->withCount('permissions')->get();

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('permissions_count', function ($row) {
                    return '<span class="inline-flex items-center rounded-full bg-sky-100 px-2.5 py-0.5 text-xs font-medium text-sky-800">'
                        . $row->permissions_count . ' Permissions</span>';
                })
                ->addColumn('action', function ($row) {
                    $editUrl = route('roles.edit', $row->id);
                    $deleteUrl = route('roles.destroy', $row->id);
                    $csrf = csrf_field();
                    $methodDelete = method_field('DELETE');

                    return '
                        <div class="flex flex-wrap items-center gap-1.5">
                            <button type="button" data-id="' . $row->id . '" class="btn-detail inline-flex items-center rounded-md bg-slate-600 px-2.5 py-1.5 text-xs font-medium text-white hover:bg-slate-700 transition">
                                Detail
                            </button>
                            <a href="' . $editUrl . '" class="inline-flex items-center rounded-md bg-amber-500 px-2.5 py-1.5 text-xs font-medium text-white hover:bg-amber-600 transition">
                                Edit
                            </a>
                            <form action="' . $deleteUrl . '" method="POST" class="form-delete inline-block">
                                ' . $csrf . '
                                ' . $methodDelete . '
                                <button type="submit" class="inline-flex items-center rounded-md bg-rose-600 px-2.5 py-1.5 text-xs font-medium text-white hover:bg-rose-700 transition">
                                    Delete
                                </button>
                            </form>
                        </div>
                    ';
                })
                ->rawColumns(['permissions_count', 'action'])
                ->make(true);
        }

        $data['custom_permission'] = $this->groupPermissions();

        return view('backend.roles.v2.index', $data);
    }

    public function store(Request $request)
    {
        $rules = [
            'name' => 'required|string|max:125|unique:roles,name',
            'permission' => 'required|array|min:1',
            'permission.*' => 'exists:permissions,name',
        ];

        $messages = [
            'name.required' => 'Nama role wajib diisi.',
            'name.unique' => 'Nama role sudah terdaftar.',
            'permission.required' => 'Pilih minimal satu permission.',
            'permission.min' => 'Pilih minimal satu permission.',
        ];

        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message_title' => 'Validasi Gagal',
                'errors' => $validator->errors()->all(),
            ], 422);
        }

        DB::beginTransaction();
        try {
            $role = $this->role->create(['name' => $request->input('name')]);
            $role->syncPermissions($request->input('permission'));
            app()[PermissionRegistrar::class]->forgetCachedPermissions();

            DB::commit();

            return response()->json([
                'success' => true,
                'message_title' => 'Berhasil!',
                'message_content' => 'Role berhasil ditambahkan.',
                'message_type' => 'success',
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message_title' => 'Gagal!',
                'message_content' => 'Terjadi kesalahan saat menyimpan role.',
                'message_type' => 'error',
            ], 500);
        }
    }

    public function show($id)
    {
        $role = $this->role->with('permissions')->find($id);

        if (!$role) {
            return response()->json([
                'success' => false,
                'message_title' => 'Gagal',
                'message_content' => 'Data tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'role' => $role,
                'permissions' => $role->permissions->pluck('name'),
            ],
        ]);
    }

    public function edit($id)
    {
        $role = $this->role->with('permissions')->find($id);

        if (!$role) {
            return redirect()
                ->route('roles.index')
                ->with('error', 'Data role tidak ditemukan.');
        }

        $data['role'] = $role;
        $data['rolePermissions'] = $role->permissions->pluck('name')->toArray();
        $data['custom_permission'] = $this->groupPermissions();

        return view('backend.roles.v2.edit', $data);
    }

    public function update(Request $request, $id)
    {
        $role = $this->role->find($id);

        if (!$role) {
            return redirect()
                ->route('roles.index')
                ->with('error', 'Data role tidak ditemukan.');
        }

        $request->validate([
            'name' => 'required|string|max:125|unique:roles,name,' . $role->id,
            'permission' => 'required|array|min:1',
            'permission.*' => 'exists:permissions,name',
        ], [
            'name.required' => 'Nama role wajib diisi.',
            'name.unique' => 'Nama role sudah digunakan.',
            'permission.required' => 'Pilih minimal satu permission.',
        ]);

        DB::beginTransaction();
        try {
            $role->update(['name' => $request->input('name')]);
            $role->syncPermissions($request->input('permission'));
            app()[PermissionRegistrar::class]->forgetCachedPermissions();

            DB::commit();

            return redirect()
                ->route('roles.index')
                ->with('success', 'Role berhasil diperbarui.');
        } catch (\Throwable $e) {
            DB::rollBack();

            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Gagal memperbarui role.');
        }
    }

    public function destroy($id)
    {
        $role = $this->role->find($id);

        if (!$role) {
            return redirect()
                ->route('roles.index')
                ->with('error', 'Data role tidak ditemukan.');
        }

        $role->delete();
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        return redirect()
            ->route('roles.index')
            ->with('success', 'Role berhasil dihapus.');
    }
}
