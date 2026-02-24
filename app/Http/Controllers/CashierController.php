<?php

namespace App\Http\Controllers;

use App\Enums\Status;
use App\Enums\StockMovementReferenceType;
use App\Enums\StockMovementType;
use App\Http\Requests\PayRequest;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\StockMovement;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CashierController extends Controller
{
    public function index()
    {
        $categories = Category::where('is_active', Status::ACTIVE->value)->get();
        return view('pages.transaction.cashier', compact('categories'));
    }

    public function dt(Request $request)
    {
        $q = $request->q;
        $category_id = $request->category_id;
        $products = Product::select('id', 'name', 'sell_price', 'image', 'code', 'sku')
            ->where('is_active', Status::ACTIVE->value)
            ->when($q, function (Builder $query) use ($q) {
                $query->where(function (Builder $sub) use ($q) {
                    $sub->where('code', 'like', "%$q%")
                        ->orWhere('name', 'like', "%$q%")
                        ->orWhere('sku', 'like', "%$q%");
                });
            })
            ->when($category_id, function ($query) use ($category_id) {
                $query->where('category_id', $category_id);
            })
            ->orderBy('name')
            ->paginate(8)
            ->withQueryString();

        $is_scan = false;

        if ($q && $products->total() === 1) {
            $product = $products->items()[0];

            if ($product->code === $q || $product->sku === $q) {
                $is_scan = true;
            }
        }

        return response()->json([
            ...$products->toArray(),
            'scan' => $is_scan
        ]);
    }

    public function pay(PayRequest $request)
    {
        $res = ['message' => 'Internal Server Error', 'errors' => [], 'status' => false, 'icon' => 'error'];

        DB::beginTransaction();

        try {
            $cart = Cart::with([
                'items.productUnits',
                'items.product.stock',
                'items.unit',
            ])->find($request->cart_id);

            if (!$cart) {
                throw new \Exception('Keranjang kosong.');
            }

            $sale = Sale::create([
                'customer_id' => $request->customer_id,
                'cashier_id' => auth()->id(),
                'discount' => $request->discount ?? 0,
                'paid_amount' => $request->pay ?? 0,
                'payment_method' => $request->payment_method,
            ]);

            $sub_total_sale = 0;
            foreach ($cart->items as $item) {
                $unit = $item->productUnits->firstWhere('unit_id', $item->unit_id);
                $multiplier = $unit?->multiplier ?? 1;
                $sell_price = $unit?->sell_price ?? $item->product->sell_price ?? 0;
                $base_qty = $item->qty * $multiplier;
                $cost_price_base = $item->product->cost_price;
                $sell_price_base = intdiv($sell_price, $multiplier);
                $subtotal = $sell_price_base * $base_qty;
                $profit = $subtotal - ($cost_price_base * $base_qty);

                // 🚨 Validasi stok cukup
                if ($item->product->stock->qty < $base_qty) {
                    throw new \Exception("Stok {$item->product->name} tidak cukup.");
                }

                SaleItem::create([
                    'sale_id' => $sale->id,
                    'product_id' => $item->product_id,
                    'unit_id' => $item->unit_id,
                    'unit_qty' => $item->qty,
                    'multiplier' => $multiplier,
                    'base_qty' => $base_qty,
                    'cost_price' => $cost_price_base,
                    'sell_price' => $sell_price_base,
                    'subtotal' => $subtotal,
                    'profit' => $profit,
                ]);

                $sub_total_sale += $subtotal;

                // 🔻 Kurangi stok
                $item->product->stock->decrement('qty', $base_qty);

                // 📦 Catat stock movement
                StockMovement::create([
                    'product_id' => $item->product_id,
                    'qty' => $base_qty,
                    'type' => StockMovementType::OUT->value,
                    'reference_id' => $sale->id,
                    'reference_type' => StockMovementReferenceType::SALE->value,
                    'remark' => "SALE #$sale->invoice_no",
                ]);
            }

            $sale->subtotal = $sub_total_sale;
            $sale->grand_total = $sale->subtotal - $sale->discount;

            if ($request->pay < $sale->grand_total) {
                throw new \Exception('Pembayaran kurang.');
            }

            $sale->change_amount = $sale->paid_amount - $sale->grand_total;
            $sale->save();

            $cart->delete();

            DB::commit();

            $res['status'] = true;
            $res['icon'] = 'success';
            $res['title'] = 'Data Ditambahkan!';
            $res['message'] = "Transaksi berhasil dibuat!";
            $res['data'] = $sale;
        } catch (\Throwable $e) {
            DB::rollBack();
            $res['message'] = $e->getMessage();
        }

        return response()->json($res);
    }
}
