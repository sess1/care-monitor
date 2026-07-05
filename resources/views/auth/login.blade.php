<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Care Monitor - Login</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Auth CSS -->
    <link href="{{ asset('css/auth.css') }}" rel="stylesheet">
</head>
<body>
    <div class="auth-page default-bg">
        <div class="auth-card">
            <!-- Header -->
            <div class="auth-header default-header">
                <span class="logo-icon"><i class="fas fa-heartbeat"></i></span>
                <h3>Care Monitor</h3>
                <p>Dyslexia Ampang Centre</p>
            </div>

            <!-- Body -->
            <div class="auth-body">
                @if($errors->any())
                    <div class="alert alert-danger">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ url('/login') }}">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">ID</label>
                        <div class="input-group-icon">
                            <span class="input-icon"><i class="fas fa-id-card"></i></span>
                            <input type="text" name="id" class="form-control" placeholder="Enter your ID" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <div class="input-group-icon">
                            <span class="input-icon"><i class="fas fa-lock"></i></span>
                            <input type="password" name="password" class="form-control" placeholder="Enter your password" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Role</label>
                        <select name="role" class="form-select" required>
                            <option value="">Choose your role</option>
                            <option value="teacher"> Teacher</option>
                            <option value="supervisor"> Supervisor</option>
                            <option value="parent"> Parent</option>
                        </select>
                    </div>

                    <button type="submit" class="auth-btn default-btn">Login</button>
                </form>

                <div class="auth-links">
                    <a href="{{ url('/register') }}">Don't have an account? Sign Up</a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>