<!DOCTYPE html>
<html lang="id">
<head>
    <title>Login - LogistikPro</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <!-- Google Fonts: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f5f7fa;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            width: 100%;
            max-width: 400px;
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }
        .login-card .card-header {
            background-color: transparent;
            border-bottom: none;
            padding: 24px 24px 0 24px;
            text-align: center;
        }
        .login-card .card-body {
            padding: 24px;
        }
        .form-control {
            border-radius: 8px;
            padding: 0.6rem 1rem;
        }
        .btn-primary {
            border-radius: 8px;
            padding: 0.6rem 1rem;
            font-weight: 600;
        }
    </style>
</head>
<body>

<div class="card login-card">
    <div class="card-header">
        <h1 class="fw-bold fs-3 mb-0 text-primary">LogistikPro</h1>
        <p class="text-muted mt-1 small">Silakan login untuk melanjutkan</p>
    </div>
    
    <div class="card-body">
        <!-- Menyembunyikan Alert Generik jika ada error spesifik -->
        @if ($errors->any() && !$errors->has('email') && !$errors->has('password'))
            <div class="alert alert-danger py-2 small rounded-3">
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('login.post') }}">
            @csrf
            
            <div class="mb-3">
                <label for="email" class="form-label fw-medium small">Email Address</label>
                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autofocus autocomplete="email" placeholder="nama@perusahaan.com">
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label for="password" class="form-label fw-medium small">Password</label>
                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password" placeholder="••••••••">
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary w-100">
                Login ke Sistem
            </button>
        </form>
    </div>
</div>

</body>
</html>
