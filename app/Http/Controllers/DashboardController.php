<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\SaleItem;
use Illuminate\Contracts\Database\Eloquent\Builder;

class DashboardController extends Controller
{
    public function index()
    {
        $start_month = now()->startOfMonth();
        $end_month = now()->endOfMonth();

        $sale_month = Sale::selectRaw('
            SUM(grand_total) as total_income,
            AVG(grand_total) as avg_order
        ')
            ->whereBetween('created_at', [$start_month, $end_month])
            ->first();

        $total_trx = Sale::whereDate('created_at', today())->count();

        $total_profit = SaleItem::whereHas('sale', function (Builder $query) use ($start_month, $end_month) {
            $query->whereBetween('created_at', [$start_month, $end_month]);
        })->sum('profit');

        $best_sellers = SaleItem::selectRaw('
            product_id,
            SUM(base_qty) as total_qty,
            SUM(subtotal) as total_sales
        ')
            ->whereHas('sale', function (Builder $query) use ($start_month, $end_month) {
                $query->whereBetween('created_at', [$start_month, $end_month]);
            })
            ->with('product:id,name,image')
            ->groupBy('product_id')
            ->orderByDesc('total_qty')
            ->limit(5)
            ->get();

        $summary = [
            'total_income' => $sale_month->total_income ?? 0,
            'total_profit' => $total_profit ?? 0,
            'avg_order' => $sale_month->avg_order ?? 0,
            'total_trx' => $total_trx,
        ];
        return view('pages.dashboard', compact('summary', 'best_sellers'));
    }
}
