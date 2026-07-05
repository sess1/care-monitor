<?php

namespace App\Http\Controllers\Supervisor;

use App\Http\Controllers\Controller;
use App\Models\BehaviourRecord;
use App\Models\Report;
use App\Models\Student;
use Illuminate\Support\Facades\Session;

class DashboardController extends Controller
{
    public function index()
    {
        // ===== STATS - System Wide =====
        $pendingRecords = BehaviourRecord::where('status', 'PENDING')->count();
        $approvedRecords = BehaviourRecord::where('status', 'APPROVED')->count();
        $rejectedRecords = BehaviourRecord::where('status', 'REJECTED')->count();
        $totalReports = Report::count();

        // ===== CHART DATA (Last 7 Days) =====
        $chartData = $this->getChartData();

        // ===== PENDING RECORDS LIST (Top 5) =====
        $pendingRecordsList = BehaviourRecord::where('status', 'PENDING')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // ===== DEBUG: Check if data exists =====
        // Uncomment to debug
        // \Log::info('Pending: ' . $pendingRecords);
        // \Log::info('Approved: ' . $approvedRecords);
        // \Log::info('Chart Data: ', $chartData);

        return view('supervisor.dashboard', compact(
            'pendingRecords',
            'approvedRecords',
            'rejectedRecords',
            'totalReports',
            'chartData',
            'pendingRecordsList'
        ));
    }

    private function getChartData()
    {
        $labels = [];
        $values = [];

        // Get last 7 days
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $label = now()->subDays($i)->format('D');

            // Count records for this specific date using the 'date' column
            $count = BehaviourRecord::where('date', $date)->count();

            $labels[] = $label;
            $values[] = $count;
        }

        return [
            'labels' => $labels,
            'values' => $values,
        ];
    }
}