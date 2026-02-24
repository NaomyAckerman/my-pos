<?php

namespace App\Http\Controllers\Acl;

use App\Enums\Status;
use App\Enums\StatusEmp;
use App\Http\Controllers\Controller;
use App\Http\Requests\Acl\RoleRequest;
use App\Models\Feature;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Yajra\DataTables\Facades\DataTables;

class RoleController extends Controller
{
    public function index()
    {
        $roles = Role::with('users')->get();
        return view('pages.acl.role.role', compact('roles'));
    }

    public function create()
    {
        $features = Feature::get();
        return view('pages.acl.role.create', compact('features'));
    }

    public function store(RoleRequest $request)
    {
        $res = ['message' => 'Internal Server Error', 'errors' => [], 'status' => false, 'icon' => 'error'];

        DB::beginTransaction();
        try {
            $role = Role::create([
                'name' => str($request->name)->slug(),
                'alias' => $request->alias,
                'icon' => $request->icon,
                'color' => $request->color,
            ]);

            if ($role->exists()) {
                $permission_id = [];
                foreach ($request->permissions ?? [] as $feature_code => $actions) {

                    $feature = Feature::where('code', $feature_code)->first();
                    if (!$feature)
                        continue;

                    foreach ($actions as $action) {
                        $permission_name = "{$feature_code}.{$action}";
                        $permission = Permission::firstOrCreate([
                            'name' => $permission_name,
                        ], [
                            'feature_id' => $feature->id,
                        ]);
                        $permission_id[] = $permission->id;
                    }
                }
            }

            $role->syncPermissions($permission_id);

            DB::commit();

            $res['status'] = true;
            $res['icon'] = 'success';
            $res['title'] = 'Data Ditambahkan!';
            $res['message'] = "Data berhasil ditambahkan.";
        } catch (\Throwable $e) {
            $res['error'] = $e->getMessage();
            DB::rollBack();
        }
        return response()->json($res);
    }

    public function edit(Role $role)
    {
        $features = Feature::get();
        return view('pages.acl.role.edit', compact('features', 'role'));
    }

    public function update(RoleRequest $request, Role $role)
    {
        $res = ['message' => 'Internal Server Error', 'errors' => [], 'status' => false, 'icon' => 'error'];

        DB::beginTransaction();
        try {
            $role->name = str($request->name)->slug();
            $role->alias = $request->alias;
            $role->icon = $request->icon;
            $role->color = $request->color;
            $role->save();

            if ($role) {
                $permission_id = [];
                foreach ($request->permissions ?? [] as $feature_code => $actions) {

                    $feature = Feature::where('code', $feature_code)->first();
                    if (!$feature)
                        continue;

                    foreach ($actions as $action) {
                        $permission_name = "{$feature_code}.{$action}";
                        $permission = Permission::firstOrCreate([
                            'name' => $permission_name,
                        ], [
                            'feature_id' => $feature->id,
                        ]);
                        $permission_id[] = $permission->id;
                    }
                }
            }

            $role->syncPermissions($permission_id);

            DB::commit();

            $res['status'] = true;
            $res['icon'] = 'success';
            $res['title'] = 'Data Diperbarui!';
            $res['message'] = "Data berhasil diperbarui.";
        } catch (\Throwable $e) {
            $res['error'] = $e->getMessage();
            DB::rollBack();
        }
        return response()->json($res);
    }

    public function destroy(Role $role)
    {
        $res = ['message' => 'Internal Server Error', 'errors' => [], 'status' => false, 'icon' => 'error'];

        DB::beginTransaction();

        try {
            $role->permissions()->detach();

            $role->delete();

            DB::commit();

            $res['status'] = true;
            $res['icon'] = 'success';
            $res['title'] = 'Data Dihapus!';
            $res['message'] = "Data berhasil dihapus.";
        } catch (\Throwable $e) {
            $res['error'] = $e->getMessage();
            DB::rollBack();
        }

        return response()->json($res);
    }

    public function user(Role $role)
    {
        $features = Feature::whereHas('permissions.roles', function (Builder $q) use ($role) {
            $q->where('roles.id', $role->id);
        })->get();
        return view('pages.acl.role.user', compact('role', 'features'));
    }

    public function userDt(Role $role, Request $request)
    {
        $assigned = $request->boolean('assigned');
        if ($assigned) {
            $data = User::with('roles')->when(
                $role->id,
                fn(Builder $q) => $q->whereHas('roles', fn(Builder $r) => $r->where('id', $role->id))
            );
        } else {
            $data = User::with('roles')->when(
                $role->id,
                fn(Builder $q) => $q->whereDoesntHave('roles', fn(Builder $r) => $r->where('id', $role->id))
            );
        }

        $dt = DataTables::eloquent($data)
            ->addIndexColumn()
            ->editColumn('name', function (User $row) {
                return "<div class='d-flex justify-content-start align-items-center user-name'>
                            <div class='avatar-wrapper'>
                                <div class='avatar avatar-sm me-2 bg-primary rounded-circle'>
                                    <img src='" . asset('img/avatars/default-user.png') . "' alt='avatar' class='rounded-circle'>
                                </div>
                            </div>
                            <div class='d-flex flex-column'>
                                <span class='fw-medium'>$row->name</span>
                                <small>$row->email</small>
                            </div>
                        </div>";
            })
            ->editColumn('is_active', function (User $row) {
                $is_active = Status::tryFrom($row->is_active) ?? Status::NON_ACTIVE;
                return "<span class='badge bg-" . $is_active->className() . "'>" . $is_active->label() . "</span>";
            })
            ->editColumn('created_at', fn(User $row) => Carbon::parse($row->created_at)->format('d M Y, H:i'))
            ->rawColumns(['name', 'is_active']);

        if (!request()->query('order')) {
            $dt->order(function (Builder $query) {
                $query->orderBy('users.created_at', 'desc');
            });
        }
        return $dt->toJson();
    }

    public function userStore(Role $role, Request $request)
    {
        $res = ['message' => 'Internal Server Error', 'errors' => [], 'status' => false, 'icon' => 'error'];

        $ids = json_decode($request->ids);
        User::whereIn('id', $ids)->get()->each(fn($user) => $user->assignRole($role->name));

        $res['status'] = true;
        $res['icon'] = 'success';
        $res['title'] = 'Data Didaftarkan!';
        $res['message'] = "Data berhasil didaftarkan.";
        return response()->json($res);
    }

    public function userDestroy(Role $role, Request $request)
    {
        $res = ['message' => 'Internal Server Error', 'errors' => [], 'status' => false, 'icon' => 'error'];

        $ids = json_decode($request->ids);
        User::whereIn('id', $ids)->get()->each(fn($user) => $user->removeRole($role->name));

        $res['status'] = true;
        $res['icon'] = 'success';
        $res['title'] = 'Data Dihapus!';
        $res['message'] = "Data berhasil dihapus.";
        return response()->json($res);
    }
}
