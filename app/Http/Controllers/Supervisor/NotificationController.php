<?php

namespace App\Http\Controllers\Supervisor;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class NotificationController extends Controller
{
    public function index()
    {
        $supervisorID = Session::get('user_id');
        $notifications = Notification::where('teacher_id', $supervisorID)
            ->orderBy('created_at', 'desc')
            ->get();
        
        $unreadCount = $notifications->where('is_read', false)->count();
        
        return view('supervisor.notifications', compact('notifications', 'unreadCount'));
    }
    
    public function markRead($id)
    {
        $notification = Notification::findOrFail($id);
        $notification->is_read = true;
        $notification->save();
        
        return redirect()->back()->with('success', 'Notification marked as read.');
    }
    
    public function markAllRead()
    {
        $supervisorID = Session::get('user_id');
        Notification::where('teacher_id', $supervisorID)
            ->where('is_read', false)
            ->update(['is_read' => true]);
        
        return redirect()->back()->with('success', 'All notifications marked as read.');
    }
    
    public function delete($id)
    {
        $notification = Notification::findOrFail($id);
        $notification->delete();
        
        return redirect()->back()->with('success', 'Notification deleted.');
    }
    
    public function clearAll()
    {
        $supervisorID = Session::get('user_id');
        Notification::where('teacher_id', $supervisorID)->delete();
        
        return redirect()->back()->with('success', 'All notifications cleared.');
    }
}