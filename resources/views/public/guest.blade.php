@extends('dashboard.template.dashboard')

@section('content')
<div class="container-fluid animate__animated animate__fadeIn">

    {{-- Header Halaman --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="p-3 text-white rounded-3 shadow-sm d-flex align-items-center justify-content-between animate__animated animate__fadeInDown header-inventory">
                <div>
                    <h4 class="fw-bold mb-1">
                        <i class=" me-2"></i> Inventory Barang
                    </h4>
                    <small class="text-light opacity-75">Cari barang berdasarkan kode inventaris atau nama barang</small>
                </div>
            </div>
        </div>
    </div>

    {{-- Card Utama --}}
    <div class="card shadow-sm border-0 rounded-3 animate__animated animate__fadeInUp">

        {{-- Form Pencarian --}}
        <div class="card-header bg-white border-0 rounded-top-3 p-3">
            <form action="{{ url()->current() }}" method="GET" class="row g-2 align-items-center">
                <div class="col-12 col-md-9 position-relative">
                    <input type="text" id="searchInput" name="search" value="{{ request('search') }}"
                           class="form-control form-control-lg rounded-pill shadow-sm border-0 px-4 pe-5"
                           placeholder="Masukkan kode atau nama barang..." autofocus>
                    <button type="button" id="clearSearch" class="btn-clear" style="display:none;">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                {{-- Tombol Cari responsif --}}
                <div class="col-12 col-md-3 d-flex justify-content-md-start justify-content-center">
                    <button type="submit" class="btn btn-modern-primary btn-lg rounded-pill shadow-sm fw-semibold ripple w-100 w-md-auto mt-2 mt-md-0">
                        <i class="fas fa-search me-1"></i> Cari
                    </button>
                </div>
            </form>
        </div>

        {{-- Hasil Pencarian --}}
        <div class="card-body p-0">
            @if(request()->filled('search'))
                @if($items->count())
                    {{-- Tabel versi Desktop --}}
                    <div class="table-responsive d-none d-md-block" style="max-height:70vh; overflow-y:auto;">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="text-white text-uppercase text-center sticky-top thead-inventory">
                                <tr>
                                    <th class="py-3">No</th>
                                    <th>Kode</th>
                                    <th>Nama Barang</th>
                                    <th>Kategori</th>
                                    <th>Spesifikasi</th>
                                    <th>Kelengkapan</th>
                                    <th>Tahun</th>
                                    <th>Lokasi</th>
                                    <th>Status</th>
                                    <th>Kondisi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $no = ($items->currentPage() - 1) * $items->perPage() + 1; @endphp
                                @foreach ($items as $item)
                                    <tr class="table-row-animate">
                                        <td class="text-center fw-semibold">{{ $no++ }}</td>
                                        <td class="fw-bold text-primary">{{ $item->kode_inventaris_barang }}</td>
                                        <td>{{ $item->nama_barang }}</td>
                                        <td>{{ $item->kategori->nama_kategori ?? '-' }}</td>
                                        <td>{{ $item->spesifikasi }}</td>
                                        <td>{{ $item->kelengkapan }}</td>
                                        <td class="text-center">{{ $item->tahun_perolehan }}</td>
                                        <td>{{ $item->lokasi }}</td>
                                        <td class="text-center">
                                            @php $status = strtolower($item->status); @endphp
                                            <span class="badge px-3 py-2 
                                                {{ $status == 'tersedia' ? 'bg-primary text-white' : ($status == 'tidak tersedia' ? 'bg-secondary text-white' : 'bg-info text-dark') }}">
                                                {{ ucfirst($item->status) }}
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            @php $kondisi = strtolower($item->kondisi); @endphp
                                            <span class="badge px-3 py-2
                                                {{ $kondisi == 'sedang maintenance' ? 'bg-warning text-dark' : ($kondisi == 'rusak' ? 'bg-danger text-white' : 'bg-primary text-white') }}">
                                                {{ ucfirst($item->kondisi) }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    {{-- Card versi Mobile --}}
                    <div class="d-block d-md-none">
                        @foreach ($items as $item)
                            <div class="card mb-3 shadow-sm border-0 rounded-3">
                                <div class="card-body p-3">
                                    <h6 class="fw-bold text-primary mb-2">{{ $item->nama_barang }}</h6>
                                    <p class="mb-1"><strong>Kode:</strong> {{ $item->kode_inventaris_barang }}</p>
                                    <p class="mb-1"><strong>Kategori:</strong> {{ $item->kategori->nama_kategori ?? '-' }}</p>
                                    <p class="mb-1"><strong>Spesifikasi:</strong> {{ $item->spesifikasi }}</p>
                                    <p class="mb-1"><strong>Kelengkapan:</strong> {{ $item->kelengkapan }}</p>
                                    <p class="mb-1"><strong>Tahun:</strong> {{ $item->tahun_perolehan }}</p>
                                    <p class="mb-1"><strong>Lokasi:</strong> {{ $item->lokasi }}</p>
                                    <p class="mb-1"><strong>Status:</strong> 
                                        <span class="badge 
                                            {{ strtolower($item->status) == 'tersedia' ? 'bg-primary text-white' : (strtolower($item->status) == 'tidak tersedia' ? 'bg-secondary text-white' : 'bg-info text-dark') }}">
                                            {{ ucfirst($item->status) }}
                                        </span>
                                    </p>
                                    <p class="mb-0"><strong>Kondisi:</strong> 
                                        <span class="badge 
                                            {{ strtolower($item->kondisi) == 'sedang maintenance' ? 'bg-warning text-dark' : (strtolower($item->kondisi) == 'rusak' ? 'bg-danger text-white' : 'bg-primary text-white') }}">
                                            {{ ucfirst($item->kondisi) }}
                                        </span>
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    {{-- Pagination --}}
                    <div class="card-footer bg-white border-0 py-3">
                        <div class="d-flex justify-content-center">
                            {{ $items->withQueryString()->links() }}
                        </div>
                    </div>
                @else
                    <div class="text-center py-5 text-muted animate__animated animate__fadeIn">
                        <i class="fas fa-exclamation-circle fa-2x mb-3 text-warning"></i>
                        <h6 class="fw-bold">Data Tidak Ditemukan</h6>
                        <p class="mb-0">Barang dengan keyword <strong>"{{ request('search') }}"</strong> tidak tersedia.</p>
                    </div>
                @endif
            @else
                <div class="text-center py-5 text-muted animate__animated animate__fadeIn">
                    <i class="fas fa-search fa-2x mb-3 text-primary"></i>
                    <h6 class="fw-bold">Silakan Cari Barang</h6>
                    <p class="mb-0">Masukkan kode atau nama barang untuk mulai pencarian</p>
                </div>
            @endif  
        </div>
    </div>
</div>

{{-- Style & Script tambahan --}}
@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
<style>
    .header-inventory {
        background: linear-gradient(90deg, #2563eb, #1e3a8a);
    }
    .thead-inventory {
        background: linear-gradient(90deg, #2563eb, #1e3a8a);
    }
    .btn-modern-primary {
        background: linear-gradient(135deg, #2563eb, #1e3a8a);
        border: none;
        color: #fff;
        transition: all 0.3s ease-in-out;
        position: relative;
        overflow: hidden;
    }
    .btn-modern-primary:hover {
        background: linear-gradient(135deg, #1e3a8a, #2563eb);
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(37, 99, 235, 0.4);
    }
    .btn-clear {
        position: absolute;
        right: 15px;
        top: 50%;
        transform: translateY(-50%);
        border: none;
        background: transparent;
        color: #aaa;
        font-size: 1.2rem;
        cursor: pointer;
        transition: color 0.2s ease-in-out;
    }
    .btn-clear:hover { color: #dc3545; }
    .ripple::after {
        content: "";
        position: absolute;
        border-radius: 50%;
        width: 100px;
        height: 100px;
        transform: scale(0);
        background: rgba(255,255,255,0.5);
        opacity: 0;
        transition: transform 0.5s, opacity 1s;
        pointer-events: none;
    }
    .ripple:active::after {
        transform: translate(-50%, -50%) scale(3);
        opacity: 1;
        transition: 0s;
        left: 50%;
        top: 50%;
    }
    .table-row-animate {
        transition: all 0.2s ease-in-out;
    }
    .table-row-animate:hover {
        background-color: #f0f5ff !important;
        transform: scale(1.01);
    }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener("DOMContentLoaded", function () {
    const input = document.getElementById("searchInput");
    const clearBtn = document.getElementById("clearSearch");

    function toggleClearBtn() {
        clearBtn.style.display = input.value ? "block" : "none";
    }

    input.addEventListener("input", toggleClearBtn);

    clearBtn.addEventListener("click", function () {
        input.value = "";
        toggleClearBtn();
        input.focus();
    });

    toggleClearBtn();
});
</script>
@endpush
@endsection
