<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Showroom Mobil App</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f1f5f9;
            font-family: 'Segoe UI', sans-serif;
            padding-bottom: 70px;
        }

        .navbar {
            background-color: #1e293b !important;
        }

        .navbar-brand,
        .nav-link {
            color: #f8fafc !important;
        }

        .nav-link:hover {
            color: #2dd4bf !important;
        }

        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        .btn-primary {
            background-color: #0d9488;
            border: none;
        }

        .btn-primary:hover {
            background-color: #0f766e;
        }

        .table-dark-custom {
            background-color: #334155;
            color: white;
        }

        .bg-navy {
            background-color: #0f172a !important;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg mb-4 px-3">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="#">🚗 DriveSales App</a>

            <button class="navbar-toggler navbar-dark" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-center">
                    <li class="nav-item"><a class="nav-link px-3" href="{{ route('users1.index') }}">Petugas</a></li>
                    <li class="nav-item"><a class="nav-link px-3" href="{{ route('pelanggan.index') }}">Pelanggan</a></li>
                    <li class="nav-item"><a class="nav-link px-3" href="{{ route('mobil.index') }}">Mobil</a></li>
                    <li class="nav-item"><a class="nav-link px-3" href="{{ route('transaksijual.index') }}">Transaksi</a></li>
                    <li class="nav-item"><a class="nav-link px-3" href="{{ route('pembayaran.index') }}">Pembayaran</a></li>

                    <li class="nav-item ms-lg-3 my-2 my-lg-0 d-flex align-items-center">
                        <span class="navbar-text text-white me-3 fw-medium">Hi, {{ session('nama') }}</span>
                        <a href="{{ route('logout') }}" class="btn btn-sm btn-danger px-3 rounded-pill shadow-sm">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <footer class="bg-navy py-3 text-white fixed-bottom text-center border-top border-secondary">
        <div class="container">
            <small class="text-light">Copyright © {{ date("Y") }} - M. Alfarisi Ridhan Daulabi</small>
        </div>
    </footer>
    <div class="container">
        @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>