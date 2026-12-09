
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Jurusan PPLG</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #D1FAE5;
            color: #000000;
        }

        .navbar {
            background-color: #d9d9d9;
        }

        .navbar .navbar-brand,
        .navbar .nav-link {
            color: #000000 !important;
        }

        .navbar .nav-link.active {
            color: #000000 !important;
            font-weight: bold;
        }

        .logo-pplg {
            width: 45px;
            height: 45px;
            object-fit: contain;
            background-color: white;
            border-radius: 50%;
            padding: 3px;
        }

        .hero {
            background-color: #e4f4e9;
            border-radius: 20px;
            padding: 45px 40px;
            margin-top: 45px;
        }

        .hero h1 {
            color: #198754 !important;
            font-weight: bold;
        }

        .hero h5,
        .hero p {
            color: #000000 !important;
        }

        /* Gambar laptop */
        .gambar-laptop {
            width: 100%;
            max-width: 480px;
            height: auto;
            object-fit: contain;
        }

        .btn-success {
            background-color: #198754;
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-light">
    <div class="container">

        <a class="navbar-brand fw-bold d-flex align-items-center"
           href="{{ route('dashboard') }}">

            <img src="{{ asset('images/logo-pplg.png') }}"
                 class="logo-pplg me-2"
                 alt="Logo PPLG">

            Jurusan PPLG
        </a>

        <button class="navbar-toggler" type="button"
            data-bs-toggle="collapse" data-bs-target="#navbarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">

            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    <a class="nav-link active" href="{{ route('dashboard') }}">
                        Dashboard
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('guru.index') }}">
                        Data Guru
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('about') }}">
                        About
                    </a>
                </li>

            </ul>

            @auth
                <form action="{{ route('logout') }}" method="POST" class="ms-lg-3">
                    @csrf
                    <button type="submit" class="btn btn-light btn-sm">
                        Logout
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn btn-light btn-sm ms-lg-3">
                    Login Admin
                </a>
            @endauth

        </div>
    </div>
</nav>

<!-- BAGIAN DASHBOARD -->
<div class="container">

    <div class="row align-items-center mt-5">

        <!-- KOTAK TULISAN DI SEBELAH KIRI -->
        <div class="col-lg-7">

            <div class="hero shadow-sm">

                <h1>Selamat Datang di Jurusan PPLG</h1>

                <h5 class="mt-3">
                    Pengembangan Perangkat Lunak dan Gim
                </h5>

                <p class="mt-3">
                    Jurusan PPLG berkomitmen mencetak lulusan yang kompeten
                    di bidang teknologi, siap menghadapi dunia industri
                    dan era digital.
                </p>

                <a href="{{ route('guru.index') }}" class="btn btn-success mt-3">
                    Lihat Data Guru
                </a>

            </div>

        </div>

        <!-- GAMBAR LAPTOP DI SEBELAH KANAN -->
        <div class="col-lg-5 text-center mt-4 mt-lg-0">

            <img src="{{ asset('images/laptop.png') }}"
                 class="gambar-laptop"
                 alt="Ilustrasi Laptop Pemrograman">

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
