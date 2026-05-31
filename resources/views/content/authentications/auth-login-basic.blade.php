@extends('layouts/blankLayout')

@section('title', 'Login Basic - Pages')

@section('page-style')
  @vite(['resources/assets/vendor/scss/pages/page-auth.scss'])
@endsection

@section('content')
  <div class="container-xxl">
    <div class="authentication-wrapper authentication-basic container-p-y">
      <div class="authentication-inner" style="max-width: 450px">
        <!-- Login Card -->
        <div class="card border-0 shadow-lg">
          <div class="card-body p-5">

            <!-- Logo -->
            <div class="text-center mb-4">
              <img src="{{ asset('assets/img/logo.png') }}" alt="SCM TEFA" width="90" class="mb-3">

              <h3 class="fw-bold mb-1 text-primary">
                SCM Teaching Factory
              </h3>

              <p class="text-muted mb-0">
                Supply Chain Management System
              </p>
            </div>

            <!-- Welcome -->
            <div class="text-center mb-4">
              <h4 class="mb-2 fw-semibold">
                Welcome Back 👋
              </h4>

              <p class="text-muted">
                Login untuk mengakses sistem SCM Teaching Factory
              </p>
            </div>

            <!-- Form -->
            @if ($errors->any())
              <div class="alert alert-danger">
                {{ $errors->first() }}
              </div>
            @endif

            <form id="formAuthentication" action="{{ route('login.process') }}" method="POST">

              @csrf

              <!-- Email -->
              <div class="mb-3">
                <label for="email" class="form-label fw-semibold">
                  Email
                </label>

                <div class="input-group input-group-merge">
                  <span class="input-group-text">
                    <i class="bx bx-envelope"></i>
                  </span>

                  <input type="email" class="form-control" id="email" name="email" placeholder="Masukkan email"
                    value="{{ old('email') }}" required autofocus />
                </div>
              </div>

              <!-- Password -->
              <div class="mb-3">
                <label class="form-label fw-semibold" for="password">
                  Password
                </label>

                <div class="input-group input-group-merge">
                  <span class="input-group-text">
                    <i class="bx bx-lock-alt"></i>
                  </span>

                  <input type="password" id="password" class="form-control" name="password" placeholder="••••••••••"
                    required />

                  <span class="input-group-text cursor-pointer">
                    <i class="bx bx-hide"></i>
                  </span>
                </div>
              </div>

              <!-- Remember -->
              <div class="d-flex justify-content-between align-items-center mb-4">

                <div class="form-check">
                  <input class="form-check-input" type="checkbox" id="remember-me" name="remember">

                  <label class="form-check-label" for="remember-me">
                    Remember Me
                  </label>
                </div>

                <a href="{{ route('register') }}" class="text-primary fw-semibold">
                  Register Account
                </a>
              </div>

              <!-- Button -->
              <button class="btn btn-primary w-100 py-2 mb-3" type="submit">
                <i class="bx bx-log-in-circle me-1"></i>
                Login
              </button>

            </form>

            <!-- Footer -->
            <div class="text-center mt-4">
              <small class="text-muted">
                © {{ date('Y') }} SCM Teaching Factory
              </small>
            </div>

          </div>
        </div>
        <!-- /Login Card -->
      </div>
    </div>
  </div>
@endsection
