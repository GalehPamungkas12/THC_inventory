@extends('dashboard.template.app')

@section('title', 'Edit Maintenance')

@section('content')
<div class="container mt-4">
    <!-- Card utama -->
    <div class="card shadow-lg border-0 rounded-4">
        <div class="card-header bg-warning text-dark rounded-top-4">
            <h4 class="mb-0">
                <i class="bi bi-pencil-square me-2"></i> Edit Data Maintenance
            </h4>
        </div>
        <div class="card-body p-4">

            <!-- Pesan error -->
            @if ($errors->any())
                <div class="alert alert-danger rounded-3">
                    <strong>Terjadi kesalahan:</strong>
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Form -->
            <form action="{{ route('maintenance.update', $maintenance->id) }}" method="POST">
                @csrf
                @method('PUT')

                <!-- Pilih Item -->
                <div class="mb-3">
                    <label for="item_id" class="form-label fw-semibold">Pilih Barang / Inventaris</label>
                    <select name="item_id" id="item_id" class="form-select @error('item_id') is-invalid @enderror" required>
                        <option value="">-- Pilih Barang --</option>
                        @foreach($items as $it)
                            <option value="{{ $it->id }}" 
                                {{ old('item_id', $maintenance->item_id) == $it->id ? 'selected' : '' }}>
                                {{ $it->kode_inventaris }} - {{ $it->nama_barang }}
                            </option>
                        @endforeach
                    </select>
                    @error('item_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Judul -->
                <div class="mb-3">
                    <label for="title" class="form-label fw-semibold">Judul Maintenance</label>
                    <input type="text" name="title" id="title" 
                        class="form-control @error('title') is-invalid @enderror"
                        value="{{ old('title', $maintenance->title) }}" required>
                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Tanggal Mulai -->
                <div class="mb-3">
                    <label for="start_date" class="form-label fw-semibold">Tanggal Mulai</label>
                    <input type="date" name="start_date" id="start_date" 
                        class="form-control @error('start_date') is-invalid @enderror"
                        value="{{ old('start_date', $maintenance->start_date) }}" required>
                    @error('start_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Tanggal Selesai -->
                <div class="mb-3">
                    <label for="end_date" class="form-label fw-semibold">Tanggal Selesai (Opsional)</label>
                    <input type="date" name="end_date" id="end_date" 
                        class="form-control @error('end_date') is-invalid @enderror"
                        value="{{ old('end_date', $maintenance->end_date) }}">
                    @error('end_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Deskripsi -->
                <div class="mb-3">
                    <label for="description" class="form-label fw-semibold">Deskripsi</label>
                    <textarea name="description" id="description" rows="3" 
                        class="form-control @error('description') is-invalid @enderror">{{ old('description', $maintenance->description) }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Vendor -->
                <div class="mb-3">
                    <label for="vendor_name" class="form-label fw-semibold">Nama Vendor</label>
                    <input type="text" name="vendor_name" id="vendor_name" 
                        class="form-control @error('vendor_name') is-invalid @enderror"
                        value="{{ old('vendor_name', $maintenance->vendor_name) }}">
                    @error('vendor_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Tombol -->
                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('maintenance.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left-circle"></i> Batal
                    </a>
                    <button type="submit" class="btn btn-warning text-white">
                        <i class="bi bi-save"></i> Update
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

<!-- Bootstrap Icons CDN -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
@endsection
