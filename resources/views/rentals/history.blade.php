<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Transaksi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Semua Riwayat Transaksi</h2>
        <a href="{{ route('dashboard') }}" class="btn btn-dark">Kembali ke Dashboard</a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th class="ps-3">Pelanggan</th>
                        <th>Unit PS</th>
                        <th>Durasi</th>
                        <th>Total Bayar</th>
                        <th>Waktu Mulai</th>
                        <th>Waktu Selesai</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($history as $h)
                    <tr>
                        <td class="ps-3">{{ $h->nama_pelanggan }}</td>
                        <td>{{ $h->playstation->nama_unit }}</td>
                        <td>
                            @php
                                $start = \Carbon\Carbon::parse($h->waktu_mulai);
                                $end = \Carbon\Carbon::parse($h->waktu_selesai);
                                $diff = $start->diff($end);
                            @endphp
                            {{ $diff->h }}j {{ $diff->i }}m
                        </td>
                        <td class="fw-bold text-success">Rp {{ number_format($h->total_bayar, 0, ',', '.') }}</td>
                        <td class="text-muted">{{ $start->format('d M Y, H:i') }}</td>
                        <td class="text-muted">{{ $end->format('d M Y, H:i') }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center py-4">Belum ada data transaksi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>