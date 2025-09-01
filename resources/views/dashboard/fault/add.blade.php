@extends('dashboard.template.app')

@section('title', 'Tambah Barang Rusak')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8"> 
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-success">Tambah Barang Rusak</h6>
                    <a href="{{ route('fault.index') }}" class="btn btn-sm btn-secondary">Kembali</a>
                </div>
                <div class="card-body">

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('fault.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="kode_barang" class="form-label fw-semibold">Data Barang</label>
                            <select class="form-control @error('kode_barang') is-invalid @enderror" id="kode_barang" name="kode_barang">
                                <option value="">-- Pilih Barang --</option>
                                @foreach($datas as $row)
                                    <option value="{{ $row->kode_inventaris_barang }}" {{ old('kode_barang') == $row->kode_inventaris_barang ? 'selected' : '' }}>
                                        {{ $row->nama_barang }} | {{ $row->kode_inventaris_barang }}
                                    </option>
                                @endforeach
                            </select>
                            @error('kode_barang')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-grid gap-2 mt-4">
                            <button class="btn btn-success" type="submit">
                                <i class="fas fa-plus-circle me-2"></i> Kirim Data
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection
