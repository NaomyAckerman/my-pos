@extends('layouts.app')

@section('title', 'Lokasi')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <nav class="card mb-4">
            <ol class="breadcrumb px-7 py-3 my-0">
                <li class="breadcrumb-item">
                    <a href="{{ route('dashboard') }}">Data Management</a>
                </li>
                <li class="breadcrumb-item text-primary fw-bold active">Lokasi</li>
            </ol>
        </nav>

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center py-4 border-bottom">
                <div>
                    <h5 class="card-title m-0">
                        <i class="ti ti-flag-2 icon-lg me-1 text-primary"></i> Lokasi
                    </h5>
                    <p class="card-subtitle text-nowrap"><span id="countData">0</span> lokasi terdaftar</p>
                </div>
                @can('location.create')
                    <div>
                        <button id="btnAdd" class="btn btn-primary bg-gradient-tw">Tambah Data</button>
                    </div>
                @elsecan('location.view')
                    <small>Terakhir Update : {{ date('Y-m-d H:i') }}</small>
                @endcan
            </div>
            <div class="card-body px-3 pt-1">
                <div class="table-responsive">
                    <table id="tblLocation" class="table table-hover table-bordered text-nowrap">
                        <thead class="table-dark">
                            <tr>
                                @canany(['location.delete', 'location.update'])
                                    <th class="no-sort">Aksi</th>
                                @endcanany
                                <th>Nama</th>
                                <th>Deskripsi</th>
                                <th>Produk</th>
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

    @canany(['location.create', 'location.update'])
        {{-- Modal --}}
        <div class="modal fade" id="mdlLocation" tabindex="-1">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <form id="frmLocation" action="" method="POST">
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
                                        <label for="image" class="form-label">
                                            Gambar
                                        </label>
                                        <input
                                            id="image"
                                            name="image"
                                            type="file"
                                            class="form-control input-lower"
                                            placeholder="Pilih gambar"
                                            accept="image/*"
                                            capture="environment"
                                        />
                                        <small class="form-text text-danger" data-field="image"></small>
                                    </div>
                                </div>
                                <div class="col-md-6">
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
            const mdlLocation = $('#mdlLocation');
            const frmLocation = $('#frmLocation');

            const notyf = new Notyf(config.notyfOptions);

            const tblLocation = new DataTable('#tblLocation', {
                ajax: {
                    url: `{{ route('location.dt') }}`,
                    data: (d) => {}
                },
                ...config.dtOptions,
                serverSide: false,
                columns: [
                    @canany(['location.delete', 'location.update'])
                        {
                            data: 'action'
                        },
                    @endcanany {
                        data: 'name'
                    },
                    {
                        data: 'description'
                    },
                    {
                        data: 'total_product'
                    },
                    {
                        data: 'is_active'
                    },
                    {
                        data: 'created_at'
                    }
                ],
            });
            tblLocation.on('xhr.dt', function(_, _, res) {
                const totalRecord = res.data.length;
                $('#countData').text(totalRecord);
            });

            mdlLocation.on('shown.bs.modal', function() {});

            mdlLocation.on('hidden.bs.modal', function() {
                frmLocation.trigger('reset')
                jqError(`#${frmLocation.attr('id')}`, []);
            });

            @can('location.create')
                $('#btnAdd').click(function(e) {
                    e.preventDefault();
                    mdlLocation.modal('show')
                    mdlLocation.find('#title').html('Tambah Data')
                    frmLocation.attr('action', `{{ route('location.store') }}`)
                    frmLocation.find('[name=_method]').val('POST')
                });
            @endcan

            @can('location.update')
                $(document).on('click', '.btnEdit', function() {
                    const row = $(this).data('row')
                    mdlLocation.modal('show')
                    mdlLocation.find('#title').html('Edit Data')
                    frmLocation.attr('action', "{{ route('location.update', ['location' => ':id']) }}".replace(':id', row.id))
                    frmLocation.find('[name=_method]').val('PUT')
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
                        url: "{{ route('location.change-status', ['location' => ':id']) }}".replace(':id', id),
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

            @can('location.delete')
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
                                url: "{{ route('location.destroy', ['location' => ':id']) }}".replace(':id', id),
                                complete: () => $(this).attr('disabled', false),
                                success: function(res) {
                                    swAlert.fire({
                                        ...res,
                                        html: res.message,
                                    }).then(() => {
                                        if (res.status) {
                                            tblLocation.ajax.reload(null, false);
                                        }
                                    });
                                }
                            });
                        }
                    });
                });
            @endcan

            @canany(['location.create', 'location.update'])
                frmLocation.submit(function(e) {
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
                                target: '#mdlLocation'
                            }).then(() => {
                                if (res.status) {
                                    mdlLocation.modal('hide')
                                    tblLocation.ajax.reload(null, false);
                                }
                            });
                        }
                    });
                });
            @endcanany
        });
    </script>
@endpush
