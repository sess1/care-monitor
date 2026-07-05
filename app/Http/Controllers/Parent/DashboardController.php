<?php

namespace App\Http\Controllers\Parent;

use App\Http\Controllers\Controller;
use App\Models\BehaviourRecord;
use App\Models\Student;
use App\Models\Parents;
use Illuminate\Support\Facades\Session;

class DashboardController extends Controller
{
    public function index()
    {
        $parentID = Session::get('user_id');
        
        // ===== FIXED: Get child using parentID =====
        $student = Student::where('parentID', $parentID)->first();
        $studentID = $student->studentID ?? null;
        
        // Check if student exists
        if (!$student) {
            Session::flush();
            return redirect('/login')->withErrors([
                'id' => 'No child assigned to your account. Please contact your teacher.'
            ]);
        }
        
        // Stats - Child Specific
        $totalRecords = BehaviourRecord::where('studentID', $studentID)->count();
        $pendingRecords = BehaviourRecord::where('studentID', $studentID)
            ->where('status', 'PENDING')
            ->count();
        $approvedRecords = BehaviourRecord::where('studentID', $studentID)
            ->where('status', 'APPROVED')
            ->count();
        $rejectedRecords = BehaviourRecord::where('studentID', $studentID)
            ->where('status', 'REJECTED')
            ->count();
        
        // Chart data (last 7 days - child specific)
        $chartData = $this->getChartData($studentID);
        
        // Recent activity (child specific - only approved records)
        $recentActivities = BehaviourRecord::where('studentID', $studentID)
            ->where('status', 'APPROVED')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
        
        return view('parent.dashboard', compact(
            'student',
            'totalRecords',
            'pendingRecords',
            'approvedRecords',
            'rejectedRecords',
            'chartData',
            'recentActivities'
        ));
    }
    
    private function getChartData($studentID)
    {
        // If no student ID, return empty data
        if (!$studentID) {
            return [
                'labels' => ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
                'values' => [0, 0, 0, 0, 0, 0, 0],
            ];
        }
        
        $days = collect(range(6, 0))->map(function($day) {
            return now()->subDays($day)->format('Y-m-d');
        });
        
        $labels = $days->map(function($date) {
            return now()->parse($date)->format('D');
        });
        
        $values = $days->map(function($date) use ($studentID) {
            return BehaviourRecord::where('studentID', $studentID)
                ->whereDate('created_at', $date)
                ->count();
        });
        
        return [
            'labels' => $labels,
            'values' => $values,
        ];
    }
}