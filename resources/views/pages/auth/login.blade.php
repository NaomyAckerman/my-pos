@extends('layouts.blank')

@section('title', 'Login')

@section('content')
    <div class="container-xxl">
        <div class="authentication-wrapper authentication-basic container-p-y">
            <div class="authentication-inner">
                <div class="card px-sm-6 px-0">
                    <div class="card-body">
                        <div class="app-brand justify-content-center">
                            <div class="avatar avatar-lg d-flex justify-content-center align-items-center me-3 rounded-5 bg-gradient-tw text-white">
                                <i class="ti ti-shopping-cart fs-3"></i>
                            </div>
                            <span class="app-brand-text demo text-heading fw-bold d-flex flex-column align-items-center justify-content-center">
                                <span class="text-uppercase text-primary-emphasis">{{ config('app.name') }}</span>
                            </span>
                        </div>
                        <h4 class="mb-1">Welcome! 👋</h4>
                        <p class="mb-6">Please sign-in to your account</p>

                        @if ($errors->has('auth'))
                            <div class="alert alert-danger">
                                {{ $errors->first('auth') }}
                            </div>
                        @endif

                        <form id="frmLogin" action="{{ route('auth.login-process') }}" method="POST">
                            @csrf
                            <div class="mb-4">
                                <label for="email" class="form-label">Email</label>
                                <input id="email" name="email" type="text" class="form-control" placeholder="nama@gmail.com" autofocus />
                            </div>
                            <div class="mb-4 form-password-toggle">
                                <label class="form-label" for="password">Password</label>
                                <div class="input-group input-group-merge">
                                    <input id="password" name="password" type="password" class="form-control"
                                        placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
                                    />
                                    <span class="input-group-text cursor-pointer" id="password">
                                        <i class="icon-base bx bx-hide"></i>
                                    </span>
                                </div>
                            </div>
                            <div class="mb-4">
                                <div class="d-flex justify-content-between">
                                    <div class="form-check mb-0">
                                        <input id="remember" name="remember" type="checkbox" class="form-check-input" />
                                        <label class="form-check-label" for="remember">Remember Me</label>
                                    </div>
                                </div>
                            </div>
                            <button class="btn btn-primary bg-gradient-tw d-grid w-100 notiflix-block" type="submit">Log In</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('style')
    <link rel="stylesheet" href="{{ asset('css/pages/page-auth.css') }}" />
@endpush

@push('script')
    <script>
        $(document).ready(function() {
            $('#frmLogin').submit(function(e) {
                $(this).find('[type=submit]').attr('disabled', true)
            });
        });
    </script>
@endpush
