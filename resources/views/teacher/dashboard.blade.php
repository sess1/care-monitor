@extends('layouts.teacher')

@section('title', 'Dashboard')
@section('dashboard_active', 'active')

@section('content')
    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h3>Care Monitor - Teacher Dashboard</h3>
        </div>
        <div class="card-body">
            <h4>Welcome, {{ session('user_name') }}!</h4>
            <p>Your ID: {{ session('user_id') }}</p>
            <hr>

            <!-- Stats Cards -->
            <div class="row">
                <div class="col-md-3">
                    <div class="card text-center">
                        <div class="card-body">
                            <h5 class="card-title">Total Students</h5>
                            <p class="card-text display-4">{{ $totalStudents }}</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-center">
                        <div class="card-body">
                            <h5 class="card-title">Pending Records</h5>
                            <p class="card-text display-4">{{ $pendingRecords }}</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-center">
                        <div class="card-body">
                            <h5 class="card-title">Approved Records</h5>
                            <p class="card-text display-4">{{ $approvedRecords }}</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-center">
                        <div class="card-body">
                            <h5 class="card-title">Reports Generated</h5>
                            <p class="card-text display-4">{{ $reportsGenerated }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <hr>

            <!-- Charts Row -->
            <div class="row mt-4">
                <!-- Line Chart: Behaviour Trend -->
                <div class="col-md-8">
                    <div class="card shadow-sm">
                        <div class="card-header bg-info text-white">
                            <h5 class="mb-0"><i class="bi bi-graph-up-arrow"></i> Behaviour Trend (Last 7 Days)</h5>
                        </div>
                        <div class="card-body">
                            <canvas id="trendChart" height="250"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Doughnut Chart: Status Distribution -->
                <div class="col-md-4">
                    <div class="card shadow-sm">
                        <div class="card-header bg-secondary text-white">
                            <h5 class="mb-0"><i class="bi bi-pie-chart"></i> Status Distribution</h5>
                        </div>
                        <div class="card-body">
                            <canvas id="statusChart" height="250"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <hr>

            <!-- Recent Activity -->
            <h5>Recent Activity</h5>
            <table class="table table-bordered">
                <thead>
                    <tr><th>Date</th><th>Student Name</th><th>Behaviour</th><th>Status</th></tr>
                </thead>
                <tbody>
                    @forelse($recentActivities as $activity)
                    @php
                        $student = \App\Models\Student::where('studentID', $activity->studentID)->first();
                    @endphp
                    <tr>
                        <td>{{ $activity->date }}</td>
                        <td>{{ $student->name ?? $activity->studentID }}</td>
                        <td>{{ $activity->behaviourType }}</td>
                        <td>
                            @if($activity->status == 'PENDING')
                                <span class="badge bg-warning">Pending</span>
                            @elseif($activity->status == 'APPROVED')
                                <span class="badge bg-success">Approved</span>
                            @else
                                <span class="badge bg-danger">{{ $activity->status }}</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="text-center">No activity found</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Chart Initialization Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Data from controller
            const labels = @json($chartData['labels']);
            const values = @json($chartData['values']);

            // ---- LINE CHART ----
            const ctx1 = document.getElementById('trendChart').getContext('2d');
            new Chart(ctx1, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Behaviour Records',
                        data: values,
                        borderColor: 'rgb(75, 192, 192)',
                        backgroundColor: 'rgba(75, 192, 192, 0.2)',
                        tension: 0.3,
                        fill: true,
                        pointBackgroundColor: 'rgb(75, 192, 192)',
                        pointRadius: 5,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: true,
                            position: 'top',
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                stepSize: 1
                            }
                        }
                    }
                }
            });

            // ---- DOUGHNUT CHART ----
            const ctx2 = document.getElementById('statusChart').getContext('2d');
            const pending = {{ $pendingRecords }};
            const approved = {{ $approvedRecords }};
            const rejected = {{ \App\Models\BehaviourRecord::where('teacherID', session('user_id'))->where('status', 'REJECTED')->count() }};

            new Chart(ctx2, {
                type: 'doughnut',
                data: {
                    labels: ['Pending', 'Approved', 'Rejected'],
                    datasets: [{
                        data: [pending, approved, rejected],
                        backgroundColor: [
                            'rgba(255, 193, 7, 0.8)',  // Yellow - Pending
                            'rgba(40, 167, 69, 0.8)',  // Green - Approved
                            'rgba(220, 53, 69, 0.8)'    // Red - Rejected
                        ],
                        borderColor: [
                            'rgb(255, 193, 7)',
                            'rgb(40, 167, 69)',
                            'rgb(220, 53, 69)'
                        ],
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                        }
                    },
                    cutout: '60%'
                }
            });
        });
    </script>
@endsection