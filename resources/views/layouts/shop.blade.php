<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', __('messages.shop_default_title'))</title>

    <!-- Bootstrap 5 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- SweetAlert2 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- CSS Styles -->
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Crimson+Text:ital,wght@0,400;0,600;0,700;1,400;1,600;1,700&display=swap');
        @import url('https://fonts.googleapis.com/css2?family=Comic+Neue:ital,wght@0,300;0,400;0,700;1,300;1,400;1,700&display=swap');
        @import url('https://fonts.googleapis.com/css2?family=Goudy+Bookletter+1911&display=swap');
        @import url('https://fonts.googleapis.com/css2?family=Domine:wght@400..700&display=swap');
        @import url('https://fonts.googleapis.com/css2?family=Albert+Sans:ital,wght@0,100..900;1,100..900&display=swap');

        :root {
            --accent-gold: #ffc107;
            --accent-gold-dark: #d5b531;
            --bg-color: #0d1b2a;
            --text-muted: #888888;
        }

        .google-icon {
            background: linear-gradient(135deg, #4285F4 0%, #DB4437 35%, #F4B400 70%, #0F9D58 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            display: inline-block;
        }

        body {
            font-family: 'Montserrat', sans-serif;
            background-color: #ffffff;
            overflow-x: hidden;
        }

        .header-main {
            background: var(--bg-color);
            padding: 20px 0;
        }

        .brand-logo {
            font-weight: 700;
            font-size: 32px;
            color: var(--accent-gold);
            text-decoration: none;
        }

        .brand-logo span {
            color: #ffffff;
        }

        .main-nav-menu .nav-link {
            color: #ffffff;
            font-size: 15px;
            font-weight: 600;
            letter-spacing: 1px;
            padding: 10px 15px;
            transition: 0.3s;
        }

        .main-nav-menu .nav-link:hover {
            color: var(--accent-gold) !important;
        }

        body {
            padding-top: 30px;
        }

        @media (max-width: 991px) {
            body {
                padding-top: 130px;
            }
        }

        .hero-section {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            color: #333;
            min-height: calc(100vh - 30px);
            display: flex;
            align-items: center;
            padding: 40px 0;
            position: relative;
        }

        @media (max-width: 991px) {
            .hero-section {
                min-height: auto;
                padding: 60px 0;
            }
        }

        .header-icons a {
            color: #ffffff;
            font-size: 20px;
            position: relative;
            text-decoration: none;
        }

        .header-icons a:hover {
            color: var(--accent-gold);
        }

        .header-icons .badge-count {
            position: absolute;
            top: -8px;
            right: -10px;
            background-color: var(--accent-gold-dark);
            color: #fff;
            font-size: 11px;
            font-weight: bold;
            border-radius: 50%;
            width: 18px;
            height: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .btn-auth-login,
        .btn-auth-register {
            font-size: 13px;
            font-weight: 500;
            letter-spacing: 0.5px;
            padding: 2px 8px;
            border-radius: 20px;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .btn-auth-login {
            color: #ffffff;
            border: 1px solid rgba(255, 255, 255, 0.3);
            background-color: transparent;
        }

        .btn-auth-login:hover {
            color: #000;
            background-color: #000;
        }

        .btn-auth-register {
            color: #ffffff;
            border: 1px solid rgba(255, 255, 255, 0.3);
            background-color: transparent;
        }

        .btn-auth-register:hover {
            color: #000;
            color: #0d1b2a;
        }

        .hero-section {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            color: #333;
            padding: 130px 0;
            margin-top: 0px;
            position: relative;
        }

        .footer-main {
            background-color: #191919;
            color: #aaaaaa;
            font-size: 13px;
            padding-top: 60px;
            padding-bottom: 30px;
        }

        .footer-title {
            color: #ffffff;
            font-size: 14px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 25px;
        }

        .footer-links {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .footer-links li {
            margin-bottom: 10px;
        }

        .footer-links a {
            color: #aaaaaa;
            text-decoration: none;
            transition: color 0.3s;
        }

        .footer-links a:hover {
            color: var(--accent-gold);
        }

        .social-icons a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 34px;
            height: 34px;
            background-color: #252525;
            color: #fff;
            border-radius: 4px;
            margin-right: 6px;
            text-decoration: none;
        }

        .social-icons a:hover {
            background-color: var(--accent-gold);
        }

        .copyright-bar {
            background-color: #111111;
            color: #777;
            font-size: 12px;
            padding: 20px 0;
            border-top: 1px solid #222;
        }

        .custom-watch-btn {
            background-color: #111;
            border: 1px solid #111;
            color: #fff;
            border-radius: 0px;
        }

        .custom-watch-btn:hover {
            background-color: #333;
            border-color: #333;
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15) !important;
        }
    </style>
</head>

<body>
    <!-- Header -->
    @include('layouts.header')

    @guest
        @include('layouts.banner')
    @endguest
    <main>
        @yield('content')
    </main>

    @guest
        @if (!request()->routeIs('blogs.*'))
            @include('layouts.blogs')
        @endif

        @include('layouts.about')
        @include('layouts.contact')
    @endguest

    <!-- Footer -->
    @guest
        @include('layouts.footer')
    @endguest

    <!-- ========================================== -->
    <!-- GLOBAL LOGIN & REGISTER MODALS             -->
    <!-- ========================================== -->

    <!-- Login Modal -->
    <div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-sm">
                <div class="modal-header border-0 pb-0">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4 pt-0" style="font-family: 'Crimson Text', serif;">
                    <h3 class="text-center mb-4">{{ __('messages.welcome_back') }}</h3>

                    @if (session('status'))
                        <div class="alert alert-success mb-3" style="font-size: 14px;">
                            {{ session('status') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ url('/login') }}">
                        @csrf

                        <!-- Email -->
                        <div class="mb-3 text-start">
                            <label class="form-label">{{ __('messages.email_address') }}</label>
                            <input type="email" name="login-email"
                                class="form-control @error('login-email') is-invalid @enderror"
                                value="{{ old('login-email') }}" required autofocus>
                            @error('login-email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Password -->
                        <div class="mb-3 text-start">
                            <label class="form-label">{{ __('messages.password') }}</label>
                            <input type="password" name="login-password"
                                class="form-control @error('login-password') is-invalid @enderror" required>
                            @error('login-password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Remember Me & Forgot Password -->
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="form-check text-start">
                                <input type="checkbox" name="remember" class="form-check-input" id="remember">
                                <label class="form-check-label" for="remember">{{ __('messages.remember_me') }}</label>
                            </div>
                            <div>
                                <a href="#" class="text-decoration-none" style="font-size: 14px;"
                                    data-bs-toggle="modal" data-bs-target="#forgotPasswordModal"
                                    data-bs-dismiss="modal">
                                    {{ __('messages.forgot_password') }}
                                </a>
                            </div>
                        </div>
                        <div class="mt-2 mb-2">
                            <a href="{{ route('google.login') }}" class="btn btn-primary w-100 py-2">
                                <i class="fab fa-google google-icon"></i> {{ __('messages.google_btn') }}
                            </a>
                        </div>

                        <button type="submit" class="btn btn-success w-100 py-2">{{ __('messages.login') }}</button>
                    </form>

                    <div class="mt-3 text-center">
                        <a href="#" class="text-decoration-none" data-bs-toggle="modal"
                            data-bs-target="#registerModal" data-bs-dismiss="modal">
                            {{ __('messages.no_account_register') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Register Modal -->
    <div class="modal fade" id="registerModal" tabindex="-1" aria-labelledby="registerModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-sm">
                <div class="modal-header border-0 pb-0">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4 pt-0" style="font-family: 'Crimson Text', serif;">
                    <h3 class="text-center mb-4">{{ __('messages.create_account') }}</h3>

                    <form method="POST" action="{{ url('/register') }}">
                        @csrf

                        <!-- Name -->
                        <div class="mb-3 text-start">
                            <label class="form-label">{{ __('messages.full_name') }}</label>
                            <input type="text" name="name"
                                class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}"
                                required autofocus>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Email -->
                        <div class="mb-3 text-start">
                            <label class="form-label">{{ __('messages.email_address') }}</label>
                            <input type="email" name="email"
                                class="form-control @error('email') is-invalid @enderror"
                                value="{{ old('name') ? old('email') : '' }}" required>
                            @error('email')
                                @if (old('name') || old('phone'))
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @endif
                            @enderror
                        </div>

                        <!-- Phone -->
                        <div class="mb-3 text-start">
                            <label class="form-label">{{ __('messages.phone_number') }}</label>
                            <input type="text" name="phone"
                                class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone') }}"
                                required>
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Password -->
                        <div class="mb-3 text-start">
                            <label class="form-label">{{ __('messages.password') }}</label>
                            <input type="password" name="password"
                                class="form-control @error('password') is-invalid @enderror" required>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Confirm Password -->
                        <div class="mb-3 text-start">
                            <label class="form-label">{{ __('messages.confirm_password') }}</label>
                            <input type="password" name="password_confirmation" class="form-control" required>
                        </div>

                        <div class="mt-2 mb-2">
                            <a href="{{ route('google.login') }}" class="btn btn-primary w-100 py-2">
                                <i class="fab fa-google google-icon"></i> {{ __('messages.google_btn') }}
                            </a>
                        </div>

                        <button type="submit"
                            class="btn btn-success w-100 py-2">{{ __('messages.register') }}</button>
                    </form>

                    <div class="mt-3 text-center">
                        <a href="#" class="text-decoration-none" data-bs-toggle="modal"
                            data-bs-target="#loginModal" data-bs-dismiss="modal">
                            {{ __('messages.already_have_account_login') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 3. Forgot Password Modal -->
    <div class="modal fade" id="forgotPasswordModal" tabindex="-1" aria-labelledby="forgotPasswordModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-sm">
                <div class="modal-header border-0 pb-0">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4 pt-0" style="font-family: 'Crimson Text', serif;">
                    <h3 class="text-center mb-3">{{ __('messages.reset_password') }}</h3>
                    <p class="text-muted text-center mb-4" style="font-size: 14px;">
                        {{ __('messages.forgot_password_desc') }}
                    </p>

                    <!-- Session Status -->
                    @if (session('status'))
                        <div class="alert alert-success mb-3" style="font-size: 14px;">
                            {{ session('status') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('password.email') }}">
                        @csrf

                        <!-- Email Address -->
                        <div class="mb-3 text-start">
                            <label class="form-label">{{ __('messages.email_address') }}</label>
                            <input type="email" name="email"
                                class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}"
                                required autofocus>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit"
                            class="btn btn-dark w-100 py-2">{{ __('messages.email_password_reset_link') }}</button>
                    </form>

                    <div class="mt-3 text-center">
                        <a href="#" class="text-decoration-none text-dark" data-bs-toggle="modal"
                            data-bs-target="#loginModal" data-bs-dismiss="modal">
                            {{ __('messages.back_to_login') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 4. Reset Password Modal -->
    <div class="modal fade" id="resetPasswordModal" tabindex="-1" aria-labelledby="resetPasswordModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-sm">
                <div class="modal-header border-0 pb-0">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4 pt-0" style="font-family: 'Crimson Text', serif;">
                    <h3 class="text-center mb-3">Reset Password</h3>

                    @if ($errors->any() && (request()->route('token') || old('token')))
                        <div class="alert alert-danger" style="font-size: 14px;">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('password.store') }}">
                        @csrf

                        <!-- Password Reset Token -->
                        <input type="hidden" name="token"
                            value="{{ session('reset_token') ?? (request()->route('token') ?? old('token')) }}">

                        <!-- Email Address -->
                        <div class="mb-3 text-start">
                            <label class="form-label">{{ __('messages.email_address') }}</label>
                            <input type="email" name="email"
                                class="form-control @error('email') is-invalid @enderror"
                                value="{{ old('email', session('reset_email') ?? request('email')) }}" required
                                autofocus>
                        </div>

                        <!-- New Password -->
                        <div class="mb-3 text-start">
                            <label class="form-label">New Password</label>
                            <input type="password" name="password"
                                class="form-control @error('password') is-invalid @enderror" required>
                        </div>

                        <!-- Confirm Password -->
                        <div class="mb-3 text-start">
                            <label class="form-label">{{ __('messages.confirm_password') }}</label>
                            <input type="password" name="password_confirmation" class="form-control" required>
                        </div>

                        <button type="submit" class="btn btn-dark w-100 py-2">
                            Update Password
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS Bundle CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {

        @if (
            $errors->has('name') ||
                $errors->has('phone') ||
                $errors->has('password_confirmation') ||
                ($errors->has('password') && !old('token')) ||
                ($errors->has('email') && (old('name') || old('phone'))))
            @if (!$errors->has('login-email') && !$errors->has('login-password'))
                var registerModal = new bootstrap.Modal(document.getElementById('registerModal'));
                registerModal.show();
            @endif
        @endif

        @if ($errors->has('login-email') || $errors->has('login-password') || session('status') === __('passwords.reset'))
            var loginModal = new bootstrap.Modal(document.getElementById('loginModal'));
            loginModal.show();
        @elseif (session('status') || ($errors->has('email') && !old('name') && !old('login-email')))
            var forgotPasswordModal = new bootstrap.Modal(document.getElementById('forgotPasswordModal'));
            forgotPasswordModal.show();
        @endif

        const forgotModalEl = document.getElementById('forgotPasswordModal');
        const resetModalEl = document.getElementById('resetPasswordModal');

        @if (session('reset_token') || request()->route('token') || ($errors->has('password') && old('token')))
            if (resetModalEl) {
                if (forgotModalEl) {
                    const existingForgot = bootstrap.Modal.getInstance(forgotModalEl);
                    if (existingForgot) {
                        existingForgot.hide();
                    }
                }

                const resetModal = bootstrap.Modal.getOrCreateInstance(resetModalEl);
                resetModal.show();
            }
        @endif
        });

        // const allModals = document.querySelectorAll('.modal');
        // allModals.forEach(modal => {
        //     let isXClicked = false;

        //     const closeButtons = modal.querySelectorAll('[data-bs-dismiss="modal"]');
        //     closeButtons.forEach(btn => {
        //         btn.addEventListener('click', function() {
        //             if (this.hasAttribute('data-bs-target')) {
        //                 isXClicked = false;
        //             } else {
        //                 isXClicked = true;
        //             }
        //         });
        //     });

        //     modal.addEventListener('hidden.bs.modal', function() {
        //         if (window.location.pathname.includes('/cart') || window.location.pathname.includes(
        //                 '/checkout')) {
        //             return;
        //         }

        //         if (isXClicked) {
        //             window.location.href = "{{ route('shop.index') }}";
        //         }
        //     });
        // });
    </script>
</body>

</html>