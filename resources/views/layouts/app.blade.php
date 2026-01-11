<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Blog Fitra')</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6f9;
        }
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(180deg, #1e3c72, #2a5298);
            color: white;
        }
        .sidebar a {
            color: white;
            text-decoration: none;
            padding: 12px 20px;
            display: block;
        }
        .sidebar a:hover {
            background: rgba(255,255,255,0.15);
        }
        .content {
            padding: 25px;
        }
    </style>
</head>
<body>

    {{-- NAVBAR PUBLIK --}}
@guest
<nav class="navbar navbar-expand-lg navbar-dark"
     style="background: linear-gradient(90deg, #1e3c72, #2a5298);">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/">Blog Fitra</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
            data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="/">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link btn btn-outline-light ms-2 px-3"
                       href="/login">
                        Login
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>
@endguest

<div class="container-fluid">
    <div class="row">

        {{-- SIDEBAR --}}
        @auth
        <div class="col-md-2 sidebar p-0">
            <h5 class="text-center py-4 border-bottom">Admin Panel</h5>
            <a href="/admin/dashboard">Dashboard</a>
            <a href="/admin/post">Kelola Blog</a>
            <a href="/logout" class="text-danger">Logout</a>
        </div>
        @endauth

        {{-- CONTENT --}}
        <div class="@auth col-md-10 @else col-md-12 @endauth content">
            {{-- ALERT SUCCESS --}}
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
            {{-- ALERT ERROR --}}
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
            @yield('content')
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
