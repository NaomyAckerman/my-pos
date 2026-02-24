<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\SysConfig;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Number;
use Yajra\DataTables\Facades\DataTables;

class SaleController extends Controller
{
    public function invoice(Sale $sale)
    {
        $sale->load([
            'cashier',
            'customer',
            'items.product',
            'items.unit'
        ]);
        $config = SysConfig::allByKey();

        return view('pages.transaction.invoice', compact('config', 'sale'));
    }

    public function index()
    {
        return view('pages.transaction.sale');
    }

    public function saleDt()
    {
        $data = Sale::with([
            'customer',
            'items',
            'cashier'
        ]);
        $dt = DataTables::eloquent($data)
            ->addIndexColumn()
            ->editColumn('invoice_no', fn(Sale $row) => "<a href='" . route('invoice', ['sale' => $row->invoice_no]) . "' target='_blank'>
                $row->invoice_no
            </a>")
            ->editColumn('customer.name', fn(Sale $row) => $row->customer?->name ?: '-')
            ->editColumn('created_at', fn(Sale $row) => Carbon::parse($row->created_at)->format('d M Y, H:i'))
            ->addColumn('total_product', fn(Sale $row) => (count($row->items ?? []) . " Item"))
            ->addColumn('grand_total', fn(Sale $row) => Number::format($row->grand_total))
            ->addColumn('action', function (Sale $row) {
                $html = "<div class='d-flex align-items-center gap-3'>";
                $html .= "<a href='" . route('invoice', ['sale' => $row->invoice_no, 'print' => true]) . "' target='_blank' class='btn btn-icon btn-sm btn-warning'>
                            <i class='ti ti-printer text-white'></i>
                          </a>";
                $html .= "</div>";
                return $html ?? '';
            })->rawColumns(['invoice_no', 'action']);

        if (!request()->query('order')) {
            $dt->order(function (Builder $query) {
                $query->orderBy('sales.id', 'desc');
            });
        }
        return $dt->toJson();
    }
}
