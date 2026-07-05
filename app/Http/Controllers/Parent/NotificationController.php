<?php

namespace App\Http\Controllers\Parent;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class NotificationController extends Controller
{
    public function index()
    {
        $parentID = Session::get('user_id');
        $notifications = Notification::where('teacher_id', $parentID)
            ->orderBy('created_at', 'desc')
            ->get();
        
        $unreadCount = $notifications->where('is_read', false)->count();
        
        return view('parent.notifications', compact('notifications', 'unreadCount'));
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
        $parentID = Session::get('user_id');
        Notification::where('teacher_id', $parentID)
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
        $parentID = Session::get('user_id');
        Notification::where('teacher_id', $parentID)->delete();
        
        return redirect()->back()->with('success', 'All notifications cleared.');
    }
}