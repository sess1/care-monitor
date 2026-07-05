<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\BehaviourRecord;
use App\Models\Student;
use App\Models\Report;
use Illuminate\Support\Facades\Session;

class DashboardController extends Controller
{
    public function index()
    {
        $teacherID = Session::get('user_id');
        
        // Stats
        $totalStudents = Student::where('teacherID', $teacherID)->count();
        $pendingRecords = BehaviourRecord::where('teacherID', $teacherID)
            ->where('status', 'PENDING')
            ->count();
        $approvedRecords = BehaviourRecord::where('teacherID', $teacherID)
            ->where('status', 'APPROVED')
            ->count();
        $reportsGenerated = Report::where('generatedBy', $teacherID)->count();
        
        // Chart data (last 7 days)
        $chartData = $this->getChartData($teacherID);
        
        // Recent activity
        $recentActivities = BehaviourRecord::where('teacherID', $teacherID)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
        
        return view('teacher.dashboard', compact(
            'totalStudents',
            'pendingRecords',
            'approvedRecords',
            'reportsGenerated',
            'chartData',
            'recentActivities'
        ));
    }
    
    private function getChartData($teacherID)
    {
        $days = collect(range(6, 0))->map(function($day) {
            return now()->subDays($day)->format('Y-m-d');
        });
        
        $labels = $days->map(function($date) {
            return now()->parse($date)->format('D');
        });
        
        $values = $days->map(function($date) use ($teacherID) {
            return BehaviourRecord::where('teacherID', $teacherID)
                ->whereDate('created_at', $date)
                ->count();
        });
        
        return [
            'labels' => $labels,
            'values' => $values,
        ];
    }
}