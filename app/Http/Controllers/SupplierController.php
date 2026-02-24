<?php

namespace App\Http\Controllers;

use App\Enums\Status;
use App\Http\Requests\SupplierRequest;
use App\Models\Supplier;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Yajra\DataTables\Facades\DataTables;

class SupplierController extends Controller
{
    public function index()
    {
        return view('pages.supplier');
    }

    public function supplierDt()
    {
        $user = auth()->user();
        $data = Supplier::query();
        $dt = DataTables::eloquent($data)
            ->addIndexColumn()
            ->editColumn('created_at', fn(Supplier $row) => Carbon::parse($row->created_at)->format('d M Y, H:i'))
            ->editColumn('is_active', function (Supplier $row) use ($user) {
                $html = "<label class='switch switch-square'>
                            <input type='checkbox' " . ($row->is_active == Status::ACTIVE->value ? 'checked' : '') . " data-id='$row->id' " . ($user->cannot('supplier.update') ? 'disabled' : '') . " class='swcChangeStatus switch-input' />
                            <span class='switch-toggle-slider'>
                                <span class='switch-on'><i class='icon-base bx bx-check'></i></span>
                                <span class='switch-off'><i class='icon-base bx bx-x'></i></span>
                            </span>
                        </label>";
                return $html;
            })
            ->addColumn('action', function (Supplier $row) use ($user) {
                if ($user->canAny(['supplier.update', 'supplier.delete'])) {
                    $html = "<div class='d-flex align-items-center gap-3'>";
                    if ($user->can('supplier.delete')) {
                        $html .= "<button data-id='$row->id' class='btnDel btn btn-icon btn-sm btn-danger'>
                                    <i class='ti ti-trash text-white'></i>
                                  </button>";
                    }
                    if ($user->can('supplier.update')) {
                        $html .= "<button data-row='" . json_encode($row) . "' class='btnEdit btn btn-icon btn-sm btn-warning'>
                                    <i class='ti ti-edit text-white'></i>
                                  </button>";
                    }
                    $html .= "</div>";
                }
                return $html ?? '';
            })
            ->rawColumns(['is_active', 'action']);

        if (!request()->query('order')) {
            $dt->order(function (Builder $query) {
                $query->orderBy('suppliers.id', 'desc');
            });
        }
        return $dt->toJson();
    }

    public function store(SupplierRequest $request)
    {
        $res = ['message' => 'Internal Server Error', 'errors' => [], 'status' => false, 'icon' => 'error'];

        $supplier = Supplier::create([
            'name' => $request->name,
            'phone' => $request->phone,
            'address' => $request->address,
            'email' => $request->email,
        ]);

        if ($supplier->exists()) {
            $res['status'] = true;
            $res['icon'] = 'success';
            $res['title'] = 'Data Ditambahkan!';
            $res['message'] = "Data berhasil ditambahkan.";
        }
        return response()->json($res);
    }

    public function update(SupplierRequest $request, Supplier $supplier)
    {
        $res = ['message' => 'Internal Server Error', 'errors' => [], 'status' => false, 'icon' => 'error'];

        $supplier->name = $request->name;
        $supplier->phone = $request->phone;
        $supplier->address = $request->address;
        $supplier->email = $request->email;
        $res_update = $supplier->save();

        if ($res_update) {
            $res['status'] = true;
            $res['icon'] = 'success';
            $res['title'] = 'Data Diperbarui!';
            $res['message'] = "Data berhasil diperbarui.";
        }
        return response()->json($res);
    }

    public function destroy(Supplier $supplier)
    {
        $res = ['message' => 'Internal Server Error', 'errors' => [], 'status' => false, 'icon' => 'error'];

        $res_delete = $supplier->delete();

        if ($res_delete) {
            $res['status'] = true;
            $res['icon'] = 'success';
            $res['title'] = 'Data Dihapus!';
            $res['message'] = "Data berhasil dihapus.";
        }
        return response()->json($res);
    }

    public function changeStatus(Request $request, Supplier $supplier)
    {
        $res = ['message' => 'Internal Server Error', 'errors' => [], 'status' => false];

        $supplier->is_active = $request->boolean('is_active');
        $res_update = $supplier->save();

        if ($res_update) {
            $res['status'] = true;
            $res['message'] = 'Status berhasil diubah!';
        }
        return response()->json($res);
    }
}
