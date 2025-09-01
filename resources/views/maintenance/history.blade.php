@extends('dashboard.template.app')

@section('title', 'Riwayat Maintenance Barang')

@section('content')
<div class="container my-4">
    <h2 class="mb-4 text-primary fw-bold">
        Riwayat Maintenance Barang: <span class="text-dark">{{ $item->nama_barang ?? 'Barang sudah dihapus' }}</span>
    </h2>

    @php
        $maintenances = \App\Models\Maintenance::withTrashed()
            ->where('item_id', $item->id ?? null)
            ->orderBy('start_date', 'desc')
            ->paginate(10);
    @endphp

    @if($maintenances->isEmpty())
        <div class="alert alert-warning" role="alert">
            Tidak ada riwayat maintenance untuk barang ini.
        </div>
    @else
        <div class="table-responsive shadow-sm rounded">
            <table class="table table-striped table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Judul</th>
                        <th>Tanggal Mulai</th>
                        <th>Tanggal Selesai</th>
                        <th>Vendor</th>
                        <th>Deskripsi</th>
                        <th>Dibuat Pada</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($maintenances as $maintenance)
                        <tr>
                            <td class="fw-semibold">{{ $maintenance->title }}</td>
                            <td>{{ \Carbon\Carbon::parse($maintenance->start_date)->format('d M Y') }}</td>
                            <td>{{ $maintenance->end_date ? \Carbon\Carbon::parse($maintenance->end_date)->format('d M Y') : '-' }}</td>
                            <td>{{ $maintenance->vendor_name ?? '-' }}</td>
                            <td>{{ \Illuminate\Support\Str::limit($maintenance->description, 80, '...') ?? '-' }}</td>
                            <td>{{ $maintenance->created_at ? $maintenance->created_at->format('d M Y H:i') : '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="d-flex justify-content-center mt-3">
                {{ $maintenances->links() }}
            </div>
        </div>
    @endif
</div>
@endsection

