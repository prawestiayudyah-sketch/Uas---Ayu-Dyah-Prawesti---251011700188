<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Admin Sport Field')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: #f3f6fb;
            font-family: Arial, sans-serif;
        }

        .sidebar {
            width: 245px;
            min-height: 100vh;
            background: #172b4d;
            position: fixed;
            top: 0;
            left: 0;
            padding: 25px 15px;
            color: white;
        }

        .sidebar h5 {
            font-weight: bold;
            padding: 10px;
            margin-bottom: 35px;
        }

        .sidebar a {
            display: block;
            text-decoration: none;
            color: #dce6f5;
            padding: 13px 15px;
            border-radius: 8px;
            margin-bottom: 8px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #2879c7;
            color: white;
        }

        .main-content {
            margin-left: 245px;
            min-height: 100vh;
        }

        .topbar {
            background: white;
            padding: 18px 28px;
            box-shadow: 0 2px 8px rgba(0,0,0,.05);
        }

        .content-area {
            padding: 28px;
        }

        @media(max-width: 768px) {
            .sidebar {
                width: 100%;
                min-height: auto;
                position: relative;
            }

            .sidebar h5 {
                margin-bottom: 10px;
            }

            .main-content {
                margin-left: 0;
            }

            .content-area {
                padding: 15px;
            }
        }
    </style>
</head>

<body>

<div class="sidebar">

    <h5>
        <i class="bi bi-dribbble me-2"></i>
        SPORT FIELD
    </h5>

    <small class="text-uppercase text-secondary px-3">
        Menu Utama
    </small>

    <a href="{{ route('admin.dashboard') }}"
       class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }} mt-3">
        <i class="bi bi-speedometer2 me-2"></i>
        Dashboard
    </a>

    <a href="{{ route('lapangan.index') }}"
       class="{{ request()->routeIs('lapangan.index') ? 'active' : '' }}">
        <i class="bi bi-table me-2"></i>
        Data Lapangan
    </a>

    <a href="{{ route('lapangan.create') }}"
       class="{{ request()->routeIs('lapangan.create') ? 'active' : '' }}">
        <i class="bi bi-plus-circle me-2"></i>
        Tambah Lapangan
    </a>

    <hr class="border-secondary">

    <a href="{{ route('public.index') }}">
        <i class="bi bi-house me-2"></i>
        Halaman Publik
    </a>

</div>

<div class="main-content">

    <div class="topbar d-flex justify-content-between align-items-center">

        <div>
            <h5 class="fw-bold mb-1">
                @yield('page-heading', 'Admin Panel')
            </h5>

            <small class="text-muted">
                Sistem Informasi Data Lapangan Olahraga
            </small>
        </div>

        <form action="{{ route('logout') }}" method="POST">
            @csrf

            <button type="submit" class="btn btn-danger btn-sm">
                <i class="bi bi-box-arrow-right me-1"></i>
                Logout
            </button>
        </form>

    </div>

    <div class="content-area">

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
