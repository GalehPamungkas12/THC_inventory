@extends('dashboard.template.app') 
@section('content')

<div class="container animate__animated animate__fadeIn">
   <div class="row">
       <div class="col-md-12">

           {{-- Notifikasi --}}
           @if (session('message'))
               <div class="alert alert-success shadow-sm rounded-pill px-4 py-2 mb-3">
                   <i class="fas fa-check-circle me-2"></i> {{ session('message') }}
               </div>
           @endif
           @if (session('error'))
               <div class="alert alert-danger shadow-sm rounded-pill px-4 py-2 mb-3">
                   <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
               </div>
           @endif

           {{-- 🔍 Form Search & Filter --}}
           <div class="card shadow-sm border-0 rounded-3 mb-4">
               <div class="card-body">
                   <form method="GET" action="{{ route('loan.index') }}" class="row g-3 align-items-end">
                       <div class="col-md-3">
                           <label class="form-label fw-bold">Nama Peminjam</label>
                           <input type="text" name="peminjam" class="form-control" 
                                  value="{{ request('peminjam') }}" placeholder="Cari nama...">
                       </div>
                       <div class="col-md-3">
                           <label class="form-label fw-bold">Status</label>
                           <select name="status" class="form-select">
                               <option value="">-- Semua --</option>
                               <option value="ya" {{ request('status') == 'ya' ? 'selected' : '' }}>Proses Verifikasi</option>
                               <option value="tidak" {{ request('status') == 'tidak' ? 'selected' : '' }}>Sedang Dipinjam</option>
                               <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                           </select>
                       </div>
                       <div class="col-md-3">
                           <label class="form-label fw-bold">Tanggal Pinjam</label>
                           <input type="date" name="tanggal" class="form-control" 
                                  value="{{ request('tanggal') }}">
                       </div>
                       <div class="col-md-3">
                           <button type="submit" class="btn btn-modern-primary w-100">
                               <i class="fas fa-search me-2"></i> Cari
                           </button>
                       </div>
                   </form>
               </div>
           </div>

           {{-- 📂 Export PDF/Excel --}}
           <div class="card shadow-sm border-0 rounded-3 mb-4">
               <div class="card-body">
                   <form method="GET" action="{{ route('loan.export.pdf') }}" target="_blank" class="row g-3 align-items-end">
                       <div class="col-md-3">
                           <label class="form-label fw-bold">Pilih Bulan</label>
                           <select name="bulan" class="form-select" required>
                               @foreach(range(1,12) as $m)
                                   <option value="{{ $m }}" {{ request('bulan', date('n')) == $m ? 'selected' : '' }}>
                                       {{ \Carbon\Carbon::create()->month($m)->translatedFormat('F') }}
                                   </option>
                               @endforeach
                           </select>
                       </div>
                       <div class="col-md-3">
                           <label class="form-label fw-bold">Pilih Tahun</label>
                           <select name="tahun" class="form-select" required>
                               @for($y = date('Y')-5; $y <= date('Y'); $y++)
                                   <option value="{{ $y }}" {{ request('tahun', date('Y')) == $y ? 'selected' : '' }}>
                                       {{ $y }}
                                   </option>
                               @endfor
                           </select>
                       </div>
                       <div class="col-md-6 d-flex gap-2">
                           <button type="submit" class="btn btn-danger">
                               <i class="fas fa-file-pdf me-2"></i> Export PDF
                           </button>
                           <a href="{{ route('loan.export.excel', ['bulan'=>request('bulan',date('n')), 'tahun'=>request('tahun',date('Y'))]) }}" 
                              class="btn btn-success">
                               <i class="fas fa-file-excel me-2"></i> Export Excel
                           </a>
                       </div>
                   </form>
               </div>
           </div>

           @php $no = 1; @endphp
           @forelse($grouped as $key => $items)
               @php
                   $first   = $items->first();
                   $tanggal = \Carbon\Carbon::parse($first->tanggal_pinjam)->format('d/m/Y');
               @endphp

               <div class="card shadow border-0 rounded-3 mb-4">
                   {{-- Header --}}
                   <div class="card-header text-white py-3" 
                        style="background: linear-gradient(90deg, #2563eb, #1e3a8a);">
                       <h6 class="m-0 fw-bold">
                           <i class="fas fa-user me-2"></i> {{ $first->peminjam }}
                           <span class="ms-3">
                               <i class="fas fa-calendar-alt me-2"></i> {{ $tanggal }}
                           </span>
                       </h6>
                   </div>

                   {{-- Body --}}
                   <div class="card-body">
                       <div class="table-responsive">
                           <table class="table table-hover align-middle text-center mb-0">
                               <thead class="text-white text-uppercase" 
                                      style="background: linear-gradient(90deg, #2563eb, #1e3a8a);">
                                   <tr>
                                       <th>No</th>
                                       <th>Nama Barang</th>
                                       <th>Kode Barang</th>
                                       <th>Tanggal Pinjam</th>
                                       <th>Tanggal Kembali</th>
                                       <th>Kondisi Pinjam</th>
                                       <th>Kondisi Kembali</th>
                                       <th>Status</th>
                                       <th>Aksi</th>
                                   </tr>
                               </thead>
                               <tbody>
                                   @foreach($items as $row)
                                       <tr class="table-row-animate">
                                           <td>{{ $no++ }}</td>
                                           <td class="text-start">
                                               <i class="fas fa-box me-1 text-primary"></i>
                                               {{ $row->name }}
                                           </td>
                                           <td>
                                               <span class="badge bg-gradient-primary text-white px-2">
                                                   {{ $row->kode_barang }}
                                               </span>
                                           </td>
                                           <td>{{ \Carbon\Carbon::parse($row->tanggal_pinjam)->format('d/m/Y') }}</td>
                                           <td>
                                               {{ $row->tanggal_kembali 
                                                  ? \Carbon\Carbon::parse($row->tanggal_kembali)->format('d/m/Y') 
                                                  : '-' }}
                                           </td>
                                           <td>{{ $row->kondisi ?? '-' }}</td>
                                           <td>{{ $row->kondisi_kembali ?? '-' }}</td>
                                           <td>
                                               @if($row->tersedia == 'ya')
                                                   <span class="badge bg-warning text-dark px-3 py-2">Proses Verifikasi</span>
                                               @elseif($row->tersedia == 'tidak')
                                                   <span class="badge bg-info text-dark px-3 py-2">Sedang Dipinjam</span>
                                               @elseif($row->tersedia == 'selesai')
                                                   <span class="badge bg-success px-3 py-2">Selesai / Dikembalikan</span>
                                               @else
                                                   <span class="badge bg-secondary px-3 py-2">-</span>
                                               @endif
                                           </td>
                                           <td>
                                               {{-- Jika role admin/superadmin --}}
                                               @if(in_array(Auth::user()->role, ['admin','superadmin']))
                                                   @if($row->tersedia == 'ya')
                                                       <form action="{{ route('loan.verify', $row->id) }}" 
                                                             method="POST" class="d-inline">
                                                           @csrf
                                                           <button class="btn btn-modern-primary btn-sm rounded-pill px-3 shadow-sm" type="submit">
                                                               <i class="fas fa-check me-1"></i> Verifikasi
                                                           </button>
                                                       </form>
                                                   @elseif($row->tersedia == 'tidak')
                                                       <form action="{{ route('loan.completeReturn', $row->id) }}" 
                                                             method="POST" class="d-inline">
                                                           @csrf
                                                           <button class="btn btn-warning btn-sm rounded-pill px-3 shadow-sm" type="submit">
                                                               <i class="fas fa-undo-alt me-1"></i> Tandai Selesai
                                                           </button>
                                                       </form>
                                                   @elseif($row->tersedia == 'selesai')
                                                       <button class="btn btn-success btn-sm rounded-pill px-3 shadow-sm" disabled>
                                                           <i class="fas fa-flag-checkered me-1"></i> Peminjaman Selesai
                                                       </button>
                                                   @endif
                                               @else
                                                   {{-- Jika role user hanya bisa lihat --}}
                                                   <button class="btn btn-secondary btn-sm rounded-pill px-3 shadow-sm" disabled>
                                                       {{ $row->tersedia == 'tidak' ? 'Sedang Dipinjam' : 'Selesai' }}
                                                   </button>
                                               @endif
                                           </td>
                                       </tr>
                                   @endforeach
                               </tbody>
                           </table>
                       </div>
                   </div>
               </div>
           @empty
               <div class="alert alert-info shadow-sm">
                   <i class="fas fa-info-circle me-2"></i> Belum ada data peminjaman.
               </div>
           @endforelse

       </div>
   </div>
</div>

{{-- Style tambahan --}}
@push('styles')
<style>
    .btn-modern-primary {
        background: linear-gradient(135deg, #2563eb, #1e3a8a);
        border: none;
        color: #fff;
        transition: all 0.3s ease-in-out;
        box-shadow: 0 4px 10px rgba(37, 99, 235, 0.3);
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
        background-color: #f0f5ff !important;
        transform: scale(1.01);
    }
    .bg-gradient-primary {
        background: linear-gradient(135deg, #2563eb, #1e3a8a) !important;
    }
</style>
@endpush

@endsection 