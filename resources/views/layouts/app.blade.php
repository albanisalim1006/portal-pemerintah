<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Portal Pengaduan</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        html {
            height: 100%;
        }

        body {
            /* Untuk Sticky Footer: memastikan body setinggi viewport dan menggunakan flexbox */
            display: flex;
            flex-direction: column;
            min-height: 100vh;

            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .navbar {
            background: white;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .navbar-brand {
            font-weight: 700;
            color: #1e3a8a !important;
        }

        .sidebar {
            background: #1e3a8a;
            min-height: 100vh;
            padding: 20px 0;
        }

        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.8);
            padding: 12px 20px;
            transition: all 0.3s;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: rgba(255, 255, 255, 0.2);
            color: white;
        }

        .main-content {
            padding: 20px;
        }

        .card {
            border: none;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }

        .btn-primary {
            background: #1e3a8a;
            border: none;
        }

        .btn-primary:hover {
            background: #1a2a6a;
        }

        .alert {
            margin-bottom: 20px;
        }

        .table tbody tr:hover {
            background-color: #f8f9fa;
        }

        .footer-accent {
            color: #1e3a8a !important;
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            <a class="navbar-brand" href="/">
                <i class="fas fa-landmark"></i> PortalGov
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    @if (auth()->check())
                        <li class="nav-item">
                            <span class="nav-link">{{ auth()->user()->name }}</span>
                        </li>
                        <li class="nav-item">
                            <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-danger">Logout</button>
                            </form>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link" href="/login">Login</a>
                        </li>
                    @endif
                </ul>
            </div>
        </div>
    </nav>

    <div class="flex-grow-1">
        <div class="container-fluid">
            <div class="row">
                @if (auth()->check())
                    <div class="col-md-2">
                        <div class="sidebar">
                            @if (auth()->user()->role === 'user')
                                <a href="/user/dashboard" class="nav-link">
                                    <i class="fas fa-home"></i> Dashboard
                                </a>
                                <a href="/user/pengaduan" class="nav-link">
                                    <i class="fas fa-list"></i> Pengaduan Saya
                                </a>
                                <a href="/user/pengaduan/create" class="nav-link">
                                    <i class="fas fa-plus"></i> Buat Pengaduan
                                </a>
                            @else
                                <a href="/petugas/dashboard" class="nav-link">
                                    <i class="fas fa-home"></i> Dashboard
                                </a>
                                <a href="/petugas/pengaduan" class="nav-link">
                                    <i class="fas fa-comment-dots"></i> Pengaduan
                                </a>
                                <a href="/petugas/tanggapan" class="nav-link">
                                    <i class="fas fa-reply"></i> Tanggapan
                                </a>
                                <a href="/petugas/tanggapan/trash" class="nav-link">
                                    <i class="fas fa-trash"></i> Trash
                                </a>
                            @endif
                        </div>
                    </div>
                    <div class="col-md-10 main-content">
                        {{-- Notifikasi Error --}}
                        @if(session('error'))
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        {{-- Notifikasi Success --}}
                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="fas fa-check-circle"></i> {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        @yield('content')
                    </div>
                @else
                    <div class="col-12 main-content">
                        {{-- Notifikasi Error untuk halaman public --}}
                        @if(session('error'))
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        {{-- Notifikasi Success untuk halaman public --}}
                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="fas fa-check-circle"></i> {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        @yield('content')
                    </div>
                @endif
            </div>
        </div>
    </div>

    <footer class="pt-4 pb-2 border-top bg-white">
        <div class="container">
            <div class="row">
                <div class="col-md-6 mb-2">
                    <h6 class="footer-accent fw-bold mb-1">
                        <i class="fas fa-landmark me-1"></i> PortalGov
                    </h6>
                    <p class="text-muted small mb-0">Pusat Layanan dan Pengaduan Terpadu.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p class="text-muted small mb-1">
                        <i class="fas fa-map-marker-alt footer-accent"></i> Malioboro Raya, Indonesia
                    </p>
                    <p class="text-muted small mb-0">
                        &copy; {{ date('Y') }} PortalGov.
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    @stack('script')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</body>

</html>
