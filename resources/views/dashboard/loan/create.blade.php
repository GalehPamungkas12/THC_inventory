@extends('dashboard.template.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8"> 
            <div class="card shadow-lg border-0 mb-4">
                
                <!-- Card Header dengan gradient -->
                <div class="card-header py-3 text-white d-flex justify-content-between align-items-center" 
                     style="background: linear-gradient(90deg, #2563eb, #1e3a8a);">
                    <h5 class="m-0 fw-bold">
                        <i class="fas fa-plus-circle me-2"></i> Tambah Peminjaman
                    </h5>
                    <a href="{{ route('loan.index') }}" class="btn btn-outline-light btn-sm shadow-sm">
                        ← Kembali
                    </a>
                </div>

                <!-- Card Body -->
                <div class="card-body bg-light">
                    <form action="{{ route('loan.store') }}" method="POST" novalidate>
                        @csrf

                        {{-- Email Peminjam --}}
                        <div class="form-group mb-3">
                            <label for="email_karyawan" class="fw-semibold">Email Peminjam</label>
                            <input
                                type="email"
                                name="email_karyawan"
                                id="email_karyawan"
                                class="form-control @error('email_karyawan') is-invalid @enderror"
                                placeholder="Ketik email peminjam..."
                                value="{{ old('email_karyawan') }}"
                                list="list_email"
                                autocomplete="off"
                                required
                            >
                            <datalist id="list_email"></datalist>
                            @error('email_karyawan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Pilih Barang (Multiple) --}}
                        <div class="form-group mb-3">
                            <label for="kode_barang" class="fw-semibold">Pilih Barang (Status: Tersedia)</label>
                            <select
                                name="kode_barang[]"
                                id="kode_barang"
                                class="form-control select2 @error('kode_barang') is-invalid @enderror"
                                multiple
                                required
                            >
                                @foreach($items as $item)
                                    <option value="{{ $item->kode_inventaris_barang }}"
                                        {{ collect(old('kode_barang'))->contains($item->kode_inventaris_barang) ? 'selected' : '' }}>
                                        {{ $item->nama_barang }} | {{ $item->kode_inventaris_barang }}
                                    </option>
                                @endforeach
                            </select>
                            <small class="text-muted fst-italic">Bisa pilih lebih dari satu barang</small>
                            @error('kode_barang')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Tanggal Pinjam --}}
                        <div class="form-group mb-3">
                            <label for="tanggal_mulai" class="fw-semibold">Tanggal Mulai Peminjaman</label>
                            <input
                                type="date"
                                name="tanggal_mulai"
                                id="tanggal_mulai"
                                class="form-control @error('tanggal_mulai') is-invalid @enderror"
                                value="{{ old('tanggal_mulai') ?? date('Y-m-d') }}"
                                required
                            >
                            @error('tanggal_mulai')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Tanggal Kembali --}}
                        <div class="form-group mb-3">
                            <label for="tanggal_kembali" class="fw-semibold">Tanggal Kembali</label>
                            <input
                                type="date"
                                name="tanggal_kembali"
                                id="tanggal_kembali"
                                class="form-control @error('tanggal_kembali') is-invalid @enderror"
                                value="{{ old('tanggal_kembali') ?? date('Y-m-d', strtotime('+1 week')) }}"
                                required
                            >
                            @error('tanggal_kembali')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Tombol Submit -->
                        <button type="submit" class="btn btn-primary mt-3 w-100 shadow-sm" 
                                style="background: linear-gradient(90deg, #2563eb, #1e3a8a); border: none;">
                            <i class="fas fa-paper-plane me-2"></i> Simpan & Kirim Email
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Autocomplete email
    const emailInput = document.getElementById('email_karyawan');
    const dataList = document.getElementById('list_email');

    emailInput.addEventListener('input', function() {
        let query = this.value.trim();
        if (query.length >= 1) {
            fetch(`/api/search-email?query=${encodeURIComponent(query)}`)
                .then(res => res.json())
                .then(data => {
                    dataList.innerHTML = '';
                    data.forEach(email => {
                        let option = document.createElement('option');
                        option.value = email;
                        dataList.appendChild(option);
                    });
                })
                .catch(err => console.error('Autocomplete Error:', err));
        }
    });

    // Select2 multiple
    $('#kode_barang').select2({
        placeholder: "Pilih barang...",
        allowClear: true,
        width: '100%'
    });
});
</script>
@endpush
