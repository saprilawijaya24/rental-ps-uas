<body class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-warning"><h4>Edit Penyewaan</h4></div>
        <div class="card-body">
            <form action="{{ route('rentals.update', $rental->id) }}" method="POST">
                @csrf @method('PUT')
                <div class="mb-3">
                    <label>Nama Pelanggan</label>
                    <input type="text" name="nama_pelanggan" class="form-control" value="{{ $rental->nama_pelanggan }}">
                </div>
                <div class="mb-3">
                    <label>Pilih Unit PS</label>
                    <select name="playstation_id" class="form-select">
                        @foreach($playstations as $ps)
                            <option value="{{ $ps->id }}" {{ $ps->id == $rental->playstation_id ? 'selected' : '' }}>
                                {{ $ps->nama_unit }} / {{ $ps->type->nama_jenis }} / {{ $ps->nomor_seri }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <button class="btn btn-primary">Simpan Perubahan</button>
                <a href="{{ route('dashboard') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</body>