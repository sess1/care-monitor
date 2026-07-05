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
    <link href="{{ asset('css/teacher.css') }}" rel="stylesheet">
    
    @yield('styles')
</head>
<body>

<div class="sidebar">
    <div class="sidebar-brand">
        <h3><i class="fas fa-heartbeat"></i> Care <span>Monitor</span></h3>
        <small>Dyslexia Ampang Centre</small>
    </div>
    
    <div class="sidebar-menu">
        <div class="menu-label">Main</div>
        
        <div class="nav-item">
            <a href="{{ route('teacher.dashboard') }}" class="nav-link {{ request()->routeIs('teacher.dashboard') ? 'active' : '' }}">
                <i class="fas fa-chart-pie"></i>
                <span>Dashboard</span>
            </a>
        </div>
        
        <div class="menu-label">Students</div>
        
        <div class="nav-item">
            <a href="{{ route('teacher.students') }}" class="nav-link {{ request()->routeIs('teacher.students*') ? 'active' : '' }}">
                <i class="fas fa-user-graduate"></i>
                <span>Manage Students</span>
            </a>
        </div>
        
        <div class="nav-item">
            <a href="{{ route('teacher.behaviour.create') }}" class="nav-link {{ request()->routeIs('teacher.behaviour.create*') ? 'active' : '' }}">
                <i class="fas fa-pen"></i>
                <span>Record Behaviour</span>
            </a>
        </div>
        
        <div class="menu-label">Reports</div>
        
        <div class="nav-item">
            <a href="{{ route('teacher.behaviour.history') }}" class="nav-link {{ request()->routeIs('teacher.behaviour.history*') ? 'active' : '' }}">
                <i class="fas fa-history"></i>
                <span>Behaviour History</span>
            </a>
        </div>
        
        <div class="nav-item">
            <a href="{{ route('teacher.report.create') }}" class="nav-link {{ request()->routeIs('teacher.report.create*') ? 'active' : '' }}">
                <i class="fas fa-file-alt"></i>
                <span>Generate Report</span>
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

<div class="main-content">
    <div class="top-bar">
        <div class="page-title">
            <h4>@yield('title')</h4>
            <p>Welcome back, {{ session('user_name') }}</p>
        </div>
        
        <div class="user-actions">
            <a href="{{ route('teacher.notifications') }}" class="notification-btn">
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
                    <div class="user-role">Teacher</div>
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

@yield('scripts')

</body>
</html>