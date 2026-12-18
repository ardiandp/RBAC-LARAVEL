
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

        </div>

    </div>

</div>

@endsection
