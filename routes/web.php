<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;

//landing pages
Route::get('/', function () {return view('home');})->name('home');

// Guest routes (not logged in)
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::get('/register', [App\Http\Controllers\Auth\RegisterController::class, 'showRegistrationForm']);
    Route::post('/register', [App\Http\Controllers\Auth\RegisterController::class, 'register']);
});

// Logout
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Teacher routes (must be logged in as teacher)
Route::middleware(['role:teacher'])->prefix('teacher')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Teacher\DashboardController::class, 'index'])->name('teacher.dashboard');

    // Student management routes 
    Route::get('/students', [App\Http\Controllers\Teacher\StudentController::class, 'index'])->name('teacher.students');
    Route::post('/students/store', [App\Http\Controllers\Teacher\StudentController::class, 'store'])->name('teacher.students.store');
    Route::post('/students/update/{studentID}', [App\Http\Controllers\Teacher\StudentController::class, 'update'])->name('teacher.students.update');
    Route::post('/students/delete/{studentID}', [App\Http\Controllers\Teacher\StudentController::class, 'destroy'])->name('teacher.students.delete');
    Route::get('/students/export-pdf', [App\Http\Controllers\Teacher\StudentController::class, 'exportPdf'])->name('teacher.students.export');
    Route::post('/students/delete-multiple', [App\Http\Controllers\Teacher\StudentController::class, 'destroyMultiple'])->name('teacher.students.delete.multiple');

    // behaviour recording routes
    Route::get('/behaviour/create', [App\Http\Controllers\Teacher\BehaviourController::class, 'create'])->name('teacher.behaviour.create');
    Route::post('/behaviour/store', [App\Http\Controllers\Teacher\BehaviourController::class, 'store'])->name('teacher.behaviour.store');
    Route::get('/get-behaviour-options/{studentID}', [App\Http\Controllers\Teacher\BehaviourController::class, 'getBehaviourOptions'])->name('teacher.behaviour.options');

    // report generation routes
    Route::get('/report/create', [App\Http\Controllers\Teacher\ReportController::class, 'create'])->name('teacher.report.create');
    Route::post('/report/preview', [App\Http\Controllers\Teacher\ReportController::class, 'preview'])->name('teacher.report.preview');
    Route::get('/report/export', [App\Http\Controllers\Teacher\ReportController::class, 'export'])->name('teacher.report.export');

    // behaviour history route
    Route::get('/behaviour-history', [App\Http\Controllers\Teacher\BehaviourHistoryController::class, 'index'])->name('teacher.behaviour.history');

    // Notification routes
    Route::get('/notifications', [App\Http\Controllers\Teacher\NotificationController::class, 'index'])->name('teacher.notifications');
    Route::post('/notifications/mark-read/{id}', [App\Http\Controllers\Teacher\NotificationController::class, 'markRead'])->name('teacher.notifications.markRead');
    Route::post('/notifications/mark-all-read', [App\Http\Controllers\Teacher\NotificationController::class, 'markAllRead'])->name('teacher.notifications.markAllRead');
    Route::delete('/notifications/delete/{id}', [App\Http\Controllers\Teacher\NotificationController::class, 'delete'])->name('teacher.notifications.delete');
    Route::delete('/notifications/clear-all', [App\Http\Controllers\Teacher\NotificationController::class, 'clearAll'])->name('teacher.notifications.clearAll');

    // Report save route (AJAX)
    Route::post('/report/save', [App\Http\Controllers\Teacher\ReportController::class, 'saveReport'])->name('teacher.report.save');
});

// Supervisor routes (must be logged in as supervisor)
Route::middleware(['role:supervisor'])->prefix('supervisor')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Supervisor\DashboardController::class, 'index'])->name('supervisor.dashboard');

    // approve/reject behaviour report routes
    Route::get('/approve', function() {return view('supervisor.approve_report');})->name('supervisor.approve');
    Route::post('/approve', [App\Http\Controllers\Supervisor\ApproveController::class, 'approve'])->name('supervisor.approve');
    Route::post('/reject', [App\Http\Controllers\Supervisor\ApproveController::class, 'reject'])->name('supervisor.reject');

    // Manage Teacher Info routes
    Route::get('/teachers', [App\Http\Controllers\Supervisor\TeacherController::class, 'index'])->name('supervisor.teachers');
    Route::post('/teachers/store', [App\Http\Controllers\Supervisor\TeacherController::class, 'store'])->name('supervisor.teachers.store');
    Route::post('/teachers/update/{teacherID}', [App\Http\Controllers\Supervisor\TeacherController::class, 'update'])->name('supervisor.teachers.update');
    Route::post('/teachers/delete/{teacherID}', [App\Http\Controllers\Supervisor\TeacherController::class, 'destroy'])->name('supervisor.teachers.delete');
    Route::post('/teachers/delete-multiple', [App\Http\Controllers\Supervisor\TeacherController::class, 'destroyMultiple'])->name('supervisor.teachers.delete.multiple');
    Route::get('/teachers/export-pdf', [App\Http\Controllers\Supervisor\TeacherController::class, 'exportPdf'])->name('supervisor.teachers.export');

    // View all reports routes  
    Route::get('/all-reports', [App\Http\Controllers\Supervisor\ReportController::class, 'index'])->name('supervisor.reports');
    Route::get('/all-reports/export-pdf', [App\Http\Controllers\Supervisor\ReportController::class, 'exportPdf'])->name('supervisor.reports.export');


    // Behaviour Options Management
    Route::get('/behaviour-options', [App\Http\Controllers\Supervisor\BehaviourOptionController::class, 'index'])->name('supervisor.behaviour.options');
    Route::post('/behaviour-options/store', [App\Http\Controllers\Supervisor\BehaviourOptionController::class, 'store'])->name('supervisor.behaviour.options.store');
    Route::put('/behaviour-options/update/{id}', [App\Http\Controllers\Supervisor\BehaviourOptionController::class, 'update'])->name('supervisor.behaviour.options.update');
    Route::delete('/behaviour-options/delete/{id}', [App\Http\Controllers\Supervisor\BehaviourOptionController::class, 'destroy'])->name('supervisor.behaviour.options.delete');

    // Special Needs Management
    Route::get('/special-needs', [App\Http\Controllers\Supervisor\SpecialNeedController::class, 'index'])->name('supervisor.special.needs');
    Route::post('/special-needs/store', [App\Http\Controllers\Supervisor\SpecialNeedController::class, 'store'])->name('supervisor.special.needs.store');
    Route::put('/special-needs/update/{id}', [App\Http\Controllers\Supervisor\SpecialNeedController::class, 'update'])->name('supervisor.special.needs.update');
    Route::delete('/special-needs/delete/{id}', [App\Http\Controllers\Supervisor\SpecialNeedController::class, 'destroy'])->name('supervisor.special.needs.delete');

    // Notification routes
    Route::get('/notifications', [App\Http\Controllers\Supervisor\NotificationController::class, 'index'])->name('supervisor.notifications');
    Route::post('/notifications/mark-read/{id}', [App\Http\Controllers\Supervisor\NotificationController::class, 'markRead'])->name('supervisor.notifications.markRead');
    Route::post('/notifications/mark-all-read', [App\Http\Controllers\Supervisor\NotificationController::class, 'markAllRead'])->name('supervisor.notifications.markAllRead');
    Route::delete('/notifications/delete/{id}', [App\Http\Controllers\Supervisor\NotificationController::class, 'delete'])->name('supervisor.notifications.delete');
    Route::delete('/notifications/clear-all', [App\Http\Controllers\Supervisor\NotificationController::class, 'clearAll'])->name('supervisor.notifications.clearAll');
});


// Parent routes (must be logged in as parent)
Route::middleware(['role:parent'])->prefix('parent')->group(function () {
    Route::get('/dashboard', function () {return view('parent.dashboard');})->name('parent.dashboard');

    // report viewing routes
    Route::get('/view-report', [App\Http\Controllers\Parent\ReportController::class, 'view'])->name('parent.view');
    Route::post('/view-report/generate', [App\Http\Controllers\Parent\ReportController::class, 'generatePdf'])->name('parent.report.generate');

    // child management routes
    Route::get('/manage-child', [App\Http\Controllers\Parent\ChildController::class, 'index'])->name('parent.child');
    Route::post('/manage-child/update', [App\Http\Controllers\Parent\ChildController::class, 'update'])->name('parent.child.update');

    // Notification routes
    Route::get('/notifications', [App\Http\Controllers\Parent\NotificationController::class, 'index'])->name('parent.notifications');
    Route::post('/notifications/mark-read/{id}', [App\Http\Controllers\Parent\NotificationController::class, 'markRead'])->name('parent.notifications.markRead');
    Route::post('/notifications/mark-all-read', [App\Http\Controllers\Parent\NotificationController::class, 'markAllRead'])->name('parent.notifications.markAllRead');
    Route::delete('/notifications/delete/{id}', [App\Http\Controllers\Parent\NotificationController::class, 'delete'])->name('parent.notifications.delete');
    Route::delete('/notifications/clear-all', [App\Http\Controllers\Parent\NotificationController::class, 'clearAll'])->name('parent.notifications.clearAll');
});

// Profile route (accessible to all logged in users)
Route::middleware(['check.session'])->group(function () {
    Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profile/update', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/change-password', [App\Http\Controllers\ProfileController::class, 'changePassword'])->name('profile.change-password');
});