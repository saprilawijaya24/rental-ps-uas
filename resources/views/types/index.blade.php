<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manajemen Jenis PS</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Daftar Jenis PlayStation</h2>
    <div>
        <a href="{{ route('dashboard') }}" class="btn btn-dark">Dashboard</a>
        <a href="{{ route('types.create') }}" class="btn btn-primary">Tambah Jenis PS</a>
    </div>
</div>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Jenis</th>
                <th>Harga / Jam</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($types as $type)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $type->nama_jenis }}</td>
				<td>Rp {{ number_format($type->harga_per_jam, 0, ',', '.') }}</td>
                <td>
    <div class="d-flex gap-2">
        <a href="{{ route('types.edit', $type->id) }}" class="btn btn-sm btn-warning">
            <i class="fas fa-edit"></i> Edit
        </a>

        <form action="{{ route('types.destroy', $type->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus jenis PS ini?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-sm btn-danger">
                <i class="fas fa-trash"></i> Hapus
            </button>
        </form>
    </div>
</td>
				
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>


