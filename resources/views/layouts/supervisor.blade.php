<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Care Monitor - @yield('title')</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Toastr CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.1.4/toastr.min.css">
    
    <!-- ===== YOUR CUSTOM CSS FILES ===== -->
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <link href="{{ asset('css/supervisor.css') }}" rel="stylesheet">
    
    @yield('styles')
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <div class="sidebar-brand">
        <h3><i class="fas fa-heartbeat"></i> Care <span>Monitor</span></h3>
        <small>Dyslexia Ampang Centre</small>
    </div>
    
    <div class="sidebar-menu">
        <div class="menu-label">Main</div>
        
        <div class="nav-item">
            <a href="{{ route('supervisor.dashboard') }}" class="nav-link {{ request()->routeIs('supervisor.dashboard') ? 'active' : '' }}">
                <i class="fas fa-chart-pie"></i>
                <span>Dashboard</span>
            </a>
        </div>
        
        <div class="menu-label">Management</div>
        
        <div class="nav-item">
            <a href="{{ route('supervisor.teachers') }}" class="nav-link {{ request()->routeIs('supervisor.teachers*') ? 'active' : '' }}">
                <i class="fas fa-users"></i>
                <span>Manage Teachers</span>
            </a>
        </div>
        
        <div class="nav-item">
            <a href="{{ route('supervisor.behaviour.options') }}" class="nav-link {{ request()->routeIs('supervisor.behaviour.options*') ? 'active' : '' }}">
                <i class="fas fa-cog"></i>
                <span>Behaviour Options</span>
            </a>
        </div>
        
        <div class="nav-item">
            <a href="{{ route('supervisor.special.needs') }}" class="nav-link {{ request()->routeIs('supervisor.special.needs*') ? 'active' : '' }}">
                <i class="fas fa-tags"></i>
                <span>Special Needs</span>
            </a>
        </div>
        
        <div class="menu-label">Reports</div>
        
        <div class="nav-item">
            <a href="{{ route('supervisor.approve') }}" class="nav-link {{ request()->routeIs('supervisor.approve*') ? 'active' : '' }}">
                <i class="fas fa-check-circle"></i>
                <span>Approve Records</span>
                @php
                    $pendingCount = \App\Models\BehaviourRecord::where('status', 'PENDING')->count();
                @endphp
                @if($pendingCount > 0)
                    <span class="badge">{{ $pendingCount }}</span>
                @endif
            </a>
        </div>
        
        <div class="nav-item">
            <a href="{{ route('supervisor.reports') }}" class="nav-link {{ request()->routeIs('supervisor.reports*') ? 'active' : '' }}">
                <i class="fas fa-file-alt"></i>
                <span>View Reports</span>
            </a>
        </div>
    </div>
    
    <div class="sidebar-footer">
        <div class="nav-item">
            <a href="{{ route('profile.show') }}" class="nav-link {{ request()->routeIs('profile.show*') ? 'active' : '' }}">
                <i class="fas fa-user"></i>
                <span>Profile</span>
            </a>
        </div>
        <div class="nav-item">
            <a href="#" class="nav-link" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                @csrf
            </form>
        </div>
    </div>
</div>

<!-- Main Content -->
<div class="main-content">
    <div class="top-bar">
        <div class="page-title">
            <h4>@yield('title')</h4>
            <p>Welcome back, {{ session('user_name') }}</p>
        </div>
        
        <div class="user-actions">
            <a href="{{ route('supervisor.notifications') }}" class="notification-btn">
                <i class="fas fa-bell"></i>
                @php
                    $unreadCount = \App\Models\Notification::where('teacher_id', session('user_id'))->where('is_read', 0)->count();
                @endphp
                @if($unreadCount > 0)
                    <span class="badge">{{ $unreadCount }}</span>
                @endif
            </a>
            
            <div class="user-info">
                <div class="avatar">
                    {{ substr(session('user_name', 'U'), 0, 1) }}
                </div>
                <div>
                    <div class="user-name">{{ session('user_name') }}</div>
                    <div class="user-role">Supervisor</div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.1.4/toastr.min.js"></script>
    
    <script>
        toastr.options = {
            "closeButton": true,
            "progressBar": true,
            "positionClass": "toast-top-right",
            "timeOut": "5000",
        };
        
        @if(session('success'))
            toastr.success('{{ session('success') }}');
        @endif
        
        @if(session('error'))
            toastr.error('{{ session('error') }}');
        @endif
        
        @if(session('warning'))
            toastr.warning('{{ session('warning') }}');
        @endif
        
        @if(session('info'))
            toastr.info('{{ session('info') }}');
        @endif
        
        @if(isset($errors) && $errors->any())
            @foreach($errors->all() as $error)
                toastr.error('{{ $error }}');
            @endforeach
        @endif
    </script>
    
    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>