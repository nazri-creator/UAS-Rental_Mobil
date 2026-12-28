<!doctype html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Rental Mobil</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('assets/css/adminlte.css') }}">
</head>
<body class="login-page bg-body-secondary">
<main class="login-box">
    <div class="card card-outline card-primary">
        <div class="card-header text-center">
            <h1 class="mb-0"><b>Rental</b>Mobil</h1>
        </div>
        <div class="card-body login-card-body">
            <p class="login-box-msg">Sign in to start your session</p>
            @error('email') <div class="alert alert-danger">{{ $message }}</div> @enderror

            <form action="{{ route('login.proses') }}" method="POST">
                @csrf
                <div class="input-group mb-1">
                    <div class="form-floating">
                        <input name="email" id="email" type="email" class="form-control" value="{{ old('email') }}" placeholder="Email" required>
                        <label for="email">Email</label>
                    </div>
                    <div class="input-group-text"><span class="bi bi-envelope"></span></div>
                </div>
                <div class="input-group mb-1">
                    <div class="form-floating">
                        <input name="password" id="password" type="password" class="form-control" placeholder="Password" required>
                        <label for="password">Password</label>
                    </div>
                    <div class="input-group-text"><span class="bi bi-lock-fill"></span></div>
                </div>
                <div class="row">
                    <div class="col-8 d-flex align-items-center">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember">
                            <label class="form-check-label" for="remember">Remember Me</label>
                        </div>
                    </div>
                    <div class="col-4 d-grid">
                        <button type="submit" class="btn btn-primary">Sign In</button>
                    </div>
                </div>
            </form>

            <div class="text-center my-3 d-grid gap-2">
                <p class="mb-0">- OR -</p>
                <a href="#" class="btn btn-primary"><i class="bi bi-facebook me-2"></i>Sign in using Facebook</a>
                <a href="#" class="btn btn-danger"><i class="bi bi-google me-2"></i>Sign in using Google</a>
            </div>
            <p class="mb-1"><a href="#">I forgot my password</a></p>
            <p class="mb-0"><a href="#">Register a new membership</a></p>
        </div>
    </div>
</main>
</body>
</html>