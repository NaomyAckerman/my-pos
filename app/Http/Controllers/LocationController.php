<?php

namespace App\Http\Controllers;

use App\Enums\Status;
use App\Http\Requests\LocationRequest;
use App\Models\Location;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;

class LocationController extends Controller
{
    public function index()
    {
        return view('pages.location');
    }

    public function locationDt()
    {
        $user = auth()->user();
        $data = Location::with('products');
        $dt = DataTables::eloquent($data)
            ->addIndexColumn()
            ->editColumn('description', fn(Location $row) => $row->description ?: '-')
            ->editColumn('name', function (Location $row) {
                $html = "<div class='d-flex align-items-center'>
                            <img src='" . asset($row->image ? "storage/$row->image" : 'img/avatars/default.png') . "' alt='$row->name' height='32' width='32' class='me-3 rounded show_image cursor-pointer'>
                            <div class='d-flex flex-column'>
                                <h6 class='mb-0'>$row->name</h6>
                            </div>
                        </div>";
                return $html;
            })
            ->editColumn('created_at', fn(Location $row) => Carbon::parse($row->created_at)->format('d M Y, H:i'))
            ->editColumn('is_active', function (Location $row) use ($user) {
                $html = "<label class='switch switch-square'>
                            <input type='checkbox' " . ($row->is_active == Status::ACTIVE->value ? 'checked' : '') . " data-id='$row->id' " . ($user->cannot('location.update') ? 'disabled' : '') . " class='swcChangeStatus switch-input' />
                            <span class='switch-toggle-slider'>
                                <span class='switch-on'><i class='icon-base bx bx-check'></i></span>
                                <span class='switch-off'><i class='icon-base bx bx-x'></i></span>
                            </span>
                        </label>";
                return $html;
            })
            ->addColumn('total_product', fn(Location $row) => (count($row->products ?? []) . " Item"))
            ->addColumn('action', function (Location $row) use ($user) {
                if ($user->canAny(['location.update', 'location.delete'])) {
                    $html = "<div class='d-flex align-items-center gap-3'>";
                    if ($user->can('location.delete')) {
                        $html .= "<button data-id='$row->id' class='btnDel btn btn-icon btn-sm btn-danger'>
                                    <i class='ti ti-trash text-white'></i>
                                  </button>";
                    }
                    if ($user->can('location.update')) {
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
                $query->orderBy('locations.id', 'desc');
            });
        }
        return $dt->toJson();
    }

    public function store(LocationRequest $request)
    {
        $res = ['message' => 'Internal Server Error', 'errors' => [], 'status' => false, 'icon' => 'error'];

        $image_path = null;
        if ($request->hasFile('image'))
            $image_path = Storage::putFile('location', $request->file('image'));

        $location = Location::create([
            'name' => $request->name,
            'image' => $image_path,
            'description' => $request->description,
        ]);

        if ($location->exists()) {
            $res['status'] = true;
            $res['icon'] = 'success';
            $res['title'] = 'Data Ditambahkan!';
            $res['message'] = "Data berhasil ditambahkan.";
        }
        return response()->json($res);
    }

    public function update(LocationRequest $request, Location $location)
    {
        $res = ['message' => 'Internal Server Error', 'errors' => [], 'status' => false, 'icon' => 'error'];

        $image_path = $location->image;
        if ($request->hasFile('image')) {
            $image_path = Storage::putFile('location', $request->file('image'));
            if ($image_path)
                Storage::delete($location->image);
        }

        $location->name = $request->name;
        $location->image = $image_path;
        $location->description = $request->description;
        $res_update = $location->save();

        if ($res_update) {
            $res['status'] = true;
            $res['icon'] = 'success';
            $res['title'] = 'Data Diperbarui!';
            $res['message'] = "Data berhasil diperbarui.";
        }
        return response()->json($res);
    }

    public function destroy(Location $location)
    {
        $res = ['message' => 'Internal Server Error', 'errors' => [], 'status' => false, 'icon' => 'error'];

        $res_delete = $location->delete();

        if ($res_delete) {
            if ($location->image)
                Storage::delete($location->image);

            $res['status'] = true;
            $res['icon'] = 'success';
            $res['title'] = 'Data Dihapus!';
            $res['message'] = "Data berhasil dihapus.";
        }
        return response()->json($res);
    }

    public function changeStatus(Request $request, Location $location)
    {
        $res = ['message' => 'Internal Server Error', 'errors' => [], 'status' => false];

        $location->is_active = $request->boolean('is_active');
        $res_update = $location->save();

        if ($res_update) {
            $res['status'] = true;
            $res['message'] = 'Status berhasil diubah!';
        }
        return response()->json($res);
    }
}
