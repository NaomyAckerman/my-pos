@extends('layouts.app')

@section('title', 'Pelanggan')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <nav class="card mb-4">
            <ol class="breadcrumb px-7 py-3 my-0">
                <li class="breadcrumb-item">
                    <a href="{{ route('dashboard') }}">Data Management</a>
                </li>
                <li class="breadcrumb-item text-primary fw-bold active">Pelanggan</li>
            </ol>
        </nav>

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center py-4 border-bottom">
                <div>
                    <h5 class="card-title m-0">
                        <i class="ti ti-flag-2 icon-lg me-1 text-primary"></i> Pelanggan
                    </h5>
                    <p class="card-subtitle text-nowrap"><span id="countData">0</span> lokasi terdaftar</p>
                </div>
                @can('customer.create')
                    <div>
                        <button id="btnAdd" class="btn btn-primary bg-gradient-tw">Tambah Data</button>
                    </div>
                @elsecan('customer.view')
                    <small>Terakhir Update : {{ date('Y-m-d H:i') }}</small>
                @endcan
            </div>
            <div class="card-body px-3 pt-1">
                <div class="table-responsive">
                    <table id="tblCustomer" class="table table-hover table-bordered text-nowrap">
                        <thead class="table-dark">
                            <tr>
                                @canany(['customer.delete', 'customer.update'])
                                    <th class="no-sort">Aksi</th>
                                @endcanany
                                <th>Nama</th>
                                {{-- <th>Point</th> --}}
                                <th>Telp</th>
                                <th>Address</th>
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

    @canany(['customer.create', 'customer.update'])
        {{-- Modal --}}
        <div class="modal fade" id="mdlCustomer" tabindex="-1">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <form id="frmCustomer" action="" method="POST">
                        @method('post')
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
                                {{-- <div class="col-md-12">
                                    <div>
                                        <label for="points" class="form-label">
                                            Point <span class="text-danger">*</span>
                                        </label>
                                        <input id="points" name="points" type="number" class="form-control" placeholder="Masukkan points" />
                                        <small class="form-text text-danger" data-field="points"></small>
                                    </div>
                                </div> --}}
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
    @endcanany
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
            const mdlCustomer = $('#mdlCustomer');
            const frmCustomer = $('#frmCustomer');

            const notyf = new Notyf(config.notyfOptions);

            const tblCustomer = new DataTable('#tblCustomer', {
                ajax: {
                    url: `{{ route('customer.dt') }}`,
                    data: (d) => {}
                },
                ...config.dtOptions,
                serverSide: false,
                columns: [
                    @canany(['customer.delete', 'customer.update'])
                        {
                            data: 'action'
                        },
                    @endcanany {
                        data: 'name'
                    },
                    // {
                    //     data: 'points'
                    // },
                    {
                        data: 'phone'
                    },
                    {
                        data: 'address'
                    },
                    {
                        data: 'is_active'
                    },
                    {
                        data: 'created_at'
                    }
                ],
            });
            tblCustomer.on('xhr.dt', function(_, _, res) {
                const totalRecord = res.data.length;
                $('#countData').text(totalRecord);
            });

            mdlCustomer.on('shown.bs.modal', function() {});

            mdlCustomer.on('hidden.bs.modal', function() {
                frmCustomer.trigger('reset')
                jqError(`#${frmCustomer.attr('id')}`, []);
            });

            @can('customer.create')
                $('#btnAdd').click(function(e) {
                    e.preventDefault();
                    mdlCustomer.modal('show')
                    mdlCustomer.find('#title').html('Tambah Data')
                    frmCustomer.attr('action', `{{ route('customer.store') }}`)
                    frmCustomer.find('[name=_method]').val('POST')
                });
            @endcan

            @can('customer.update')
                $(document).on('click', '.btnEdit', function() {
                    const row = $(this).data('row')
                    mdlCustomer.modal('show')
                    mdlCustomer.find('#title').html('Edit Data')
                    frmCustomer.attr('action', "{{ route('customer.update', ['customer' => ':id']) }}".replace(':id', row.id))
                    frmCustomer.find('[name=_method]').val('PUT')
                    $('[name=name]').val(row.name)
                    // $('[name=points]').val(row.points)
                    $('[name=phone]').val(row.phone)
                    $('[name=address]').val(row.address)
                });

                $(document).on('change', '.swcChangeStatus', function(e) {
                    e.preventDefault()
                    const value = $(this).is(':checked')
                    const {
                        id
                    } = $(this).data()
                    $.ajax({
                        type: "PUT",
                        url: "{{ route('customer.change-status', ['customer' => ':id']) }}".replace(':id', id),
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

            @can('customer.delete')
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
                                url: "{{ route('customer.destroy', ['customer' => ':id']) }}".replace(':id', id),
                                complete: () => $(this).attr('disabled', false),
                                success: function(res) {
                                    swAlert.fire({
                                        ...res,
                                        html: res.message,
                                    }).then(() => {
                                        if (res.status) {
                                            tblCustomer.ajax.reload(null, false);
                                        }
                                    });
                                }
                            });
                        }
                    });
                });
            @endcan

            @canany(['customer.create', 'customer.update'])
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
                                    tblCustomer.ajax.reload(null, false);
                                }
                            });
                        }
                    });
                });
            @endcanany
        });
    </script>
@endpush
