<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Mulai Sewa PS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                
                <div class="mb-3 d-flex justify-content-between">
                    <a href="{{ route('dashboard') }}" class="btn btn-dark">Dashboard</a>
                    <a href="{{ route('rentals.index') }}" class="btn btn-secondary">Daftar Sewa</a>
                </div>

                <div class="card shadow">
                    <div class="card-header bg-success text-white">
                        <h4 class="mb-0">Mulai Penyewaan Baru</h4>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('rentals.store') }}" method="POST">
                            @csrf
                            <div class="mb-3">
								<label class="form-label fw-bold">Pilih Unit PS (Hanya yang Tersedia)</label>
								<select name="playstation_id" class="form-select" required>
									<option value="" selected disabled>-- Pilih Unit --</option>
									@foreach($playstations as $ps)
										<option value="{{ $ps->id }}">
											{{ $ps->nama_unit }} / {{ $ps->type->nama_jenis }} / {{ $ps->nomor_seri }}
										</option>
									@endforeach
								</select>
							</div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Nama Pelanggan</label>
                                <input type="text" name="nama_pelanggan" class="form-control" placeholder="Masukkan nama penyewa" required>
                            </div>

                            <div class="alert alert-info small">
                                <strong>Info:</strong> Waktu mulai akan dicatat otomatis saat tombol simpan ditekan.
                            </div>

                            <button type="submit" class="btn btn-primary w-100">Simpan & Mulai Sewa</button>
                        </form>
                    </div>
                </div>
                
            </div>
        </div>
    </div>
</body>
</html>