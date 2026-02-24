@extends('layouts.app')

@section('title', 'User')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <nav class="card mb-4">
            <ol class="breadcrumb px-7 py-3 my-0">
                <li class="breadcrumb-item">
                    <a href="{{ route('dashboard') }}">User Management</a>
                </li>
                <li class="breadcrumb-item text-primary fw-bold active">User</li>
            </ol>
        </nav>

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center py-4 border-bottom">
                <div>
                    <h5 class="card-title m-0">
                        <i class="ti ti-user icon-lg me-1 text-primary"></i> User
                    </h5>
                    <p class="card-subtitle text-nowrap"><span id="countData">0</span> user terdaftar</p>
                </div>
                @can('user.create')
                    <div>
                        <button id="btnAdd" class="btn btn-primary bg-gradient-tw">Tambah Data</button>
                    </div>
                @elsecan('user.view')
                    <small>Terakhir Update : {{ date('Y-m-d H:i') }}</small>
                @endcan
            </div>
            <div class="card-body px-3 pt-1">
                <div class="table-responsive">
                    <table id="tblUser" class="table table-hover text-nowrap">
                        <thead class="table-dark">
                            <tr>
                                @canany(['user.delete', 'user.update'])
                                    <th class="no-sort">Aksi</th>
                                @endcanany
                                <th>User</th>
                                <th>Group</th>
                                <th>Status</th>
                                <th>Tanggal Dibuat</th>
                                <th>Terakhir Diubah</th>
                            </tr>
                        </thead>
                        <tbody class="table-border-bottom-0">
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    @canany(['user.create', 'user.update'])
        {{-- Modal --}}
        <div class="modal fade" id="mdlUser" tabindex="-1">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <form id="frmUser" action="" method="POST">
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
                                        <label for="email" class="form-label">
                                            Email <span class="text-danger">*</span>
                                        </label>
                                        <input id="email" name="email" type="text" class="form-control input-lower" placeholder="Masukkan email" />
                                        <small class="form-text text-danger" data-field="email"></small>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div>
                                        <label for="password" class="form-label">
                                            Password <span class="text-danger">*</span>
                                        </label>
                                        <input id="password" name="password" type="password" class="form-control" placeholder="Masukkan password" />
                                        <small class="form-text text-danger" data-field="password"></small>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div>
                                        <label for="password_conf" class="form-label">
                                            Konfirmasi Password <span class="text-danger">*</span>
                                        </label>
                                        <input id="password_conf" name="password_conf" type="password" class="form-control"
                                            placeholder="Masukkan konfirmasi password"
                                        />
                                        <small class="form-text text-danger" data-field="password_conf"></small>
                                    </div>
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
            const mdlUser = $('#mdlUser');
            const frmUser = $('#frmUser');

            const notyf = new Notyf(config.notyfOptions);

            const tblUser = new DataTable('#tblUser', {
                ajax: {
                    url: `{{ route('user.dt') }}`,
                    data: (d) => {}
                },
                ...config.dtOptions,
                serverSide: false,
                columns: [
                    @canany(['user.delete', 'user.update'])
                        {
                            data: 'action'
                        },
                    @endcanany {
                        data: 'name'
                    },
                    {
                        data: 'role'
                    },
                    {
                        data: 'is_active'
                    },
                    {
                        data: 'created_at'
                    },
                    {
                        data: 'updated_at'
                    },
                ],
            });

            tblUser.on('xhr.dt', function(_, _, res) {
                const totalRecord = res.data.length;
                $('#countData').text(totalRecord);
            });

            mdlUser.on('shown.bs.modal', function() {});

            mdlUser.on('hidden.bs.modal', function() {
                frmUser.trigger('reset')
                jqError(`#${frmUser.attr('id')}`, []);
            });

            @can('user.create')
                $('#btnAdd').click(function(e) {
                    e.preventDefault();
                    mdlUser.modal('show')
                    mdlUser.find('#title').html('Tambah Data')
                    frmUser.attr('action', `{{ route('user.store') }}`)
                    frmUser.find('[name=_method]').val('POST')
                });
            @endcan

            @can('user.update')
                $(document).on('click', '.btnEdit', function() {
                    const row = $(this).data('row')
                    mdlUser.modal('show')
                    mdlUser.find('#title').html('Edit Data')
                    frmUser.attr('action', "{{ route('user.update', ['user' => ':id']) }}".replace(':id', row.id))
                    frmUser.find('[name=_method]').val('PUT')
                    $('[name=name]').val(row.name)
                    $('[name=email]').val(row.email)
                });

                $(document).on('change', '.swcChangeStatus', function(e) {
                    e.preventDefault()
                    const value = $(this).is(':checked')
                    const {
                        id
                    } = $(this).data()
                    $.ajax({
                        type: "PUT",
                        url: "{{ route('user.change-status', ['user' => ':id']) }}".replace(':id', id),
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

            @can('user.delete')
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
                                url: "{{ route('user.destroy', ['user' => ':id']) }}".replace(':id', id),
                                complete: () => $(this).attr('disabled', false),
                                success: function(res) {
                                    swAlert.fire({
                                        ...res,
                                        html: res.message,
                                    }).then(() => {
                                        if (res.status) {
                                            tblUser.ajax.reload(null, false);
                                        }
                                    });
                                }
                            });
                        }
                    });
                });
            @endcan

            @canany(['user.create', 'user.update'])
                frmUser.submit(function(e) {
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
                                target: '#mdlUser'
                            }).then(() => {
                                if (res.status) {
                                    mdlUser.modal('hide')
                                    tblUser.ajax.reload(null, false);
                                }
                            });
                        }
                    });
                });
            @endcanany
        });
    </script>
@endpush
