@extends('layouts.blank')

@section('title', 'Invoice')

@section('print')
    <div class="d-flex justify-content-center d-none d-print-block">
        <div class="bg-white mt-5">
            <div class="thermal-receipt">
                <div class="text-center mb-2">
                    <p class="text-sm fw-bold text-uppercase">{{ $config['store_name']->value }}</p>
                    <p class="text-xs">{{ $config['store_address']->value }}</p>
                    <p class="text-xs">Telp: {{ $config['store_phone']->value }}</p>
                </div>
                <hr>
                <pre class="whitespace-pre-wrap mt-2 mb-0"></pre>
                <div class="my-1">
                    <div class="d-flex justify-content-between"><span>No:</span><span>{{ $sale->invoice_no }}</span></div>
                    <div class="d-flex justify-content-between"><span>Tgl:</span>
                        <span>{{ \Carbon\Carbon::parse($sale->createt_at)->format('d/m/Y, H:i') }}</span>
                    </div>
                    <div class="d-flex justify-content-between"><span>Kasir:</span><span>{{ $sale->cashier->name }}</span></div>
                    @if ($sale->customer)
                        <div class="d-flex justify-content-between"><span>Pelanggan:</span><span>{{ $sale->customer->name ?? '-' }}</span></div>
                    @endif
                </div>
                <pre class="whitespace-pre-wrap m-0">================================</pre>
                <div class="my-1">
                    @foreach ($sale->items as $row)
                        <div class="mb-2">
                            <p class="fw-medium text-truncate w-75">{{ $row->product->name }}</p>
                            <div class="d-flex justify-content-between">
                                <span>
                                    {{ $row->unit_qty }}x {{ $row->unit->symbol }} @ Rp {{ number_format($row->sell_price) }}
                                </span>
                                <span>Rp {{ number_format($row->subtotal) }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
                <pre class="whitespace-pre-wrap m-0">--------------------------------</pre>
                <div class="my-1">
                    <div class="d-flex justify-content-between"><span>Subtotal</span>
                        <span>Rp {{ number_format($sale->subtotal) }}</span>
                    </div>
                    <div class="d-flex justify-content-between fw-bold text-sm"><span>TOTAL</span>
                        <span>Rp {{ number_format($sale->grand_total) }}</span>
                    </div>
                </div>
                <pre class="whitespace-pre-wrap m-0">--------------------------------</pre>
                <div class="my-1">
                    <div class="d-flex justify-content-between"><span>Bayar (TUNAI)</span>
                        <span>Rp {{ number_format($sale->paid_amount) }}</span>
                    </div>
                    @if ($sale->change_amount)
                        <div class="d-flex justify-content-between fw-bold"><span>Kembali</span>
                            <span>Rp {{ number_format($sale->change_amount) }}</span>
                        </div>
                    @endif
                </div>
                <pre class="whitespace-pre-wrap m-0">================================</pre>
                <div class="text-center">
                    <p class="text-xs">Terima kasih</p>
                    <p class="text-xs">Barang yang sudah dibeli</p>
                    <p class="text-xs">tidak dapat ditukar/dikembalikan</p>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('content')
    <div id="container" class="container-xxl d-print-none" style="max-width: 60rem">
        <div class="row my-7">
            <div class="col-6 text-start">
                <a href="{{ url()->previous() }}" class="btn btn-label-secondary">Kembali</a>
            </div>
            <div class="col-6 text-end">
                <div class="nav-align-top">
                    <ul class="nav nav-pills nav-fill" role="tablist">
                        <li class="nav-item">
                            <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab" data-bs-target="#navs-invoice">
                                <span class="d-none d-sm-inline-flex align-items-center">
                                    <i class="icon-base ti ti-invoice icon-sm me-1_5"></i>Invoice
                                </span>
                            </button>
                        </li>
                        <li class="nav-item">
                            <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#navs-receipt">
                                <span class="d-none d-sm-inline-flex align-items-center">
                                    <i class="icon-base ti ti-receipt icon-sm me-1_5"></i>Struk
                                </span>
                            </button>
                        </li>
                        <li class="nav-item">
                            <button id="btnPrint" class="btn btn-primary bg-gradient-tw w-100">Print</button>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="row invoice-preview mb-7">
            <div class="col-12">
                <div class="tab-content p-0">
                    <div class="tab-pane fade show active" id="navs-invoice" role="tabpanel">
                        <div class="card invoice-preview-card p-sm-12 p-6">
                            <div class="card-body invoice-preview-header rounded px-0 pt-0">
                                <div
                                    class="d-flex justify-content-between flex-xl-row flex-md-column flex-sm-row flex-column align-items-xl-center align-items-md-start align-items-sm-center align-items-start">
                                    <div class="mb-xl-0 mb-6 text-heading w-50">
                                        <div class="d-flex svg-illustration mb-6 gap-2 align-items-center">
                                            <div class="app-brand">
                                                <a href="{{ url()->previous() }}" class="app-brand-link">
                                                    <span class="app-brand-logo demo my-4 rounded-3 p-1">
                                                        <span class="text-primary">
                                                            <div
                                                                class="avatar avatar d-flex justify-content-center align-items-center me-1 rounded-4 bg-gradient-tw text-white">
                                                                <i class="ti ti-shopping-cart icon-md"></i>
                                                            </div>
                                                        </span>
                                                    </span>
                                                    <span
                                                        class="app-brand-text text-dark demo menu-text fw-bold fs-5 ms-1 d-flex flex-column align-items-start justify-content-center"
                                                    >
                                                        <small class="fs-7 text-primary">Invoice</small>
                                                        {{ config('app.name') }}
                                                    </span>
                                                </a>
                                            </div>
                                        </div>
                                        <p class="mb-2">{{ $config['store_name']->value }}</p>
                                        <p class="mb-2">{{ $config['store_address']->value }}</p>
                                        <p class="mb-0">{{ $config['store_phone']->value }}</p>
                                    </div>
                                    <div>
                                        <h5 class="mb-6">Invoice {{ $sale->invoice_no }}</h5>
                                        <div class="mb-1 text-heading">
                                            <span>Tanggal : </span>
                                            <span class="fw-medium">{{ \Carbon\Carbon::parse($sale->created_at)->format('d M Y, H:i') }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="table-responsive border border-bottom-0 border-top-0 rounded">
                                <table class="table m-0">
                                    <thead>
                                        <tr>
                                            <th>Item</th>
                                            <th>Harga</th>
                                            <th>Jumlah</th>
                                            <th>Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($sale->items as $row)
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center w-100">
                                                        <div class="avatar flex-shrink-0 me-3">
                                                            <img src="{{ asset("storage/{$row->product->image}") }}" alt="{{ $row->product->name }}"
                                                                class="rounded"
                                                            >
                                                        </div>
                                                        <div>
                                                            <p class="m-0 fw-semibold text-dark text-truncate" style="font-size: 14px">
                                                                {{ $row->product->name }}
                                                            </p>
                                                            <p class="m-0" style="font-size: 13px">
                                                                Rp {{ number_format($row->sell_price) }} x {{ $row->unit_qty }}
                                                            </p>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>Rp {{ number_format($row->sell_price) }}</td>
                                                <td>{{ "$row->unit_qty {$row->unit->symbol}" }}</td>
                                                <td>Rp {{ number_format($row->subtotal) }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <div class="table-responsive">
                                <table class="table m-0 table-borderless">
                                    <tbody>
                                        <tr>
                                            <td class="align-top pe-6 ps-0 py-6 text-body">
                                                @if ($sale->customer)
                                                    <div class="customer mb-5">
                                                        <p class="mb-1">
                                                            <span class="me-2 h6">Pelanggan:</span>
                                                            <span class="mb-1">{{ $sale->customer->name ?? '-' }}</span>
                                                        </p>
                                                        <span class="mb-1">{{ $sale->customer->phone ?? '-' }}</span>
                                                    </div>
                                                @endif
                                                <p class="mb-1">
                                                    <span class="me-2 h6">Kasir:</span>
                                                    <span>{{ $sale->cashier->name }}</span>
                                                </p>
                                                <span>Terima kasih telah berbelanja di {{ $config['store_name']->value }}</span>
                                            </td>
                                            <td class="px-0 py-6 w-px-100">
                                                <p class="mb-2">Subtotal:</p>
                                                @if ($sale->discount)
                                                    <p class="mb-2">Discount:</p>
                                                @endif
                                                <p class="mb-2 fw-bold border-top pt-2">Total:</p>
                                                <p class="mb-2">Bayar:</p>
                                                @if ($sale->change_amount)
                                                    <p class="mt-2">Kembalian:</p>
                                                @endif
                                            </td>
                                            <td class="text-end px-0 py-6 w-px-100 fw-medium text-heading">
                                                <p class="fw-medium mb-2">Rp {{ number_format($sale->subtotal) }}</p>
                                                @if ($sale->discount)
                                                    <p class="fw-medium mb-2 text-danger">-Rp {{ number_format($sale->discount) }}</p>
                                                @endif
                                                <p class="fw-bold mb-2 border-top pt-2">Rp {{ number_format($sale->grand_total) }}</p>
                                                <p class="fw-normal mb-0 text-muted">Rp {{ number_format($sale->paid_amount) }}</p>
                                                @if ($sale->change_amount)
                                                    <p class="fw-normal mt-2 text-success">Rp {{ number_format($sale->change_amount) }}</p>
                                                @endif
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <hr class="mt-0 mb-6">
                            <div class="card-body p-0">
                                <div class="row">
                                    <div class="col-12">
                                        <span class="fw-medium text-heading">Catatan : </span>
                                        <span>Barang yang sudah dibeli tidak dapat ditukar/dikembalikan. Terima kasih!</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="navs-receipt" role="tabpanel">
                        <div class="d-flex justify-content-center">
                            <div class="bg-white rounded border border-1 p-4">
                                <div class="thermal-receipt">
                                    <div class="text-center mb-2">
                                        <p class="text-sm fw-bold text-uppercase">{{ $config['store_name']->value }}</p>
                                        <p class="text-xs">{{ $config['store_address']->value }}</p>
                                        <p class="text-xs">Telp: {{ $config['store_phone']->value }}</p>
                                    </div>
                                    <pre class="whitespace-pre-wrap">================================</pre>
                                    <div class="my-1">
                                        <div class="d-flex justify-content-between"><span>No:</span><span>{{ $sale->invoice_no }}</span></div>
                                        <div class="d-flex justify-content-between"><span>Tgl:</span>
                                            <span>{{ \Carbon\Carbon::parse($sale->created_at)->format('d/m/Y, H:i') }}</span>
                                        </div>
                                        <div class="d-flex justify-content-between"><span>Kasir:</span><span>{{ $sale->cashier->name }}</span></div>
                                        @if ($sale->customer)
                                            <div class="d-flex justify-content-between"><span>Pelanggan:</span>
                                                <span>{{ $sale->customer->name ?? '-' }}</span>
                                            </div>
                                        @endif
                                    </div>
                                    <pre class="whitespace-pre-wrap">================================</pre>
                                    <div class="my-1">
                                        @foreach ($sale->items as $row)
                                            <div class="mb-2">
                                                <p class="fw-medium text-truncate w-75">{{ $row->product->name }}</p>
                                                <div class="d-flex justify-content-between">
                                                    <span>
                                                        {{ $row->unit_qty }}x {{ $row->unit->symbol }} @ Rp {{ number_format($row->sell_price) }}
                                                    </span>
                                                    <span>Rp {{ number_format($row->subtotal) }}</span>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                    <pre class="whitespace-pre-wrap">--------------------------------</pre>
                                    <div class="my-1">
                                        <div class="d-flex justify-content-between"><span>Subtotal</span>
                                            <span>Rp {{ number_format($sale->subtotal) }}</span>
                                        </div>
                                        <div class="d-flex justify-content-between fw-bold text-sm"><span>TOTAL</span>
                                            <span>Rp {{ number_format($sale->grand_total) }}</span>
                                        </div>
                                    </div>
                                    <pre class="whitespace-pre-wrap">--------------------------------</pre>
                                    <div class="my-1">
                                        <div class="d-flex justify-content-between"><span>Bayar (TUNAI)</span>
                                            <span>Rp {{ number_format($sale->paid_amount) }}</span>
                                        </div>
                                        @if ($sale->change_amount)
                                            <div class="d-flex justify-content-between fw-bold"><span>Kembali</span>
                                                <span>Rp {{ number_format($sale->change_amount) }}</span>
                                            </div>
                                        @endif
                                    </div>
                                    <pre class="whitespace-pre-wrap">================================</pre>
                                    <div class="text-center mt-2">
                                        <p class="text-xs">Terima kasih</p>
                                        <p class="text-xs">Barang yang sudah dibeli</p>
                                        <p class="text-xs">tidak dapat ditukar/dikembalikan</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('style')
    <style>
        .thermal-receipt {
            width: 80mm;
            padding: 4mm;
            font-family: Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;
            font-size: 0.75rem;
            line-height: 1rem;
            line-height: 1.25;
            color: rgb(15, 23, 42);
        }

        .thermal-receipt p {
            margin: 0;
        }

        .thermal-receipt .text-sm {
            font-size: 0.875rem;
            line-height: 1.25rem;
        }

        .thermal-receipt .text-xs {
            font-size: 0.75rem;
            line-height: 1rem;
        }

        .thermal-receipt .whitespace-pre-wrap {
            white-space: pre-wrap;
        }

        @media print {
            .thermal-receipt {
                width: 80mm !important;
                margin: 0 !important;
                padding: 2mm !important;
                font-size: 10pt !important;
            }

            @page {
                size: 80mm auto;
                margin: 0;
            }

            .d-print-block {
                display: block;
            }

            .d-print-none {
                display: none;
            }
        }
    </style>
@endpush

@push('script')
    <script>
        $(document).ready(function() {
            @if (request()->query('print'))
                window.print()
            @endif
            $('#btnPrint').click(function(e) {
                e.preventDefault();
                window.print()
            });
        });
    </script>
@endpush
