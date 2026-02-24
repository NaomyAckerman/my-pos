@extends('layouts.app')

@section('title', 'Produk')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <nav class="card mb-4">
            <ol class="breadcrumb px-7 py-3 my-0">
                <li class="breadcrumb-item">
                    <a href="{{ route('dashboard') }}">Data Management</a>
                </li>
                <li class="breadcrumb-item text-primary fw-bold active">Produk</li>
            </ol>
        </nav>

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center py-4 border-bottom">
                <div>
                    <h5 class="card-title m-0">
                        <i class="ti ti-box icon-lg me-1 text-primary"></i> Produk
                    </h5>
                    <p class="card-subtitle text-nowrap"><span id="countData">0</span> produk terdaftar</p>
                </div>
                @can('product.create')
                    <div>
                        <a href="{{ route('product.create') }}" class="btn btn-primary bg-gradient-tw">Tambah Data</a>
                    </div>
                @elsecan('product.view')
                    <small>Terakhir Update : {{ date('Y-m-d H:i') }}</small>
                @endcan
            </div>
            <div class="card-body px-3 pt-1">
                <div class="table-responsive">
                    <table id="tblProduct" class="table table-hover table-bordered text-nowrap">
                        <thead class="table-dark">
                            <tr>
                                @canany(['product.delete', 'product.update'])
                                    <th class="no-sort">Aksi</th>
                                @endcanany
                                <th>Nama</th>
                                <th>SKU</th>
                                <th>Kategori</th>
                                <th>Lokasi</th>
                                <th>Harga BELI (HB)</th>
                                <th>Harga Jual (HJ)</th>
                                <th>Satuan Dasar</th>
                                <th>Stok</th>
                                <th>Status</th>
                                <th>Tanggal Dibuat</th>
                            </tr>
                        </thead>
                        <tbody class="table-border-bottom-0">
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('style')
    <link rel="stylesheet" href="{{ asset('libs/lightgallery/css/lightgallery.min.css') }}">
    <link rel="stylesheet" href="{{ asset('libs/lightgallery/css/lg-transitions.min.css') }}">
    <link rel="stylesheet" href="{{ asset('libs/lightgallery/css/lg-zoom.min.css') }}">
    <link rel="stylesheet" href="{{ asset('libs/lightgallery/css/lg-thumbnail.min.css') }}">
    <link rel="stylesheet" href="{{ asset('libs/lightgallery/css/lg-fullscreen.min.css') }}">
    <link rel="stylesheet" href="{{ asset('libs/lightgallery/css/lg-pager.min.css') }}">
    <link rel="stylesheet" href="{{ asset('libs/lightgallery/css/lg-autoplay.min.css') }}">
    <link rel="stylesheet" href="{{ asset('libs/lightgallery/css/lg-rotate.min.css') }}">
    <link rel="stylesheet" href="{{ asset('libs/lightgallery/css/lightgallery-bundle.min.css') }}">
    <link rel="stylesheet" href="{{ asset('libs/datatables-bs5/datatables.bootstrap5.css') }}" />
    <link rel="stylesheet" href="{{ asset('libs/datatables-responsive-bs5/responsive.bootstrap5.css') }}" />
    <link rel="stylesheet" href="{{ asset('libs/datatables-buttons-bs5/buttons.bootstrap5.css') }}" />
    <link rel="stylesheet" href="{{ asset('libs/notyf/notyf.css') }}" />
@endpush

@push('script')
    <script src="{{ asset('libs/lightgallery/js/lightgallery.min.js') }}"></script>
    <script src="{{ asset('libs/lightgallery/js/lg-zoom.umd.min.js') }}"></script>
    <script src="{{ asset('libs/lightgallery/js/lg-thumbnail.umd.min.js') }}"></script>
    <script src="{{ asset('libs/lightgallery/js/lg-fullscreen.umd.min.js') }}"></script>
    <script src="{{ asset('libs/lightgallery/js/lg-pager.umd.min.js') }}"></script>
    <script src="{{ asset('libs/lightgallery/js/lg-autoplay.umd.min.js') }}"></script>
    <script src="{{ asset('libs/lightgallery/js/lg-rotate.umd.min.js') }}"></script>
    <script src="{{ asset('libs/datatables-bs5/datatables-bootstrap5.js') }}"></script>
    <script src="{{ asset('libs/notyf/notyf.js') }}"></script>
    <script>
        $(document).ready(function() {
            const mdlProduct = $('#mdlProduct');
            const frmProduct = $('#frmProduct');

            const notyf = new Notyf(config.notyfOptions);

            const tblProduct = new DataTable('#tblProduct', {
                ajax: {
                    url: `{{ route('product.dt') }}`,
                    data: (d) => {}
                },
                ...config.dtOptions,
                serverSide: false,
                columns: [
                    @canany(['product.delete', 'product.update'])
                        {
                            data: 'action'
                        },
                    @endcanany {
                        data: 'name'
                    },
                    {
                        data: 'sku'
                    },
                    {
                        data: 'category.name'
                    },
                    {
                        data: 'location.name'
                    },
                    {
                        data: 'cost_price'
                    },
                    {
                        data: 'sell_price'
                    },
                    {
                        data: 'base_unit.symbol'
                    },
                    {
                        data: 'stock.qty'
                    },
                    {
                        data: 'is_active'
                    },
                    {
                        data: 'created_at'
                    }
                ],
            });
            tblProduct.on('xhr.dt', function(_, _, res) {
                const totalRecord = res.data.length;
                $('#countData').text(totalRecord);
            });

            mdlProduct.on('shown.bs.modal', function() {});

            mdlProduct.on('hidden.bs.modal', function() {
                frmProduct.trigger('reset')
                jqError(`#${frmProduct.attr('id')}`, []);
            });

            @can('product.create')
                $('#btnAdd').click(function(e) {
                    e.preventDefault();
                    mdlProduct.modal('show')
                    mdlProduct.find('#title').html('Tambah Data')
                    frmProduct.attr('action', `{{ route('product.store') }}`)
                    frmProduct.find('[name=_method]').val('POST')
                });
            @endcan

            @can('product.update')
                $(document).on('click', '.btnEdit', function() {
                    const row = $(this).data('row')
                    mdlProduct.modal('show')
                    mdlProduct.find('#title').html('Edit Data')
                    frmProduct.attr('action', "{{ route('product.update', ['product' => ':id']) }}".replace(':id', row.id))
                    frmProduct.find('[name=_method]').val('PUT')
                    $('[name=description]').val(row.description)
                    $('[name=name]').val(row.name)
                });

                $(document).on('change', '.swcChangeStatus', function(e) {
                    e.preventDefault()
                    const value = $(this).is(':checked')
                    const {
                        id
                    } = $(this).data()
                    $.ajax({
                        type: "PUT",
                        url: "{{ route('product.change-status', ['product' => ':id']) }}".replace(':id', id),
                        data: {
                            is_active: value
                        },
                        success: (res) => {
                            notyf.open({
                                type: 'success',
                                message: res.message
                            });
                        }
                    });
                });
            @endcan

            @can('product.delete')
                $(document).on('click', '.btnDel', function() {
                    const id = $(this).data('id')
                    swAlert.fire({
                        title: 'Anda yakin hapus data?',
                        html: 'Anda tidak dapat memulihkan data yang telah dihapus.!',
                        icon: "warning",
                        showDenyButton: true,
                    }).then(({
                        isConfirmed
                    }) => {
                        if (isConfirmed) {
                            $(this).attr('disabled', true)
                            $.ajax({
                                type: "DELETE",
                                url: "{{ route('product.destroy', ['product' => ':id']) }}".replace(':id', id),
                                complete: () => $(this).attr('disabled', false),
                                success: function(res) {
                                    swAlert.fire({
                                        ...res,
                                        html: res.message,
                                    }).then(() => {
                                        if (res.status) {
                                            tblProduct.ajax.reload(null, false);
                                        }
                                    });
                                }
                            });
                        }
                    });
                });
            @endcan

            @canany(['product.create', 'product.update'])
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
                                target: '#mdlProduct'
                            }).then(() => {
                                if (res.status) {
                                    mdlProduct.modal('hide')
                                    tblProduct.ajax.reload(null, false);
                                }
                            });
                        }
                    });
                });
            @endcanany
        });
    </script>
@endpush
