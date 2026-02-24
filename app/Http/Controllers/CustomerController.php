<?php

namespace App\Http\Controllers;

use App\Enums\Status;
use App\Http\Requests\CustomerRequest;
use App\Models\Customer;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Yajra\DataTables\Facades\DataTables;

class CustomerController extends Controller
{
    public function index()
    {
        return view('pages.customer');
    }

    public function customerDt()
    {
        $user = auth()->user();
        $data = Customer::query();
        $dt = DataTables::eloquent($data)
            ->addIndexColumn()
            ->editColumn('created_at', fn(Customer $row) => Carbon::parse($row->created_at)->format('d M Y, H:i'))
            ->editColumn('is_active', function (Customer $row) use ($user) {
                $html = "<label class='switch switch-square'>
                            <input type='checkbox' " . ($row->is_active == Status::ACTIVE->value ? 'checked' : '') . " data-id='$row->id' " . ($user->cannot('customer.update') ? 'disabled' : '') . " class='swcChangeStatus switch-input' />
                            <span class='switch-toggle-slider'>
                                <span class='switch-on'><i class='icon-base bx bx-check'></i></span>
                                <span class='switch-off'><i class='icon-base bx bx-x'></i></span>
                            </span>
                        </label>";
                return $html;
            })
            ->addColumn('action', function (Customer $row) use ($user) {
                if ($user->canAny(['customer.update', 'customer.delete'])) {
                    $html = "<div class='d-flex align-items-center gap-3'>";
                    if ($user->can('customer.delete')) {
                        $html .= "<button data-id='$row->id' class='btnDel btn btn-icon btn-sm btn-danger'>
                                    <i class='ti ti-trash text-white'></i>
                                  </button>";
                    }
                    if ($user->can('customer.update')) {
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
                $query->orderBy('customers.id', 'desc');
            });
        }
        return $dt->toJson();
    }

    public function store(CustomerRequest $request)
    {
        $res = ['message' => 'Internal Server Error', 'errors' => [], 'status' => false, 'icon' => 'error'];

        $customer = Customer::create([
            'name' => $request->name,
            'phone' => $request->phone,
            'address' => $request->address,
            'points' => $request->points ?? 0,
            'is_active' => $request->status
        ]);

        if ($customer->exists()) {
            $res['status'] = true;
            $res['icon'] = 'success';
            $res['title'] = 'Data Ditambahkan!';
            $res['message'] = "Data berhasil ditambahkan.";
        }
        return response()->json($res);
    }

    public function update(CustomerRequest $request, Customer $customer)
    {
        $res = ['message' => 'Internal Server Error', 'errors' => [], 'status' => false, 'icon' => 'error'];

        $customer->name = $request->name;
        $customer->phone = $request->phone;
        $customer->address = $request->address;
        $customer->points = $request->points;
        $res_update = $customer->save();

        if ($res_update) {
            $res['status'] = true;
            $res['icon'] = 'success';
            $res['title'] = 'Data Diperbarui!';
            $res['message'] = "Data berhasil diperbarui.";
        }
        return response()->json($res);
    }

    public function destroy(Customer $customer)
    {
        $res = ['message' => 'Internal Server Error', 'errors' => [], 'status' => false, 'icon' => 'error'];

        $res_delete = $customer->delete();

        if ($res_delete) {
            $res['status'] = true;
            $res['icon'] = 'success';
            $res['title'] = 'Data Dihapus!';
            $res['message'] = "Data berhasil dihapus.";
        }
        return response()->json($res);
    }

    public function changeStatus(Request $request, Customer $customer)
    {
        $res = ['message' => 'Internal Server Error', 'errors' => [], 'status' => false];

        $customer->is_active = $request->boolean('is_active');
        $res_update = $customer->save();

        if ($res_update) {
            $res['status'] = true;
            $res['message'] = 'Status berhasil diubah!';
        }
        return response()->json($res);
    }

    public function getCustomer(Request $request)
    {
        $query = $request->get('q');

        $data = Customer::where('name', 'like', "%$query%");

        if ($request->has('status')) {
            $data->where('is_active', Status::tryFrom($request->status)?->value);
        }

        $res = $data->get();

        return response()->json($res);
    }
}
