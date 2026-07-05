@extends('layouts.parent')

@section('title', 'Dashboard')
@section('dashboard_active', 'active')

@section('content')
    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <h2>Parents Dashboard</h2>

    <!-- Parent Info -->
    <div class="alert alert-info">
        <strong>Your Parent ID:</strong> {{ session('user_id') }} &nbsp;|&nbsp;
        <strong>Child:</strong> 
        @php
            $parent = \App\Models\Parents::where('parentID', session('user_id'))->first();
            $child = \App\Models\Student::where('parentID', session('user_id'))->first();
        @endphp
        {{ $child->name ?? 'No child assigned' }} 
        ({{ $child->specialNeedType ?? 'N/A' }})
    </div>

    <!-- Statistics Cards -->
    <div class="row mt-4">
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-number">
                    @php
                        $totalRecords = \App\Models\BehaviourRecord::where('studentID', $child->studentID ?? '')->count();
                    @endphp
                    {{ $totalRecords }}
                </div>
                <div>Total Records</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-number">
                    @php
                        $pendingCount = \App\Models\BehaviourRecord::where('studentID', $child->studentID ?? '')
                            ->where('status', 'PENDING')
                            ->count();
                    @endphp
                    {{ $pendingCount }}
                </div>
                <div>Pending</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-number">
                    @php
                        $approvedCount = \App\Models\BehaviourRecord::where('studentID', $child->studentID ?? '')
                            ->where('status', 'APPROVED')
                            ->count();
                    @endphp
                    {{ $approvedCount }}
                </div>
                <div>Approved</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-number">
                    @php
                        $rejectedCount = \App\Models\BehaviourRecord::where('studentID', $child->studentID ?? '')
                            ->where('status', 'REJECTED')
                            ->count();
                    @endphp
                    {{ $rejectedCount }}
                </div>
                <div>Rejected</div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="row mt-4">
        <!-- Line Chart: Child's Behaviour Trend -->
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-graph-up-arrow"></i> 
                        @if($child)
                            {{ $child->name }}'s Behaviour Trend (Last 7 Days)
                        @else
                            Behaviour Trend
                        @endif
                    </h5>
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

    <!-- Recent Behaviour Table -->
    <div class="mt-4">
        <h3>Recent Behaviour</h3>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Behaviour</th>
                    <th>Severity</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $recentRecords = \App\Models\BehaviourRecord::where('studentID', $child->studentID ?? '')
                        ->where('status', 'APPROVED')
                        ->orderBy('date', 'desc')
                        ->limit(5)
                        ->get();
                @endphp
                
                @forelse($recentRecords as $record)
                <tr>
                    <td>{{ $record->date }}</td>
                    <td>{{ $record->behaviourType }}</td>
                    <td>
                        @if($record->severity == 'Low')
                            <span class="badge bg-success">Low</span>
                        @elseif($record->severity == 'Medium')
                            <span class="badge bg-warning">Medium</span>
                        @elseif($record->severity == 'High')
                            <span class="badge bg-danger">High</span>
                        @else
                            <span class="badge bg-secondary">{{ $record->severity }}</span>
                        @endif
                    </td>
                    <td><span class="badge bg-success">APPROVED</span></td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center">No approved behaviour records found</td>
                </tr>
                @endforelse
            </tbody>
        </table>
        <div class="mt-3">
            <a href="{{ route('parent.view') }}" class="btn btn-primary">📄 VIEW FULL REPORT</a>
        </div>
    </div>

    <!-- Chart Initialization Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Get data from database
            const studentID = '{{ $child->studentID ?? '' }}';
            
            // Generate last 7 days labels and values using PHP
            @php
                $days = collect(range(6, 0))->map(function($day) {
                    return now()->subDays($day)->format('Y-m-d');
                });
                
                $labels = $days->map(function($date) {
                    return now()->parse($date)->format('D');
                });
                
                $values = $days->map(function($date) use ($child) {
                    if ($child) {
                        return \App\Models\BehaviourRecord::where('studentID', $child->studentID)
                            ->whereDate('created_at', $date)
                            ->count();
                    }
                    return 0;
                });
            @endphp
            
            const labels = @json($labels);
            const values = @json($values);
            const pending = {{ $pendingCount ?? 0 }};
            const approved = {{ $approvedCount ?? 0 }};
            const rejected = {{ $rejectedCount ?? 0 }};

            // ---- LINE CHART ----
            const ctx1 = document.getElementById('trendChart').getContext('2d');
            new Chart(ctx1, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Behaviour Records',
                        data: values,
                        borderColor: 'rgb(0, 123, 255)',
                        backgroundColor: 'rgba(0, 123, 255, 0.2)',
                        tension: 0.3,
                        fill: true,
                        pointBackgroundColor: 'rgb(0, 123, 255)',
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
                            position: 'bottom',
                        }
                    },
                    cutout: '60%'
                }
            });
        });
    </script>
@endsection