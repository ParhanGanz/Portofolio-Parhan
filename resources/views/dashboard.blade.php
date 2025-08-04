@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <nav class="col-md-2 bg-light sidebar">
            <div class="sidebar-sticky">
                <h5 class="sidebar-heading"></h5>
               <nav class="col-md-2 bg-light sidebar">
    <div class="sidebar-sticky">
        <h5 class="sidebar-heading">Dashboard</h5>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link" href="{{ route('informasi.index') }}">
                    Informasi
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('kemampuan') }}">
                    Kemampuan
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('projek') }}">
                    Projek
                </a>
            </li>
        </ul>
    </div>
</nav>
</ul>
</div>
</nav>

        <!-- Dashboard Content -->
        <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4">
            <div class="container mt-4">
                <h1 class="mb-4">Dashboard</h1>

                <!-- Statistik -->
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <div class="card border-left-primary shadow h-100 py-2">
                            <div class="card-body">
                                <h5>Earnings (Monthly)</h5>
                                <h4>$40,000</h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="card border-left-success shadow h-100 py-2">
                            <div class="card-body">
                                <h5>Earnings (Annual)</h5>
                                <h4>$215,000</h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="card border-left-info shadow h-100 py-2">
                            <div class="card-body">
                                <h5>Tasks</h5>
                                <div class="progress">
                                    <div class="progress-bar bg-info" style="width: 50%">50%</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="card border-left-warning shadow h-100 py-2">
                            <div class="card-body">
                                <h5>Pending Requests</h5>
                                <h4>18</h4>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Grafik -->
                <div class="row mt-4">
                    <div class="col-md-8">
                        <div class="card shadow">
                            <div class="card-header">Earnings Overview</div>
                            <div class="card-body">
                                <canvas id="earningsChart"></canvas>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card shadow">
                            <div class="card-header">Revenue Sources</div>
                            <div class="card-body">
                                <canvas id="revenueChart"></canvas>
                            </div>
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