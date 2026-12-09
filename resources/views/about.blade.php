
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About - Jurusan PPLG</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #D1FAE5;
            color: #000;
        }

        .navbar {
            background-color: #d9d9d9;
        }

        .navbar .navbar-brand,
        .navbar .nav-link {
            color: #000 !important;
        }

        .judul {
            color: #198754;
            font-weight: bold;
        }

        .gambar-laptop {
            width: 100%;
            max-width: 430px;
            height: auto;
            object-fit: contain;
        }

        .profil {
            background-color: #e4f4e9;
            border-radius: 20px;
            padding: 35px;
        }

        .foto-profil {
            width: 160px;
            height: 160px;
            object-fit: cover;
            border-radius: 50%;
            border: 4px solid #198754;
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-light">
    <div class="container">

        <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">
            Jurusan PPLG
        </a>

        <button class="navbar-toggler" type="button"
            data-bs-toggle="collapse" data-bs-target="#navbarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">
            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('guru.index') }}">Data Guru</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link active fw-bold" href="{{ route('about') }}">About</a>
                </li>

            </ul>
        </div>
    </div>
</nav>

<!-- TENTANG KAMI -->
<div class="container mt-5">

    <h2 class="judul text-center mb-4">
        Tentang Kami
    </h2>

    <!-- TEKS KIRI DAN GAMBAR LAPTOP KANAN -->
    <div class="row align-items-center mb-5">

        <div class="col-lg-7">
            <h5 class="fw-bold">
                Jurusan Pengembangan Perangkat Lunak dan Gim (PPLG) Di SMKN 4 Tasikmalaya
            </h5>

            <p class="mt-3">
                Jurusan Pengembangan Perangkat Lunak dan Gim (PPLG),yang sebelumnya dikenal sebagai Rekayasa Perangkat Lunak (RPL),
                di SMKN 4 Tasikmalaya berfokus pada perancangan, pembuatan, pengujian, dan pengelolaan perangkat lunak seperti aplikasi web, mobile, desktop, serta game.
                 Sekolah ini berlokasi di Jl. Depok RT 02 RW 05, Sukamenak, Purbaratu, Kota Tasikmalaya (NPSN: 20276063) dan berstatus negeri dengan akreditasi A.
            </p>
        </div>

        <div class="col-lg-5 text-center mt-4 mt-lg-0">
            <img src="{{ asset('images/logo-smkn4.png') }}"
                 class="logo-smkn4"
                 alt="Logo SMKN 4">
        </div>

    </div>

    <!-- KOTAK PROFIL TETAP DIPERTAHANKAN -->
    <div class="profil shadow-sm">

        <h4 class="judul text-center mb-4">
            Informasi Pengembang
        </h4>

        <div class="text-center mb-4">
            <img src="{{ asset('images/foto-candra.jpg') }}"
                 alt="Foto Profil Candra"
                 class="foto-profil">
        </div>

        <div class="row justify-content-center">
            <div class="col-md-8">

                <table class="table table-borderless">

                    <tr>
                        <th width="180">Nama</th>
                        <td>: Candra Ramdani</td>
                    </tr>

                    <tr>
                        <th>Kelas</th>
                        <td>: XI PPLG 2</td>
                    </tr>

                    <tr>
                        <th>Email</th>
                        <td>: candra@gmail.com</td>
                    </tr>

                    <tr>
                        <th>No. Telepon</th>
                        <td>: 081234567890</td>
                    </tr>

                    <tr>
                        <th>Sekolah</th>
                        <td>: SMKN 4 Tasikmalaya</td>
                    </tr>

                    <tr>
                        <th>Keahlian</th>
                        <td>: Pengembang Web & Aplikasi</td>
                    </tr>

                </table>

            </div>
        </div>

    </div>

    <div class="text-center mt-4 mb-5">
        <a href="{{ route('dashboard') }}" class="btn btn-success">
            Kembali ke Dashboard
        </a>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
