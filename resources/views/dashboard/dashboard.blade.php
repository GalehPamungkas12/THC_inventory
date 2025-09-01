@extends('dashboard.template.app')

@section('content')
<div class="container">

    <!-- Pesan Welcome -->
    @if(session('Pesan'))
        <div class="alert alert-success shadow-sm border-0 fade show" role="alert">
            <h5 class="mb-0"><i class="fas fa-check-circle mr-2"></i> {{ session('Pesan') }}</h5>
        </div>
    @endif

    <!-- Heading -->
    <div class="mb-4">
        <h1 class="h3 text-gray-800 font-weight-bold">
            {{ $welcomeMessage ?? 'Dashboard Utama' }}
        </h1>
        <p class="text-muted mb-0">Ringkasan data inventaris terbaru</p>
    </div>

    <!-- Content Row -->
    <div class="row">

        <!-- Jenis Barang -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow-sm h-100 py-2 rounded-lg">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Jenis Barang
                            </div>
                            <div class="h4 mb-0 font-weight-bold text-gray-800">{{ $x ?? 0 }}</div>
                        </div>
                        <i class="fas fa-box fa-2x text-primary"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Barang Tersedia -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow-sm h-100 py-2 rounded-lg">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Barang Tersedia
                            </div>
                            <div class="h4 mb-0 font-weight-bold text-gray-800">{{ $y ?? 0 }}</div>
                        </div>
                        <i class="fas fa-check-circle fa-2x text-success"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Barang Dipinjam (Admin & Superadmin) -->
        @if(isset($a->role) && in_array(strtolower($a->role), ['admin', 'superadmin']))
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow-sm h-100 py-2 rounded-lg">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Barang Dipinjam
                            </div>
                            <div class="h4 mb-0 font-weight-bold text-gray-800">{{ $z ?? 0 }}</div>
                        </div>
                        <i class="fas fa-folder-open fa-2x text-info"></i>
                    </div>
                </div>
            </div>
        </div>
        @endif

        <!-- Status Akun -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow-sm h-100 py-2 rounded-lg">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Status Akun
                            </div>
                            <div class="h6 mb-0 font-weight-bold text-gray-800">
                                {{ ucfirst($a->role ?? 'Guest') }} 
                                <small class="text-muted">(ID: {{ $a->id ?? '-' }})</small>
                            </div>
                        </div>
                        <i class="fas fa-user-shield fa-2x text-warning"></i>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Illustrasi & Info -->
    <div class="row">
        <div class="col-md-6">
            <div class="card shadow-lg mb-4 border-0 rounded-lg">
 <div class="card-header text-white py-3 shadow-sm"
     style="background: linear-gradient(90deg, #2563eb, #1e3a8a);">
    <h6 class="m-0 fw-bold d-flex align-items-center">
        <i class="fas fa-archive me-2"></i> E-Inventory
    </h6>
</div>

                <div class="card-body">
                    <div class="text-center">
                        <img class="img-fluid px-3 px-sm-4 mt-3 mb-4"
                             style="width: 18rem;"
                             src="{{ asset('image/icon_inventory2.jpg') }}"
                             alt="Illustrasi">
                    </div>
                    <p class="text-justify">
                        Selamat datang di <strong>Aplikasi E-Inventory</strong>   
                        Aplikasi ini digunakan untuk <em>merekap data barang</em> sehingga memudahkan 
                        <span class="text-primary font-weight-bold">pengelolaan inventaris</span> 
                        bagi semua pengguna.
                    </p>
                </div>
            </div>
        </div>

        <!-- Area Statistik -->
        <div class="col-md-6">
            <div class="card shadow-lg mb-4 border-0 rounded-lg">
               <div class="card-header text-white py-3 shadow-sm"
     style="background: linear-gradient(90deg, #2563eb, #1e3a8a);">
    <h6 class="m-0 fw-bold d-flex align-items-center">
        <i class="fas fa-chart-bar me-2"></i> Statistik
    </h6>
</div>

                <div class="card-body">
                    <p class="text-muted">📈 Grafik dan data tambahan akan ditampilkan di sini.</p>
                    <div class="text-center">
                        <i class="fas fa-chart-pie fa-5x text-primary"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
