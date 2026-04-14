<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login</title>

    <!-- AdminLTE -->
    <link rel="stylesheet" href="{{ asset('plugins/fontawesome-free/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('plugins/icheck-bootstrap/icheck-bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('dist/css/adminlte.min.css') }}">
</head>

<body class="hold-transition login-page">

    <div class="login-box">

        <div class="card card-outline card-danger">
            <div class="card-header text-center">
                <div class="d-flex justify-content-center align-items-center mb-0">
                    <img src="{{ ('dist/img/unnamed.png') }}"
                        alt="Logo Corporate University"
                        class="img-circle mr-2"
                        style="width:45px; height:45px;">

                    <span class="h4 mb-0">
                        <b>Corporate</b> University
                    </span>
                </div>

                <small class="text-muted font-weight-semibold">
                    PT. Leuwijaya Utama Textile
                </small>
            </div>

            <div class="card-body">
                <p class="login-box-msg">Sign in to start your session</p>

                {{-- ERROR GLOBAL --}}
                @if ($errors->any())
                <div class="alert alert-danger">
                    {{ $errors->first() }}
                </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    {{-- USERNAME --}}
                    <div class="input-group mb-3">
                        <input type="text"
                            name="username"
                            value="{{ old('username') }}"
                            class="form-control @error('username') is-invalid @enderror"
                            placeholder="Username"
                            required autofocus>

                        <div class="input-group-append">
                            <div class="input-group-text">
                                <span class="fas fa-user"></span>
                            </div>
                        </div>

                        @error('username')
                        <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- PASSWORD --}}
                    <div class="input-group mb-3">
                        <input type="password"
                            name="password"
                            class="form-control @error('password') is-invalid @enderror"
                            placeholder="Password"
                            required>

                        <div class="input-group-append">
                            <div class="input-group-text">
                                <span class="fas fa-lock"></span>
                            </div>
                        </div>

                        @error('password')
                        <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- REMEMBER --}}
                    <div class="row">


                        <div class="col-12">
                            <button type="submit" class="btn btn-danger btn-block">
                                Sign In
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

    </div>

    <!-- Scripts -->
    <script src="{{ asset('plugins/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('dist/js/adminlte.min.js') }}"></script>

</body>

</html>