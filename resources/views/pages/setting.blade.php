@extends('layouts.app')

@section('title', 'Setting')

@section('content')
    @php
        $active_tab = request('tab', 'store');
    @endphp
    <div class="container-xxl flex-grow-1 container-p-y">
        <nav>
            <ol class="breadcrumb bg-black px-7 py-3 rounded shadow">
                <li class="breadcrumb-item">
                    <a href="{{ route('dashboard') }}" class="text-white">Dashboard</a>
                </li>
                <li class="breadcrumb-item text-warning active">Setting</li>
            </ol>
        </nav>
        <div class="row">
            <div class="col-12 col-md-3 mx-auto card-separator">
                <div class="d-flex justify-content-between flex-column mb-4 mb-md-0">
                    <div class="nav-align-left">
                        <ul class="nav nav-pills flex-column w-100">
                            <li class="nav-item">
                                <a href="#" @class(['nav-link', 'active' => $active_tab == 'store']) data-bs-toggle="tab" data-bs-target="#tab_store">
                                    <i class="icon-base ti ti-building-store me-1_5"></i>
                                    <span class="align-middle">Toko</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="#" @class(['nav-link', 'active' => $active_tab == 'payment']) data-bs-toggle="tab" data-bs-target="#tab_payment">
                                    <i class="icon-base ti ti-moneybag me-1_5"></i>
                                    <span class="align-middle">Pembayaran</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-9">
                <div class="card">
                    <div class="card-body">
                        <div class="tab-content p-0">
                            <div @class(['tab-pane fade', 'show active' => $active_tab == 'store']) id="tab_store" role="tabpanel">
                                <h6 class="mb-3 text-body">Pengaturan Toko</h6>
                                <form id="frmStore" action="{{ route('setting.update.store') }}" method="POST">
                                    @method('PUT')
                                    <div class="row g-3 mb-5">
                                        <div class="col-md-6">
                                            <div>
                                                <label for="store_name" class="form-label">
                                                    Nama
                                                </label>
                                                <input id="store_name" name="store_name" type="text" class="form-control" placeholder="Masukkan nama"
                                                    value="{{ sys_config('store_name') }}"
                                                />
                                                <small class="form-text text-danger" data-field="store_name"></small>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div>
                                                <label for="store_phone" class="form-label">
                                                    No Telp
                                                </label>
                                                <input id="store_phone" name="store_phone" type="text" class="form-control"
                                                    placeholder="Masukkan no telp" value="{{ sys_config('store_phone') }}"
                                                />
                                                <small class="form-text text-danger" data-field="store_phone"></small>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div>
                                                <label for="store_address" class="form-label">
                                                    Alamat
                                                </label>
                                                <textarea id="store_address" name="store_address" class="form-control" placeholder="Masukkan alamat" rows="3">{{ sys_config('store_address') }}</textarea>
                                                <small class="form-text text-danger" data-field="store_address"></small>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-end gap-3">
                                        <button type="submit" class="btn btn-primary bg-gradient-tw">Submit</button>
                                    </div>
                                </form>
                            </div>
                            <div @class(['tab-pane fade', 'show active' => $active_tab == 'payment']) id="tab_payment" role="tabpanel">
                                <form id="frmPayment" action="{{ route('setting.update.payment') }}" method="POST">
                                    @method('PUT')
                                    <div class="mb-3">
                                        <h6 class="mb-3 text-body">Default Pembayaran</h6>
                                        @php
                                            $payments = [
                                                ['name' => 'Cash', 'value' => 'cash', 'status' => true],
                                                ['name' => 'Midtrans', 'value' => 'midtrans', 'status' => sys_config('midtrans')],
                                                ['name' => 'Xendit', 'value' => 'xendit', 'status' => sys_config('midtrans')],
                                            ];
                                        @endphp
                                        <div class="row g-3 mb-5">
                                            <div class="col-md-12">
                                                <div>
                                                    <label for="payment" class="form-label">
                                                        Pembayaran
                                                    </label>
                                                    <select id="payment" name="payment" data-placeholder="Pilih pembayaran">
                                                        <option></option>
                                                        @foreach ($payments as $row)
                                                            <option @disabled(!$row['status']) @selected(sys_config('payment') == $row['value']) value="{{ $row['value'] }}">
                                                                {{ $row['name'] }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    <small class="form-text text-danger" data-field="payment"></small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="switch switch-square mb-3">
                                            <input name="midtrans" type="hidden" value="false" />
                                            <input id="midtrans" name="midtrans" type="checkbox" value="true" class="switch-input"
                                                @checked(sys_config('midtrans'))
                                            />
                                            <span class="switch-toggle-slider">
                                                <span class="switch-on">
                                                    <i class="icon-base bx bx-check"></i>
                                                </span>
                                                <span class="switch-off">
                                                    <i class="icon-base bx bx-x"></i>
                                                </span>
                                            </span>
                                            <h6 class="switch-label text-body m-0">MIDTRANS SNAP</h6>
                                        </label>
                                        <div class="row g-3 mb-5">
                                            <div class="col-md-5">
                                                <div>
                                                    <label for="midtrans_server_key" class="form-label">
                                                        Server Key
                                                    </label>
                                                    <input id="midtrans_server_key" name="midtrans_server_key" type="text" class="form-control"
                                                        placeholder="Masukkan server key" value="{{ sys_config('midtrans_server_key') }}"
                                                    />
                                                    <small class="form-text text-danger" data-field="midtrans_server_key"></small>
                                                </div>
                                            </div>
                                            <div class="col-md-5">
                                                <div>
                                                    <label for="midtrans_client_key" class="form-label">
                                                        Client Key
                                                    </label>
                                                    <input id="midtrans_client_key" name="midtrans_client_key" type="text" class="form-control"
                                                        placeholder="Masukkan client key" value="{{ sys_config('midtrans_client_key') }}"
                                                    />
                                                    <small class="form-text text-danger" data-field="midtrans_client_key"></small>
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="form-label mb-3">Production Mode</div>
                                                <label class="switch switch-square">
                                                    <input name="midtrans_production" type="hidden" value="false" />
                                                    <input id="midtrans_production" name="midtrans_production" type="checkbox" value="true"
                                                        class="switch-input" @checked(sys_config('midtrans_production'))
                                                    />
                                                    <span class="switch-toggle-slider">
                                                        <span class="switch-on">
                                                            <i class="icon-base bx bx-check"></i>
                                                        </span>
                                                        <span class="switch-off">
                                                            <i class="icon-base bx bx-x"></i>
                                                        </span>
                                                    </span>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="switch switch-square mb-3">
                                            <input name="xendit" type="hidden" value="false" />
                                            <input id="xendit" name="xendit" type="checkbox" value="true" class="switch-input"
                                                @checked(sys_config('xendit'))
                                            />
                                            <span class="switch-toggle-slider">
                                                <span class="switch-on">
                                                    <i class="icon-base bx bx-check"></i>
                                                </span>
                                                <span class="switch-off">
                                                    <i class="icon-base bx bx-x"></i>
                                                </span>
                                            </span>
                                            <h6 class="switch-label text-body m-0">XENDIT</h6>
                                        </label>
                                        <div class="row g-3 mb-5">
                                            <div class="col-md-5">
                                                <div>
                                                    <label for="xendit_secret_key" class="form-label">
                                                        Secret Key
                                                    </label>
                                                    <input id="xendit_secret_key" name="xendit_secret_key" type="text" class="form-control"
                                                        placeholder="Masukkan server key" value="{{ sys_config('xendit_secret_key') }}"
                                                    />
                                                    <small class="form-text text-danger" data-field="xendit_secret_key"></small>
                                                </div>
                                            </div>
                                            <div class="col-md-5">
                                                <div>
                                                    <label for="xendit_public_key" class="form-label">
                                                        Public Key
                                                    </label>
                                                    <input id="xendit_public_key" name="xendit_public_key" type="text" class="form-control"
                                                        placeholder="Masukkan client key" value="{{ sys_config('xendit_public_key') }}"
                                                    />
                                                    <small class="form-text text-danger" data-field="xendit_public_key"></small>
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="form-label mb-3">Production Mode</div>
                                                <label class="switch switch-square">
                                                    <input name="xendit_production" type="hidden" value="false" />
                                                    <input id="xendit_production" name="xendit_production" type="checkbox" value="true"
                                                        class="switch-input" @checked(sys_config('xendit_production'))
                                                    />
                                                    <span class="switch-toggle-slider">
                                                        <span class="switch-on">
                                                            <i class="icon-base bx bx-check"></i>
                                                        </span>
                                                        <span class="switch-off">
                                                            <i class="icon-base bx bx-x"></i>
                                                        </span>
                                                    </span>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-end gap-3">
                                        <button type="submit" class="btn btn-primary bg-gradient-tw">Submit</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('style')
    <link rel="stylesheet" href="{{ asset('libs/select2/select2.css') }}">
@endpush

@push('script')
    <script src="{{ asset('libs/select2/select2.js') }}"></script>
    <script>
        $(document).ready(function() {
            const payments = @json($payments);
            $('#payment').select2()

            function togglePaymentOption(gateway) {
                const isChecked = $('#' + gateway).is(':checked');
                const option = $('#payment option[value="' + gateway + '"]');
                if (isChecked) {
                    option.prop('disabled', false);
                } else {
                    if ($('#payment').val() === gateway) {
                        $('#payment').val(null).trigger('change');
                    }
                    option.prop('disabled', true);
                }

                $('#payment').trigger('change.select2');
            }

            $('#midtrans').on('change', function() {
                togglePaymentOption('midtrans');
            });

            $('#xendit').on('change', function() {
                togglePaymentOption('xendit');
            });

            $.each($('form'), function(_, formElm) {
                $(formElm).submit(function(e) {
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
                                    location.reload()
                                }
                            });
                        }
                    });
                });
            });

            $(document).on('shown.bs.tab', '[data-bs-toggle="tab"]', function(e) {
                let target = $(e.target).data('bs-target');
                let activeTab = target.replace('#tab_', '');
                let url = new URL(window.location);
                url.searchParams.set('tab', activeTab);
                window.history.replaceState({}, '', url);
            });
        });
    </script>
@endpush
