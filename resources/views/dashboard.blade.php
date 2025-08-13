@extends('layouts.app')

@section('content')
<style>
    /* Sidebar Galaxy Gradient */
    .sidebar {
        background: linear-gradient(180deg, #00f2ffff,  #265631ff, #23243fff);
        min-height: 100vh;
        color: white;
        padding-top: 20px;
    }
    .sidebar a {
        color: #dbeafe;
        font-weight: 500;
    }
    .sidebar a:hover {
        background: rgba(255, 255, 255, 0.15);
        border-radius: 5px;
        color: white;
    }
    /* Pisahkan sidebar & main content */
    .main-content {
        background-color: #f8f9fa;
        padding: 20px;
        min-height: 100vh;
    }
    /* Card style */
    .card-header {
        background: linear-gradient(90deg, #42cf63ff, #000dffff);
        color: white;
        font-weight: bold;
    }
</style>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <nav class="col-md-2 sidebar">
            <div class="sidebar-sticky">
                <h5 class="sidebar-heading text-center">Dashboard</h5>
                <ul class="nav flex-column mt-4">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('informasi.index') }}">
                            Informasi
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('kemampuan.index') }}">
                            Kemampuan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('projek.index') }}">
                            Projek
                        </a>
                    </li>
                </ul>
            </div>
        </nav>

        <!-- Dashboard Content -->
        <main class="col-md-10 ml-sm-auto col-lg-10 main-content">
            <h1 class="mb-4">Dashboard</h1>

            <!-- Statistik -->
            <div class="row">
                <div class="col-md-3 mb-3">
                    <div class="card border-0 shadow">
                        <div class="card-header">Earnings (Monthly)</div>
                        <div class="card-body">
                            <h4>$40,000</h4>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card border-0 shadow">
                        <div class="card-header">Earnings (Annual)</div>
                        <div class="card-body">
                            <h4>$215,000</h4>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card border-0 shadow">
                        <div class="card-header">Tasks</div>
                        <div class="card-body">
                            <div class="progress">
                                <div class="progress-bar bg-info" style="width: 50%">50%</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card border-0 shadow">
                        <div class="card-header">Pending Requests</div>
                        <div class="card-body">
                            <h4>18</h4>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Grafik -->
            <div class="row mt-4">
                <div class="col-md-8">
                    <div class="card shadow border-0">
                        <div class="card-header">Earnings Overview</div>
                        <div class="card-body">
                            <canvas id="earningsChart"></canvas>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card shadow border-0">
                        <div class="card-header">Revenue Sources</div>
                        <div class="card-body">
                            <canvas id="revenueChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<!-- Chart.js CDN + script -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('earningsChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul'],
            datasets: [{
                label: 'Earnings',
                data: [0, 10000, 5000, 15000, 10000, 20000, 15000],
                borderColor: 'rgba(78, 115, 223, 1)',
                backgroundColor: 'rgba(78, 115, 223, 0.1)',
                tension: 0.4,
                fill: true
            }]
        }
    });

    const pie = document.getElementById('revenueChart').getContext('2d');
    new Chart(pie, {
        type: 'doughnut',
        data: {
            labels: ['Direct', 'Social', 'Referral'],
            datasets: [{
                data: [55, 30, 15],
                backgroundColor: ['#4e73df', '#1cc88a', '#36b9cc'],
            }]
        }
    });
</script>
@endsection