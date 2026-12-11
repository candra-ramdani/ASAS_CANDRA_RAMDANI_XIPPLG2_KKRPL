<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Guru</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background:#D1FAE5">

<div class="container mt-5 mb-5">
    <div class="card shadow mx-auto" style="max-width:650px">

        <div class="card-header bg-success text-white">
            <h4 class="mb-0">Tambah Data Guru</h4>
        </div>

        <div class="card-body">

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('guru.store') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                <div class="mb-3">
                    <label class="form-label">NIP</label>
                    <input
                        type="text"
                        name="nip"
                        class="form-control"
                        value="{{ old('nip') }}"
                        placeholder="Masukkan NIP"
                        required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Foto Guru</label>
                    <input
                        type="file"
                        name="foto"
                        class="form-control"
                        accept="image/*">
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Guru</label>
                    <input
                        type="text"
                        name="nama_guru"
                        class="form-control"
                        value="{{ old('nama_guru') }}"
                        placeholder="Masukkan Nama Guru"
                        required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Mata Pelajaran</label>
                    <input
                        type="text"
                        name="nama_mapel"
                        class="form-control"
                        value="{{ old('nama_mapel') }}"
                        placeholder="Masukkan Mata Pelajaran"
                        required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jenis Kelamin</label>
                    <select
                        name="jenis_kelamin"
                        class="form-select"
                        required>

                        <option value="">-- Pilih --</option>

                        <option value="L"
                            {{ old('jenis_kelamin') == 'L' ? 'selected' : '' }}>
                            Laki-laki
                        </option>

                        <option value="P"
                            {{ old('jenis_kelamin') == 'P' ? 'selected' : '' }}>
                            Perempuan
                        </option>

                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Alamat</label>
                    <textarea
                        name="alamat"
                        class="form-control"
                        rows="3"
                        placeholder="Masukkan Alamat"
                        required>{{ old('alamat') }}</textarea>
                </div>

                <button type="submit" class="btn btn-success">
                    Simpan
                </button>

                <a href="{{ route('guru.index') }}"
                   class="btn btn-secondary">
                    Kembali
                </a>

            </form>

        </div>
    </div>
</div>

</body>
</html>