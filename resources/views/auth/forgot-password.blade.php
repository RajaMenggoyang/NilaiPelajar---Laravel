<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Forgot Password - Akademika</title>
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
            background: #1a2035;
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
    </style>
</head>
<body>
    <div class="container d-flex justify-content-center">
        <div class="card login-card">
            <div class="card-header">
                <h3 class="login-title">Forgot Password</h3>
                <p class="login-subtitle">Enter your email to receive a reset link</p>
            </div>
            <div class="card-body">
                @if (session('status'))
                    <div class="alert alert-success p-2" style="font-size: 13px;">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('password.email') }}">
                    @csrf
                    
                    @if ($errors->any())
                        <div class="alert alert-danger p-2" style="font-size: 13px;">
                            <ul class="mb-0 ps-3">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="form-group mb-4">
                        <label for="email" class="form-label" style="color: #ffffffff">Email Address</label>
                        <input id="email" name="email" type="email" class="form-control" required value="{{ old('email') }}" autofocus>
                    </div>

                    <div class="form-group mb-3 text-center">
                        <button type="submit" class="btn btn-primary w-100 fw-bold">
                            Send Password Reset Link
                        </button>
                    </div>

                    <div class="text-center">
                        <span class="login-subtitle">Remember your password? <a href="{{ route('login') }}" class="fw-bold" style="color: #6861ce;">Sign In</a></span>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
