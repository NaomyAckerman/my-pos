@extends('layouts.app')

@section('title', 'Edit Produk')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <nav class="card mb-4">
            <ol class="breadcrumb px-7 py-3 my-0">
                <li class="breadcrumb-item">
                    <a href="{{ route('dashboard') }}">User Management</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="{{ route('product.index') }}">Produk</a>
                </li>
                <li class="breadcrumb-item text-primary fw-bold active">Edit Data</li>
            </ol>
        </nav>

        <form id="frmProduct" action="{{ route('product.update', ['product' => $product->id]) }}" method="post">
            @method('put')
            <div class="row mb-4">
                <div class="col-12 col-lg-4">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Gambar Produk</h5>
                        </div>
                        <div class="card-body">
                            <style>
                                .preview-upload-container {
                                    aspect-ratio: 1 / 1;
                                    border: 3px var(--bs-light) dashed
                                }
                            </style>
                            <div class="rounded-5 overflow-hidden preview-upload-container">
                                <img id="preview-upload" @class(['img-fluid w-100', 'd-none' => !$product->image]) src="{{ asset("storage/$product->image") }}" alt="Produk">
                                <div id="preview-upload-empty" @class([
                                    'h-100 d-flex flex-column justify-content-center align-items-center gap-3',
                                    'd-none' => $product->image,
                                ])>
                                    <i class="ti ti-photo icon-48px"></i>
                                    <p>Belum ada gambar</p>
                                </div>
                            </div>
                            <div class="row row-gap-3">
                                <div class="col-md-12">
                                    <div>
                                        <label for="image" class="form-label"></label>
                                        <input id="image" name="image" type="file" class="form-control"
                                            accept="image/png, image/jpeg, image/png" />
                                        <small class="form-text text-danger" data-field="image"></small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-lg-8">
                    <div class="card mb-6">
                        <div class="card-header">
                            <h5 class="card-tile mb-0">Informasi Produk</h5>
                        </div>
                        <div class="card-body">
                            <div class="row row-gap-3 h-100">
                                <div class="col-md-12">
                                    <div>
                                        <label for="name" class="form-label">
                                            Nama <span class="text-danger">*</span>
                                        </label>
                                        <input id="name" name="name" type="text" class="form-control" placeholder="Masukkan nama"
                                            value="{{ $product->name }}"
                                        />
                                        <small class="form-text text-danger" data-field="name"></small>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div>
                                        <label for="sku" class="form-label">
                                            SKU
                                        </label>
                                        <input id="sku" name="sku" type="text" class="form-control" placeholder="Masukkan sku"
                                            value="{{ $product->sku }}"
                                        />
                                        <small class="form-text text-danger" data-field="sku"></small>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div>
                                        <label for="code" class="form-label">
                                            Barcode
                                        </label>
                                        <input id="code" name="code" type="text" class="form-control" placeholder="Masukkan barcode"
                                            value="{{ $product->code }}"
                                        />
                                        <small class="form-text text-danger" data-field="code"></small>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="d-flex justify-content-between align-items-end">
                                        <div class="col">
                                            <label for="category_id" class="form-label">
                                                Kategori <span class="text-danger">*</span>
                                            </label>
                                            <select id="category_id" name="category_id" data-placeholder="Pilih kategori">
                                                <option></option>
                                                @foreach ($categories as $row)
                                                    <option @selected($row->id == $product->category_id) value="{{ $row->id }}">
                                                        {{ $row->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <small class="form-text text-danger" data-field="category_id"></small>
                                        </div>
                                        <a href="{{ route('category.index') }}" class="fw-medium btn btn-icon btn-label-primary ms-4">
                                            <i class="icon-base ti ti-plus"></i>
                                        </a>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <label for="description" class="form-label">
                                        Deskripsi
                                    </label>
                                    <textarea id="description" name="description" class="form-control" placeholder="Masukkan deskripsi" rows="3">{{ $product->description }}</textarea>
                                    <small class="form-text text-danger" data-field="description"></small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card mb-6">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Harga</h5>
                        </div>
                        <div class="card-body">
                            <div class="row row-gap-3">
                                <div class="col-md-6">
                                    <div>
                                        <label for="cost_price" class="form-label">
                                            Harga Beli (HB) <span class="text-danger">*</span>
                                        </label>
                                        <input id="cost_price" name="cost_price" type="number" class="form-control"
                                            value="{{ $product->cost_price }}" placeholder="Masukkan harga beli"
                                        />
                                        <small class="form-text text-danger" data-field="cost_price"></small>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div>
                                        <label for="sell_price" class="form-label">
                                            Harga Jual (HJ) <span class="text-danger">*</span>
                                        </label>
                                        <input id="sell_price" name="sell_price" type="number" class="form-control"
                                            value="{{ $product->sell_price }}" placeholder="Masukkan harga jual"
                                        />
                                        <small class="form-text text-danger" data-field="sell_price"></small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Inventaris</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-12 col-md-4 col-xl-5 col-xxl-4 mx-auto card-separator">
                                    <div class="d-flex justify-content-between flex-column mb-4 mb-md-0 pe-md-4">
                                        <div class="nav-align-left">
                                            <ul class="nav nav-pills flex-column w-100">
                                                <li class="nav-item">
                                                    <a href="#" class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab_stock">
                                                        <i class="icon-base ti ti-box me-1_5"></i>
                                                        <span class="align-middle">Stock</span>
                                                    </a>
                                                </li>
                                                <li class="nav-item">
                                                    <a href="#" class="nav-link" data-bs-toggle="tab" data-bs-target="#tab_unit">
                                                        <i class="icon-base ti ti-scale me-1_5"></i>
                                                        <span class="align-middle">Konversi Satuan</span>
                                                    </a>
                                                </li>
                                                <li class="nav-item">
                                                    <a href="#" class="nav-link" data-bs-toggle="tab" data-bs-target="#tab_location">
                                                        <i class="icon-base ti ti-flag-2 me-1_5"></i>
                                                        <span class="align-middle">Lokasi</span>
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12 col-md-8 col-xl-7 col-xxl-8 pt-6 pt-md-0">
                                    <div class="tab-content p-0 ps-md-4">
                                        <div class="tab-pane fade show active" id="tab_stock" role="tabpanel">
                                            <h6 class="mb-3 text-body">Restock</h6>
                                            <div class="row row-gap-3 mb-3">
                                                <div class="col-md-12">
                                                    <div>
                                                        <label for="stock" class="form-label">
                                                            Stok
                                                        </label>
                                                        <input id="stock" name="stock" type="number" class="form-control" value="0"
                                                            placeholder="Masukkan stok"
                                                        />
                                                        <small class="form-text text-danger" data-field="stock"></small>
                                                    </div>
                                                </div>
                                            </div>
                                            <div>
                                                <h6 class="mb-2 fw-normal">Stok produk sekarang:
                                                    <span class="text-body">
                                                        <span class="text-warning fw-bold fs-5">
                                                            {{ \Illuminate\Support\Number::format($product->stock->qty, locale: 'id-ID') }}
                                                        </span>
                                                        {{ $product->baseUnit->symbol }}
                                                    </span>
                                                </h6>
                                                <h6 class="mb-2 fw-normal">Terakhir restock:
                                                    <span class="text-body">
                                                        {{ \Carbon\Carbon::parse($product->stock->updated_at)->format('d F Y, H:i') }}
                                                    </span>
                                                </h6>
                                            </div>
                                        </div>

                                        <div class="tab-pane fade" id="tab_unit" role="tabpanel">
                                            <h6 class="mb-3 text-body">Konversi Satuan Dasar</h6>
                                            <div id="rptUnit" class="form-repeater">
                                                <div data-repeater-list="units">
                                                    @forelse ($product->units as $unit)
                                                        <div data-repeater-item>
                                                            <div class="row row-gap-3 mb-3">
                                                                <div class="col-md-3">
                                                                    <div>
                                                                        <label for="unit_id" class="form-label">
                                                                            Satuan
                                                                        </label>
                                                                        <select id="unit_id" name="unit_id" data-placeholder="Pilih satuan">
                                                                            <option></option>
                                                                            @foreach ($units as $row)
                                                                                <option @selected($unit->unit_id == $row->id) value="{{ $row->id }}">
                                                                                    {{ $row->symbol }}
                                                                                </option>
                                                                            @endforeach
                                                                        </select>
                                                                        <small class="form-text text-danger" data-field="unit_id"></small>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-3">
                                                                    <div>
                                                                        <label for="multiplier" class="form-label">
                                                                            Nilai
                                                                        </label>
                                                                        <input id="multiplier" name="multiplier" type="number" class="form-control"
                                                                            value="{{ $unit->multiplier }}" placeholder="Masukkan nilai"
                                                                        />
                                                                        <small class="form-text text-danger" data-field="multiplier"></small>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <div>
                                                                        <label for="sell_price" class="form-label">
                                                                            Harga
                                                                        </label>
                                                                        <input id="sell_price" name="sell_price" type="number" class="form-control"
                                                                            value="{{ $unit->sell_price }}" placeholder="Masukkan harga"
                                                                        />
                                                                        <small class="form-text text-danger" data-field="sell_price"></small>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-2">
                                                                    <button type="button" data-id="{{ $unit->id }}"
                                                                        class="btn btn-danger w-100 mt-6" data-repeater-delete
                                                                    >
                                                                        <i class="ti ti-trash"></i>
                                                                    </button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @empty
                                                        <div data-repeater-item>
                                                            <div class="row row-gap-3 mb-3">
                                                                <div class="col-md-3">
                                                                    <div>
                                                                        <label for="unit_id" class="form-label">
                                                                            Satuan
                                                                        </label>
                                                                        <select id="unit_id" name="unit_id" data-placeholder="Pilih satuan">
                                                                            <option></option>
                                                                            @foreach ($units as $row)
                                                                                <option value="{{ $row->id }}">{{ $row->name }}</option>
                                                                            @endforeach
                                                                        </select>
                                                                        <small class="form-text text-danger" data-field="unit_id"></small>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-3">
                                                                    <div>
                                                                        <label for="multiplier" class="form-label">
                                                                            Nilai
                                                                        </label>
                                                                        <input id="multiplier" name="multiplier" type="number" class="form-control"
                                                                            value="0" placeholder="Masukkan nilai"
                                                                        />
                                                                        <small class="form-text text-danger" data-field="multiplier"></small>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <div>
                                                                        <label for="sell_price" class="form-label">
                                                                            Harga
                                                                        </label>
                                                                        <input id="sell_price" name="sell_price" type="number" class="form-control"
                                                                            value="0" placeholder="Masukkan harga"
                                                                        />
                                                                        <small class="form-text text-danger" data-field="sell_price"></small>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-2">
                                                                    <button type="button" class="btn btn-danger w-100 mt-6" data-repeater-delete>
                                                                        <i class="ti ti-trash"></i>
                                                                    </button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endforelse
                                                </div>
                                                <div>
                                                    <button type="button" class="btn btn-primary" data-repeater-create>
                                                        Tambah
                                                    </button>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="tab-pane fade" id="tab_location" role="tabpanel">
                                            <h6 class="mb-3 text-body">Lokasi Produk</h6>
                                            <div class="row row-gap-3">
                                                <div class="col-md-12">
                                                    <div class="d-flex justify-content-between align-items-end">
                                                        <div class="col">
                                                            <label for="location_id" class="form-label">
                                                                Lokasi
                                                            </label>
                                                            <select id="location_id" name="location_id" data-placeholder="Pilih lokasi">
                                                                <option></option>
                                                                @foreach ($locations as $row)
                                                                    <option @selected($row->id == $product->location_id) value="{{ $row->id }}">
                                                                        {{ $row->name }}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                            <small class="form-text text-danger" data-field="location_id"></small>
                                                        </div>
                                                        <a href="{{ route('unit.index') }}" class="fw-medium btn btn-icon btn-label-primary ms-4">
                                                            <i class="icon-base ti ti-plus"></i>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="d-flex justify-content-end gap-3">
                <a href="{{ route('product.index') }}" class="btn btn-secondary bg-gradient-secondary">Batal</a>
                <button type="submit" class="btn btn-primary bg-gradient-tw">Submit</button>
            </div>
        </form>
    </div>
@endsection

@push('style')
    <link rel="stylesheet" href="{{ asset('libs/select2/select2.css') }}">
@endpush

@push('script')
    <script src="{{ asset('libs/select2/select2.js') }}"></script>
    <script src="{{ asset('libs/jquery-repeater/jquery-repeater.js') }}"></script>
    <script>
        function initRptUnit() {
            $('#rptUnit').find('[data-repeater-item]').each(function(index) {
                $.each($(this).find('[data-field]'), function() {
                    let parent = $(this).parent();
                    let field = $(this).data('field');
                    let newId = `units_${index}_${field}`
                    $(this).attr('data-field', `units.${index}.${field}`)
                    parent.find('[for]').attr('for', newId)
                    parent.find('[name]:not([type="hidden"])').attr('id', newId)
                });

                $(`[name='units[${index}][unit_id]']`).select2()
            });
        }

        $(document).ready(function() {
            const frmProduct = $('#frmProduct')

            $('#category_id, #base_unit_id, #location_id').select2()

            $('#rptUnit').repeater({
                initEmpty: {{ $product->units->count() ? 'false' : 'true' }},
                show: function() {
                    $(this).find('[name="multiplier"]').val(0);
                    $(this).find('[name="sell_price"]').val(0);
                    $(this).find('[name="unit_id"]').val('').trigger('change');
                    $(this).find('[data-repeater-delete]').removeAttr('data-id')

                    $(this).hide().slideDown(300);
                    initRptUnit()
                },
                hide: function(deleteElement) {
                    const btnDel = $(this).find('[data-repeater-delete]')
                    const id = btnDel.data('id')
                    if (id) {
                        swAlert.fire({
                            title: 'Anda yakin hapus data?',
                            html: 'Anda tidak dapat memulihkan data yang telah dihapus.!',
                            icon: "warning",
                            showDenyButton: true,
                        }).then(({
                            isConfirmed
                        }) => {
                            if (isConfirmed) {
                                btnDel.attr('disabled', true)
                                $.ajax({
                                    type: "DELETE",
                                    url: "{{ route('product.units.destroy', ['product_unit' => ':id']) }}".replace(
                                        ':id',
                                        id),
                                    complete: () => btnDel.attr('disabled', false),
                                    success: (res) => {
                                        swAlert.fire({
                                            ...res,
                                            html: res.message,
                                        }).then(() => {
                                            if (res.status) {
                                                $(this).slideUp(300, function() {
                                                    deleteElement()
                                                    initRptUnit()
                                                });
                                            }
                                        });
                                    }
                                });
                            }
                        })
                    } else {
                        $(this).slideUp(300, function() {
                            deleteElement()
                            initRptUnit()
                        });
                    }
                },
                ready: function() {
                    initRptUnit()
                },
            })

            $(document).on('change', '#image', function() {
                const file = this.files[0];
                if (!file) {
                    $('#preview-upload').addClass('d-none')
                    $('#preview-upload-empty').removeClass('d-none')
                    return;
                }

                const reader = new FileReader();
                reader.onload = function(e) {
                    $('#preview-upload').attr('src', e.target.result).removeClass('d-none');
                    $('#preview-upload-empty').addClass('d-none')
                };
                reader.readAsDataURL(file);
            });

            frmProduct.submit(function(e) {
                e.preventDefault();
                const data = new FormData($(this)[0])
                const url = $(this).attr('action')
                const type = $(this).attr('method')
                const btnSubmit = $(this).find("[type=submit]");
                const containerId = `#${$(this).attr('id')}`
                $.ajax({
                    type,
                    url,
                    data,
                    dataType: "json",
                    processData: false,
                    contentType: false,
                    beforeSend: () => btnSubmit.attr("disabled", true),
                    complete: (res) => {
                        const {
                            errors,
                            message,
                        } = res.responseJSON
                        btnSubmit.attr("disabled", false)
                        jqError(containerId, errors);
                    },
                    success: function(res) {
                        swAlert.fire({
                            ...res,
                            html: res.message,
                        }).then(() => {
                            if (res.status) {
                                window.location = `{{ route('product.index') }}`
                            }
                        });
                    }
                });
            });
        });
    </script>
@endpush
