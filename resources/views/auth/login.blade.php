<!DOCTYPE html>
<html lang="id">

<head>
    <title>Login System</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background-color: #f0f4f8;">
    <div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
        <div class="card p-4 text-dark shadow-sm" style="width: 24rem; background-color: #ffffff; border-radius: 15px; border: none;">
            <h3 class="text-center fw-bold mb-1" style="color: #1b2434;">DriveSales App</h3>
            <p class="text-muted text-center small mb-4">Aplikasi Penjualan Mobil</p>

            @if(session('error'))
            <div class="alert alert-danger py-2 small">{{ session('error') }}</div>
            @endif

            <form action="{{ route('login.post') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-semibold text-secondary">Username</label>
                    <input type="text" name="username" class="form-control" placeholder="Masukkan username" required style="border-radius: 8px;">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold text-secondary">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="******" required style="border-radius: 8px;">
                </div>
                <button type="submit" class="btn w-100 fw-bold mt-2" style="background-color: #00a591; color: white; border-radius: 8px;">Masuk Aplikasi</button>
            </form>
        </div>
    </div>
</body>

</html>