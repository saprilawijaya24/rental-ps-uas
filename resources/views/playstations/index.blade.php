<!DOCTYPE html>
<html>
<head>
    <title>Manajemen Unit PS</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Daftar Unit PlayStation</h2>
    <div>
        <a href="{{ route('dashboard') }}" class="btn btn-dark">Dashboard</a>
        <a href="{{ route('playstations.create') }}" class="btn btn-primary">Tambah Unit</a>
    </div>
</div>

   @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <strong>Berhasil!</strong> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

    <table class="table table-hover table-bordered">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Nama Unit</th>
                <th>Jenis PS</th>
                <th>Deskripsi</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($playstations as $ps)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $ps->nama_unit }}</td>
                <td><span class="badge bg-info text-dark">{{ $ps->type->nama_jenis }}</span></td>
                <td>{{ $ps->nomor_seri }}</td>
                <td>
                    @if($ps->status == 'tersedia')
                        <span class="badge bg-success">Tersedia</span>
                    @elseif($ps->status == 'disewa')
                        <span class="badge bg-warning">Sedang Disewa</span>
                    @else
                        <span class="badge bg-danger">Perbaikan</span>
                    @endif
                </td>
				<td>
				<div class="d-flex gap-2">
				<a href="{{ route('playstations.edit', $ps->id) }}" class="btn btn-sm btn-warning">Edit</a>
				<form action="{{ route('playstations.destroy', $ps->id) }}" method="POST" onsubmit="return confirm('Hapus unit ini?')">
				@csrf
				@method('DELETE')
				<button type="submit" class="btn btn-sm btn-danger">Hapus</button>
			</form>
			</div>
			</td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center">Belum ada unit PS.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>