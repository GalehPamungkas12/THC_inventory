@extends('dashboard.template.app')

@section('content')
<div class="container-fluid px-4">
    <div class="card shadow-sm border-0 mb-4 rounded-3">

        {{-- Header --}}
        <div class="card-header text-white border-0 py-3"
             style="background: linear-gradient(90deg, #2563eb, #1e3a8a);">
            <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">

              <h4 class="fw-bold mb-3 mb-md-0 text-nowrap flex-grow-1">
    Data Barang
</h4>

                {{-- Search & Action --}}
                <div class="d-flex flex-column flex-md-row align-items-md-center gap-3 w-100 justify-content-md-end">
                    
                    {{-- Search --}}
                    <form action="{{ route('item.index') }}" method="GET" class="w-100 w-md-auto">
                        <div class="input-group input-group-sm shadow-sm" style="max-width: 350px;">
                            <span class="input-group-text text-white fw-bold" 
                                  style="background: linear-gradient(90deg, #2563eb, #1e3a8a); border: none;">
                                <i class="fas fa-search"></i>
                            </span>
                            <input
                                type="text"
                                name="search"
                                class="form-control"
                                placeholder="Cari kode / nama barang..."
                                value="{{ request('search') }}"
                            >
                            <button type="submit" class="btn btn-sm btn-primary">
                                Cari
                            </button>
                        </div>
                    </form>

                    {{-- Action Buttons --}}
                    @auth
                        @php $role = strtolower(Auth::user()->role ?? ''); @endphp
                        @if(in_array($role, ['admin', 'superadmin']))
                            <div class="d-flex flex-wrap gap-2">
                                <a href="{{ route('item.download') }}" 
                                   class="btn btn-sm btn-danger shadow-sm d-flex align-items-center px-3 py-2 rounded-pill">
                                    <i class="fas fa-file-pdf me-2 fs-6"></i> 
                                    <span class="fw-semibold">Export PDF</span>
                                </a>
                                <a href="{{ route('item.create') }}" 
                                   class="btn btn-sm btn-modern-primary shadow-sm d-flex align-items-center px-3 py-2 rounded-pill">
                                    <i class="fas fa-plus-circle me-2 fs-6"></i> 
                                    <span class="fw-semibold">Tambah Barang</span>
                                </a>
                            </div>
                        @endif
                    @endauth
                </div>
            </div>
        </div>

        {{-- Body --}}
        <div class="card-body">
            {{-- Alert --}}
            @if(session('success') || session('Pesan'))
                <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm" role="alert">
                    <i class="fas fa-check-circle me-2"></i>
                    {{ session('success') ?? session('Pesan') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            {{-- Tabel Desktop --}}
            <div class="table-responsive d-none d-md-block">
                <table class="table table-hover table-striped align-middle shadow-sm border">
                    <thead class="text-white text-center"
                           style="background: linear-gradient(90deg, #2563eb, #1e3a8a);">
                        <tr>
                            <th>No</th>
                            <th>Kode Inventaris</th>
                            <th>Nama Barang</th>
                            <th>Kategori</th>
                            <th>Spesifikasi</th>
                            <th>Kelengkapan</th>
                            <th>Tahun Perolehan</th>
                            <th>Lokasi</th>
                            <th>Status</th>
                            <th>Kondisi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $no = ($datas->currentPage()-1) * $datas->perPage() + 1; @endphp
                        @forelse($datas as $item)
                        <tr class="table-row-animate">
                            <td class="text-center">{{ $no++ }}</td>
                            <td class="text-center">
                                <span class="badge bg-gradient-primary px-3 py-2 shadow-sm">
                                    {{ $item->kode_inventaris_barang }}
                                </span>
                            </td>
                            <td class="fw-semibold">{{ $item->nama_barang }}</td>
                            <td>{{ optional($item->kategori)->name ?? '-' }}</td>
                            <td>{{ $item->spesifikasi }}</td>
                            <td>{{ $item->kelengkapan }}</td>
                            <td class="text-center">{{ $item->tahun_perolehan }}</td>
                            <td>{{ $item->lokasi }}</td>
                            <td class="text-center fw-semibold text-primary">{{ ucfirst($item->status) }}</td>
                            <td class="text-center fw-semibold
                                @switch($item->kondisi)
                                    @case('sedang maintenance') text-warning @break
                                    @case('rusak') text-danger @break
                                    @default text-success
                                @endswitch
                            ">{{ ucfirst($item->kondisi) }}</td>
                            <td class="text-center">
                                @auth
                                    @if(in_array($role, ['admin','superadmin']))
                                        <a href="{{ route('item.edit', $item->id) }}" 
                                           class="btn btn-sm btn-outline-primary me-1 mb-1 rounded-pill">
                                           <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="{{ route('maintenance.createFromItem', $item->id) }}" 
                                           onclick="return confirm('Masuk daftar maintenance?')" 
                                           class="btn btn-sm btn-outline-warning text-dark me-1 mb-1 rounded-pill">
                                           <i class="fas fa-tools"></i>
                                        </a>
                                        <a href="{{ route('maintenance.history', $item->id) }}" 
                                           class="btn btn-sm btn-outline-secondary mb-1 rounded-pill">
                                           <i class="fas fa-history"></i>
                                        </a>
                                    @else
                                        <span class="text-info">Lihat Status</span>
                                    @endif
                                @endauth
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="11" class="text-center text-muted py-4">
                                <i class="fas fa-inbox fa-2x mb-2"></i>
                                <div>Belum ada data barang </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Mobile Card View --}}
            <div class="d-md-none">
                @forelse($datas as $item)
                    <div class="card shadow-sm mb-3 border-0">
                        <div class="card-body">
                            <h6 class="fw-bold text-primary mb-2">{{ $item->nama_barang }}</h6>
                            <p class="mb-1"><strong>Kode:</strong> 
                                <span class="badge bg-gradient-primary px-2 py-1">{{ $item->kode_inventaris_barang }}</span>
                            </p>
                            <p class="mb-1"><strong>Kategori:</strong> {{ optional($item->kategori)->name ?? '-' }}</p>
                            <p class="mb-1"><strong>Spesifikasi:</strong> {{ $item->spesifikasi }}</p>
                            <p class="mb-1"><strong>Kelengkapan:</strong> {{ $item->kelengkapan }}</p>
                            <p class="mb-1"><strong>Tahun:</strong> {{ $item->tahun_perolehan }}</p>
                            <p class="mb-1"><strong>Lokasi:</strong> {{ $item->lokasi }}</p>
                            <p class="mb-1"><strong>Status:</strong> <span class="text-primary">{{ ucfirst($item->status) }}</span></p>
                            <p class="mb-2"><strong>Kondisi:</strong>
                                <span class="
                                    @switch($item->kondisi)
                                        @case('sedang maintenance') text-warning @break
                                        @case('rusak') text-danger @break
                                        @default text-success
                                    @endswitch
                                ">{{ ucfirst($item->kondisi) }}</span>
                            </p>

                            <div class="d-flex flex-wrap gap-2">
                                @auth
                                    @if(in_array($role, ['admin','superadmin']))
                                        <a href="{{ route('item.edit', $item->id) }}" class="btn btn-sm btn-outline-primary rounded-pill">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <a href="{{ route('maintenance.createFromItem', $item->id) }}" 
                                           onclick="return confirm('Masuk daftar maintenance?')" 
                                           class="btn btn-sm btn-outline-warning text-dark rounded-pill">
                                            <i class="fas fa-tools"></i> Maintenance
                                        </a>
                                        <a href="{{ route('maintenance.history', $item->id) }}" 
                                           class="btn btn-sm btn-outline-secondary rounded-pill">
                                            <i class="fas fa-history"></i> History
                                        </a>
                                    @else
                                        <span class="text-info">Lihat Status</span>
                                    @endif
                                @endauth
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center text-muted py-4">
                        <i class="fas fa-inbox fa-2x mb-2"></i>
                        <div>Belum ada data barang </div>
                    </div>
                @endforelse
            </div>

            {{-- Pagination --}}
            @if(method_exists($datas, 'links'))
            <div class="mt-3 d-flex justify-content-center">
                {{ $datas->appends(['search' => request('search')])->links('vendor.pagination.bootstrap-4') }}
            </div>
            @endif
        </div>
    </div>
</div>

{{-- Style tambahan --}}
@push('styles')
<style>
    .btn-modern-primary {
        background: linear-gradient(135deg, #2563eb, #1e3a8a);
        border: none;
        color: #fff !important;
        transition: all 0.3s ease-in-out;
    }
    .btn-modern-primary:hover {
        background: linear-gradient(135deg, #1e3a8a, #2563eb);
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(37, 99, 235, 0.5);
    }
    .table-row-animate {
        transition: all 0.2s ease-in-out;
    }
    .table-row-animate:hover {
        background-color: #f3f6ff !important;
        transform: scale(1.01);
    }
    .bg-gradient-primary {
        background: linear-gradient(90deg, #2563eb, #1e3a8a) !important;
        color: #fff;
    }
</style>
@endpush
@endsection
