@extends('dashboard.template.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card shadow mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Cari Barang yang Sedang Dipinjam</h5>
                </div>
                <div class="card-body">

                    @if(session('message'))
                        <div class="alert alert-info">{{ session('message') }}</div>
                    @endif

                    <form action="{{ route('loan.kembali.search') }}" method="POST" novalidate>
                        @csrf

                        <div class="form-group">
                            <label for="email">Masukkan Email Pemilik Barang</label>
                            <input
                                type="email"
                                class="form-control @error('email') is-invalid @enderror"
                                id="email"
                                name="email"
                                value="{{ old('email') }}"
                                placeholder="example@gmail.com"
                                required
                            >
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary btn-block">
                            <i class="fas fa-search mr-2"></i> Cari Barang
                        </button>
                    </form>

                </div>
            </div>

        </div>
    </div>
</div>
@endsection
