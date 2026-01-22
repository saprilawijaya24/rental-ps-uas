<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Unit PS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light container py-5">

    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h3 class="fw-bold text-primary mb-0">Tambah Unit PS</h3>
                <a href="{{ route('playstations.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <form action="{{ route('playstations.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-bold">Jenis PlayStation</label>
                            <select name="type_id" class="form-select @error('type_id') is-invalid @enderror" required>
                                <option value="">-- Pilih Jenis --</option>
                                @foreach($types as $type)
                                    <option value="{{ $type->id }}" {{ old('type_id') == $type->id ? 'selected' : '' }}>
                                        {{ $type->nama_jenis }} (Rp {{ number_format($type->harga_per_jam, 0, ',', '.') }}/jam)
                                    </option>
                                @endforeach
                            </select>
                            @error('type_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Nama/Nomor Unit</label>
                            <input type="text" name="nama_unit" class="form-control @error('nama_unit') is-invalid @enderror" 
                                   placeholder="Contoh: PS5 - 01" value="{{ old('nama_unit') }}" required>
                            <small class="text-muted">Gunakan nama yang mudah dikenali saat transaksi.</small>
                            @error('nama_unit')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">Status Awal</label>
                            <select name="status" class="form-select">
                                <option value="tersedia" selected>Tersedia</option>
                                <option value="perbaikan">Dalam Perbaikan (Maintenance)</option>
                            </select>
                        </div>
						
						<div class="mb-3">
						<label class="form-label fw-bold">Deskripsi Tambahan</label>
						<textarea name="deskripsi" class="form-control" placeholder="Contoh: Kondisi mulus, stick 2 unit"></textarea>
						</div>

                        <hr>
                        <button type="submit" class="btn btn-primary w-100 fw-bold">Simpan Unit Baru</button>
                    </form>
                </div>
            </div>
            
            <p class="text-center text-muted mt-3 small">&copy; 2026 Tugas UAS Saprila Wijaya</p>
        </div>
    </div>

</body>
</html>