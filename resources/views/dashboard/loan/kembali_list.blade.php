@extends('dashboard.template.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card shadow-lg border-0 mb-4 rounded-3">
                <!-- Header Card -->
                <div class="card-header bg-gradient-success text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold">
                        📦 Barang yang Dipinjam oleh: 
                        <span class="text-warning">{{ $karyawan->name ?? $karyawan->email }}</span> 
                        ({{ $karyawan->email }})
                    </h5>
                    <a href="{{ route('loan.kembali.email') }}" class="btn btn-outline-light btn-sm shadow-sm">
                        <i class="fas fa-search mr-1"></i> Cari ulang
                    </a>
                </div>
                
                <!-- Body Card -->
                <div class="card-body bg-light">
                    <form action="{{ route('loan.return') }}" method="POST" novalidate>
                        @csrf

                        {{-- Pilih Barang yang Dipinjam --}}
                        <div class="form-group mb-3">
                            <label for="loan_id" class="fw-semibold">Pilih Barang yang Dipinjam</label>
                            <select
                                class="form-control form-select @error('id') is-invalid @enderror"
                                id="loan_id"
                                name="id"
                                required
                            >
                                <option value="" disabled selected>-- Pilih Barang --</option>
                                @foreach($loans as $loan)
                                    <option value="{{ $loan->id }}" {{ old('id') == $loan->id ? 'selected' : '' }}>
                                        {{ $loan->name }} | {{ $loan->kode_barang }}
                                    </option>
                                @endforeach
                            </select>
                            @error('id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Kondisi Barang Saat Dikembalikan --}}
                        <div class="form-group mb-3">
                            <label for="kondisi_kembali" class="fw-semibold">Kondisi Barang Saat Dikembalikan (opsional)</label>
                            <input
                                type="text"
                                class="form-control @error('kondisi_kembali') is-invalid @enderror"
                                id="kondisi_kembali"
                                name="kondisi_kembali"
                                placeholder="Misal: Baik, Rusak ringan, dll."
                                value="{{ old('kondisi_kembali') }}"
                            >
                            @error('kondisi_kembali')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-success w-100 shadow-sm">
                            <i class="fas fa-undo-alt mr-2"></i> Kirim Pengembalian
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
