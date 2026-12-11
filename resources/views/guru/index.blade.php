
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Guru - Jurusan PPLG</title>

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

        .judul {
            color: #198754;
            font-weight: bold;
        }

        .foto-guru {
            width: 65px;
            height: 65px;
            object-fit: cover;
            border-radius: 50%;
        }

        .kotak-tabel {
            background-color: white;
            padding: 25px;
            border-radius: 15px;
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
                 width="45" height="45" class="me-2" alt="Logo PPLG">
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
                    <a class="nav-link active fw-bold" href="{{ route('guru.index') }}">Data Guru</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('about') }}">About</a>
                </li>
            </ul>

            @if(auth()->check() && auth()->user()->role === 'admin')
                <form action="{{ route('logout') }}" method="POST" class="ms-lg-3">
                    @csrf
                    <button type="submit" class="btn btn-light btn-sm">
                        Logout Admin
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn btn-light btn-sm ms-lg-3">
                    Login Admin
                </a>
            @endif

        </div>
    </div>
</nav>

<!-- KONTEN DATA GURU -->
<div class="container mt-5">

    <h2 class="judul text-center mb-4">
        Data Guru Jurusan PPLG
    </h2>

    <div class="kotak-tabel shadow-sm">

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(auth()->check() && auth()->user()->role === 'admin')
            <a href="{{ route('guru.create') }}" class="btn btn-success mb-3">
                + Tambah Guru
            </a>
        @endif

        <div class="table-responsive">

            <table class="table table-bordered table-striped table-hover align-middle text-center">

                <thead class="table-success">
                    <tr>
                        <th>No</th>
                        <th>NIP</th>
                        <th>Foto</th>
                        <th>Nama Guru</th>
                        <th>Mata Pelajaran</th>
                        <th>Jenis Kelamin</th>
                        <th>Alamat</th>

                        @if(auth()->check() && auth()->user()->role === 'admin')
                            <th>Aksi</th>
                        @endif
                    </tr>
                </thead>

                <tbody>
                    @forelse ($guru as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->nip }}</td>

                            <td>
                                @if($item->foto)
                                    <img
                                        src="{{ asset('images/guru.jpg') }}"
                                        class="foto-guru"
                                        alt="Foto {{ $item->nama_guru }}"
                                    >
                                @else
                                    -
                                @endif
                            </td>

                            <td>{{ $item->nama_guru }}</td>
                            <td>{{ $item->mapel?->nama_mapel ?? '-' }}</td>

                            <td>
                                {{ $item->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}
                            </td>

                            <td>{{ $item->alamat }}</td>

                            @if(auth()->check() && auth()->user()->role === 'admin')
                                <td>
                                    <a href="{{ route('guru.edit', $item->id_guru) }}"
                                       class="btn btn-warning btn-sm mb-1">
                                        Edit
                                    </a>

                                    <form action="{{ route('guru.destroy', $item->id_guru) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus data guru ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-danger btn-sm">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            @endif
                        </tr>

                    @empty
                        <tr>
                            <td colspan="{{ auth()->check() && auth()->user()->role === 'admin' ? 8 : 7 }}">
                                Belum ada data guru.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>

        </div>

        <a href="{{ route('dashboard') }}" class="btn btn-success mt-3">
            Kembali ke Dashboard
        </a>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
