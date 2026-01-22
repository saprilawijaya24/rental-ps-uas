<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Jenis PS</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-warning text-dark py-3">
                        <h5 class="mb-0">Edit Jenis PlayStation</h5>
                    </div>
                    <div class="card-body p-4">
                        <form action="{{ route('types.update', $type->id) }}" method="POST">
                            @csrf
                            @method('PUT') <div class="mb-3">
                                <label class="form-label fw-bold">Nama Jenis</label>
                                <input type="text" name="nama_jenis" class="form-control" value="{{ $type->nama_jenis }}" required>
                            </div>
                            <div class="mb-4">
                                <label class="form-label fw-bold">Harga Per Jam</label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" name="harga_per_jam" class="form-control" value="{{ $type->harga_per_jam }}" required>
                                </div>
                            </div>
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary px-4">Perbarui Data</button>
                                <a href="{{ route('types.index') }}" class="btn btn-outline-secondary px-4">Batal</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>