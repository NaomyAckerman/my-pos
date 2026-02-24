<?php

namespace App\Http\Controllers;

use App\Enums\Status;
use App\Enums\StockMovementReferenceType;
use App\Http\Requests\ProductRequest;
use App\Models\Category;
use App\Models\Location;
use App\Models\Product;
use App\Models\ProductUnit;
use App\Models\Stock;
use App\Models\StockMovement;
use App\Models\Unit;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Number;
use Yajra\DataTables\Facades\DataTables;

class ProductController extends Controller
{
    public function index()
    {
        return view('pages.product.product');
    }

    public function productDt()
    {
        $user = auth()->user();
        $data = Product::with(['location', 'category', 'baseUnit', 'stock']);
        $dt = DataTables::eloquent($data)
            ->addIndexColumn()
            ->editColumn('name', function (Product $row) {
                $html = "<div class='d-flex align-items-center'>
                            <img src='" . asset($row->image ? "storage/$row->image" : 'img/avatars/default.png') . "' alt='$row->name' height='32' width='32' class='me-3 rounded show_image cursor-pointer'>
                            <div class='d-flex flex-column'>
                                <h6 class='mb-0'>$row->name</h6>
                            </div>
                        </div>";
                return $html;
            })
            ->editColumn('sku', fn(Product $row) => $row->sku ?? '-')
            ->editColumn('location.name', fn(Product $row) => $row->location->name ?? '-')
            ->editColumn('cost_price', fn(Product $row) => Number::currency($row->cost_price, 'IDR', 'id-ID'))
            ->editColumn('sell_price', fn(Product $row) => Number::currency($row->cost_price, 'IDR', 'id-ID'))
            ->editColumn('stock.qty', fn(Product $row) => Number::format($row->stock->qty, locale: 'id-ID'))
            ->editColumn('created_at', fn(Product $row) => Carbon::parse($row->created_at)->format('d M Y, H:i'))
            ->editColumn('is_active', function (Product $row) use ($user) {
                $html = "<label class='switch switch-square'>
                            <input type='checkbox' " . ($row->is_active == Status::ACTIVE->value ? 'checked' : '') . " data-id='$row->id' " . ($user->cannot('product.update') ? 'disabled' : '') . " class='swcChangeStatus switch-input' />
                            <span class='switch-toggle-slider'>
                                <span class='switch-on'><i class='icon-base bx bx-check'></i></span>
                                <span class='switch-off'><i class='icon-base bx bx-x'></i></span>
                            </span>
                        </label>";
                return $html;
            })
            ->addColumn('total_product', fn(Product $row) => (count($row->products ?? []) . " Item"))
            ->addColumn('action', function (Product $row) use ($user) {
                if ($user->canAny(['product.update', 'product.delete'])) {
                    $html = "<div class='d-flex align-items-center gap-3'>";
                    if ($user->can('product.delete')) {
                        $html .= "<button data-id='$row->id' class='btnDel btn btn-icon btn-sm btn-danger'>
                                    <i class='ti ti-trash text-white'></i>
                                  </button>";
                    }
                    if ($user->can('product.update')) {
                        $html .= "<a href='" . route('product.edit', ['product' => $row->id]) . "' class='btn btn-icon btn-sm btn-warning'>
                                    <i class='ti ti-edit text-white'></i>
                                  </a>";
                    }
                    $html .= "</div>";
                }
                return $html ?? '';
            })
            ->rawColumns(['name', 'is_active', 'action']);

        if (!request()->query('order')) {
            $dt->order(function (Builder $query) {
                $query->orderBy('products.id', 'desc');
            });
        }
        return $dt->toJson();
    }

    public function create()
    {
        $categories = Category::where('is_active', Status::ACTIVE->value)->get(['id', 'name']);
        $locations = Location::where('is_active', Status::ACTIVE->value)->get(['id', 'name']);
        $units = Unit::get(['id', 'name', 'symbol']);

        return view('pages.product.create', compact(
            'categories',
            'locations',
            'units'
        ));
    }

    public function store(ProductRequest $request)
    {
        $res = ['message' => 'Internal Server Error', 'errors' => [], 'status' => false, 'icon' => 'error'];

        DB::beginTransaction();

        try {
            $image_path = null;
            if ($request->hasFile('image'))
                $image_path = Storage::putFile('product', $request->file('image'));

            $product = Product::create([
                'name' => $request->name,
                'sku' => $request->sku,
                'code' => $request->code,
                'category_id' => $request->category_id,
                'base_unit_id' => $request->base_unit_id,
                'location_id' => $request->location_id,
                'cost_price' => $request->cost_price,
                'sell_price' => $request->sell_price,
                'image' => $image_path,
                'description' => $request->description,
            ]);

            if ($request->stock) {
                Stock::create([
                    'product_id' => $product->id,
                    'qty' => $request->stock
                ]);

                StockMovement::create([
                    'product_id' => $product->id,
                    'qty' => $request->stock,
                    'reference_type' => StockMovementReferenceType::ADJUSTMENT->value,
                    'remark' => 'IN STOCK PRODUK BARU',
                ]);
            }

            if ($request->units) {
                foreach ($request->units as $row) {
                    ProductUnit::create([
                        'product_id' => $product->id,
                        'unit_id' => $row['unit_id'],
                        'multiplier' => $row['multiplier'],
                        'sell_price' => $row['sell_price'],
                    ]);
                }
            }

            DB::commit();

            $res['status'] = true;
            $res['icon'] = 'success';
            $res['title'] = 'Data Ditambahkan!';
            $res['message'] = "Data berhasil ditambahkan.";
        } catch (\Throwable $e) {
            DB::rollBack();

            if ($image_path)
                Storage::delete($image_path);

            $res['message'] = $e->getMessage();
        }

        return response()->json($res);
    }

    public function edit(Product $product)
    {
        $product->load(['stock', 'baseUnit', 'units']);

        $categories = Category::where(['is_active' => Status::ACTIVE->value])
            ->orWhere('id', $product->category_id)
            ->get(['id', 'name']);
        $locations = Location::where(['is_active' => Status::ACTIVE->value])
            ->orWhere('id', $product->location_id)
            ->get(['id', 'name']);
        $units = Unit::get(['id', 'name', 'symbol']);

        return view('pages.product.edit', compact(
            'product',
            'categories',
            'locations',
            'units'
        ));
    }

    public function update(ProductRequest $request, Product $product)
    {
        $res = ['message' => 'Internal Server Error', 'errors' => [], 'status' => false, 'icon' => 'error'];

        DB::beginTransaction();

        try {
            $image_path = $product->image;
            if ($request->hasFile('image')) {
                $image_path = Storage::putFile('product', $request->file('image'));
                if ($image_path)
                    Storage::delete($product->image);
            }

            $product->name = $request->name;
            $product->sku = $request->sku;
            $product->code = $request->code;
            $product->sell_price = $request->sell_price;
            $product->cost_price = $request->cost_price;
            $product->category_id = $request->category_id;
            $product->location_id = $request->location_id;
            $product->image = $image_path;
            $product->description = $request->description;
            $product->save();

            if ($request->stock) {
                Stock::firstOrCreate(
                    ['product_id' => $product->id,],
                    ['qty' => 0]
                )->increment('qty', $request->stock);

                StockMovement::create([
                    'product_id' => $product->id,
                    'qty' => $request->stock,
                    'reference_type' => StockMovementReferenceType::ADJUSTMENT->value,
                    'remark' => 'RESTOCK PRODUK (PRE-PURCHASE)',
                ]);
            }

            if ($request->units) {
                foreach ($request->units as $row) {
                    ProductUnit::updateOrCreate(
                        ['product_id' => $product->id, 'unit_id' => $row['unit_id'],],
                        ['multiplier' => $row['multiplier'], 'sell_price' => $row['sell_price']]
                    );
                }
            }

            DB::commit();

            $res['status'] = true;
            $res['icon'] = 'success';
            $res['title'] = 'Data Diperbarui!';
            $res['message'] = "Data berhasil diperbarui.";
        } catch (\Throwable $e) {
            DB::rollBack();

            if ($request->hasFile('image') && $image_path)
                Storage::delete($image_path);

            $res['message'] = $e->getMessage();
        }
        return response()->json($res);
    }

    public function destroy(Product $product)
    {
        $res = ['message' => 'Internal Server Error', 'errors' => [], 'status' => false, 'icon' => 'error'];

        $res_delete = $product->delete();

        if ($res_delete) {
            if ($product->image)
                Storage::delete($product->image);

            $res['status'] = true;
            $res['icon'] = 'success';
            $res['title'] = 'Data Dihapus!';
            $res['message'] = "Data berhasil dihapus.";
        }
        return response()->json($res);
    }

    public function destroyUnit(ProductUnit $product_unit)
    {
        $res = ['message' => 'Internal Server Error', 'errors' => [], 'status' => false];

        $res_delete = $product_unit->delete();

        if ($res_delete) {
            $res['status'] = true;
            $res['icon'] = 'success';
            $res['title'] = 'Data Dihapus!';
            $res['message'] = "Data berhasil dihapus.";
        }
        return response()->json($res);
    }

    public function changeStatus(Request $request, Product $product)
    {
        $res = ['message' => 'Internal Server Error', 'errors' => [], 'status' => false];

        $product->is_active = $request->boolean('is_active');
        $res_update = $product->save();

        if ($res_update) {
            $res['status'] = true;
            $res['message'] = 'Status berhasil diubah!';
        }
        return response()->json($res);
    }
}
