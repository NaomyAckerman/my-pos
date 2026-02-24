<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    private function transformItem($item)
    {
        $product = $item->product;
        $available_units = $product->availableUnits($item->unit_id);

        $selected_unit = collect($available_units)
            ->firstWhere('id', $item->unit_id);

        $sell_price = $selected_unit->sell_price ?? $product->sell_price;
        $total = $item->qty * $sell_price;

        return [
            'id' => $item->id,
            'cart_id' => $item->cart_id,
            'unit_id' => $item->unit_id,
            'qty' => $item->qty,
            'sell_price' => $sell_price,
            'total' => $total,
            'product' => [
                'name' => $product->name,
                'image' => $product->image,
            ],
            'available_units' => $available_units,
        ];
    }

    private function buildSummary(?Cart $cart)
    {
        if (!$cart) {
            return [
                'total_item' => 0,
                'subtotal' => 0,
            ];
        }

        $cart->load([
            'items.product',
            'items.product.units'
        ]);

        $total_item = 0;
        $subtotal = 0;

        foreach ($cart->items as $item) {
            $product = $item->product;
            if ($item->unit_id == $product->base_unit_id) {
                $price = $product->sell_price;
            } else {
                $unit_product = $product->units
                    ->firstWhere('unit_id', $item->unit_id);
                $price = $unit_product?->sell_price ?? 0;
            }
            $total_item += $item->qty;
            $subtotal += $item->qty * $price;
        }

        return [
            'total_item' => $total_item,
            'subtotal' => $subtotal,
        ];
    }

    public function dt()
    {
        $res = ['message' => 'Internal Server Error', 'errors' => [], 'status' => false, 'icon' => 'error'];

        $cart = Cart::with([
            'items.product.baseUnit',
            'items.product.units.unit',
        ])->firstOrCreate(['cashier_id' => auth()->id()]);

        $items = [];
        $subtotal = 0;
        $total_item = 0;

        foreach ($cart->items as $item) {
            $product = $item->product;
            $sell_price = $product->sell_price;

            $available_units = $product->availableUnits();

            $selected_unit = collect($available_units)
                ->firstWhere('id', $item->unit_id);

            if ($selected_unit) {
                $sell_price = $selected_unit->sell_price;
            }

            $total = $item->qty * $sell_price;
            $item->sell_price = $sell_price;
            $item->total = $total;
            $item->available_units = $available_units;

            $items[] = $item;

            $subtotal += $total;
            $total_item += $item->qty;
        }

        $res['status'] = true;
        $res['icon'] = 'success';
        $res['message'] = 'Get data berhasil!';
        $res['data'] = $items;

        return response()->json($res);
    }

    public function store(Request $request)
    {
        $res = ['message' => 'Internal Server Error', 'errors' => [], 'status' => false, 'icon' => 'error'];

        $cart = Cart::firstOrCreate(['cashier_id' => auth()->id()]);

        $product = Product::with(['stock', 'baseUnit'])
            ->find($request->product_id);

        $stock = $product->stock->qty ?? 0;
        $base_unit = $product->baseUnit;
        $qty = 1;

        $item = $cart->items()->firstOrCreate(
            [
                'product_id' => $product->id,
                'unit_id' => $base_unit->id
            ],
            [
                'qty' => 0
            ]
        );

        $check_stock = ($item->qty + $qty) > $stock;
        if ($check_stock) {
            $res['title'] = 'Data Stock!';
            $res['message'] = "Stock tidak mencukupi.";
        } else {
            $item->increment('qty');
            $data = $this->transformItem($item);
            $data['summary'] = $this->buildSummary($cart);

            $res['status'] = true;
            $res['icon'] = 'success';
            $res['title'] = 'Data Ditambahkan!';
            $res['message'] = "Produk ditambahkan ke keranjang.";
            $res['data'] = $data;
        }

        return response()->json($res);
    }

    public function update(CartItem $cart_item, Request $request)
    {
        $res = ['message' => 'Internal Server Error', 'errors' => [], 'status' => false, 'icon' => 'error'];

        $cart_item->load('product.baseUnit', 'product.units.unit');

        if ($request->type == 'increment') {
            $cart_item->increment('qty');
        } else {
            $cart_item->decrement('qty');
        }

        if ($cart_item->qty <= 0) {
            $cart_item->delete();
            if ($cart_item->cart->items()->count() == 0)
                $cart_item->cart->delete();
        }

        $data = $this->transformItem($cart_item);
        $data['summary'] = $this->buildSummary($cart_item->cart);

        $res['status'] = true;
        $res['icon'] = 'success';
        $res['title'] = 'Data Diperbarui!';
        $res['message'] = "Data berhasil diperbarui.";
        $res['data'] = $data;

        return response()->json($res);
    }

    public function destroy(CartItem $cart_item)
    {
        $res = ['message' => 'Internal Server Error', 'errors' => [], 'status' => false, 'icon' => 'error'];

        $res_delete = $cart_item->delete();

        if ($res_delete) {
            if ($cart_item->cart->items()->count() == 0)
                $cart_item->cart->delete();

            $res['status'] = true;
            $res['icon'] = 'success';
            $res['title'] = 'Data Dihapus!';
            $res['message'] = "Data berhasil dihapus.";
            $res['data'] = [
                'summary' => $this->buildSummary($cart_item->cart)
            ];
        }

        return response()->json($res);
    }

    public function changeUnit(CartItem $cart_item, Request $request)
    {
        $res = ['message' => 'Internal Server Error', 'errors' => [], 'status' => false, 'icon' => 'error'];

        $cart_item->load([
            'product.baseUnit',
            'product.units'
        ]);

        $cart_item->update([
            'unit_id' => $request->unit_id
        ]);

        $data = $this->transformItem($cart_item);
        $data['summary'] = $this->buildSummary($cart_item->cart);

        $res['status'] = true;
        $res['icon'] = 'success';
        $res['message'] = 'Unit berhasil diganti.';
        $res['data'] = $data;

        return response()->json($res);
    }
}
