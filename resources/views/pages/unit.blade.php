@extends('layouts.app')

@section('title', 'Satuan')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <nav class="card mb-4">
            <ol class="breadcrumb px-7 py-3 my-0">
                <li class="breadcrumb-item">
                    <a href="{{ route('dashboard') }}">Data Management</a>
                </li>
                <li class="breadcrumb-item text-primary fw-bold active">Satuan</li>
            </ol>
        </nav>

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center py-4 border-bottom">
                <div>
                    <h5 class="card-title m-0">
                        <i class="ti ti-folder icon-lg me-1 text-primary"></i> Satuan
                    </h5>
                    <p class="card-subtitle text-nowrap"><span id="countData">0</span> satuan terdaftar</p>
                </div>
                @can('unit.create')
                    <div>
                        <button id="btnAdd" class="btn btn-primary bg-gradient-tw">Tambah Data</button>
                    </div>
                @elsecan('unit.view')
                    <small>Terakhir Update : {{ date('Y-m-d H:i') }}</small>
                @endcan
            </div>
            <div class="card-body px-3 pt-1">
                <div class="table-responsive">
                    <table id="tblUnit" class="table table-hover table-bordered text-nowrap">
                        <thead class="table-dark">
                            <tr>
                                @canany(['unit.delete', 'unit.update'])
                                    <th class="no-sort">Aksi</th>
                                @endcanany
                                <th>Nama</th>
                                <th>Simbol</th>
                                <th>Produk</th>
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

    @canany(['unit.create', 'unit.update'])
        {{-- Modal --}}
        <div class="modal fade" id="mdlUnit" tabindex="-1">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <form id="frmUnit" action="" method="POST">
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
                                        <label for="symbol" class="form-label">
                                            Simbol <span class="text-danger">*</span>
                                        </label>
                                        <input id="symbol" name="symbol" type="text" class="form-control" placeholder="Masukkan simbol" />
                                        <small class="form-text text-danger" data-field="symbol"></small>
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
@endpush

@push('script')
    <script src="{{ asset('libs/datatables-bs5/datatables-bootstrap5.js') }}"></script>
    <script>
        $(document).ready(function() {
            const mdlUnit = $('#mdlUnit');
            const frmUnit = $('#frmUnit');

            const tblUnit = new DataTable('#tblUnit', {
                ajax: {
                    url: `{{ route('unit.dt') }}`,
                    data: (d) => {}
                },
                ...config.dtOptions,
                serverSide: false,
                columns: [
                    @canany(['unit.delete', 'unit.update'])
                        {
                            data: 'action'
                        },
                    @endcanany {
                        data: 'name'
                    },
                    {
                        data: 'symbol'
                    },
                    {
                        data: 'total_product'
                    },
                    {
                        data: 'created_at'
                    }
                ],
            });
            tblUnit.on('xhr.dt', function(_, _, res) {
                const totalRecord = res.data.length;
                $('#countData').text(totalRecord);
            });

            mdlUnit.on('shown.bs.modal', function() {});

            mdlUnit.on('hidden.bs.modal', function() {
                frmUnit.trigger('reset')
                jqError(`#${frmUnit.attr('id')}`, []);
            });

            @can('unit.create')
                $('#btnAdd').click(function(e) {
                    e.preventDefault();
                    mdlUnit.modal('show')
                    mdlUnit.find('#title').html('Tambah Data')
                    frmUnit.attr('action', `{{ route('unit.store') }}`)
                    frmUnit.find('[name=_method]').val('POST')
                });
            @endcan

            @can('unit.update')
                $(document).on('click', '.btnEdit', function() {
                    const row = $(this).data('row')
                    mdlUnit.modal('show')
                    mdlUnit.find('#title').html('Edit Data')
                    frmUnit.attr('action', "{{ route('unit.update', ['unit' => ':id']) }}".replace(':id', row.id))
                    frmUnit.find('[name=_method]').val('PUT')
                    $('[name=name]').val(row.name)
                    $('[name=symbol]').val(row.symbol)
                });
            @endcan

            @can('unit.delete')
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
                                url: "{{ route('unit.destroy', ['unit' => ':id']) }}".replace(':id', id),
                                complete: () => $(this).attr('disabled', false),
                                success: function(res) {
                                    swAlert.fire({
                                        ...res,
                                        html: res.message,
                                    }).then(() => {
                                        if (res.status) {
                                            tblUnit.ajax.reload(null, false);
                                        }
                                    });
                                }
                            });
                        }
                    });
                });
            @endcan

            @canany(['unit.create', 'unit.update'])
                frmUnit.submit(function(e) {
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
                                target: '#mdlUnit'
                            }).then(() => {
                                if (res.status) {
                                    mdlUnit.modal('hide')
                                    tblUnit.ajax.reload(null, false);
                                }
                            });
                        }
                    });
                });
            @endcanany
        });
    </script>
@endpush
