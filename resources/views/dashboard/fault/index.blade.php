@extends('dashboard.template.app')

@section('title', 'Data Barang Rusak')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12"> 
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-success">Data Barang Rusak</h6>
                    @if(Auth::user()->kelas == 'admin')
                        <a href="{{ route('fault.downloadPdf') }}" class="btn btn-sm btn-danger shadow-sm">
                            <i class="fas fa-download fa-sm text-white-50"></i> Download PDF
                        </a>
                        <a href="{{ route('fault.create') }}" class="btn btn-sm btn-success shadow-sm">
                            <i class="fas fa-plus fa-sm text-white-50"></i> Tambah Barang Rusak
                        </a>
                    @endif
                </div>
                <div class="card-body">
                    @if (session('Pesan'))
                        <div class="alert alert-success" role="alert">
                            {{ session('Pesan') }}
                        </div>
                    @endif

                    @if($datas->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped" width="100%" cellspacing="0">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Barang</th>
                                        <th>Jenis Barang</th>
                                        <th>Kondisi</th>
                                        <th>Kode Barang</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php $no = $datas->firstItem(); @endphp
                                    @foreach($datas as $row)
                                        <tr>
                                            <td>{{ $no++ }}</td>
                                            <td>{{ $row->name ?? '-' }}</td>
                                            <td>{{ $row->jenisBarang->name ?? '-' }}</td>
                                            <td>{{ ucfirst($row->kondisi) }}</td>
                                            <td>{{ $row->kode_barang }}</td>
                                            <td>
                                                <a href="{{ route('fault.edit', $row->id) }}" class="btn btn-sm btn-primary">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="{{ route('fault.destroy', $row->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Yakin hapus data ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="d-flex justify-content-center">
                            {{ $datas->links() }}
                        </div>
                    @else
                        <div class="alert alert-warning text-center">
                            Tidak Ada Data Barang Rusak
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
