<?php

namespace App\Http\Controllers\Acl;

use App\Http\Controllers\Controller;
use App\Http\Requests\Acl\PermissionRequest;
use App\Models\Feature;
use Carbon\Carbon;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Spatie\Permission\Models\Permission;
use Yajra\DataTables\Facades\DataTables;

class PermissionController extends Controller
{
    public function index()
    {
        return view('pages.acl.permission');
    }

    public function permissionDt()
    {
        $user = auth()->user();
        $data = Feature::with('permissions.roles');
        $dt = DataTables::eloquent($data)
            ->addIndexColumn()
            ->editColumn('description', fn(Feature $row) => $row->description ?: '-')
            ->editColumn('name', function (Feature $row) {
                return "<div class='d-flex flex-column'>
                            <span class='text-heading text-truncate'>
                                <span class='fw-medium'>$row->name</span>
                            </span>
                            <small>$row->code.{action}</small>
                        </div>";
            })
            ->editColumn('roles', function (Feature $row) {
                $roles = $row->permissions
                    ->flatMap(fn($p) => $p->roles)
                    ->unique('id');

                $html_roles = '';
                foreach ($roles as $role) {
                    $html_roles .= "<span class='badge' style='background:$role->color'>$role->alias</span>";
                }

                $html = "<a href='#' class='text-nowrap d-flex gap-3'>
                            $html_roles
                        </a>";

                return $html;
            })
            ->editColumn('created_at', fn(Feature $row) => Carbon::parse($row->created_at)->format('d M Y, H:i'))
            ->addColumn('action', function (Feature $row) use ($user) {
                if ($user->canAny(['permission.update', 'permission.delete'])) {
                    $html = "<div class='d-flex align-items-center gap-3'>";
                    if ($user->can('permission.delete')) {
                        $html .= "<button data-id='$row->id' class='btnDel btn btn-icon btn-sm btn-danger'>
                                    <i class='ti ti-trash text-white'></i>
                                  </button>";
                    }
                    if ($user->can('permission.update')) {
                        $html .= "<button data-row='" . json_encode($row) . "' class='btnEdit btn btn-icon btn-sm btn-warning'>
                                    <i class='ti ti-edit text-white'></i>
                                  </button>";
                    }
                    $html .= "</div>";
                }
                return $html ?? '';
            })
            ->filterColumn('roles', function (Builder $query, $keyword) {
                $query->whereHas('permissions.roles', function (Builder $q) use ($keyword) {
                    $q->where('roles.name', 'like', "%{$keyword}%");
                });
            })
            ->orderColumn('roles', function (Builder $query, $order) {
                $query->join('permission_role', 'permission_role.permission_id', '=', 'permissions.id')
                    ->join('roles', 'roles.id', '=', 'permission_role.role_id')
                    ->orderBy('roles.name', $order)
                    ->select('features.*')
                    ->distinct();
            })
            ->rawColumns(['name', 'roles', 'action']);

        if (!request()->query('order')) {
            $dt->order(function (Builder $query) {
                $query->orderBy('features.id', 'desc');
            });
        }
        return $dt->toJson();
    }

    public function store(PermissionRequest $request)
    {
        $res = ['message' => 'Internal Server Error', 'errors' => [], 'status' => false, 'icon' => 'error'];

        $feature = Feature::create([
            'name' => $request->name,
            'code' => str($request->code)->slug(),
            'description' => $request->description,
        ]);

        if ($feature->exists()) {

            $actions = ['view', 'create', 'update', 'delete'];

            foreach ($actions as $action) {
                $permission_name = "{$feature->code}.{$action}";

                Permission::firstOrCreate([
                    'name' => $permission_name,
                ], [
                    'feature_id' => $feature->id,
                ]);
            }
            $res['status'] = true;
            $res['icon'] = 'success';
            $res['title'] = 'Data Ditambahkan!';
            $res['message'] = "Data berhasil ditambahkan.";
        }
        return response()->json($res);
    }

    public function update(PermissionRequest $request, Feature $feature)
    {
        $res = ['message' => 'Internal Server Error', 'errors' => [], 'status' => false, 'icon' => 'error'];

        $old_code = $feature->code;
        $new_code = str($request->code)->slug();

        $feature->name = $request->name;
        $feature->code = $new_code;
        $feature->description = $request->description;
        $res_update = $feature->save();

        if ($res_update) {
            $permissions = Permission::where('feature_id', $feature->id)->get();

            foreach ($permissions as $permission) {
                $new_name = str($permission->name)->replace("$old_code.", "$new_code.");
                $permission->name = $new_name;
                $permission->save();
            }

            $res['status'] = true;
            $res['icon'] = 'success';
            $res['title'] = 'Data Diperbarui!';
            $res['message'] = "Data berhasil diperbarui.";
        }
        return response()->json($res);
    }

    public function destroy(Feature $feature)
    {
        $res = ['message' => 'Internal Server Error', 'errors' => [], 'status' => false, 'icon' => 'error'];

        $res_delete = $feature->delete();

        if ($res_delete) {
            $res['status'] = true;
            $res['icon'] = 'success';
            $res['title'] = 'Data Dihapus!';
            $res['message'] = "Data berhasil dihapus.";
        }
        return response()->json($res);
    }
}
