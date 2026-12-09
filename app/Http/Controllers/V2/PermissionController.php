<?php

namespace App\Http\Controllers\V2;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

use Validator;
use DataTables;

class PermissionController extends Controller
{
    public function __construct(
        protected Permission $permission
    ) {}

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = $this->permission->select(['id', 'name', 'guard_name', 'created_at'])->orderBy('id', 'asc');

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('group', function ($row) {
                    $dashPos = strpos($row->name, '-');
                    $group = $dashPos !== false ? substr($row->name, 0, $dashPos) : 'general';
                    return '<span class="inline-flex items-center rounded-md bg-slate-100 px-2 py-0.5 text-xs font-medium text-slate-700">'
                        . e($group) . '</span>';
                })
                ->addColumn('guard_badge', function ($row) {
                    return '<span class="inline-flex items-center rounded-full bg-indigo-50 px-2.5 py-0.5 text-xs font-medium text-indigo-700">'
                        . e($row->guard_name) . '</span>';
                })
                ->addColumn('action', function ($row) {
                    return '
                        <div class="flex flex-wrap items-center gap-1.5">
                            <button type="button" onclick="editPermission(' . $row->id . ')" class="inline-flex items-center rounded-md bg-amber-500 px-2.5 py-1.5 text-xs font-medium text-white hover:bg-amber-600 transition">
                                Edit
                            </button>
                            <button type="button" onclick="deletePermission(' . $row->id . ')" class="inline-flex items-center rounded-md bg-rose-600 px-2.5 py-1.5 text-xs font-medium text-white hover:bg-rose-700 transition">
                                Delete
                            </button>
                        </div>
                    ';
                })
                ->rawColumns(['group', 'guard_badge', 'action'])
                ->make(true);
        }

        return view('backend.permission.v2.index');
    }

    public function simpan(Request $request)
    {
        $rules = [
            'name' => 'required|string|max:125|unique:permissions,name',
            'guard_name' => 'required|string|max:50',
        ];

        $messages = [
            'name.required' => 'Nama Permission wajib diisi.',
            'name.unique' => 'Nama Permission sudah terdaftar.',
            'guard_name.required' => 'Nama Guard wajib diisi.',
        ];

        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message_title' => 'Validasi Gagal',
                'errors' => $validator->errors()->all(),
            ], 422);
        }

        $permission = $this->permission->create([
            'name' => trim($request->input('name')),
            'guard_name' => trim($request->input('guard_name')),
        ]);

        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        return response()->json([
            'success' => (bool) $permission,
            'message_title' => 'Berhasil!',
            'message_content' => 'Data permission berhasil dibuat.',
            'message_type' => 'success',
        ]);
    }

    public function detail($id)
    {
        $permission = $this->permission->find($id);

        if (!$permission) {
            return response()->json([
                'success' => false,
                'message_title' => 'Gagal',
                'message_content' => 'Data permission tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $permission,
        ]);
    }

    public function update(Request $request)
    {
        $rules = [
            'edit_id' => 'required|integer|exists:permissions,id',
            'edit_name' => 'required|string|max:125|unique:permissions,name,' . $request->input('edit_id'),
            'edit_guard_name' => 'required|string|max:50',
        ];

        $messages = [
            'edit_id.required' => 'ID Permission tidak valid.',
            'edit_id.exists' => 'Data Permission tidak ditemukan.',
            'edit_name.required' => 'Nama Permission wajib diisi.',
            'edit_name.unique' => 'Nama Permission sudah digunakan.',
            'edit_guard_name.required' => 'Nama Guard wajib diisi.',
        ];

        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message_title' => 'Validasi Gagal',
                'errors' => $validator->errors()->all(),
            ], 422);
        }

        $permission = $this->permission->find($request->input('edit_id'));
        $permission->update([
            'name' => trim($request->input('edit_name')),
            'guard_name' => trim($request->input('edit_guard_name')),
        ]);

        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        return response()->json([
            'success' => true,
            'message_title' => 'Berhasil!',
            'message_content' => 'Data permission berhasil diperbarui.',
            'message_type' => 'success',
        ]);
    }

    public function destroy($id)
    {
        $permission = $this->permission->find($id);

        if (!$permission) {
            return response()->json([
                'success' => false,
                'message_title' => 'Gagal',
                'message_content' => 'Data permission tidak ditemukan.',
            ], 404);
        }

        $permission->delete();
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        return response()->json([
            'success' => true,
            'message_title' => 'Berhasil!',
            'message_content' => 'Data permission berhasil dihapus.',
            'message_type' => 'success',
        ]);
    }
}
