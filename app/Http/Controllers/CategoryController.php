<?php

namespace App\Http\Controllers;

use App\Enums\Status;
use App\Http\Requests\CategoryRequest;
use App\Models\Category;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;

class CategoryController extends Controller
{
    public function index()
    {
        return view('pages.category');
    }

    public function categoryDt()
    {
        $user = auth()->user();
        $data = Category::with('products');
        $dt = DataTables::eloquent($data)
            ->addIndexColumn()
            ->editColumn('description', fn(Category $row) => $row->description ?: '-')
            ->editColumn('name', function (Category $row) {
                $html = "<div class='d-flex align-items-center'>
                            <img src='" . asset($row->image ? "storage/$row->image" : 'img/avatars/default.png') . "' alt='$row->name' height='32' width='32' class='me-3 rounded show_image cursor-pointer'>
                            <div class='d-flex flex-column'>
                                <h6 class='mb-0'>$row->name</h6>
                            </div>
                        </div>";
                return $html;
            })
            ->editColumn('created_at', fn(Category $row) => Carbon::parse($row->created_at)->format('d M Y, H:i'))
            ->editColumn('is_active', function (Category $row) use ($user) {
                $html = "<label class='switch switch-square'>
                            <input type='checkbox' " . ($row->is_active == Status::ACTIVE->value ? 'checked' : '') . " data-id='$row->id' " . ($user->cannot('category.update') ? 'disabled' : '') . " class='swcChangeStatus switch-input' />
                            <span class='switch-toggle-slider'>
                                <span class='switch-on'><i class='icon-base bx bx-check'></i></span>
                                <span class='switch-off'><i class='icon-base bx bx-x'></i></span>
                            </span>
                        </label>";
                return $html;
            })
            ->addColumn('total_product', fn(Category $row) => (count($row->products ?? []) . " Item"))
            ->addColumn('action', function (Category $row) use ($user) {
                if ($user->canAny(['category.update', 'category.delete'])) {
                    $html = "<div class='d-flex align-items-center gap-3'>";
                    if ($user->can('category.delete')) {
                        $html .= "<button data-id='$row->id' class='btnDel btn btn-icon btn-sm btn-danger'>
                                    <i class='ti ti-trash text-white'></i>
                                  </button>";
                    }
                    if ($user->can('category.update')) {
                        $html .= "<button data-row='" . json_encode($row) . "' class='btnEdit btn btn-icon btn-sm btn-warning'>
                                    <i class='ti ti-edit text-white'></i>
                                  </button>";
                    }
                    $html .= "</div>";
                }
                return $html ?? '';
            })
            ->rawColumns(['name', 'is_active', 'action']);

        if (!request()->query('order')) {
            $dt->order(function (Builder $query) {
                $query->orderBy('categories.id', 'desc');
            });
        }
        return $dt->toJson();
    }

    public function store(CategoryRequest $request)
    {
        $res = ['message' => 'Internal Server Error', 'errors' => [], 'status' => false, 'icon' => 'error'];

        $image_path = null;
        if ($request->hasFile('image'))
            $image_path = Storage::putFile('category', $request->file('image'));

        $category = Category::create([
            'name' => $request->name,
            'image' => $image_path,
            'description' => $request->description,
        ]);

        if ($category->exists()) {
            $res['status'] = true;
            $res['icon'] = 'success';
            $res['title'] = 'Data Ditambahkan!';
            $res['message'] = "Data berhasil ditambahkan.";
        }
        return response()->json($res);
    }

    public function update(CategoryRequest $request, Category $category)
    {
        $res = ['message' => 'Internal Server Error', 'errors' => [], 'status' => false, 'icon' => 'error'];

        $image_path = $category->image;
        if ($request->hasFile('image')) {
            $image_path = Storage::putFile('category', $request->file('image'));
            if ($image_path)
                Storage::delete($category->image);
        }

        $category->name = $request->name;
        $category->image = $image_path;
        $category->description = $request->description;
        $res_update = $category->save();

        if ($res_update) {
            $res['status'] = true;
            $res['icon'] = 'success';
            $res['title'] = 'Data Diperbarui!';
            $res['message'] = "Data berhasil diperbarui.";
        }
        return response()->json($res);
    }

    public function destroy(Category $category)
    {
        $res = ['message' => 'Internal Server Error', 'errors' => [], 'status' => false, 'icon' => 'error'];

        $res_delete = $category->delete();

        if ($res_delete) {
            if ($category->image)
                Storage::delete($category->image);

            $res['status'] = true;
            $res['icon'] = 'success';
            $res['title'] = 'Data Dihapus!';
            $res['message'] = "Data berhasil dihapus.";
        }
        return response()->json($res);
    }

    public function changeStatus(Request $request, Category $category)
    {
        $res = ['message' => 'Internal Server Error', 'errors' => [], 'status' => false];

        $category->is_active = $request->boolean('is_active');
        $res_update = $category->save();

        if ($res_update) {
            $res['status'] = true;
            $res['message'] = 'Status berhasil diubah!';
        }
        return response()->json($res);
    }
}
