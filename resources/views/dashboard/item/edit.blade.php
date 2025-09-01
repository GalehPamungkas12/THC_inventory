@extends('dashboard.template.app')
@section('content')

<div class="container">
    <div class="row">
        <div class="col-md-12"> 
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-success">Edit Data Barang</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('item.update', $item->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nama Barang:</label>
                                <input type="text" 
                                    class="form-control @error('nama_barang') is-invalid @enderror" 
                                    name="nama_barang" 
                                    value="{{ old('nama_barang', $item->nama_barang) }}" 
                                    placeholder="Contoh: Kursi Kantor">
                                @error('nama_barang')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Kategori</label>
                                <select class="form-control @error('kategori_id') is-invalid @enderror" name="kategori_id">
                                    <option value="">-- Pilih Kategori --</option>
                                    @foreach($categories as $row)
                                        <option value="{{ $row->id }}" {{ old('kategori_id', $item->kategori_id) == $row->id ? 'selected' : '' }}>
                                            {{ $row->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('kategori_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Spesifikasi</label>
                                <textarea class="form-control @error('spesifikasi') is-invalid @enderror" name="spesifikasi" rows="3">{{ old('spesifikasi', $item->spesifikasi) }}</textarea>
                                @error('spesifikasi')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Kelengkapan</label>
                                <textarea class="form-control @error('kelengkapan') is-invalid @enderror" name="kelengkapan" rows="3">{{ old('kelengkapan', $item->kelengkapan) }}</textarea>
                                @error('kelengkapan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Tahun Perolehan</label>
                                <input type="number" 
                                    class="form-control @error('tahun_perolehan') is-invalid @enderror" 
                                    name="tahun_perolehan" 
                                    value="{{ old('tahun_perolehan', $item->tahun_perolehan) }}">
                                @error('tahun_perolehan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label">Lokasi</label>
                                <input type="text" 
                                    class="form-control @error('lokasi') is-invalid @enderror" 
                                    name="lokasi" 
                                    value="{{ old('lokasi', $item->lokasi) }}">
                                @error('lokasi')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label">Kode Inventaris</label>
                                <input type="text" 
                                    class="form-control @error('kode_inventaris_barang') is-invalid @enderror" 
                                    name="kode_inventaris_barang" 
                                    value="{{ old('kode_inventaris_barang', $item->kode_inventaris_barang) }}">
                                @error('kode_inventaris_barang')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Status</label>
                                <select class="form-control @error('status') is-invalid @enderror" name="status">
                                    <option value="tersedia" {{ old('status', $item->status) == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                                    <option value="dipinjam" {{ old('status', $item->status) == 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                                    <option value="tidak tersedia" {{ old('status', $item->status) == 'tidak tersedia' ? 'selected' : '' }}>Tidak Tersedia</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Kondisi</label>
                                <select class="form-control @error('kondisi') is-invalid @enderror" name="kondisi">
                                    <option value="baik" {{ old('kondisi', $item->kondisi) == 'baik' ? 'selected' : '' }}>Baik</option>
                                    <option value="rusak" {{ old('kondisi', $item->kondisi) == 'rusak' ? 'selected' : '' }}>Rusak</option>
                                    <option value="sedang maintenance" {{ old('kondisi', $item->kondisi) == 'sedang maintenance' ? 'selected' : '' }}>Sedang Maintenance</option>
                                </select>
                                @error('kondisi')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mt-4">
                            <button class="btn btn-success" type="submit">Simpan Perubahan</button>
                            <a href="{{ route('item.index') }}" class="btn btn-secondary">Batal</a>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
