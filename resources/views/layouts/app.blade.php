<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Toko Arieno') | Toko Arieno</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --ink: #172554;
            --brand: #2563eb;
            --surface: #f5f7fb;
        }

        body {
            min-height: 100vh;
            background: var(--surface);
            color: #1f2937;
        }

        .navbar {
            background: linear-gradient(110deg, #172554, #1d4ed8);
        }

        .navbar-brand,
        .navbar .nav-link {
            color: #fff;
        }

        .navbar .nav-link:hover,
        .navbar .nav-link.active {
            color: #bfdbfe;
        }

        .page-card {
            border: 0;
            border-radius: 1rem;
            box-shadow: 0 0.75rem 2rem rgba(23, 37, 84, 0.08);
        }

        .btn-primary {
            background-color: var(--brand);
            border-color: var(--brand);
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('products.index') }}">Toko Arieno</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuUtama" aria-controls="menuUtama" aria-expanded="false" aria-label="Buka navigasi">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="menuUtama">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('products.index') }}">Daftar Produk</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('products.create') }}">Tambah Produk</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="container py-4 py-md-5">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif

        <div class="card page-card">
            <div class="card-body p-3 p-md-4">
                <h1 class="h3 mb-4">@yield('heading')</h1>
                @yield('content')
            </div>
        </div>
    </main>

    <footer class="container py-3 text-center text-secondary">
        <small>&copy; {{ date('Y') }} Toko Arieno</small>
    </footer>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/js/bootstrap.bundle.min.js"></script>
</body>
</html>
