<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin - {{ $site['site_name'] }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh; display: grid; place-items: center; padding: 1rem;
            background:
                radial-gradient(circle at 20% 20%, rgba(198,244,50,.25), transparent 45%),
                linear-gradient(135deg, #0a3a24, #0f5132);
            font-family: "Segoe UI", system-ui, sans-serif;
        }
        .login-card { width: 100%; max-width: 410px; border: 0; border-radius: 18px; box-shadow: 0 20px 50px rgba(0,0,0,.3); }
        .login-mark {
            width: 58px; height: 58px; border-radius: 14px; background: #c6f432; color: #0a3a24;
            display: grid; place-items: center; font-size: 1.7rem; margin: 0 auto 1rem;
        }
        .btn-brand { background: #0f5132; color: #fff; }
        .btn-brand:hover { background: #0a3a24; color: #fff; }
    </style>
</head>
<body>
<div class="card login-card">
    <div class="card-body p-4 p-md-5">
        <div class="login-mark"><i class="bi bi-trophy-fill"></i></div>
        <h1 class="h4 text-center fw-bold mb-1">Login Administrator</h1>
        <p class="text-center text-muted small mb-4">{{ $site['site_name'] }}</p>

        @if (session('success'))
            <div class="alert alert-success py-2 small">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-warning py-2 small">{{ session('error') }}</div>
        @endif

        <form action="{{ route('admin.login.process') }}" method="POST" novalidate>
            @csrf

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}"
                       class="form-control @error('email') is-invalid @enderror" autofocus>
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-4">
                <label for="password" class="form-label">Password</label>
                <input type="password" name="password" id="password"
                       class="form-control @error('password') is-invalid @enderror">
                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <button type="submit" class="btn btn-brand w-100 py-2">
                <i class="bi bi-box-arrow-in-right"></i> Masuk
            </button>
        </form>

        <div class="text-center mt-4">
            <a href="{{ route('home') }}" class="small text-decoration-none">&larr; Kembali ke website</a>
        </div>
    </div>
</div>
</body>
</html>
