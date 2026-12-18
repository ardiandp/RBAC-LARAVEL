
@extends('layouts.guest')

@section('title', 'Login')

@section('content')

<div class="login-box">

    <div class="login-logo">
        <b>IRNIS</b> RBAC
    </div>

    <div class="card">

        <div class="card-body login-card-body">

            <h4 class="login-box-msg">
                Sign In
            </h4>

            <p class="text-center text-secondary mb-4">
                Silakan login untuk melanjutkan.
            </p>

            @if ($errors->any())
                <div class="alert alert-danger">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST"
                  action="{{ route('login.process') }}">

                @csrf

                <div class="input-group mb-3">

                    <input type="email"
                           name="email"
                           class="form-control"
                           placeholder="Email"
                           value="{{ old('email') }}"
                           required
                           autofocus>

                    <div class="input-group-text">
                        <span class="bi bi-envelope"></span>
                    </div>

                </div>

                <div class="input-group mb-3">

                    <input type="password"
                           name="password"
                           class="form-control"
                           placeholder="Password"
                           required>

                    <div class="input-group-text">
                        <span class="bi bi-lock"></span>
                    </div>

                </div>

                <div class="row mb-3">

                    <div class="col-8">
                        <div class="form-check">

                            <input type="checkbox"
                                   name="remember"
                                   value="1"
                                   class="form-check-input"
                                   id="remember">

                            <label for="remember"
                                   class="form-check-label">
                                Remember Me
                            </label>

                        </div>
                    </div>

                </div>

                <button type="submit"
                        class="btn btn-primary w-100">
                    Login
                </button>

            </form>

@if(app()->environment('local'))
    <div class="card card-outline card-info mt-4">
        <div class="card-header">
            <h3 class="card-title">
                <i class="bi bi-person-check me-1"></i>
                Akun Demo Pengujian RBAC
            </h3>
        </div>

        <div class="card-body p-2">
            <p class="text-muted small mb-2">
                Pilih akun untuk mengisi form login secara otomatis.
            </p>

            @php
                $demoAccounts = [
                    [
                        'role' => 'Super Administrator',
                        'email' => 'admin@irnisdev.com',
                        'password' => 'Admin12345',
                    ],
                    [
                        'role' => 'Administrator',
                        'email' => 'administrator@irnisdev.com',
                        'password' => 'Administrator123',
                    ],
                    [
                        'role' => 'Operator',
                        'email' => 'operator@irnisdev.com',
                        'password' => 'Operator123',
                    ],
                    [
                        'role' => 'Viewer',
                        'email' => 'viewer@irnisdev.com',
                        'password' => 'Viewer123',
                    ],
                ];
            @endphp

            @foreach($demoAccounts as $account)
                <div class="d-flex align-items-center justify-content-between border-bottom py-2">
                    <div>
                        <strong class="d-block">
                            {{ $account['role'] }}
                        </strong>
                        <small class="text-muted">
                            {{ $account['email'] }}
                        </small>
                    </div>

                    <button
                        type="button"
                        class="btn btn-sm btn-outline-primary btn-demo-login"
                        data-email="{{ $account['email'] }}"
                        data-password="{{ $account['password'] }}"
                    >
                        Gunakan
                    </button>
                </div>
            @endforeach
        </div>
    </div>

    <script>
        document.querySelectorAll('.btn-demo-login').forEach(button => {
            button.addEventListener('click', function () {
                const emailInput = document.querySelector('input[name="email"]');
                const passwordInput = document.querySelector('input[name="password"]');

                if (emailInput && passwordInput) {
                    emailInput.value = this.dataset.email;
                    passwordInput.value = this.dataset.password;

                    emailInput.dispatchEvent(new Event('input', { bubbles: true }));
                    passwordInput.dispatchEvent(new Event('input', { bubbles: true }));
                }
            });
        });
    </script>
@endif

        </div>

    </div>

    

</div>

@endsection
