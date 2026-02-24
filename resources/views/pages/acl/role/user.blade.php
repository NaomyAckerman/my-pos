@extends('layouts.app')

@section('title', 'User')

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
                <li class="breadcrumb-item">
                    <a href="{{ route('acl.role.index') }}">Group</a>
                </li>
                <li class="breadcrumb-item text-primary fw-bold active">User</li>
            </ol>
        </nav>

        <div class="row g-6">
            <div class="col-md-7">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center py-4 border-bottom">
                        <div>
                            <h5 class="card-title m-0">
                                <i class="ti ti-users icon-lg me-1 text-primary"></i> User
                            </h5>
                            <p class="card-subtitle text-nowrap"><span id="countData">0</span> user terdaftar</p>
                        </div>
                        @can('role-assign.delete')
                            <div class="d-flex gap-3">
                                <button id="btnDel" class="btn btn-danger" style="display: none;">Hapus</button>
                            </div>
                        @elsecan('role-assign.view')
                            <small>Terakhir Update : {{ date('Y-m-d H:i') }}</small>
                        @endcan
                    </div>
                    <div class="card-body px-3 pt-1">
                        <div class="table-responsive">
                            <table id="tblUserAssigned" class="table table-bordered text-nowrap">
                                <thead class="table-dark">
                                    <tr>
                                        @can('role-assign.delete')
                                            <th></th>
                                        @endcan
                                        <th>User</th>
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
            <div class="col-md-5">
                <div class="card">
                    <div class="card-body">
                        <div class="bg-label-primary rounded-3 text-center mb-4 pt-6">
                            <img class="img-fluid" src="{{ asset('img/illustrations/sitting-girl-with-laptop.png') }}" alt="Card girl image"
                                style="width: 52%;"
                            >
                        </div>
                        <h5 class="mb-2">{{ $role->alias }}</h5>
                        <p>
                            Ikhtisar ini menampilkan pengguna yang terkait dengan group yang dipilih. Semua hak akses yang ditentukan untuk group tersebut
                            secara otomatis diterapkan kepada mereka.
                        </p>
                        <div class="row mb-4 g-3">
                            <div class="col-6">
                                <div class="d-flex align-items-center">
                                    <div class="avatar flex-shrink-0 me-3">
                                        <span class="avatar-initial rounded bg-label-primary">
                                            <i class="ti ti-shield-check icon-md"></i>
                                        </span>
                                    </div>
                                    <div>
                                        <h6 class="mb-0 text-nowrap">{{ $features->count() }}</h6>
                                        <small>Hak Akses</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="d-flex align-items-center">
                                    <div class="avatar flex-shrink-0 me-3">
                                        <span class="avatar-initial rounded bg-label-primary">
                                            <i class="ti ti-user icon-md"></i>
                                        </span>
                                    </div>
                                    <div>
                                        <h6 class="mb-0 text-nowrap" id="assignedCount">0</h6>
                                        <small>Terdaftar</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @can('role-assign.create')
                            <div class="col-12 text-center">
                                <button id="btnAdd" class="btn btn-primary bg-gradient-tw w-100 d-grid">Daftarkan User</button>
                            </div>
                        @endcan
                    </div>
                </div>
            </div>
            @foreach ($features as $row)
                <div class="col-md-3">
                    <div class="card">
                        <div class="card-body">
                            <div class="doc-example">
                                <label class="switch switch-square mb-5" style="cursor: text">
                                    <span class="switch-label">{{ $row->name }}</span>
                                </label>
                                <div class="tab-content doc-example-content rounded border-primary p-4" data-label="Hak Akses">
                                    <div class="row row-gap-3">
                                        @foreach (['create', 'view', 'update', 'delete'] as $action)
                                            @php
                                                $permission_name = "{$row->code}.{$action}";
                                            @endphp
                                            <div class="col-md-6">
                                                <div class="form-check form-check-primary m-0">
                                                    <input type="checkbox" class="form-check-input permission-checkbox" disabled
                                                        @checked($role->permissions->contains('name', $permission_name))
                                                    />
                                                    <label class="form-check-label">{{ ucfirst($action) }}</label>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    @can('role-assign.create')
        {{-- Modal --}}
        <div class="modal fade" id="mdlUser" tabindex="-1">
            <div class="modal-dialog modal-xl" role="document">
                <div class="modal-content">
                    <div class="modal-header justify-content-between">
                        <h5 class="modal-title" id="title">Modal title</h5>
                        <div>
                            <button id="btnSubmit" type="button" class="btn btn-primary bg-gradient-tw" style="display: none">Submit</button>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="table-responsive">
                            <table id="tblUser" class="table table-bordered text-nowrap">
                                <thead class="table-dark">
                                    <tr>
                                        <th></th>
                                        <th>User</th>
                                        <th>Status</th>
                                        <th>Tanggal Dibuat</th>
                                    </tr>
                                </thead>
                                <tbody class="table-border-bottom-0">
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary bg-gradient-secondary" data-bs-dismiss="modal">Batal</button>
                    </div>
                </div>
            </div>
        </div>
    @endcan
@endsection

@push('style')
    <link rel="stylesheet" href="{{ asset('libs/datatables-bs5/datatables.bootstrap5.css') }}" />
    <link rel="stylesheet" href="{{ asset('libs/datatables-responsive-bs5/responsive.bootstrap5.css') }}" />
    <link rel="stylesheet" href="{{ asset('libs/datatables-buttons-bs5/buttons.bootstrap5.css') }}" />
    <link rel="stylesheet" href="{{ asset('libs/datatables-select-bs5/select.bootstrap5.css') }}" />
@endpush

@push('script')
    <script src="{{ asset('libs/datatables-bs5/datatables-bootstrap5.js') }}"></script>
    <script>
        $(document).ready(function() {
            const tblUserAssigned = new DataTable('#tblUserAssigned', {
                ajax: {
                    url: `{{ route('acl.role.user.dt', ['role' => ':id']) }}`.replace(':id', '{{ $role->id }}'),
                    data: (d) => {
                        d.assigned = true;
                    }
                },
                ...config.dtOptions,
                serverSide: false,
                pageLength: 5,
                @can('role-assign.delete')
                    select: {
                        style: 'multi',
                    },
                    columnDefs: [{
                        targets: 0,
                        searchable: !1,
                        orderable: !1,
                        render: function() {
                            return '<input type="checkbox" class="dt-checkboxes form-check-input">'
                        },
                        checkboxes: {
                            selectRow: !0,
                            selectAllRender: '<input type="checkbox" class="form-check-input">'
                        }
                    }],
                @endcan
                columns: [
                    @can('role-assign.delete')
                        {
                            data: "id",
                            orderable: !1,
                            render: DataTable.render.select()
                        },
                    @endcan {
                        data: 'name'
                    },
                    {
                        data: 'is_active'
                    },
                    {
                        data: 'created_at'
                    }
                ],
            });

            tblUserAssigned.on('xhr.dt', function(_, _, res) {
                const rows = res.data;
                const totalRecord = res.data.length;
                $('#countData').text(totalRecord);
                $('#assignedCount').html(rows.length)
            });

            @can('role-assign.delete')
                tblUserAssigned.on('select deselect', function() {
                    const selected = tblUserAssigned.rows({
                        selected: true
                    }).data().toArray();

                    $('#btnDel').hide()
                    if (selected.length) {
                        $('#btnDel').show()
                    }
                });

                $('#btnDel').click(function(e) {
                    e.preventDefault();
                    const ids = tblUserAssigned
                        .rows({
                            selected: true
                        })
                        .data()
                        .toArray()
                        .map(item => item.id);
                    const data = new FormData()
                    data.append('ids', JSON.stringify(ids));
                    $(this).attr('disabled', true)
                    $.ajax({
                        type: "POST",
                        url: "{{ route('acl.role.user.destroy', ['role' => $role->id]) }}",
                        data,
                        dataType: "json",
                        processData: false,
                        contentType: false,
                        complete: () => $(this).attr('disabled', false),
                        success: function(res) {
                            swAlert.fire({
                                ...res,
                                html: res.message,
                            }).then(() => {
                                if (res.status) {
                                    tblUser.ajax.reload();
                                    tblUserAssigned.ajax.reload();
                                    $('#btnDel').hide()
                                }
                            });
                        }
                    });
                });
            @endcan


            @can('role-assign.create')
                const mdlUser = $('#mdlUser');

                const tblUser = new DataTable('#tblUser', {
                    ajax: {
                        url: `{{ route('acl.role.user.dt', ['role' => ':id']) }}`.replace(':id', '{{ $role->id }}'),
                        data: (d) => {
                            d.assigned = false;
                        }
                    },
                    ...config.dtOptions,
                    serverSide: false,
                    select: {
                        style: 'multi',
                    },
                    columnDefs: [{
                        targets: 0,
                        searchable: !1,
                        orderable: !1,
                        render: function() {
                            return '<input type="checkbox" class="dt-checkboxes form-check-input">'
                        },
                        checkboxes: {
                            selectRow: !0,
                            selectAllRender: '<input type="checkbox" class="form-check-input">'
                        }
                    }],
                    columns: [{
                            data: "id",
                            orderable: !1,
                            render: DataTable.render.select()
                        },
                        {
                            data: 'name'
                        },
                        {
                            data: 'is_active'
                        },
                        {
                            data: 'created_at'
                        }
                    ],
                });

                mdlUser.on('shown.bs.modal', function() {
                    tblUser.draw();
                });

                mdlUser.on('hidden.bs.modal', function() {
                    tblUser.rows().deselect()
                });

                $('#btnAdd').click(function(e) {
                    e.preventDefault();
                    mdlUser.modal('show')
                    mdlUser.find('#title').html('Daftarkan User')
                });

                tblUser.on('select deselect', function() {
                    const selected = tblUser.rows({
                        selected: true
                    }).data().toArray();

                    $('#btnSubmit').hide()
                    if (selected.length) {
                        $('#btnSubmit').show()
                    }
                });

                $('#btnSubmit').click(function(e) {
                    e.preventDefault();
                    const ids = tblUser
                        .rows({
                            selected: true
                        })
                        .data()
                        .toArray()
                        .map(item => item.id);
                    const data = new FormData()
                    data.append('ids', JSON.stringify(ids));
                    $(this).attr('disabled', true)
                    $.ajax({
                        type: "POST",
                        url: "{{ route('acl.role.user.store', ['role' => $role->id]) }}",
                        data,
                        dataType: "json",
                        processData: false,
                        contentType: false,
                        complete: () => $(this).attr('disabled', false),
                        success: function(res) {
                            swAlert.fire({
                                ...res,
                                html: res.message,
                                target: '#mdlUser'
                            }).then(() => {
                                if (res.status) {
                                    tblUser.ajax.reload();
                                    tblUserAssigned.ajax.reload();
                                    $('#btnSubmit').hide()
                                }
                            });
                        }
                    });
                });
            @endcan
        });
    </script>
@endpush
