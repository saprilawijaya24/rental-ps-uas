<table class="table table-bordered">
    <thead class="table-dark">
        <tr>
            <th>Pelanggan</th>
            <th>Unit PS</th>
            <th>Mulai</th>
            <th>Selesai</th>
            <th>Total Bayar</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($rentals as $rental)
        <tr>
            <td>{{ $rental->nama_pelanggan }}</td>
            <td>{{ $rental->playstation->nama_unit }} ({{ $rental->playstation->type->nama_jenis }})</td>
            <td>{{ $rental->waktu_mulai }}</td>
            <td>{{ $rental->waktu_selesai ?? '-' }}</td>
            <td>Rp {{ number_format($rental->total_bayar ?? 0) }}</td>
            <td>
                @if(!$rental->waktu_selesai)
                <form action="{{ route('rentals.finish', $rental->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-danger">Selesai Sewa</button>
                </form>
                @else
                <span class="badge bg-success">Selesai</span>
                @endif
            </td>
        </tr>
        @endforeach
    </tbody>
</table>