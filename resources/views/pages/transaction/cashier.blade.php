@extends('layouts.blank')

@section('title', 'Kasir')

@section('content')
    <nav class="layout-navbar container-fluid navbar-detached navbar navbar-expand-xl align-items-center bg-navbar-theme" id="layout-navbar">
        <div class="layout-menu-toggle navbar-nav align-items-xl-center me-4 me-xl-0 d-xl-none">
            <a class="nav-item nav-link px-0 me-xl-6" href="javascript:void(0)">
                <i class="icon-base bx bx-menu icon-md"></i>
            </a>
        </div>

        <div class="navbar-nav-right d-flex align-items-stretch justify-content-end" id="navbar-collapse">
            <div class="navbar-nav align-items-center me-auto">
                <div class="app-brand">
                    <a href="{{ route('dashboard') }}" class="app-brand-link">
                        <span class="app-brand-logo demo my-4 rounded-3 p-1">
                            <span class="text-primary">
                                <div class="avatar avatar d-flex justify-content-center align-items-center me-1 rounded-4 bg-gradient-tw text-white">
                                    <i class="ti ti-shopping-cart icon-md"></i>
                                </div>
                            </span>
                        </span>
                        <span
                            class="app-brand-text text-dark demo menu-text fw-bold fs-5 ms-1 d-flex flex-column align-items-start justify-content-center"
                        >
                            <small class="fs-7 text-primary">Kasir</small>
                            {{ config('app.name') }}
                        </span>
                    </a>
                </div>
                <span class="h-50 mx-3 border border-dark-subtle"></span>
                <div class="nav-item d-flex align-items-center">
                    <span class="fw-semibold" id="currentTime">{{ now() }}</span>
                </div>
            </div>

            <ul class="navbar-nav flex-row align-items-center ms-md-auto">
                <li class="nav-item dropdown me-4 me-xl-0">
                    <a class="nav-link dropdown-toggle hide-arrow" id="nav-theme" href="javascript:void(0);" data-bs-toggle="dropdown">
                        <i class="icon-base bx bx-sun icon-md theme-icon-active"></i>
                        <span class="d-none ms-2" id="nav-theme-text">Toggle theme</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="nav-theme-text">
                        <li>
                            <button type="button" class="dropdown-item align-items-center active" data-bs-theme-value="light" aria-pressed="false">
                                <span><i class="icon-base bx bx-sun icon-md me-3" data-icon="sun"></i>Light</span>
                            </button>
                        </li>
                        <li>
                            <button type="button" class="dropdown-item align-items-center" data-bs-theme-value="dark" aria-pressed="true">
                                <span><i class="icon-base bx bx-moon icon-md me-3" data-icon="moon"></i>Dark</span>
                            </button>
                        </li>
                        <li>
                            <button type="button" class="dropdown-item align-items-center" data-bs-theme-value="system" aria-pressed="false">
                                <span><i class="icon-base bx bx-desktop icon-md me-3" data-icon="desktop"></i>System</span>
                            </button>
                        </li>
                    </ul>
                </li>

                <li class="nav-item lh-1 me-4">
                    <a class="btn btn-sm btn-danger" href="{{ route('auth.logout') }}">
                        Log Out
                    </a>
                </li>

                <li class="nav-item navbar-dropdown dropdown-user dropdown">
                    <a class="nav-link dropdown-toggle hide-arrow p-0" href="javascript:void(0);" data-bs-toggle="dropdown">
                        <div class="avatar avatar-online bg-primary rounded">
                            <img src="{{ asset('img/avatars/default-user.png') }}" alt class="w-px-40 h-auto rounded-circle" />
                        </div>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <a class="dropdown-item" href="#">
                                <div class="d-flex">
                                    <div class="flex-shrink-0 me-3">
                                        <div class="avatar avatar-online bg-primary rounded">
                                            <img src="{{ asset('img/avatars/default-user.png') }}" alt class="w-px-40 h-auto rounded-circle" />
                                        </div>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h6 class="mb-0">{{ auth()->user()->name ?? '-' }}</h6>
                                        <small class="text-body-secondary d-flex align-items-center">
                                            {{ auth()->user()->email }}
                                        </small>
                                    </div>
                                </div>
                            </a>
                        </li>
                        <li>
                            <div class="dropdown-item d-flex align-items-center">
                                <a href="{{ route('auth.logout') }}" class="btn btn-sm btn-danger w-100 text-white">
                                    <i class="icon-base bx bx-power-off icon-md me-3"></i>
                                    Log Out
                                </a>
                            </div>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </nav>

    <div class="container-fluid flex-grow-1 container-p-y">
        <div class="row g-6">
            <div class="col-lg-7">
                <div class="left-content">
                    <div class="input-wrapper mb-4 input-group input-group-merge position-relative mx-auto" style="background:var(--bs-paper-bg)">
                        <span class="input-group-text">
                            <i class="icon-base ti ti-search"></i>
                        </span>
                        <input id="search" type="text" class="form-control fs-5 py-3" placeholder="cari atau scan produk" autofocus>
                        <span class="input-group-text">
                            <div id="btnReset" class="p-1 d-none" style="cursor: pointer !important;z-index: 1;">
                                <i class="icon-base ti ti-filter-off text-danger"></i>
                            </div>
                        </span>
                    </div>
                    <div class="d-flex gap-3 categories">
                        <button class="category-item btn btn-primary text-nowrap active" data-id="">
                            Semua
                        </button>
                        @foreach ($categories as $row)
                            <button class="category-item btn btn-label-primary text-nowrap" data-id="{{ $row->id }}">
                                {{ $row->name }}
                            </button>
                        @endforeach
                    </div>
                    <hr>
                    <div class="products">
                        <div id="productList" class="row g-5"></div>
                        <div id="loading" class="row g-5 d-none">
                            @for ($i = 0; $i < 8; $i++)
                                <div class="col-md-3">
                                    <span class="loader rounded"></span>
                                </div>
                            @endfor
                        </div>
                        <div id="notFound" class="text-center d-flex flex-column justify-content-center h-100 d-none">
                            <i class="ti ti-search-off text-secondary" style="font-size: 50px;"></i>
                            <p class="mt-3 mb-0 text-muted">Produk Tidak Ditemukan</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="right-content">
                    <div class="card h-100">
                        <div class="card-body p-5">
                            <div class="info-wrapper d-flex flex-column">
                                <div class="info-header flex-shrink-0">
                                    <h6 class="text-normal fw-semibold"><i class="icon-base ti ti-user text-secondary"></i> Pelanggan</h6>
                                    <div class="d-flex gap-3">
                                        <div class="flex-grow-1">
                                            <select id="customer_id" name="customer_id" data-placeholder="Pilih pelanggan">
                                                <option></option>
                                            </select>
                                            <small class="form-text text-danger" data-field="customer_id"></small>
                                        </div>
                                        <button id="btnAddCustomer" class="btn btn-sm btn-label-primary bg-gradient-tw">
                                            <i class="icon-base ti ti-user-plus text-white"></i>
                                        </button>
                                    </div>
                                    <hr>
                                </div>
                                <div class="info-body flex-shrink-1 flex-grow-1">
                                    <div class="cart">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <h6 class="text-normal fw-semibold">
                                                <i class="icon-base ti ti-shopping-cart text-secondary"></i> Keranjang
                                            </h6>
                                            <span class="badge bg-label-primary"><span id="cartTotalItem">0</span> Item</span>
                                        </div>
                                        <div id="cartLoading">
                                            @for ($i = 0; $i < 2; $i++)
                                                <span class="list-loader w-100"></span>
                                            @endfor
                                        </div>
                                        <div id="cartList" class="list-cart d-none">
                                            <div class="table-responsive">
                                                <table class="table-sm table-borderless table-striped w-100"></table>
                                            </div>
                                        </div>
                                        <div id="cartEmpty" class="empty-cart border border-1 rounded d-none">
                                            <i class="icon-xl ti ti-shopping-cart text-gray"></i>
                                            <span class="text-gray">Keranjang Kosong</span>
                                        </div>
                                    </div>
                                    <hr>
                                    <h6 class="text-normal fw-semibold"><i class="icon-base ti ti-wallet text-secondary"></i> Metode Pembayaran</h6>
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-check custom-option custom-option-basic checked">
                                                <label class="form-check-label custom-option-content py-2" for="payment_method_cash">
                                                    <input id="payment_method_cash" name="payment_method" class="form-check-input" type="radio"
                                                        value="cash" checked
                                                    >
                                                    <span class="custom-option-header p-0">
                                                        <span class="h6 mb-0">CASH</span>
                                                    </span>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    <hr>
                                    <h6 class="text-normal fw-semibold"><i class="icon-base ti ti-credit-card text-secondary"></i> Nominal Cepat</h6>
                                    <div class="row mb-3">
                                        <div class="col-md-3">
                                            <button type="button" data-price="10000"
                                                class="fastPrice badge bg-label-primary fw-semibold rounded w-100 py-3"
                                            >
                                                Rp 10.000
                                            </button>
                                        </div>
                                        <div class="col-md-3">
                                            <button type="button" data-price="20000"
                                                class="fastPrice badge bg-label-primary fw-semibold rounded w-100 py-3"
                                            >
                                                Rp 20.000
                                            </button>
                                        </div>
                                        <div class="col-md-3">
                                            <button type="button" data-price="50000"
                                                class="fastPrice badge bg-label-primary fw-semibold rounded w-100 py-3"
                                            >
                                                Rp 50.000
                                            </button>
                                        </div>
                                        <div class="col-md-3">
                                            <button type="button" data-price="100000"
                                                class="fastPrice badge bg-label-primary fw-semibold rounded w-100 py-3"
                                            >
                                                Rp 100.000
                                            </button>
                                        </div>
                                    </div>
                                    <div class="row g-3">
                                        <div class="col-12">
                                            <label for="discount" class="form-label">
                                                Diskon (<code>Rp</code>)
                                            </label>
                                            <div class="input-group input-group-merge">
                                                <span class="input-group-text">Rp</span>
                                                <input id="discount" name="discount" type="number" class="form-control"
                                                    placeholder="Masukkan diskon"
                                                />
                                            </div>
                                            <small class="form-text text-danger" data-field="discount"></small>
                                        </div>
                                        <div class="col-12">
                                            <label for="pay" class="form-label">
                                                Jumlah Bayar (<code>Rp</code>)
                                            </label>
                                            <div class="input-group input-group-merge">
                                                <span class="input-group-text">Rp</span>
                                                <input id="pay" name="pay" type="number" class="form-control fw-bold"
                                                    placeholder="Masukkan jumlah bayar"
                                                />
                                            </div>
                                            <small class="form-text text-danger" data-field="pay"></small>
                                        </div>
                                    </div>
                                </div>
                                <div class="info-footer flex-shrink-0">
                                    <hr>
                                    <dl class="row mb-0 text-heading">
                                        <dt class="col-6 fw-normal">Sub Total</dt>
                                        <dd id="showSubTotal" class="col-6 text-end">Rp 0</dd>
                                    </dl>
                                    <dl id="discountContainer" class="row mb-0 text-heading">
                                        <dt class="col-6 fw-normal">Discount</dt>
                                        <dd id="showDiscount" class="col-6 text-danger text-end">-Rp 0</dd>
                                    </dl>
                                    <dl class="row mb-0 text-heading">
                                        <dt class="col-6 fw-normal">Order Total</dt>
                                        <dd id="showTotal" class="col-6 text-end fw-bold">Rp 0</dd>
                                    </dl>
                                    <dl id="changeContainer" class="row mb-0 text-heading">
                                        <dt class="col-6 fw-normal">Kembalian</dt>
                                        <dd class="col-6 text-end">
                                            <span id="showChange" class="badge bg-label-success ms-1 fw-bold">Rp 0</span>
                                        </dd>
                                    </dl>

                                    <button id="btnPay" class="btn btn-primary bg-gradient-tw w-100 mt-3 disabled">
                                        <i class="icon-base ti ti-cash-register me-2"></i> Bayar
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="mdlCustomer" tabindex="-1">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form id="frmCustomer" action="" method="POST">
                    @method('post')
                    <input id="status" name="status" type="hidden" value="{{ \App\Enums\Status::ACTIVE->value }}">
                    <div class="modal-header">
                        <h5 class="modal-title" id="title">Modal title</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row row-gap-3">
                            <div class="col-md-6">
                                <div>
                                    <label for="name" class="form-label">
                                        Nama <span class="text-danger">*</span>
                                    </label>
                                    <input id="name" name="name" type="text" class="form-control" placeholder="Masukkan nama" />
                                    <small class="form-text text-danger" data-field="name"></small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div>
                                    <label for="phone" class="form-label">
                                        Telp
                                    </label>
                                    <input id="phone" name="phone" type="text" class="form-control" placeholder="Masukkan telp" />
                                    <small class="form-text text-danger" data-field="phone"></small>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <label for="address" class="form-label">
                                    Alamat
                                </label>
                                <textarea id="address" name="address" class="form-control" placeholder="Masukkan alamat" rows="3"></textarea>
                                <small class="form-text text-danger" data-field="address"></small>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary bg-gradient-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary bg-gradient-tw">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('style')
    <link rel="stylesheet" href="{{ asset('libs/notyf/notyf.css') }}" />
    <link rel="stylesheet" href="{{ asset('libs/select2/select2.css') }}">
    <style>
        .left-content,
        .right-content {
            height: calc(100vh - 8rem);
        }

        .categories {
            overflow-x: scroll;
            scroll-behavior: smooth;
        }

        .categories::-webkit-scrollbar {
            display: none;
        }

        .categories {
            -ms-overflow-style: none;
        }

        .categories {
            scrollbar-width: none;
        }

        .products {
            overflow-y: scroll;
            overflow-x: hidden;
            height: calc(100vh - 16.5rem);
            scrollbar-width: none;
            padding: 3px 0;
        }

        .products::-webkit-scrollbar {
            display: none;
        }

        .products {
            -ms-overflow-style: none;
        }

        .product-image-wrapper {
            position: relative;
            width: 100%;
            aspect-ratio: 1 / 1;
            overflow: hidden;
            border-radius: 12px;
            background-color: #f8f9fa;
        }

        .product-image {
            width: 100%;
            height: 100%;
            object-fit: contain;
            transition: transform 0.3s ease;
        }

        .product-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(172, 172, 172, 0.3);
            display: flex;
            justify-content: center;
            align-items: center;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .product-overlay button {
            transform: translateY(20px);
            transition: all 0.3s ease;
        }

        .product-image-wrapper:hover .product-image {
            transform: scale(1.1);
        }

        .product-image-wrapper:hover .product-overlay {
            opacity: 1;
        }

        .product-image-wrapper:hover .product-overlay button {
            transform: translateY(0);
        }

        .list-cart {
            height: 100%;
            max-height: 195px;
            overflow-y: auto;
            scroll-behavior: smooth;
        }

        .empty-cart {
            height: 100px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .info-wrapper {
            height: calc(-10.5rem + 100vh);
        }

        .info-body {
            min-height: 0;
            overflow: hidden auto;
        }

        .info-body::-webkit-scrollbar,
        .list-cart .table-responsive::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }

        .info-body::-webkit-scrollbar-track,
        .list-cart .table-responsive::-webkit-scrollbar-track {
            background: transparent;
        }

        .info-body::-webkit-scrollbar-thumb,
        .list-cart .table-responsive::-webkit-scrollbar-thumb {
            background-color: #999;
            border-radius: 10px;
        }

        .info-body::-webkit-scrollbar-thumb:hover,
        .list-cart .table-responsive::-webkit-scrollbar-thumb:hover {
            background-color: #666;
        }

        .info-body,
        .info-header,
        .info-footer {
            padding: 3px;
        }

        .custom-option-basic.checked {
            border-style: dotted;
        }
    </style>
    <style>
        .loader {
            width: 100%;
            height: 215px;
            display: block;
            margin: auto;
            position: relative;
            background: #FFF;
            box-sizing: border-box;
        }

        .loader::after {
            content: '';
            width: calc(100% - 30px);
            height: calc(100% - 15px);
            top: 15px;
            left: 15px;
            position: absolute;
            background-image: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.5) 50%, transparent 100%),
                linear-gradient(#DDD 100px, transparent 0),
                linear-gradient(#DDD 16px, transparent 0),
                linear-gradient(#DDD 50px, transparent 0);
            background-repeat: no-repeat;
            background-size: 75px 175px, 100% 100px, 100% 16px, 100% 30px;
            background-position: -185px 0, center 0, center 115px, center 142px;
            box-sizing: border-box;
            animation: animloader 1s linear infinite;
        }

        @keyframes animloader {
            to {
                background-position: 185px 0, center 0, center 115px, center 142px;
            }
        }

        .list-loader {
            width: 260px;
            height: 56px;
            margin: auto;
            display: block;
            position: relative;
            background: #FFF;
            box-sizing: border-box;
            border-radius: 6px;
        }

        .list-loader::after {
            content: '';
            width: calc(100% - 16px);
            height: calc(100% - 16px);
            top: 8px;
            left: 8px;
            position: absolute;
            background-image:
                linear-gradient(100deg, transparent, rgba(255, 255, 255, 0.5) 50%, transparent 80%),
                linear-gradient(#DDD 40px, transparent 0),
                linear-gradient(#DDD 14px, transparent 0),
                linear-gradient(#DDD 18px, transparent 0);
            background-repeat: no-repeat;
            background-size:
                60px 100px,
                /* image placeholder */
                45px 40px,
                130px 22px,
                200px 16px,
                220px 45px;
            background-position:
                0% 0,
                0 0,
                60px 4px,
                60px 28px,
                0px 50px;
            box-sizing: border-box;
            animation: animListloader 1s linear infinite;
        }

        @keyframes animListloader {
            0% {
                background-position:
                    0% 0,
                    0 0,
                    60px 0px,
                    60px 24px,
                    0px 50px;
            }

            100% {
                background-position:
                    150% 0,
                    0 0,
                    60px 0px,
                    60px 24px,
                    0px 50px;
            }
        }
    </style>
    <style>
        .loader-pay {
            width: fit-content;
            font-weight: bold;
            font-family: sans-serif;
            font-size: 40px;
            padding-bottom: 8px;
            margin-inline: auto;
            color: white;
            background: linear-gradient(currentColor 0 0) 0 100%/0% 3px no-repeat;
            animation: loader-pay 2s linear infinite;
        }

        .loader-pay:before {
            content: "Loading..."
        }

        @keyframes loader-pay {
            to {
                background-size: 100% 3px
            }
        }
    </style>
@endpush

@push('script')
    <script src="{{ asset('libs/notyf/notyf.js') }}"></script>
    <script src="{{ asset('libs/select2/select2.js') }}"></script>
    <script>
        $(document).ready(function() {
            const mdlCustomer = $('#mdlCustomer');
            const frmCustomer = $('#frmCustomer');
            let nextPageUrl = null;
            let loading = false;
            const summary = {
                total_item: 0,
                subtotal: 0,
                total: 0,
                change: 0,
                cart_id: null,
            };

            const notyf = new Notyf(config.notyfOptions);

            $('#customer_id').select2({
                placeholder: 'Pilih pelanggan',
                minimumInputLength: 3,
                ajax: {
                    url: `{{ route('cashier.customer.get-data') }}`,
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        return {
                            q: params.term,
                            status: `{{ \App\Enums\Status::ACTIVE->value }}`
                        };
                    },
                    processResults: function(data) {
                        return {
                            results: data.map(function(item) {
                                return {
                                    id: item.id,
                                    text: item.name,
                                };
                            })
                        };
                    },
                    success: function(data) {
                        data = data[0];
                    },
                    cache: true
                },
                allowClear: true
            });

            function appendProducts(products) {
                products.forEach(function(row) {
                    let image = row.image ?
                        `/storage/${row.image}` :
                        `/img/avatars/default.png`;
                    let html = `<div class="col-md-3">
                                    <div class="card h-100">
                                        <div class="card-body p-3">

                                            <div class="product-image-wrapper">
                                                <img src="${image}"
                                                    alt="${row.name}"
                                                    class="product-image">

                                                <div class="product-overlay">
                                                    <button class="btnAddToCart btn btn-primary btn-sm" data-id="${row.id}">
                                                        <i class="ti ti-plus"></i> Tambah
                                                    </button>
                                                </div>
                                            </div>

                                            <div class="text-center mt-3">
                                                <p class="text-heading mb-1 px-3 text-truncate"
                                                data-bs-toggle="tooltip"
                                                data-bs-offset="0,6"
                                                data-bs-placement="top"
                                                data-bs-html="true"
                                                title="${row.name}"
                                                style="cursor:pointer">
                                                ${row.name}
                                                </p>

                                                <h6 class="card-title fw-bold text-primary">
                                                    ${formatRupiah(row.sell_price)}
                                                </h6>
                                            </div>

                                        </div>
                                    </div>
                                </div>`;
                    $('#productList').append(html);
                });
            }

            function loadProducts(reset = false) {
                if (loading) return;

                loading = true;
                $('#loading').removeClass('d-none');

                if (reset) {
                    $('#productList').html('');
                    nextPageUrl = null;
                }

                $('#productList').addClass('d-none');
                $('#notFound').addClass('d-none');

                const data = {
                    category_id: $('.category-item.active').data('id') || null,
                    q: $('#search').val(),
                }
                const url = (nextPageUrl && !reset) ? nextPageUrl : `{{ route('cashier.dt') }}`
                $.get(url, data, function(res) {
                    if (res.scan) {
                        const product = res.data[0];

                        addToCart(product.id);

                        $('#search').val('');
                        $('.category-item').removeClass('active');
                        $('.category-item[data-id=""]').addClass('active');

                        nextPageUrl = null;
                        $('#productList').html('');
                        $('#notFound').addClass('d-none');

                        loading = false;
                        $('#loading').addClass('d-none');

                        loadProducts(true);

                        return;
                    }

                    if (res.data.length === 0 && (!res.current_page || res.current_page === 1)) {
                        $('#productList').html('');
                        $('#notFound').removeClass('d-none');
                        nextPageUrl = null;
                    } else {
                        appendProducts(res.data, reset);
                        nextPageUrl = res.next_page_url;

                        $('#notFound').addClass('d-none');
                    }

                    loading = false;
                    $('#loading').addClass('d-none');
                    $('#productList').removeClass('d-none');
                }).always(() => toggleResetButton(data))
            }

            function toggleResetButton(data) {
                const hasFilter =
                    (data.q && data.q.trim() !== '') ||
                    (data.category_id !== null && data.category_id !== undefined);

                if (hasFilter) {
                    $('#btnReset').removeClass('d-none');
                } else {
                    $('#btnReset').addClass('d-none');
                }
            }

            function formatRupiah(value) {
                return `Rp ${parseInt(value).toLocaleString()}`
            }

            function appendCartItem(item) {
                const cartEmpty = $('#cartEmpty');
                const cartList = $('#cartList');
                const cartListTable = cartList.find('table');
                const currentItem = cartList.find(`#item-${item.id}`)

                if (!item || item.qty <= 0) {
                    currentItem.remove()
                    if (cartListTable.find('tbody tr').length === 0) {
                        cartList.addClass('d-none');
                        cartEmpty.removeClass('d-none');
                    }
                    return
                }

                let image = item.product.image ?
                    `/storage/${item.product.image}` :
                    `/img/avatars/default.png`;

                let unitOptions = '';
                item.available_units.forEach(unit => {
                    unitOptions +=
                        `<option ${item.unit_id == unit.id ? 'selected' :''} value="${unit.id}">${unit.symbol}</option>`;
                });

                let html = `<tr id="item-${item.id}">
                                <td class="ps-0">
                                    <div class="d-flex align-items-center w-100">
                                        <div class="avatar flex-shrink-0 me-3">
                                            <img src="${image}" alt="${item.product.name}" class="rounded">
                                        </div>
                                        <div style="max-width: 160px;">
                                            <p class="m-0 fw-semibold text-dark text-truncate" style="font-size: 14px">
                                                ${item.product.name}
                                            </p>
                                            <p class="m-0" style="font-size: 13px">
                                                ${formatRupiah(item.sell_price)} x ${item.qty}
                                            </p>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <select data-id="${item.id}" name="change_unit" class="changeUnit form-select form-select-sm" style="min-width: 100px">
                                        ${unitOptions}
                                    </select>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center justify-content-center gap-3 flex-grow-1">
                                        <div class="d-flex flex-nowrap gap-3">
                                            <button data-id="${item.id}" class="btnIncrement badge p-1 bg-primary">
                                                <i class="icon-12px ti ti-plus"></i>
                                            </button>
                                            <small class="text-center fw-semibold">${item.qty}</small>
                                            <button data-id="${item.id}" class="btnDecrement badge p-1 bg-primary">
                                                <i class="icon-12px ti ti-minus"></i>
                                            </button>
                                        </div>
                                        <button data-id="${item.id}" class="btnRemove badge p-1 bg-label-danger">
                                            <i class="icon-12px ti ti-trash"></i>
                                        </button>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex justify-content-center align-items-center">
                                        <small class="text-primary nowrap fw-bold">${formatRupiah(item.total)}</small>
                                    </div>
                                </td>
                            </tr>`;

                if (currentItem.length)
                    currentItem.replaceWith(html);
                else {
                    if (cartListTable.find('tbody').length === 0)
                        cartListTable.html('<tbody></tbody>');

                    cartEmpty.addClass('d-none');
                    cartList.removeClass('d-none');
                    cartListTable.find('tbody').append(html);
                }
            }

            function loadCarts() {
                const cartLoading = $('#cartLoading');
                const cartList = $('#cartList');
                const cartListTable = cartList.find('table');
                const cartEmpty = $('#cartEmpty');

                cartLoading.removeClass('d-none');
                cartList.addClass('d-none');
                cartEmpty.addClass('d-none');
                cartListTable.html('')
                $.get("{{ route('cashier.cart.dt') }}", function(res) {
                    cartLoading.addClass('d-none');

                    if (!res.data || res.data.length === 0) {
                        cartEmpty.removeClass('d-none');
                        return;
                    }

                    cartList.removeClass('d-none');

                    if (cartListTable.find('tbody').length === 0)
                        cartListTable.html('<tbody></tbody>');

                    res.data.forEach(item => {
                        summary.cart_id = item.cart_id;
                        summary.total_item += item.qty;
                        summary.subtotal += item.total;
                        summary.total += item.total;
                        appendCartItem(item);
                    });
                }).then((res) => {
                    $('#discount').val('');
                    $('#pay').val('');
                    $('#discountContainer').addClass('d-none');
                    $('#changeContainer').addClass('d-none');

                    updateSummary()
                });
            }

            function addToCart(product_id) {
                const data = {
                    product_id
                }
                $(this).attr('disabled', true)
                $.ajax({
                    type: "POST",
                    url: "{{ route('cashier.cart.store') }}",
                    data,
                    complete: () => $(this).attr('disabled', false),
                    success: function(res) {
                        notyf.open({
                            type: res.icon,
                            message: res.message
                        });
                        if (res.status) {
                            appendCartItem(res.data)
                            summary.cart_id = res.data.cart_id
                            summary.total_item = res.data.summary.total_item
                            summary.subtotal = res.data.summary.subtotal
                            summary.total = res.data.summary.subtotal
                            updateSummary()
                        }
                    }
                });
            }

            function updateSummary() {
                const discount = parseInt($('#discount').val()) || 0;
                const pay = parseInt($('#pay').val()) || 0;
                const btnPay = $('#btnPay')
                // total item
                $('#cartTotalItem').html(summary.total_item);

                // hitung total setelah diskon
                let totalAfterDiscount = summary.subtotal - discount;
                if (totalAfterDiscount < 0) totalAfterDiscount = 0;

                // hitung kembalian
                let change = pay - totalAfterDiscount;
                // if (change < 0) change = 0;

                // update state
                summary.total = totalAfterDiscount;
                summary.change = change;

                // update UI
                $('#showSubTotal').html(formatRupiah(summary.subtotal));
                $('#showTotal').html(formatRupiah(summary.total));

                if (discount > 0) {
                    $('#discountContainer').removeClass('d-none');
                    $('#showDiscount').html('- ' + formatRupiah(discount));
                } else {
                    $('#discountContainer').addClass('d-none');
                }

                btnPay.addClass('disabled')
                if (change >= 0 && pay && totalAfterDiscount) {
                    btnPay.removeClass('disabled')
                    if (change) {
                        $('#changeContainer').removeClass('d-none');
                    } else {
                        $('#changeContainer').addClass('d-none');
                    }
                    $('#showChange')
                        .removeClass('text-danger bg-label-danger')
                        .addClass('text-success bg-label-success')
                        .html(formatRupiah(change));
                } else if (change < 0 && pay && totalAfterDiscount) {
                    $('#changeContainer').removeClass('d-none');
                    $('#showChange')
                        .removeClass('text-success bg-label-success')
                        .addClass('text-danger bg-label-danger')
                        .html(formatRupiah(change));
                } else {
                    $('#changeContainer').addClass('d-none');
                }
            }

            // Initial products
            loadProducts();

            // Initial carts
            loadCarts();

            // SEARCH
            $('#search').on('keypress', function() {
                if (event.which == 13) loadProducts(true);
            });

            // INFINITE SCROLL
            $('.products').on('scroll', function() {
                let $this = $(this);
                if (nextPageUrl && !loading &&
                    $this.scrollTop() + $this.innerHeight() >=
                    this.scrollHeight - 200) {
                    loadProducts(nextPageUrl);
                }
            });

            // FILTER CATEGORY
            $('.categories').on('click', '.category-item', function() {
                $('.category-item')
                    .removeClass('btn-primary active')
                    .addClass('btn-label-primary');
                $(this)
                    .removeClass('btn-label-primary')
                    .addClass('btn-primary active');
                loadProducts(true);
            });

            // RESET FILTER
            $('#btnReset').click(function(e) {
                e.preventDefault();
                $('#search').val('');
                $('.category-item')
                    .removeClass('btn-primary active')
                    .addClass('btn-label-primary');
                $('.category-item[data-id=""]')
                    .removeClass('btn-label-primary')
                    .addClass('btn-primary active');
                loadProducts(true);
            });

            // ADD CART ITEM
            $(document).on('click', '.btnAddToCart', function() {
                const id = $(this).data('id')
                addToCart(id)
            })

            // INCREMENT / DECREMENT CART ITEM
            $(document).on('click', '.btnIncrement, .btnDecrement', function() {
                const id = $(this).data('id');
                const type = $(this).hasClass('btnIncrement') ? 'increment' : 'decrement';
                const url = `{{ route('cashier.cart.update', ['cart_item' => ':id']) }}`.replace(':id', id)
                $.ajax({
                    url,
                    type: 'PUT',
                    data: {
                        type: type
                    },
                    success: (res) => {
                        if (res.status) {
                            appendCartItem(res.data)
                            summary.total_item = res.data.summary.total_item
                            summary.subtotal = res.data.summary.subtotal
                            summary.total = res.data.summary.subtotal
                            updateSummary()
                        }
                    }
                });
            });

            // REMOVE CART ITEM
            $(document).on('click', '.btnRemove', function() {
                const id = $(this).data('id');
                const url = `{{ route('cashier.cart.destroy', ['cart_item' => ':id']) }}`.replace(':id', id)

                $.ajax({
                    url,
                    type: 'DELETE',
                    success: (res) => {
                        if (res.status) {
                            $('#cartList').find(`#item-${id}`).remove()

                            if ($('#cartList tbody tr').length === 0) {
                                $('#cartList').addClass('d-none');
                                $('#cartEmpty').removeClass('d-none');
                            }
                            summary.total_item = res.data.summary.total_item
                            summary.subtotal = res.data.summary.subtotal
                            summary.total = res.data.summary.subtotal
                            updateSummary()
                        }
                    }
                });
            });

            // CHANGE UNIT
            $(document).on('change', '.changeUnit', function() {
                const id = $(this).data('id');
                const unit_id = $(this).val();
                const url = `{{ route('cashier.cart.change-unit', ['cart_item' => ':id']) }}`.replace(':id', id);

                $.ajax({
                    url,
                    type: 'PUT',
                    data: {
                        unit_id: unit_id
                    },
                    success: function(res) {
                        if (res.status) {
                            appendCartItem(res.data);
                            summary.total_item = res.data.summary.total_item;
                            summary.subtotal = res.data.summary.subtotal;
                            summary.total = res.data.summary.subtotal;
                            updateSummary();
                        }
                    }
                });
            });

            // INPUT DISCOUNT & INPUT PAYMENY
            $('#discount, #pay').on('input', () => updateSummary());

            // FAST PRICE
            $('.fastPrice').click(function(e) {
                e.preventDefault();
                const price = $(this).data('price')
                $('#pay').val(price)
                updateSummary()
            });

            // PAY
            $('#btnPay').click(function(e) {
                e.preventDefault();
                swAlert.fire({
                    title: 'Lanjutkan Pembayaran?',
                    html: 'Setelah klik bayar, Anda akan diarahkan ke halaman pembayaran.',
                    icon: "warning",
                    showDenyButton: true,
                }).then(({
                    isConfirmed
                }) => {
                    if (isConfirmed) {
                        swAlert.fire({
                            showConfirmButton: false,
                            html: '<div class="loader-pay"><div>',
                            backdrop: `rgba(0,0,123,0.4)`,
                            customClass: 'bg-transparent shadow-none',
                            allowOutsideClick: false,
                            allowEscapeKey: false
                        })

                        $(this).attr('disabled', true)
                        const customer_id = $('#customer_id').val()
                        const discount = $('#discount').val()
                        const pay = $('#pay').val()
                        const payment_method = $('[name=payment_method]').val()
                        $.ajax({
                            type: "POST",
                            url: "{{ route('cashier.pay') }}",
                            data: {
                                cart_id: summary.cart_id,
                                customer_id,
                                discount,
                                pay,
                                payment_method,
                            },
                            complete: () => $(this).attr('disabled', false),
                            success: function(res) {
                                if (res.status) {
                                    location.href =
                                        `{{ route('invoice', ['sale' => ':id', 'print' => 'true']) }}`
                                        .replace(
                                            ':id',
                                            res.data.invoice_no
                                        )
                                } else {
                                    swAlert.fire({
                                        ...res,
                                        html: res.message,
                                    })
                                }
                            },
                        });
                    }
                })
            });

            mdlCustomer.on('shown.bs.modal', function() {});

            mdlCustomer.on('hidden.bs.modal', function() {
                frmCustomer.trigger('reset')
                jqError(`#${frmCustomer.attr('id')}`, []);
            });

            $('#btnAddCustomer').click(function(e) {
                e.preventDefault();
                mdlCustomer.modal('show')
                mdlCustomer.find('#title').html('Tambah Data')
                frmCustomer.attr('action', `{{ route('cashier.customer.store') }}`)
                frmCustomer.find('[name=_method]').val('POST')
            });

            frmCustomer.submit(function(e) {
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
                            target: '#mdlCustomer'
                        }).then(() => {
                            if (res.status) {
                                mdlCustomer.modal('hide')
                            }
                        });
                    }
                });
            });

            $(document).on("keydown", function(e) {
                if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === "k") {
                    e.preventDefault();
                    let $input = $("#seach");
                    if ($input.length) {
                        $input.focus().select();
                    }
                }
            });
        });
    </script>
@endpush
