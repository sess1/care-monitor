<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - Care Monitor</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        /* ========================================
           PROFILE STYLES
           ======================================== */

        .profile-container {
            max-width: 800px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.08);
            padding: 35px 40px;
        }

        .profile-container .profile-header {
            display: flex;
            align-items: center;
            gap: 25px;
            margin-bottom: 30px;
            padding-bottom: 25px;
            border-bottom: 2px solid #f0f0f0;
        }

        .profile-container .profile-header .avatar-large {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
            font-weight: 700;
            flex-shrink: 0;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
        }

        .profile-container .profile-header .profile-title h2 {
            margin: 0;
            font-weight: 700;
            color: #1a2a3a;
            font-size: 24px;
        }

        .profile-container .profile-header .profile-title p {
            margin: 5px 0 0;
            color: #888;
            font-size: 14px;
        }

        .profile-container .form-section {
            margin-bottom: 30px;
        }

        .profile-container .form-section .section-title {
            font-size: 16px;
            font-weight: 700;
            color: #1a2a3a;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #f0f0f0;
        }

        .profile-container .form-group {
            margin-bottom: 20px;
        }

        .profile-container .form-group label {
            font-weight: 600;
            font-size: 13px;
            color: #555;
            margin-bottom: 6px;
            display: block;
        }

        .profile-container .form-group .form-control {
            border-radius: 10px;
            padding: 12px 16px;
            font-size: 14px;
            border: 2px solid #e8e8e8;
            transition: all 0.3s ease;
            background: #fafafa;
            color: #1a2a3a;
            width: 100%;
        }

        .profile-container .form-group .form-control:focus {
            border-color: #1E88E5;
            box-shadow: 0 0 0 4px rgba(30, 136, 229, 0.15);
            background: #ffffff;
        }

        .profile-container .form-group .form-control.readonly {
            background: #f5f5f5;
            color: #666;
            cursor: not-allowed;
        }

        .profile-container .form-group .form-text {
            font-size: 12px;
            color: #999;
            margin-top: 4px;
        }

        .profile-picture-section {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 25px;
            border: 2px dashed #e0e0e0;
            text-align: center;
            margin-bottom: 25px;
        }

        .profile-picture-section .upload-icon {
            font-size: 48px;
            color: #bbb;
            margin-bottom: 10px;
        }

        .profile-picture-section .form-control-file {
            display: block;
            margin: 10px auto;
            padding: 10px;
        }

        .profile-picture-section .file-info {
            font-size: 12px;
            color: #999;
        }

        .btn-save {
            border: none;
            padding: 14px 40px;
            border-radius: 10px;
            font-weight: 700;
            font-size: 16px;
            transition: all 0.3s ease;
            width: 100%;
            cursor: pointer;
        }

        .btn-save:hover {
            transform: translateY(-2px);
        }

        .password-section {
            margin-top: 30px;
            padding-top: 25px;
            border-top: 2px solid #f0f0f0;
        }

        .password-section .section-title {
            font-size: 16px;
            font-weight: 700;
            color: #1a2a3a;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #f0f0f0;
        }

        .btn-password {
            background: #f0f0f0;
            border: none;
            padding: 14px 40px;
            border-radius: 10px;
            color: #1a2a3a;
            font-weight: 700;
            font-size: 16px;
            transition: all 0.3s ease;
            width: 100%;
            cursor: pointer;
        }

        .btn-password:hover {
            background: #e0e0e0;
        }

        .back-link {
            display: inline-block;
            margin-top: 15px;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s ease;
        }

        .back-link:hover {
            text-decoration: underline;
        }

        /* ---- THEME COLORS ---- */

        /* Teacher Theme */
        .profile-container.teacher-theme {
            border-top: 5px solid #ffc107;
        }
        .profile-container.teacher-theme .avatar-large {
            background: linear-gradient(135deg, #ffc107, #f5a623);
            color: #1a2a3a;
        }
        .profile-container.teacher-theme .btn-save {
            background: linear-gradient(135deg, #ffc107, #f5a623);
            color: #1a2a3a;
        }
        .profile-container.teacher-theme .btn-save:hover {
            box-shadow: 0 8px 30px rgba(255, 193, 7, 0.4);
        }
        .profile-container.teacher-theme .back-link {
            color: #d49b00;
        }
        .profile-container.teacher-theme .back-link:hover {
            color: #b88600;
        }

        /* Supervisor Theme */
        .profile-container.supervisor-theme {
            border-top: 5px solid #28a745;
        }
        .profile-container.supervisor-theme .avatar-large {
            background: linear-gradient(135deg, #28a745, #1e7e34);
            color: #ffffff;
        }
        .profile-container.supervisor-theme .btn-save {
            background: linear-gradient(135deg, #28a745, #1e7e34);
            color: #ffffff;
        }
        .profile-container.supervisor-theme .btn-save:hover {
            box-shadow: 0 8px 30px rgba(40, 167, 69, 0.4);
        }
        .profile-container.supervisor-theme .back-link {
            color: #1e7e34;
        }
        .profile-container.supervisor-theme .back-link:hover {
            color: #146c43;
        }

        /* Parent Theme */
        .profile-container.parent-theme {
            border-top: 5px solid #0d6efd;
        }
        .profile-container.parent-theme .avatar-large {
            background: linear-gradient(135deg, #0d6efd, #0a58ca);
            color: #ffffff;
        }
        .profile-container.parent-theme .btn-save {
            background: linear-gradient(135deg, #0d6efd, #0a58ca);
            color: #ffffff;
        }
        .profile-container.parent-theme .btn-save:hover {
            box-shadow: 0 8px 30px rgba(13, 110, 253, 0.4);
        }
        .profile-container.parent-theme .back-link {
            color: #0a58ca;
        }
        .profile-container.parent-theme .back-link:hover {
            color: #084298;
        }

        /* ---- RESPONSIVE ---- */
        @media (max-width: 768px) {
            .profile-container {
                padding: 20px;
            }
            .profile-container .profile-header {
                flex-direction: column;
                text-align: center;
                gap: 15px;
            }
            .profile-container .profile-header .avatar-large {
                width: 80px;
                height: 80px;
                font-size: 32px;
            }
            .btn-save, .btn-password {
                padding: 12px 20px;
                font-size: 14px;
            }
        }

        @media (max-width: 480px) {
            .profile-container {
                padding: 15px;
                border-radius: 12px;
            }
            .profile-container .profile-header .avatar-large {
                width: 60px;
                height: 60px;
                font-size: 24px;
            }
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        @php
            $themeClass = '';
            if (isset($userType)) {
                if ($userType == 'teacher') $themeClass = 'teacher-theme';
                elseif ($userType == 'supervisor') $themeClass = 'supervisor-theme';
                elseif ($userType == 'parent') $themeClass = 'parent-theme';
            }
        @endphp
        
        <div class="profile-container {{ $themeClass }}">
            <!-- Profile Header -->
            <div class="profile-header">
                <div class="avatar-large">
                    {{ substr($user->fullName ?? 'U', 0, 1) }}
                </div>
                <div class="profile-title">
                    <h2>My Profile</h2>
                    <p>Manage your personal information</p>
                </div>
            </div>

            @if($errors->any())
                <div class="alert alert-danger">
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <!-- Profile Form -->
            <form method="POST" action="{{ url('/profile/update') }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="form-section">
                    <div class="section-title">Personal Information</div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Full Name</label>
                                <input type="text" name="fullName" class="form-control" value="{{ $user->fullName ?? '' }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Email</label>
                                <input type="email" name="email" class="form-control" value="{{ $user->email ?? '' }}" required>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Phone Number</label>
                                <input type="text" name="phoneNumber" class="form-control" value="{{ $user->phoneNumber ?? '' }}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>ID</label>
                                @php
                                    $userId = $user->teacherID ?? $user->supervisorID ?? $user->parentID ?? '';
                                @endphp
                                <input type="text" class="form-control readonly" value="{{ $userId }}" disabled>
                                <small class="form-text">Your ID cannot be changed</small>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Role</label>
                        <input type="text" class="form-control readonly" value="{{ ucfirst($userType ?? 'User') }}" disabled>
                        <small class="form-text">Your role cannot be changed</small>
                    </div>
                </div>

                <!-- Profile Picture Upload -->
                <div class="profile-picture-section">
                    <div class="upload-icon">
                        <i class="fas fa-camera"></i>
                    </div>
                    <h5>Profile Picture</h5>
                    <input type="file" name="profile_picture" class="form-control-file" accept="image/jpeg,image/png,image/jpg">
                    <div class="file-info">Upload JPG or PNG (max 2MB)</div>
                </div>

                <button type="submit" class="btn-save">
                    <i class=></i> SAVE CHANGES
                </button>
            </form>

            <!-- Change Password -->
            <div class="password-section">
                <div class="section-title">Change Password</div>
                <form method="POST" action="{{ url('/profile/change-password') }}">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Current Password</label>
                                <input type="password" name="current_password" class="form-control" placeholder="Enter current password" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>New Password</label>
                                <input type="password" name="new_password" class="form-control" placeholder="Enter new password" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Confirm Password</label>
                                <input type="password" name="new_password_confirmation" class="form-control" placeholder="Confirm new password" required>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn-password">
                        <i class=></i> UPDATE PASSWORD
                    </button>
                </form>
            </div>

            <div class="text-center mt-3">
                <a href="{{ url('/' . $userType . '/dashboard') }}" class="back-link">
                    <i class="fas fa-arrow-left"></i> Back to Dashboard
                </a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>