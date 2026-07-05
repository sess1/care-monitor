@extends('layouts.supervisor')

@section('title', 'Dashboard')
@section('dashboard_active', 'active')

@section('content')
    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <h2>Supervisor Dashboard</h2>
    <p>Welcome back, {{ session('user_name') }}</p>

    <!-- Statistics Cards -->
    <div class="row mt-4">
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-number">{{ $pendingRecords }}</div>
                <div>Pending Records</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-number">{{ $approvedRecords }}</div>
                <div>Approved Records</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-number">{{ $rejectedRecords }}</div>
                <div>Rejected Records</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-number">{{ $totalReports }}</div>
                <div>Reports Generated</div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="row mt-4">
        <!-- Line Chart -->
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">All Behaviour Trend (Last 7 Days)</h5>
                </div>
                <div class="card-body">
                    <canvas id="trendChart" height="250"></canvas>
                </div>
            </div>
        </div>

        <!-- Doughnut Chart -->
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-header bg-secondary text-white">
                    <h5 class="mb-0">Status Distribution</h5>
                </div>
                <div class="card-body">
                    <canvas id="statusChart" height="250"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Pending Records Table -->
    <div class="mt-4">
        <h3>Pending Records (Top 5)</h3>
        <div class="table-container">
            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Student Name</th>
                        <th>Behaviour</th>
                        <th>Severity</th>
                        <th>Teacher</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pendingRecordsList as $record)
                    @php
                        $student = \App\Models\Student::where('studentID', $record->studentID)->first();
                    @endphp
                    <tr>
                        <td>{{ $record->date }}</td>
                        <td>{{ $student->name ?? $record->studentID }}</td>
                        <td>{{ $record->behaviourType }}</td>
                        <td>
                            @if($record->severity == 'High')
                                <span class="badge bg-danger">{{ $record->severity }}</span>
                            @elseif($record->severity == 'Medium')
                                <span class="badge bg-warning text-dark">{{ $record->severity }}</span>
                            @else
                                <span class="badge bg-success">{{ $record->severity }}</span>
                            @endif
                        </td>
                        <td>{{ $record->teacherID }}</td>
                        <td><span class="badge bg-warning text-dark">PENDING</span></td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center">No pending records found</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Chart Initialization Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Data from controller
            var labels = {!! json_encode($chartData['labels'] ?? ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun']) !!};
            var values = {!! json_encode($chartData['values'] ?? [0, 0, 0, 0, 0, 0, 0]) !!};

            var pending = {{ $pendingRecords ?? 0 }};
            var approved = {{ $approvedRecords ?? 0 }};
            var rejected = {{ $rejectedRecords ?? 0 }};

            console.log('Labels:', labels);
            console.log('Values:', values);
            console.log('Pending:', pending);
            console.log('Approved:', approved);
            console.log('Rejected:', rejected);

            // ---- LINE CHART ----
            var ctx1 = document.getElementById('trendChart').getContext('2d');
            new Chart(ctx1, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Behaviour Records (System-Wide)',
                        data: values,
                        borderColor: 'rgb(40, 167, 69)',
                        backgroundColor: 'rgba(40, 167, 69, 0.2)',
                        tension: 0.3,
                        fill: true,
                        pointBackgroundColor: 'rgb(40, 167, 69)',
                        pointRadius: 5
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: true,
                            position: 'top'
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
            var ctx2 = document.getElementById('statusChart').getContext('2d');
            new Chart(ctx2, {
                type: 'doughnut',
                data: {
                    labels: ['Pending', 'Approved', 'Rejected'],
                    datasets: [{
                        data: [pending, approved, rejected],
                        backgroundColor: [
                            'rgba(255, 193, 7, 0.8)',
                            'rgba(40, 167, 69, 0.8)',
                            'rgba(220, 53, 69, 0.8)'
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
                            position: 'bottom'
                        }
                    },
                    cutout: '60%'
                }
            });
        });
    </script>
@endsection