@extends('layouts.app')

@section('title', 'Hak Akses')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <nav class="card mb-4">
            <ol class="breadcrumb px-7 py-3 my-0">
                <li class="breadcrumb-item">
                    <a href="{{ route('dashboard') }}">User Management</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="{{ route('acl.permission.index') }}">Akses Group</a>
                </li>
                <li class="breadcrumb-item text-primary fw-bold active">Hak Akses</li>
            </ol>
        </nav>

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center py-4 border-bottom">
                <div>
                    <h5 class="card-title m-0">
                        <i class="ti ti-key icon-lg me-1 text-primary"></i> Hak Akses
                    </h5>
                    <p class="card-subtitle text-nowrap"><span id="countData">0</span> hak akses terdaftar</p>
                </div>
                @can('permission.create')
                    <div>
                        <button id="btnAdd" class="btn btn-primary bg-gradient-tw">Tambah Data</button>
                    </div>
                @elsecan('permission.view')
                    <small>Terakhir Update : {{ date('Y-m-d H:i') }}</small>
                @endcan
            </div>
            <div class="card-body px-3 pt-1">
                <div class="table-responsive">
                    <table id="tblPermission" class="table table-hover table-bordered text-nowrap">
                        <thead class="table-dark">
                            <tr>
                                @canany(['permission.delete', 'permission.update'])
                                    <th class="no-sort">Aksi</th>
                                @endcanany
                                <th>Nama</th>
                                <th>Akses Group</th>
                                <th>Deskripsi</th>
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

    @canany(['permission.create', 'permission.update'])
        {{-- Modal --}}
        <div class="modal fade" id="mdlPermission" tabindex="-1">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <form id="frmPermission" action="" method="POST">
                        @method('post')
                        <div class="modal-header">
                            <h5 class="modal-title" id="title">Modal title</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="alert alert-solid-warning d-none" role="alert">
                                <span>
                                    <span class="alert-heading mb-1 h5">Peringatan</span><br>
                                    <span class="mb-0 p">
                                        Dengan mengedit kode izin, Anda mungkin merusak fungsi izin sistem. Harap pastikan Anda benar-benar yakin sebelum
                                        melanjutkan.
                                    </span>
                                </span>
                            </div>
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
                                        <label for="code" class="form-label">
                                            Kode <span class="text-danger">*</span>
                                        </label>
                                        <input id="code" name="code" type="text" class="form-control input-lower" placeholder="Masukkan kode" />
                                        <small class="form-text text-danger" data-field="code"></small>
                                    </div>
                                </div>
                                <div>
                                    <label for="description" class="form-label">
                                        Deskripsi
                                    </label>
                                    <textarea id="description" name="description" class="form-control" placeholder="Masukkan deskripsi" rows="3"></textarea>
                                    <small class="form-text text-danger" data-field="description"></small>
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
@endpush

@push('script')
    <script src="{{ asset('libs/datatables-bs5/datatables-bootstrap5.js') }}"></script>
    <script>
        $(document).ready(function() {
            const mdlPermission = $('#mdlPermission');
            const frmPermission = $('#frmPermission');

            const tblPermission = new DataTable('#tblPermission', {
                ajax: {
                    url: `{{ route('acl.permission.dt') }}`,
                    data: (d) => {}
                },
                ...config.dtOptions,
                serverSide: false,
                columns: [
                    @canany(['permission.delete', 'permission.update'])
                        {
                            data: 'action'
                        },
                    @endcanany {
                        data: 'name'
                    },
                    {
                        data: 'roles'
                    },
                    {
                        data: 'description'
                    },
                    {
                        data: 'created_at'
                    }
                ],
            });
            tblPermission.on('xhr.dt', function(_, _, res) {
                const totalRecord = res.data.length;
                $('#countData').text(totalRecord);
            });

            mdlPermission.on('shown.bs.modal', function() {});

            mdlPermission.on('hidden.bs.modal', function() {
                frmPermission.trigger('reset')
                jqError(`#${frmPermission.attr('id')}`, []);
                $('.alert').addClass('d-none')
            });

            @can('permission.create')
                $('#btnAdd').click(function(e) {
                    e.preventDefault();
                    mdlPermission.modal('show')
                    mdlPermission.find('#title').html('Tambah Data')
                    frmPermission.attr('action', `{{ route('acl.permission.store') }}`)
                    frmPermission.find('[name=_method]').val('POST')
                });
            @endcan

            @can('permission.update')
                $(document).on('click', '.btnEdit', function() {
                    const row = $(this).data('row')
                    mdlPermission.modal('show')
                    mdlPermission.find('#title').html('Edit Data')
                    frmPermission.attr('action', "{{ route('acl.permission.update', ['feature' => ':id']) }}".replace(':id', row.id))
                    frmPermission.find('[name=_method]').val('PUT')
                    $('[name=description]').val(row.description)
                    $('[name=name]').val(row.name)
                    $('[name=code]').val(row.code)
                    $('.alert').removeClass('d-none')
                });
            @endcan

            @can('permission.delete')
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
                                url: "{{ route('acl.permission.destroy', ['feature' => ':id']) }}".replace(':id', id),
                                complete: () => $(this).attr('disabled', false),
                                success: function(res) {
                                    swAlert.fire({
                                        ...res,
                                        html: res.message,
                                    }).then(() => {
                                        if (res.status) {
                                            tblPermission.ajax.reload(null, false);
                                        }
                                    });
                                }
                            });
                        }
                    });
                });
            @endcan

            @canany(['permission.create', 'permission.update'])
                frmPermission.submit(function(e) {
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
                                target: '#mdlPermission'
                            }).then(() => {
                                if (res.status) {
                                    mdlPermission.modal('hide')
                                    tblPermission.ajax.reload(null, false);
                                }
                            });
                        }
                    });
                });
            @endcanany
        });
    </script>
@endpush
