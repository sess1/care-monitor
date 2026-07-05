@extends('layouts.teacher')

@section('title', 'Notifications')
@section('notifications_active', 'active')

@section('styles')
    <style>
        .notification-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 15px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            border-left: 4px solid;
            transition: all 0.2s;
        }
        .notification-card:hover {
            transform: translateX(5px);
        }
        .notification-card.unread {
            background-color: #f0f7ff;
        }
        .notification-card.warning { border-left-color: #ffc107; }
        .notification-card.success { border-left-color: #28a745; }
        .notification-card.danger { border-left-color: #dc3545; }
        .notification-card.info { border-left-color: #17a2b8; }
        
        .notification-message {
            font-size: 16px;
            font-weight: bold;
        }
        .notification-changes {
            background-color: #f8f9fa;
            padding: 10px;
            border-radius: 5px;
            margin-top: 10px;
            font-size: 13px;
            white-space: pre-line;
        }
        .notification-time {
            font-size: 12px;
            color: #666;
            margin-top: 10px;
        }
        .notification-badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
        }
        .badge-warning { background-color: #ffc107; color: #000; }
        .badge-success { background-color: #28a745; color: white; }
        .badge-danger { background-color: #dc3545; color: white; }
        .badge-info { background-color: #17a2b8; color: white; }
        
        .action-buttons {
            margin-bottom: 20px;
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
        .btn-sm {
            padding: 5px 12px;
            font-size: 12px;
        }
    </style>
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Notifications</h2>
        <div class="action-buttons">
            <form method="POST" action="{{ route('teacher.notifications.markAllRead') }}">
                @csrf
                <button type="submit" class="btn btn-secondary btn-sm">✓ Mark All as Read</button>
            </form>
            <form method="POST" action="{{ route('teacher.notifications.clearAll') }}" onsubmit="return confirm('Delete all notifications? This cannot be undone.')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm">🗑️ Clear All</button>
            </form>
        </div>
    </div>

    @if($notifications->count() == 0)
        <div class="alert alert-info">No notifications yet.</div>
    @else
        <div class="mb-3">
            <strong>Unread: {{ $unreadCount }}</strong> | Total: {{ $notifications->count() }}
        </div>
        
        @foreach($notifications as $notification)
            <div class="notification-card {{ $notification->is_read ? '' : 'unread' }} {{ $notification->color }}">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <span class="notification-badge badge-{{ $notification->color }}">
                            @if($notification->type == 'parent_update') 👪 Parent Update
                            @elseif($notification->type == 'approved') ✅ Approved
                            @elseif($notification->type == 'rejected') ❌ Rejected
                            @else ℹ️ System
                            @endif
                        </span>
                        <div class="notification-message mt-2">
                            📝 {{ $notification->message }}
                            <br>
                            <small>Student: {{ $notification->student_name }} ({{ $notification->student_id }})</small>
                        </div>
                    </div>
                    <div class="d-flex gap-2">
                        @if(!$notification->is_read)
                            <form method="POST" action="{{ route('teacher.notifications.markRead', $notification->id) }}">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-secondary">✓ Mark Read</button>
                            </form>
                        @endif
                        <form method="POST" action="{{ route('teacher.notifications.delete', $notification->id) }}" onsubmit="return confirm('Delete this notification?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger">🗑️</button>
                        </form>
                    </div>
                </div>
                
                @if($notification->changes)
                    <div class="notification-changes">
                        <strong>Changes:</strong><br>
                        {{ nl2br(e($notification->changes)) }}
                    </div>
                @endif
                
                <div class="notification-time">
                    📅 {{ \Carbon\Carbon::parse($notification->created_at)->diffForHumans() }}
                </div>
            </div>
        @endforeach
    @endif
@endsection