<?php

namespace App\Http\Controllers;

use App\Enums\Status;
use App\Http\Requests\UserRequest;
use App\Models\User;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Yajra\DataTables\Facades\DataTables;

class UserController extends Controller
{
    public function index()
    {
        return view('pages.user');
    }

    public function userDt()
    {
        $user = auth()->user();
        $data = User::with('roles');
        $dt = DataTables::eloquent($data)
            ->addIndexColumn()
            ->editColumn('created_at', fn(User $row) => Carbon::parse($row->created_at)->format('d M Y, H:i'))
            ->editColumn('updated_at', fn(User $row) => Carbon::parse($row->updated_at)->format('d M Y, H:i'))
            ->editColumn('name', function (User $row) {
                $html = "<div class='d-flex justify-content-start align-items-center user-name'>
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
                return $html;
            })
            ->editColumn('is_active', function (User $row) use ($user) {
                $html = "<label class='switch switch-square'>
                            <input type='checkbox' " . ($row->is_active == Status::ACTIVE->value ? 'checked' : '') . " data-id='$row->id' " . ($user->cannot('user.update') ? 'disabled' : '') . " class='swcChangeStatus switch-input' />
                            <span class='switch-toggle-slider'>
                                <span class='switch-on'><i class='icon-base bx bx-check'></i></span>
                                <span class='switch-off'><i class='icon-base bx bx-x'></i></span>
                            </span>
                        </label>";
                return $html;
            })
            ->addColumn('action', function (User $row) use ($user) {
                if ($user->canAny(['user.update', 'user.delete'])) {
                    $html = "<div class='d-flex align-items-center gap-3'>";
                    if ($user->can('user.delete')) {
                        $html .= "<button data-id='$row->id' class='btnDel btn btn-icon btn-sm btn-danger'>
                                    <i class='ti ti-trash text-white'></i>
                                  </button>";
                    }
                    if ($user->can('user.update')) {
                        $html .= "<button data-row='" . json_encode($row) . "' class='btnEdit btn btn-icon btn-sm btn-warning'>
                                    <i class='ti ti-edit text-white'></i>
                                  </button>";
                    }
                    $html .= "</div>";
                }
                return $html ?? '';
            })
            ->addColumn(
                'role',
                function (User $row) {
                    $role = $row->roles[0] ?? null;
                    return $role
                        ? "<span class='text-truncate d-flex align-items-center text-heading'>
                                <i class='icon-sm ti $role->icon me-2' style='color: $role->color'></i>
                                $role->alias
                            </span>"
                        : '-';
                }
            )
            ->filterColumn('role', function (Builder $query, $keyword) {
                $query->whereHas('roles', function (Builder $q) use ($keyword) {
                    $q->where('alias', 'like', "%{$keyword}%");
                });
            })
            ->orderColumn('role', function (Builder $query, $order) {
                $query->select('users.*')
                    ->leftJoin('model_has_roles', 'users.id', '=', 'model_has_roles.model_id')
                    ->leftJoin('roles', 'model_has_roles.role_id', '=', 'roles.id')
                    ->orderBy('roles.alias', $order);
            })
            ->rawColumns(['role', 'name', 'is_active', 'action']);

        if (!request()->query('order')) {
            $dt->order(function (Builder $query) {
                $query->orderBy('users.created_at', 'desc');
            });
        }
        return $dt->toJson();
    }

    public function store(UserRequest $request)
    {
        $res = ['message' => 'Internal Server Error', 'errors' => [], 'status' => false, 'icon' => 'error'];

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password,
        ]);

        if ($user->exists()) {
            $res['status'] = true;
            $res['icon'] = 'success';
            $res['title'] = 'Data Ditambahkan!';
            $res['message'] = "Data berhasil ditambahkan.";
        }
        return response()->json($res);
    }

    public function update(UserRequest $request, User $user)
    {
        $res = ['message' => 'Internal Server Error', 'errors' => [], 'status' => false, 'icon' => 'error'];

        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = $request->password;
        $res_update = $user->save();

        if ($res_update) {
            $res['status'] = true;
            $res['icon'] = 'success';
            $res['title'] = 'Data Diperbarui!';
            $res['message'] = "Data berhasil diperbarui.";
        }
        return response()->json($res);
    }

    public function destroy(User $user)
    {
        $res = ['message' => 'Internal Server Error', 'errors' => [], 'status' => false, 'icon' => 'error'];

        $res_delete = $user->delete();

        if ($res_delete) {
            $res['status'] = true;
            $res['icon'] = 'success';
            $res['title'] = 'Data Dihapus!';
            $res['message'] = "Data berhasil dihapus.";
        }
        return response()->json($res);
    }

    public function changeStatus(Request $request, User $user)
    {
        $res = ['message' => 'Internal Server Error', 'errors' => [], 'status' => false];

        $user->is_active = $request->boolean('is_active');
        $res_update = $user->save();

        if ($res_update) {
            $res['status'] = true;
            $res['message'] = 'Status berhasil diubah!';
        }
        return response()->json($res);
    }
}
