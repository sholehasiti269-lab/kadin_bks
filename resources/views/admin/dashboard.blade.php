@extends('layouts.admin')

@section('content')
<div class="container-fluid pt-4 px-4">
    <h5 class="mb-4 fw-bold">Ringkasan Utama</h5>
    
    <div class="row g-4">
        <div class="col-sm-6 col-xl-3">
            <div class="rounded d-flex align-items-center justify-content-between p-4 shadow-sm" style="background-color: #C0C0C0;">
                <div class="bg-white rounded p-2 shadow-sm">
                    <i class="fa fa-newspaper fa-2x text-info"></i>
                </div>
                <div class="ms-3 text-end">
                    <h2 class="mb-0 fw-bold">{{ $totalBerita }}</h2>
                    <small>Berita</small>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="rounded d-flex align-items-center justify-content-between p-4 shadow-sm" style="background-color: #C0C0C0;">
                <div class="bg-white rounded p-2 shadow-sm">
                    <i class="fa fa-tasks fa-2x text-danger"></i>
                </div>
                <div class="ms-3 text-end">
                    <h2 class="mb-0 fw-bold">{{ $totalProgram }}</h2>
                    <small>Program</small>
                </div>
            </div>
        </div>

        </div>

    <div class="row mt-5 justify-content-center">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm p-4 text-center" style="background-color: #FFC107; border-radius: 15px;">
                <div style="max-width: 250px; margin: auto; position: relative;">
                    <canvas id="dynamicChart"></canvas>
                    <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); font-weight: bold; font-size: 1.2rem;">
                        AKTIVITAS
                    </div>
                </div>
                <div class="mt-4 small fw-bold text-dark">
                    <span>Berita: {{ $persenBerita }}%</span> | 
                    <span>Program: {{ $persenProgram }}%</span> | 
                    <span>Layanan: {{ $persenLayanan }}%</span>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('dynamicChart').getContext('2d');
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Berita', 'Program', 'Layanan'],
            datasets: [{
                // Data ini sekarang diambil dari variabel PHP controller
                data: [{{ $persenBerita }}, {{ $persenProgram }}, {{ $persenLayanan }}],
                backgroundColor: ['#0D6EFD', '#DC3545', '#198754'],
                borderWidth: 0
            }]
        },
        options: {
            cutout: '70%',
            plugins: { legend: { display: false } }
        }
    });
</script>
@endsection