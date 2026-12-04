
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pegawai</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="container mt-5">
        <div class="card shadow-sm">

            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">Tambah Pegawai</h4>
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

                <form action="{{ route('pegawai.simpan') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Nama Pegawai</label>
                        <input
                            type="text"
                            name="nama"
                            class="form-control"
                            placeholder="Masukkan nama pegawai"
                            value="{{ old('nama') }}"
                            required
                        >
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Posisi</label>
                        <input
                            type="text"
                            name="posisi"
                            class="form-control"
                            placeholder="Masukkan posisi pegawai"
                            value="{{ old('posisi') }}"
                            required
                        >
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Gaji</label>
                        <input
                            type="number"
                            name="gaji"
                            class="form-control"
                            placeholder="Masukkan gaji pegawai"
                            value="{{ old('gaji') }}"
                            min="0"
                            required
                        >
                    </div>

                    <button type="submit" class="btn btn-primary">
                        Simpan Data
                    </button>

                    <a href="{{ route('pegawai.home') }}" class="btn btn-secondary">
                        Batal
                    </a>

                </form>

            </div>
        </div>
    </div>

</body>
</html>
