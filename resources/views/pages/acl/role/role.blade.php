@extends('layouts.app')

@section('title', 'Group')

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
                <li class="breadcrumb-item text-primary fw-bold active">Group</li>
            </ol>
        </nav>

        <div class="row g-6">
            @foreach ($roles as $role)
                <div class="col-xl-4 col-lg-6 col-md-6">
                    <div class="card card-border-shadow-primary">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <div class="d-flex align-items-center">
                                    <div class="avatar me-4">
                                        <span class="avatar-initial rounded" style="background-color: {{ $role->color }}">
                                            <i class="text-center icon-sm ti {{ $role->icon ?? 'ti-question-mark' }}"></i>
                                        </span>
                                    </div>
                                    <h6 class="fw-normal mb-0 text-body">Total {{ count($role->users) }} users</h6>
                                </div>
                                <ul class="list-unstyled d-flex align-items-center avatar-group mb-0">
                                    @if ($role->users->isNotEmpty())
                                        @php
                                            $users = $role->users->take(4);
                                            $total_user = $role->users->count();
                                            $extra_user = $total_user - 4;
                                        @endphp
                                        @foreach ($users as $user)
                                            <li data-bs-toggle="tooltip" data-popup="tooltip-custom" data-bs-placement="top" title="{{ $user->name }}"
                                                class="avatar pull-up"
                                            >
                                                <img class="rounded-circle bg-primary" src="{{ asset('img/avatars/default-user.png') }}" alt="Avatar" />
                                            </li>
                                        @endforeach
                                        @if ($total_user > 4)
                                            <li class="avatar">
                                                <span class="avatar-initial rounded-circle pull-up" data-bs-toggle="tooltip" data-bs-placement="bottom"
                                                    data-bs-original-title="{{ $extra_user }} more"
                                                >+{{ $extra_user }}</span>
                                            </li>
                                        @endif
                                    @else
                                        <li class="avatar">
                                            <span class="avatar-initial rounded-circle pull-up" data-bs-toggle="tooltip" data-bs-placement="bottom"
                                                data-bs-original-title="No Data"
                                            >0</span>
                                        </li>
                                    @endif
                                </ul>
                            </div>
                            <div class="d-flex justify-content-between align-items-end">
                                <div class="role-heading">
                                    <div class="mb-2">
                                        <h5 class="lh-1 m-0">{{ $role->alias }}</h5>
                                        <small>kode : <span class="text-primary">{{ $role->name }}</span></small>
                                    </div>
                                    @canany(['role.update', 'role.delete', 'role-assign.view'])
                                        <div class="d-flex gap-2">
                                            @can('role.delete')
                                                <button type="button" data-id="{{ $role->id }}" class="btnDel btn btn-sm btn-icon btn-danger">
                                                    <i class="ti ti-trash text-white"></i>
                                                </button>
                                            @endcan
                                            @can('role.update')
                                                <a href="{{ route('acl.role.edit', ['role' => $role->id]) }}" class="btn btn-sm btn-icon btn-warning">
                                                    <i class="ti ti-edit text-white"></i>
                                                </a>
                                            @endcan
                                            @can('role-assign.view')
                                                <a href="{{ route('acl.role.user', ['role' => $role->id]) }}" class="btn btn-sm btn-icon btn-primary">
                                                    <i class="ti ti-users text-white"></i>
                                                </a>
                                            @endcan
                                        </div>
                                    @endcanany
                                </div>
                                <a href="javascript:void(0);" class="clip" data-clipboard-text="{{ $role->name }}">
                                    <i class="icon-base ti ti-copy text-body-secondary"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
            @can('role.create')
                <div class="col-xl-4 col-lg-6 col-md-6">
                    <div class="card h-100">
                        <div class="row h-100">
                            <div class="col-sm-5">
                                <div class="d-flex align-items-end h-100 justify-content-center mt-sm-0 mt-4 ps-6">
                                    <img src="{{ asset('img/illustrations/lady-with-laptop-light.png') }}" class="img-fluid" alt="Image" width="120" />
                                </div>
                            </div>
                            <div class="col-sm-7">
                                <div class="card-body text-sm-end text-center ps-sm-0">
                                    <a href="{{ route('acl.role.create') }}" class="btn btn-primary bg-gradient-tw mb-4 text-nowrap add-new-role">
                                        Tambah Data
                                    </a>
                                    <p class="mb-0">
                                        Tambahkan group baru, <br />
                                        jika belum ada.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endcan
        </div>
    </div>
@endsection

@push('style')
    <link rel="stylesheet" href="{{ asset('libs/notyf/notyf.css') }}" />
@endpush

@push('script')
    <script src="{{ asset('libs/clipboard/clipboard.js') }}"></script>
    <script src="{{ asset('libs/notyf/notyf.js') }}"></script>
    <script>
        $(document).ready(function() {
            const notyf = new Notyf(config.notyfOptions);
            const clip = new ClipboardJS('.clip');
            clip.on('success', function(e) {
                e.clearSelection();
                notyf.open({
                    type: 'success',
                    message: 'Copied to Clipboard!!'
                });
            });

            @can('role.delete')
                $(document).on('click', '.btnDel', function() {
                    const id = $(this).data('id')
                    swAlert.fire({
                        title: 'Are you sure?',
                        html: 'You cannot recover deleted data!',
                        icon: "warning",
                        showDenyButton: true,
                    }).then(({
                        isConfirmed
                    }) => {
                        if (isConfirmed) {
                            $(this).attr('disabled', true)
                            $.ajax({
                                type: "DELETE",
                                url: "{{ route('acl.role.destroy', ['role' => ':id']) }}".replace(':id', id),
                                complete: () => $(this).attr('disabled', false),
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
                        }
                    });
                });
            @endcan
        });
    </script>
@endpush
