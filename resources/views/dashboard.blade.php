<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4 p-3 bg-white shadow-sm rounded">
        <h2 class="mb-0 fw-bold text-primary">Dashboard</h2>
        <div class="d-flex gap-2">
            <a href="{{ route('types.index') }}" class="btn btn-outline-dark btn-sm">Jenis PS</a>
            <a href="{{ route('playstations.index') }}" class="btn btn-outline-dark btn-sm">Unit PS</a>
            <a href="{{ route('rentals.history') }}" class="btn btn-outline-primary btn-sm">Riwayat Sewa</a>
            <a href="{{ route('rentals.create') }}" class="btn btn-success btn-sm fw-bold">➕ Sewa Baru</a>
            
            <form action="{{ route('logout') }}" method="POST" class="ms-2">
                @csrf
                <button type="submit" class="btn btn-danger btn-sm">Keluar</button>
            </form>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-3">
                <small class="text-muted fw-bold">UNIT TERSEDIA</small>
                <h3 class="text-success">{{ \App\Models\Playstation::where('status', 'tersedia')->count() }} Unit</h3>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-3">
                <small class="text-muted fw-bold">SEWA AKTIF</small>
                <h3 class="text-warning">{{ \App\Models\Rental::whereNull('waktu_selesai')->count() }} Pelanggan</h3>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-3">
                <small class="text-muted fw-bold">TOTAL PENDAPATAN</small>
                <h3 class="text-primary">Rp {{ number_format(\App\Models\Rental::sum('total_bayar'), 0, ',', '.') }}</h3>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-warning text-dark fw-bold">Rental Sedang Berjalan</div>
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">Pelanggan</th>
                        <th>Unit PS</th>
                        <th>Mulai</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $active = \App\Models\Rental::with('playstation.type')->whereNull('waktu_selesai')->latest()->get();
                    @endphp
                    @forelse($active as $rent)
                    <tr>
                        <td class="ps-3 fw-bold">{{ $rent->nama_pelanggan }}</td>
                        <td>{{ $rent->playstation->nama_unit }} ({{ $rent->playstation->type->nama_jenis }})</td>
                        <td>{{ \Carbon\Carbon::parse($rent->waktu_mulai)->format('H:i') }}</td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-2">
                                <form action="{{ route('rentals.finish', $rent->id) }}" method="POST">
                                    @csrf
                                    <button class="btn btn-sm btn-danger">Selesai</button>
                                </form>
                                <a href="{{ route('rentals.edit', $rent->id) }}" class="btn btn-sm btn-warning">Edit</a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="text-center py-4 text-muted">Tidak ada rental aktif.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @if(session('rental_invoice'))
    <script>
        Swal.fire({
            title: '<strong>STRUK PEMBAYARAN</strong>',
            icon: 'success',
            html: '<div style="text-align: left; font-family: monospace; border: 1px dashed #000; padding: 10px;">' +
                  'Pelanggan : {{ session("rental_invoice")["pelanggan"] }}<br>' +
                  'Unit PS   : {{ session("rental_invoice")["unit"] }}<br>' +
                  'Durasi    : {{ session("rental_invoice")["durasi"] }}<hr>' +
                  '<h3 style="text-align:center">TOTAL: Rp {{ session("rental_invoice")["total"] }}</h3>' +
                  '</div>',
            confirmButtonText: 'Tutup'
        });
    </script>
    @endif
</body>
</html>