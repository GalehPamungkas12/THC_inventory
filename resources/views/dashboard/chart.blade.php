@extends('dashboard.template.app')

@section('content')
<div class="container-fluid px-2 px-md-4">

    {{-- Welcome message --}}
    <div class="row mb-3">
        <div class="col-12">
            <div class="alert alert-info shadow-sm">
                {{ $welcomeMessage ?? 'Dashboard Utama' }} - Selamat datang, {{ $user->name ?? 'User' }} 👋
            </div>
        </div>
    </div>

    <div class="row g-3">
        {{-- Statistik Barang (Bar Chart) --}}
        <div class="col-12 col-md-6">
            <div class="card shadow-sm h-100">
                <div class="card-header py-2">
                    <h6 class="m-0 fw-bold text-primary">Statistik Barang</h6>
                </div>
                <div class="card-body position-relative" style="min-height:300px;">
                    <h5 class="text-center mb-2">Jumlah Barang</h5>
                    <canvas id="barangChart" class="w-100" style="height:250px;"></canvas>
                    <div id="spinnerBarang" class="spinner-overlay">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden"></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Distribusi Barang (Pie Chart) --}}
        <div class="col-12 col-md-6">
            <div class="card shadow-sm h-100">
                <div class="card-header py-2">
                    <h6 class="m-0 fw-bold text-success">Distribusi Barang</h6>
                </div>
                <div class="card-body position-relative" style="min-height:300px;">
                    <h5 class="text-center mb-2">Pie Chart</h5>
                    <canvas id="barangPieChart" class="w-100" style="height:250px;"></canvas>
                    <div id="spinnerBarangPie" class="spinner-overlay">
                        <div class="spinner-border text-success" role="status">
                            <span class="visually-hidden"></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection

@push('styles')
<style>
    .spinner-overlay {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        z-index: 10;
        background-color: rgba(255, 255, 255, 0.7);
        padding: 15px;
        border-radius: 50%;
    }
</style>
@endpush

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function() {

    // ===== Bar Chart =====
    const barangCtx = document.getElementById('barangChart').getContext('2d');
    const spinnerBarang = document.getElementById('spinnerBarang');
    new Chart(barangCtx, {
        type: 'bar',
        data: {
            labels: ['Jenis Barang', 'Tersedia', 'Dipinjam'],
            datasets: [{
                label: 'Jumlah',
                data: [
                    {{ $x ?? 0 }},
                    {{ $y ?? 0 }},
                    {{ $z ?? 0 }}
                ],
                backgroundColor: ['#36A2EB', '#4BC0C0', '#FF6384'],
                borderColor: ['#2a81ba', '#3c8f8f', '#cc4c67'],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            animation: {
                duration: 1500,
                onComplete: () => spinnerBarang.style.display = 'none'
            },
            plugins: {
                legend: { display: false },
                tooltip: { enabled: true }
            },
            scales: {
                y: { beginAtZero: true, ticks: { precision: 0 } }
            }
        }
    });

    // ===== Pie Chart =====
    const barangPieCtx = document.getElementById('barangPieChart').getContext('2d');
    const spinnerBarangPie = document.getElementById('spinnerBarangPie');
    new Chart(barangPieCtx, {
        type: 'pie',
        data: {
            labels: ['Jenis Barang', 'Tersedia', 'Dipinjam'],
            datasets: [{
                data: [
                    {{ $x ?? 0 }},
                    {{ $y ?? 0 }},
                    {{ $z ?? 0 }}
                ],
                backgroundColor: ['#36A2EB', '#4BC0C0', '#FF6384'],
                hoverOffset: 10
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            animation: {
                duration: 1200,
                onComplete: () => spinnerBarangPie.style.display = 'none'
            },
            plugins: {
                tooltip: {
                    callbacks: {
                        label: (context) => context.label + ': ' + context.raw
                    }
                },
                legend: { position: 'bottom' }
            }
        }
    });

});
</script>
@endsection
