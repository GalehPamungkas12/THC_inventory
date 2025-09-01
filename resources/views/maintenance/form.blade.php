@php
    $isEdit = isset($maintenance);
    $route = $isEdit
        ? route('maintenance.update', $maintenance->id)
        : route('maintenance.store');
    $method = $isEdit ? 'PUT' : 'POST';
@endphp

@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card shadow-lg border-0 rounded-4">
        <div class="card-header bg-primary text-white rounded-top-4">
            <h4 class="mb-0">
                <i class="bi bi-tools me-2"></i>
                {{ $isEdit ? 'Edit Maintenance' : 'Tambah Maintenance' }}
            </h4>
        </div>
        <div class="card-body p-4">
            <form action="{{ $route }}" method="POST">
                @csrf
                @method($method)

                {{-- Pilih Barang --}}
                <div class="mb-3">
                    <label for="item_id" class="form-label fw-bold">Pilih Barang</label>
                    <select name="item_id" id="item_id" class="form-select @error('item_id') is-invalid @enderror">
                        <option value="">-- Pilih Barang --</option>
                        @foreach($items as $itm)
                            <option value="{{ $itm->id }}"
                                {{ old('item_id', $item->id ?? $maintenance->item_id ?? '') == $itm->id ? 'selected' : '' }}>
                                {{ $itm->nama_barang }} ({{ $itm->kode_inventaris_barang }})
                            </option>
                        @endforeach
                    </select>
                    @error('item_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Judul --}}
                <div class="mb-3">
                    <label for="title" class="form-label fw-bold">Judul Maintenance</label>
                    <input type="text" name="title" id="title"
                           class="form-control @error('title') is-invalid @enderror"
                           value="{{ old('title', $maintenance->title ?? '') }}">
                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Tanggal Mulai --}}
                <div class="mb-3">
                    <label for="start_date" class="form-label fw-bold">Tanggal Mulai</label>
                    <input type="date" name="start_date" id="start_date"
                           class="form-control @error('start_date') is-invalid @enderror"
                           value="{{ old('start_date', $maintenance->start_date ?? '') }}">
                    @error('start_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Tanggal Selesai --}}
                <div class="mb-3">
                    <label for="end_date" class="form-label fw-bold">Tanggal Selesai</label>
                    <input type="date" name="end_date" id="end_date"
                           class="form-control @error('end_date') is-invalid @enderror"
                           value="{{ old('end_date', $maintenance->end_date ?? '') }}">
                    @error('end_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Nama Vendor --}}
                <div class="mb-3">
                    <label for="vendor_name" class="form-label fw-bold">Nama Vendor</label>
                    <input type="text" name="vendor_name" id="vendor_name"
                           class="form-control @error('vendor_name') is-invalid @enderror"
                           value="{{ old('vendor_name', $maintenance->vendor_name ?? '') }}">
                    @error('vendor_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Deskripsi --}}
                <div class="mb-3">
                    <label for="description" class="form-label fw-bold">Deskripsi Perbaikan</label>
                    <textarea name="description" id="description" rows="4"
                              class="form-control @error('description') is-invalid @enderror">{{ old('description', $maintenance->description ?? '') }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Tombol --}}
                <div class="d-flex justify-content-between">
                    <a href="{{ route('maintenance.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                    <button type="submit" class="btn btn-success px-4">
                        <i class="bi bi-save"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
