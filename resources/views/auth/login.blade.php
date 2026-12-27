<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Rental Mobil</title>
    <link rel="stylesheet" href="{{ asset('assets/css/adminlte.css') }}">
</head>
<body class="login-page bg-body-secondary">
<div class="login-box">
    <div class="card">
        <div class="card-body">
            <h4 class="text-center mb-3">Rental Mobil</h4>
            @error('email') <div class="alert alert-danger">{{ $message }}</div> @enderror
            <form method="POST" action="{{ route('login.proses') }}">
                @csrf
                <input type="email" name="email" value="{{ old('email') }}" class="form-control mb-2" placeholder="Email" required>
                <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>
                <button class="btn btn-primary w-100">Masuk</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>