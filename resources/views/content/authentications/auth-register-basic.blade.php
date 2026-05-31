@extends('layouts/blankLayout')

@section('title', 'Register Basic - Pages')

@section('page-style')
  @vite(['resources/assets/vendor/scss/pages/page-auth.scss'])
@endsection

@section('content')
  <div class="container-xxl">
    <div class="authentication-wrapper authentication-basic container-p-y">
      <div class="authentication-inner" style="max-width: 500px">

        <!-- Register Card -->
        <div class="card border-0 shadow-lg">
          <div class="card-body p-5">

            <!-- Logo -->
            <div class="text-center mb-4">
              <img src="{{ asset('assets/img/logo.png') }}" alt="SCM TEFA" width="90" class="mb-3">

              <h3 class="fw-bold mb-1 text-primary">
                TeFa APHP
              </h3>

              <p class="text-muted mb-0">
                Supply Chain Management System
              </p>
            </div>

            <!-- Welcome -->
            <div class="text-center mb-4">
              <h4 class="mb-2 fw-semibold">
                Create Account 🚀
              </h4>

              <p class="text-muted">
                Daftar akun baru untuk mengakses sistem SCM Teaching Factory
              </p>
            </div>

            <!-- Error -->
            @if ($errors->any())
              <div class="alert alert-danger">
                {{ $errors->first() }}
              </div>
            @endif

            <form id="formAuthentication" class="mb-3" action="{{ route('register.process') }}" method="POST">

              @csrf

              <!-- Unit Tefa -->
              <div class="mb-3">
                <label for="unit_tefa_id" class="form-label fw-semibold">
                  Unit Tefa
                </label>

                <div class="input-group input-group-merge">
                  <span class="input-group-text">
                    <i class="bx bx-buildings"></i>
                  </span>

                  <select class="form-select" id="unit_tefa_id" name="unit_tefa_id" required>

                    <option value="">-- Pilih Unit Tefa --</option>

                    @foreach ($unitTefa as $item)
                      <option value="{{ $item->id }}" {{ old('unit_tefa_id') == $item->id ? 'selected' : '' }}>
                        {{ $item->nama_unit }}
                      </option>
                    @endforeach

                  </select>
                </div>
              </div>

              <!-- Nama -->
              <div class="mb-3">
                <label for="name" class="form-label fw-semibold">
                  Nama
                </label>

                <div class="input-group input-group-merge">
                  <span class="input-group-text">
                    <i class="bx bx-user"></i>
                  </span>

                  <input type="text" class="form-control" id="name" name="name" placeholder="Masukkan nama"
                    value="{{ old('name') }}" required />
                </div>
              </div>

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
                    value="{{ old('email') }}" required />
                </div>
              </div>

              <!-- Role -->
              <div class="mb-3">
                <label for="role" class="form-label fw-semibold">
                  Role
                </label>

                <div class="input-group input-group-merge">
                  <span class="input-group-text">
                    <i class="bx bx-shield"></i>
                  </span>

                  <select class="form-select" id="role" name="role" required>

                    <option value="">-- Pilih Role --</option>
                    <option value="user">User</option>
                    <option value="guru">Guru</option>
                    <option value="siswa">Siswa</option>
                  </select>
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
                </div>
              </div>

              <!-- Confirm Password -->
              <div class="mb-4">
                <label class="form-label fw-semibold" for="password_confirmation">
                  Confirm Password
                </label>

                <div class="input-group input-group-merge">
                  <span class="input-group-text">
                    <i class="bx bx-lock"></i>
                  </span>

                  <input type="password" id="password_confirmation" class="form-control" name="password_confirmation"
                    placeholder="••••••••••" required />
                </div>
              </div>

              <!-- Button -->
              <button class="btn btn-primary w-100 py-2 mb-3">
                <i class="bx bx-user-plus me-1"></i>
                Register
              </button>

            </form>

            <!-- Login -->
            <div class="text-center">
              <span class="text-muted">
                Sudah punya akun?
              </span>

              <a href="{{ route('login') }}" class="fw-semibold text-primary">
                Login sekarang
              </a>
            </div>

            <!-- Footer -->
            <div class="text-center mt-4">
              <small class="text-muted">
                © {{ date('Y') }} SCM Teaching Factory
              </small>
            </div>

          </div>
        </div>
        <!-- /Register Card -->

      </div>
    </div>
  </div>

  <style>
    body {
      background: linear-gradient(135deg, #e3f2fd, #ffffff);
    }

    .card {
      border-radius: 24px;
    }

    .form-control,
    .input-group-text {
      border-radius: 12px;
    }

    .btn-primary {
      border-radius: 12px;
      font-weight: 600;
    }

    .input-group-text {
      background: #f5f5f9;
    }

    .form-control {
      padding: 12px;
    }
  </style>
@endsection
