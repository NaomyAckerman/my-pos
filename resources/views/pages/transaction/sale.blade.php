@extends('layouts.app')

@section('title', 'Penjualan')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <nav class="card mb-4">
            <ol class="breadcrumb px-7 py-3 my-0">
                <li class="breadcrumb-item">
                    <a href="{{ route('sale.index') }}">Transaksi</a>
                </li>
                <li class="breadcrumb-item text-primary fw-bold active">Penjualan</li>
            </ol>
        </nav>

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center py-4 border-bottom">
                <div>
                    <h5 class="card-title m-0">
                        <i class="ti ti-shopping-cart-check icon-lg me-1 text-primary"></i> Penjualan
                    </h5>
                    <p class="card-subtitle text-nowrap"><span id="countData">0</span> penjualan terdaftar</p>
                </div>
                <small>Terakhir Update : {{ date('Y-m-d H:i') }}</small>
            </div>
            <div class="card-body px-3 pt-1">
                <div class="table-responsive">
                    <table id="tblSale" class="table table-hover table-bordered text-nowrap">
                        <thead class="table-dark">
                            <tr>
                                <th class="no-sort">Aksi</th>
                                <th>Invoice</th>
                                <th>Kasir</th>
                                <th>Pelanggan</th>
                                <th>Item</th>
                                <th>Total</th>
                                <th>Tanggal</th>
                            </tr>
                        </thead>
                        <tbody class="table-border-bottom-0">
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal --}}
    <div class="modal fade" id="mdlSale" tabindex="-1">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="title">Modal title</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                    </button>
                </div>
                <div class="modal-body">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary bg-gradient-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary bg-gradient-tw">Submit</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('style')
    <link rel="stylesheet" href="{{ asset('libs/datatables-bs5/datatables.bootstrap5.css') }}" />
    <link rel="stylesheet" href="{{ asset('libs/datatables-responsive-bs5/responsive.bootstrap5.css') }}" />
    <link rel="stylesheet" href="{{ asset('libs/datatables-buttons-bs5/buttons.bootstrap5.css') }}" />
    <link rel="stylesheet" href="{{ asset('libs/notyf/notyf.css') }}" />
@endpush

@push('script')
    <script src="{{ asset('libs/datatables-bs5/datatables-bootstrap5.js') }}"></script>
    <script src="{{ asset('libs/notyf/notyf.js') }}"></script>
    <script>
        $(document).ready(function() {
            const mdlSale = $('#mdlSale');

            const notyf = new Notyf(config.notyfOptions);

            const tblSale = new DataTable('#tblSale', {
                ajax: {
                    url: `{{ route('sale.dt') }}`,
                    data: (d) => {}
                },
                ...config.dtOptions,
                serverSide: false,
                columns: [{
                        data: 'action'
                    },
                    {
                        data: 'invoice_no'
                    },
                    {
                        data: 'cashier.name'
                    },
                    {
                        data: 'customer.name'
                    },
                    {
                        data: 'total_product'
                    },
                    {
                        data: 'grand_total'
                    },
                    {
                        data: 'created_at'
                    }
                ],
            });
            tblSale.on('xhr.dt', function(_, _, res) {
                const totalRecord = res.data.length;
                $('#countData').text(totalRecord);
            });

            mdlSale.on('shown.bs.modal', function() {});

            mdlSale.on('hidden.bs.modal', function() {});
        });
    </script>
@endpush
