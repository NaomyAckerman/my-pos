@extends('layouts.app')

@section('title', 'Edit Group')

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
                <li class="breadcrumb-item text-primary fw-bold active">Edit Data</li>
            </ol>
        </nav>

        <form id="frmRole" action="{{ route('acl.role.update', ['role' => $role->id]) }}" method="POST">
            @method('put')
            <div class="card mb-5">
                <div class="card-header d-flex justify-content-between align-items-center py-4 border-bottom">
                    <h5 class="card-title m-0">
                        <i class="ti ti-edit icon-lg me-1 text-primary"></i> Edit Data
                    </h5>
                </div>
                <div class="card-body pt-3">
                    <div class="alert alert-solid-warning" role="alert">
                        <span>
                            <span class="alert-heading mb-1 h5">Peringatan</span><br>
                            <span class="mb-0 p">
                                Dengan mengedit nama group, Anda mungkin merusak fungsionalitas peran sistem. Harap pastikan Anda benar-benar yakin
                                sebelum melanjutkan.
                            </span>
                        </span>
                    </div>
                    <div class="row mb-4">
                        <div class="col-md-6 col-lg-3">
                            <div>
                                <label for="alias" class="form-label">
                                    Nama <span class="text-danger">*</span>
                                </label>
                                <input id="alias" name="alias" type="text" class="form-control" placeholder="Masukkan nama"
                                    value="{{ $role->alias }}"
                                />
                                <small class="form-text text-danger" data-field="name"></small>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-3">
                            <div>
                                <label for="name" class="form-label">
                                    Kode <span class="text-danger">*</span>
                                </label>
                                <input id="name" name="name" type="text" class="form-control input-lower" placeholder="Masukkan kode"
                                    value="{{ $role->name }}"
                                />
                                <small class="form-text text-danger" data-field="alias"></small>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-3">
                            <div>
                                <label for="icon" class="form-label">Icon</label>
                                <input id="icon" name="icon" type="text" class="form-control" placeholder="Masukkan icon"
                                    value="{{ $role->icon }}"
                                />
                                <small class="form-text text-danger" data-field="icon"></small>
                                <div class="form-text">
                                    Reference : <a href="https://tabler.io/icons" target="_blank">table.io/icon</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-3">
                            <div>
                                <label for="color" class="form-label">Warna</label>
                                <input
                                    id="color"
                                    name="color"
                                    type="color"
                                    class="form-control"
                                    style="height: 40px"
                                    placeholder="Pilih warna"
                                    value="{{ $role->color }}"
                                />
                                <small class="form-text text-danger" data-field="color"></small>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex gap-3 justify-content-end">
                        <a href="{{ route('acl.role.index') }}" class="btn btn-secondary bg-gradient-secondary">Batal</a>
                        <button class="btn btn-primary bg-gradient-tw" type="submit">Submit</button>
                    </div>
                </div>
            </div>

            <div class="row g-6">
                @foreach ($features as $feature)
                    <div class="col-md-3">
                        <div class="card">
                            <div class="card-body">
                                <div class="doc-example">
                                    @php
                                        $has_permission = $role->permissions->contains(function ($p) use ($feature) {
                                            return str_starts_with($p->name, $feature->code . '.');
                                        });
                                    @endphp
                                    <label class="switch switch-square mb-5">
                                        <input type="checkbox" class="switch-input feature-toggle" @checked($has_permission) />
                                        <span class="switch-toggle-slider">
                                            <span class="switch-on"><i class="icon-base bx bx-check"></i></span>
                                            <span class="switch-off"><i class="icon-base bx bx-x"></i></span>
                                        </span>
                                        <span class="switch-label">{{ $feature->name }}</span>
                                    </label>
                                    <div class="tab-content doc-example-content rounded border-primary p-4" data-label="Hak Akses">
                                        <div class="row row-gap-3">
                                            @foreach (['create', 'view', 'update', 'delete'] as $action)
                                                @php
                                                    $checkbox_id = "{$feature->code}_{$action}";
                                                    $permission_name = "{$feature->code}.{$action}";
                                                @endphp
                                                <div class="col-md-6">
                                                    <div class="form-check form-check-primary m-0">
                                                        <input id="{{ $checkbox_id }}" name="permissions[{{ $feature->code }}][]" type="checkbox"
                                                            value="{{ $action }}" class="form-check-input permission-checkbox"
                                                            @checked($role->permissions->contains('name', $permission_name))
                                                        />
                                                        <label class="form-check-label" for="{{ $checkbox_id }}"">{{ ucfirst($action) }}</label>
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
        </form>
    </div>
@endsection

@push('style')
@endpush

@push('script')
    <script>
        $(document).ready(function() {
            const frmRole = $('#frmRole');

            // Toggle feature → ceklist semua action
            $('.feature-toggle').on('change', function() {
                const card = $(this).closest('.card');
                const checked = $(this).prop('checked');
                card.find('.permission-checkbox').prop('checked', checked);
            });

            // Jika salah satu action dicentang → switch otomatis ON
            // Jika semua action dilepas → switch OFF
            $('.permission-checkbox').on('change', function() {
                const card = $(this).closest('.card');
                const allChecks = card.find('.permission-checkbox');
                const featureToggle = card.find('.feature-toggle');
                // Jika minimal satu checklist disebut → switch ON
                if (allChecks.is(':checked')) {
                    featureToggle.prop('checked', true);
                } else {
                    featureToggle.prop('checked', false);
                }
            });

            frmRole.submit(function(e) {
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
                                location.href = `{{ route('acl.role.index') }}`
                            }
                        });
                    }
                });
            });
        });
    </script>
@endpush
