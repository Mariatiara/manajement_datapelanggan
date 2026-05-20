@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">
                Dashboard Admin
            </h2>

            <p class="text-muted">
                Sistem Manajemen Data Pegawai
            </p>
        </div>

        <div>
            <a href="/pegawai/create"
               class="btn btn-primary shadow-sm">
                <i class="fa fa-plus"></i>
                Tambah Pegawai
            </a>
        </div>
    </div>

    <!-- CARD TOTAL -->
    <div class="row mb-4">

        <div class="col-md-4 mb-3">

            <div class="card border-0 shadow-lg rounded-4">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>
                            <h6 class="text-muted">
                                Total Pegawai
                            </h6>

                            <h1 class="fw-bold">
                                {{ $total }}
                            </h1>
                        </div>

                        <div class="bg-primary text-white rounded-circle
                                    d-flex align-items-center justify-content-center"
                             style="width:70px;height:70px;">

                            <i class="fa fa-users fa-2x"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <!-- CHART -->
    <div class="row">

        <!-- GENDER -->
        <div class="col-lg-4 mb-4">

            <div class="card border-0 shadow rounded-4 h-100">

                <div class="card-body">

                    <h5 class="fw-bold mb-4">
                        Perbandingan Gender
                    </h5>

                    <canvas id="genderChart"></canvas>

                </div>

            </div>

        </div>

        <!-- PENDIDIKAN -->
        <div class="col-lg-4 mb-4">

            <div class="card border-0 shadow rounded-4 h-100">

                <div class="card-body">

                    <h5 class="fw-bold mb-4">
                        Pendidikan Terakhir
                    </h5>

                    <canvas id="pendidikanChart"></canvas>

                </div>

            </div>

        </div>

        <!-- USIA -->
        <div class="col-lg-4 mb-4">

            <div class="card border-0 shadow rounded-4 h-100">

                <div class="card-body">

                    <h5 class="fw-bold mb-4">
                        Kategori Usia
                    </h5>

                    <canvas id="usiaChart"></canvas>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection


@push('scripts')

<script>

    // =========================
    // CHART GENDER
    // =========================

    const genderChart = new Chart(
        document.getElementById('genderChart'),
        {
            type: 'doughnut',

            data: {
                labels: ['Laki-laki', 'Perempuan'],

                datasets: [{
                    data: [
                        {{ $laki }},
                        {{ $perempuan }}
                    ],

                    backgroundColor: [
                        '#0d6efd',
                        '#ff4da6'
                    ],

                    borderWidth: 2
                }]
            },

            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        }
    );



    // =========================
    // CHART PENDIDIKAN
    // =========================

    const pendidikanChart = new Chart(
        document.getElementById('pendidikanChart'),
        {
            type: 'bar',

            data: {

                labels: [
                    'SD',
                    'SMP',
                    'SMA',
                    'D3',
                    'S1',
                    'S2',
                    'S3'
                ],

                datasets: [{

                    label: 'Jumlah Pegawai',

                    data: [
                        {{ $sd }},
                        {{ $smp }},
                        {{ $sma }},
                        {{ $d3 }},
                        {{ $s1 }},
                        {{ $s2 }},
                        {{ $s3 }}
                    ],

                    backgroundColor: [
                        '#0d6efd',
                        '#6610f2',
                        '#6f42c1',
                        '#d63384',
                        '#dc3545',
                        '#fd7e14',
                        '#198754'
                    ],

                    borderRadius: 10
                }]
            },

            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false
                    }
                },

                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        }
    );



    // =========================
    // CHART USIA
    // =========================

    const usiaChart = new Chart(
        document.getElementById('usiaChart'),
        {
            type: 'pie',

            data: {

                labels: [
                    '<25',
                    '25-35',
                    '36-45',
                    '46-55',
                    '>55'
                ],

                datasets: [{

                    data: [
    {{ $usia1 }},
    {{ $usia2 }},
    {{ $usia3 }},
    {{ $usia4 }},
    {{ $usia5 }}
],

                    backgroundColor: [
                        '#0dcaf0',
                        '#198754',
                        '#ffc107',
                        '#fd7e14',
                        '#dc3545'
                    ]
                }]
            },

            options: {
                responsive: true,

                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        }
    );

</script>

@endpush