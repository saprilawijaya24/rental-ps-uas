<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Unit PS</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-warning text-dark py-3">
                        <h5 class="mb-0">Edit Unit PlayStation</h5>
                    </div>
                    <div class="card-body p-4">
                        <form action="{{ route('playstations.update', $ps->id) }}" method="POST">
                            @csrf
                            @method('PUT') <div class="mb-3">
                                <label class="form-label fw-bold">Jenis PlayStation</label>
                                <select name="type_id" class="form-select" required>
                                    @foreach($types as $type)
                                        <option value="{{ $type->id }}" {{ $ps->type_id == $type->id ? 'selected' : '' }}>
                                            {{ $type->nama_jenis }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Nama Unit</label>
                                <input type="text" name="nama_unit" class="form-control" value="{{ $ps->nama_unit }}" required>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-bold">Deskripsi</label>
                                <input type="text" name="nomor_seri" class="form-control" value="{{ $ps->nomor_seri }}" required>
                            </div>

                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary px-4">Simpan Perubahan</button>
                                <a href="{{ route('playstations.index') }}" class="btn btn-outline-secondary px-4">Batal</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>