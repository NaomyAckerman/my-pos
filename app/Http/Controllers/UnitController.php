<?php

namespace App\Http\Controllers;

use App\Http\Requests\UnitRequest;
use App\Models\Unit;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Yajra\DataTables\Facades\DataTables;

class UnitController extends Controller
{
    public function index()
    {
        return view('pages.unit');
    }

    public function unitDt()
    {
        $user = auth()->user();
        $data = Unit::with('products');
        $dt = DataTables::eloquent($data)
            ->addIndexColumn()
            ->editColumn('created_at', fn(Unit $row) => Carbon::parse($row->created_at)->format('d M Y, H:i'))
            ->addColumn('total_product', fn(Unit $row) => (count($row->products ?? []) . " Item"))
            ->addColumn('action', function (Unit $row) use ($user) {
                if ($user->canAny(['unit.update', 'unit.delete'])) {
                    $html = "<div class='d-flex align-items-center gap-3'>";
                    if ($user->can('unit.delete')) {
                        $html .= "<button data-id='$row->id' class='btnDel btn btn-icon btn-sm btn-danger'>
                                    <i class='ti ti-trash text-white'></i>
                                  </button>";
                    }
                    if ($user->can('unit.update')) {
                        $html .= "<button data-row='" . json_encode($row) . "' class='btnEdit btn btn-icon btn-sm btn-warning'>
                                    <i class='ti ti-edit text-white'></i>
                                  </button>";
                    }
                    $html .= "</div>";
                }
                return $html ?? '';
            });

        if (!request()->query('order')) {
            $dt->order(function (Builder $query) {
                $query->orderBy('units.id', 'desc');
            });
        }
        return $dt->toJson();
    }

    public function store(UnitRequest $request)
    {
        $res = ['message' => 'Internal Server Error', 'errors' => [], 'status' => false, 'icon' => 'error'];

        $unit = Unit::create([
            'name' => $request->name,
            'symbol' => $request->symbol,
        ]);

        if ($unit->exists()) {
            $res['status'] = true;
            $res['icon'] = 'success';
            $res['title'] = 'Data Ditambahkan!';
            $res['message'] = "Data berhasil ditambahkan.";
        }
        return response()->json($res);
    }

    public function update(UnitRequest $request, Unit $unit)
    {
        $res = ['message' => 'Internal Server Error', 'errors' => [], 'status' => false, 'icon' => 'error'];

        $unit->name = $request->name;
        $unit->symbol = $request->symbol;
        $res_update = $unit->save();

        if ($res_update) {
            $res['status'] = true;
            $res['icon'] = 'success';
            $res['title'] = 'Data Diperbarui!';
            $res['message'] = "Data berhasil diperbarui.";
        }
        return response()->json($res);
    }

    public function destroy(Unit $unit)
    {
        $res = ['message' => 'Internal Server Error', 'errors' => [], 'status' => false, 'icon' => 'error'];

        $res_delete = $unit->delete();

        if ($res_delete) {
            $res['status'] = true;
            $res['icon'] = 'success';
            $res['title'] = 'Data Dihapus!';
            $res['message'] = "Data berhasil dihapus.";
        }
        return response()->json($res);
    }
}
