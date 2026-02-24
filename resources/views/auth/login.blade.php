<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Login - Akademika</title>
    <meta content="width=device-width, initial-scale=1.0, shrink-to-fit=no" name="viewport" />
    <link rel="icon" href="{{ asset('assets/img/kaiadmin/favicon.ico') }}" type="image/x-icon" />

    <!-- Fonts and icons -->
    <script src="{{ asset('assets/js/plugin/webfont/webfont.min.js') }}"></script>
    <script>
        WebFont.load({
            google: { families: ["Public Sans:300,400,500,600,700"] },
            custom: {
                families: [
                    "Font Awesome 5 Solid",
                    "Font Awesome 5 Regular",
                    "Font Awesome 5 Brands",
                    "simple-line-icons",
                ],
                urls: ["{{ asset('assets/css/fonts.min.css') }}"],
            },
            active: function () {
                sessionStorage.fonts = true;
            },
        });
    </script>

    <!-- CSS Files -->
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/plugins.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/kaiadmin.min.css') }}" />
    
    <style>
        body {
            background: #1a2035; /* Dark background matching KaiAdmin dark mode */
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            max-width: 400px;
            width: 100%;
            background: #1f283e;
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.2);
        }
        .login-card .card-header {
            background: transparent;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            padding: 20px;
            text-align: center;
        }
        .login-card .card-body {
            padding: 30px;
        }
        .form-control {
            background: #15192b;
            border-color: #2a3042;
            color: #ffffff;
        }
        .form-control:focus {
            background: #15192b;
            border-color: #6861ce;
            color: #ffffff;
        }
        .login-title {
            color: #ffffff;
            font-weight: 600;
            margin-bottom: 5px;
        }
        .login-subtitle {
            color: #8d94ad;
            font-size: 13px;
        }
        .form-check-label {
            color: #8d94ad;
        }
        .forgot-link {
            color: #6861ce;
            font-size: 13px;
            text-decoration: none;
        }
        .divider {
            display: flex;
            align-items: center;
            margin: 20px 0;
            color: #8d94ad;
            font-size: 13px;
        }
        .divider::before, .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: rgba(255, 255, 255, 0.1);
        }
        .divider span {
            padding: 0 10px;
        }
    </style>
</head>
<body>
    <div class="container d-flex justify-content-center">
        <div class="card login-card">
            <div class="card-header">
                <h3 class="login-title">Sign In</h3>
                <p class="login-subtitle">Welcome back to Akademika</p>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('login') }}" id="loginForm">
                    @csrf
                    
                    @if (session('status'))
                        <div class="alert alert-success p-2" style="font-size: 13px;">
                            {{ session('status') }}
                        </div>
                    @endif
                    
                    @if ($errors->any())
                        <div class="alert alert-danger p-2" style="font-size: 13px;">
                            <ul class="mb-0 ps-3">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="form-group mb-3">
                        <label for="email" class="form-label" style="color: #ffffffff">Email Address</label>
                        <input id="email" name="email" type="email" class="form-control" required  value="{{ old('email') }}">
                    </div>

                    <div class="form-group mb-3 position-relative">
                        <label for="password" class="form-label" style="color: #ffffffff">Password</label>
                        <input id="password" name="password" type="password" class="form-control" required>
                        <div class="show-password" style="position: absolute; right: 15px; top: 38px; cursor: pointer;">
                            <i class="icon-eye"></i>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="form-check p-0">
                            <input class="form-check-input" type="checkbox" id="remember" name="remember">
                            <label class="form-check-label ms-2" for="remember">Remember Me</label>
                        </div>
                        <a href="{{ route('password.request') }}" class="forgot-link">Forgot Password?</a>
                    </div>

                    <!-- Smart CAPTCHA -->
                     <div class="form-group mb-4">
                        <div id="captcha-container">
                            <!-- Google reCAPTCHA -->
                            <div class="g-recaptcha" data-sitekey="{{ env('GOOGLE_RECAPTCHA_KEY') }}" data-callback="recaptchaCallback" data-error-callback="recaptchaError"></div>
                        </div>
                        
                        <!-- Math CAPTCHA Fallback -->
                        <div id="math-captcha-container" style="display: none;">
                            <label class="form-label text-white" for="math_captcha">Security: {{ $mathCaptcha }}</label>
                            <input type="text" class="form-control" id="math_captcha" name="math_captcha" placeholder="Enter result">
                        </div>
                         @error('captcha')
                            <span class="text-danger" style="font-size: 12px; display: block; margin-top: 5px">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group mb-3 text-center">
                        <button type="submit" class="btn btn-primary w-100 fw-bold" id="submitBtn" disabled>
                            Sign In
                        </button>
                    </div>

                    <div class="text-center">
                        <span class="login-subtitle">Don't have an account? <a href="{{ route('register') }}" class="fw-bold" style="color: #6861ce;">Sign Up</a></span>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="{{ asset('assets/js/core/jquery-3.7.1.min.js') }}"></script>
    <script src="{{ asset('assets/js/core/popper.min.js') }}"></script>
    <script src="{{ asset('assets/js/core/bootstrap.min.js') }}"></script>
    <script src="https://www.google.com/recaptcha/api.js" async defer onerror="recaptchaError()"></script>
    
    <script>
        $(document).ready(function() {
            $('.show-password').click(function() {
                var input = $('#password');
                if (input.attr('type') === 'password') {
                    input.attr('type', 'text');
                    $(this).find('i').removeClass('icon-eye').addClass('icon-eye-off');
                } else {
                    input.attr('type', 'password');
                    $(this).find('i').removeClass('icon-eye-off').addClass('icon-eye');
                }
            });
        });

        // CAPTCHA Logic
        const submitBtn = document.getElementById('submitBtn');
        const mathCaptchaContainer = document.getElementById('math-captcha-container');
        const recaptchaContainer = document.getElementById('captcha-container');
        const mathInput = document.getElementById('math_captcha');

        function recaptchaCallback() {
            submitBtn.removeAttribute('disabled');
        }

        function recaptchaError() {
            console.log('reCAPTCHA fallback.');
            recaptchaContainer.style.display = 'none';
            mathCaptchaContainer.style.display = 'block';
            mathInput.required = true;
            submitBtn.removeAttribute('disabled');
        }

        setTimeout(function() {
            if (!window.grecaptcha || !window.grecaptcha.render) {
                recaptchaError();
            }
        }, 3000);
    </script>
</body>
</html>
