@extends('dashboard.template.app')

@section('title', 'Data Maintenance')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Data Maintenance</h1>

   

    {{-- Alert Sukses --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Card Data --}}
    <div class="card shadow mb-4 border-0 rounded-3">
        <div class="card-body">
            @if($maintenances->count() > 0)
            <div class="table-responsive">
                <table class="table table-bordered align-middle text-center" id="maintenanceTable" width="100%" cellspacing="0">
                    <thead class="table-primary text-dark fw-bold">
                        <tr>
                            <th>ID</th>
                            <th>Nama Barang</th>
                            <th>Judul</th>
                            <th>Tanggal Mulai</th>
                            <th>Tanggal Selesai</th>
                            <th>Deskripsi</th>
                            <th>Vendor</th>
                            <th>Status Barang</th>
                            <th>Dibuat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($maintenances as $maintenance)
                        <tr>
                            <td>{{ $maintenance->id }}</td>
                            <td>
                                {{ $maintenance->item->nama_barang ?? '-' }}
                            </td>
                            <td class="text-start">{{ $maintenance->title }}</td>
                            <td>{{ \Carbon\Carbon::parse($maintenance->start_date)->format('d-m-Y') }}</td>
                            <td>
                                {{ $maintenance->end_date 
                                    ? \Carbon\Carbon::parse($maintenance->end_date)->format('d-m-Y') 
                                    : '-' }}
                            </td>
                            <td class="text-start">{{ $maintenance->description ?? '-' }}</td>
                            <td>{{ $maintenance->vendor_name ?? '-' }}</td>
                            <td>
                                @php
                                    $kondisi = $maintenance->item->kondisi ?? 'Tidak Diketahui';
                                    $badgeClass = 'bg-secondary';
                                    if ($kondisi === 'sedang maintenance') $badgeClass = 'bg-warning text-dark';
                                    elseif ($kondisi === 'baik') $badgeClass = 'bg-success';
                                @endphp
                                <span class="badge {{ $badgeClass }}">
                                    {{ ucfirst($kondisi) }}
                                </span>
                            </td>
                            <td>{{ $maintenance->created_at->format('d-m-Y H:i') }}</td>
                            <td>
                                {{-- Tombol History --}}
                                @if($maintenance->item)
                                <a href="{{ route('maintenance.history', $maintenance->item_id) }}" 
                                   class="btn btn-info btn-sm me-1" title="History Maintenance">
                                    <i class="fas fa-history"></i>
                                </a>
                                @endif

                                {{-- Tombol Edit --}}
                                <a href="{{ route('maintenance.edit', $maintenance->id) }}" 
                                   class="btn btn-primary btn-sm me-1" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>

                                {{-- Tombol Hapus --}}
                                <form action="{{ route('maintenance.destroy', $maintenance->id) }}" 
                                      method="POST" style="display:inline-block" 
                                      onsubmit="return confirm('Yakin ingin hapus data?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm" type="submit" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

                {{-- Pagination --}}
                <div class="mt-3 d-flex justify-content-center">
                    {{ $maintenances->links() }}
                </div>
            </div>
            @else
                <div class="text-center text-muted fst-italic">Belum ada data maintenance.</div>
            @endif
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        $('#maintenanceTable').DataTable({
            ordering: true,
            paging: true,
            searching: true,
            lengthChange: true,
            pageLength: 10,
            info: true,
            autoWidth: false,
            language: {
                search: "Cari:",
                paginate: {
                    next: "Selanjutnya",
                    previous: "Sebelumnya"
                },
                zeroRecords: "Tidak ada data yang cocok."
            },
            columnDefs: [
                { orderable: false, targets: 9 } // nonaktifkan aksi dalah kolom 
            ]
        });
    });
</script>

@endsection

