@extends('layouts.guest')
@section('title', 'Login Staf')

@section('content')
<div class="login-wrap">
    <div class="login-card">
        <div class="login-head">
            <img src="{{ asset('img/ubhinus.png') }}" alt="UBHINUS">
            <p class="login-judul">Panel Staf</p>
        </div>

        <div class="login-body">
            <h2>Login Staf</h2>

            <form method="POST" action="/staf/login" novalidate id="formLogin">
                @csrf
                <div class="mb-3">
                    <div class="input-group">
                        <input type="email" name="email" id="email" class="form-control"
                               placeholder="Email (@mhs.ubhinus.ac.id / @ubhinus.ac.id)" value="{{ old('email') }}" autocomplete="username">
                        <span class="input-group-text">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="8" r="4"/>
                                <path d="M4 21c0-4 4-6 8-6s8 2 8 6"/>
                            </svg>
                        </span>
                    </div>
                    <div id="emailError" class="text-danger small mt-1 d-none"></div>
                </div>

                <div class="mb-3">
                    <div class="input-group">
                        <input type="password" name="password" id="password" class="form-control"
                               placeholder="Kata sandi" autocomplete="current-password">
                        <span class="input-group-text">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="4" y="11" width="16" height="10" rx="2"/>
                                <path d="M8 11V7a4 4 0 0 1 8 0v4"/>
                            </svg>
                        </span>
                    </div>
                    <div id="passwordError" class="text-danger small mt-1 d-none"></div>
                </div>

                @if (session('galat'))
                    <div class="alert alert-danger py-2 small mt-2 mb-0">{{ session('galat') }}</div>
                @endif

                <button type="submit" class="btn btn-primary w-100 btn-masuk">Masuk</button>
            </form>
        </div>
    </div>
</div>

<script>
    const formLogin = document.getElementById('formLogin');
    const emailInput = document.getElementById('email');
    const passwordInput = document.getElementById('password');
    const emailError = document.getElementById('emailError');
    const passwordError = document.getElementById('passwordError');

    const emailRegex = /^[a-zA-Z0-9._%+-]+@(mhs\.ubhinus\.ac\.id|ubhinus\.ac\.id)$/i;

    function validasiEmail(tampilkan = true) {
        if (!emailInput) return true;
        const val = emailInput.value.trim();
        let error = '';

        if (!val) {
            error = 'Email belum diisi.';
        } else if (!emailRegex.test(val)) {
            error = 'Format email harus @mhs.ubhinus.ac.id atau @ubhinus.ac.id.';
        }

        if (tampilkan) {
            if (error) {
                emailInput.classList.add('is-invalid');
                if (emailError) {
                    emailError.textContent = error;
                    emailError.classList.remove('d-none');
                }
            } else {
                emailInput.classList.remove('is-invalid');
                if (emailError) {
                    emailError.textContent = '';
                    emailError.classList.add('d-none');
                }
            }
        }
        return !error;
    }

    function validasiPassword(tampilkan = true) {
        if (!passwordInput) return true;
        const val = passwordInput.value;
        let error = '';

        if (!val) {
            error = 'Kata sandi belum diisi.';
        }

        if (tampilkan) {
            if (error) {
                passwordInput.classList.add('is-invalid');
                if (passwordError) {
                    passwordError.textContent = error;
                    passwordError.classList.remove('d-none');
                }
            } else {
                passwordInput.classList.remove('is-invalid');
                if (passwordError) {
                    passwordError.textContent = '';
                    passwordError.classList.add('d-none');
                }
            }
        }
        return !error;
    }

    if (emailInput) {
        emailInput.addEventListener('input', function() {
            if (emailInput.classList.contains('is-invalid')) {
                validasiEmail(true);
            }
        });
        emailInput.addEventListener('blur', function() {
            if (this.value.trim()) {
                validasiEmail(true);
            }
        });
    }

    if (passwordInput) {
        passwordInput.addEventListener('input', function() {
            if (passwordInput.classList.contains('is-invalid')) {
                validasiPassword(true);
            }
        });
    }

    if (formLogin) {
        formLogin.addEventListener('submit', function(e) {
            const okEmail = validasiEmail(true);
            const okPass = validasiPassword(true);
            if (!okEmail || !okPass) {
                e.preventDefault();
                if (!okEmail) emailInput.focus();
                else passwordInput.focus();
            }
        });
    }
</script>
        </div>
    </div>
</div>
@endsection

