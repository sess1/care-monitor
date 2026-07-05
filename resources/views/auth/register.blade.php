<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Care Monitor - Parent Sign Up</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Auth CSS -->
    <link href="{{ asset('css/auth.css') }}" rel="stylesheet">
</head>
<body>
    <div class="auth-page parent-bg">
        <div class="auth-card">
            <!-- Header -->
            <div class="auth-header parent-header">
                <span class="logo-icon"><i class="fas fa-heartbeat"></i></span>
                <h3>Care Monitor</h3>
                <p>Dyslexia Ampang Centre</p>
            </div>

            <!-- Body -->
            <div class="auth-body">
                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ url('/register') }}" id="registerForm">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Select Your Child</label>
                        <select name="studentID" id="studentSelect" class="form-select" required>
                            <option value="">-- Select Child --</option>
                            @foreach($availableStudents as $student)
                                <option value="{{ $student->studentID }}" 
                                    data-name="{{ $student->name }}"
                                    data-parentname="{{ $student->parentName }}"
                                    data-parentphone="{{ $student->parentPhone }}"
                                    data-special="{{ $student->specialNeedType }}"
                                    data-severity="{{ $student->severityLevel }}">
                                    {{ $student->name }} ({{ $student->studentID }})
                                </option>
                            @endforeach
                        </select>
                        <div class="info-text">Only children with registered parent info are shown.</div>
                    </div>

                    <!-- Child Information -->
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Child's Name</label>
                            <input type="text" id="childName" class="form-control readonly-field" readonly disabled>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Special Need Type</label>
                            <input type="text" id="specialNeedType" class="form-control readonly-field" readonly disabled>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Severity Level</label>
                            <input type="text" id="severityLevel" class="form-control readonly-field" readonly disabled>
                        </div>
                    </div>

                    <!-- Parent Information -->
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Parent Name</label>
                            <input type="text" id="parentName" class="form-control readonly-field" readonly disabled>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Parent Phone</label>
                            <input type="text" id="parentPhone" class="form-control readonly-field" readonly disabled>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <div class="input-group-icon">
                            <span class="input-icon"><i class="fas fa-envelope"></i></span>
                            <input type="email" name="email" class="form-control" placeholder="Enter your email" value="{{ old('email') }}" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Address</label>
                        <div class="input-group-icon">
                            <span class="input-icon"><i class="fas fa-home"></i></span>
                            <input type="text" name="address" class="form-control" placeholder="Enter your address" value="{{ old('address') }}">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Password</label>
                            <div class="input-group-icon">
                                <span class="input-icon"><i class="fas fa-lock"></i></span>
                                <input type="password" name="password" class="form-control" placeholder="Enter password" required>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Confirm Password</label>
                            <div class="input-group-icon">
                                <span class="input-icon"><i class="fas fa-check-circle"></i></span>
                                <input type="password" name="password_confirmation" class="form-control" placeholder="Confirm password" required>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="auth-btn parent-btn">Sign Up</button>
                </form>

                <div class="auth-links">
                    <a href="{{ url('/login') }}">Back to Login</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Success Modal -->
    <div class="modal fade auth-modal" id="successModal" tabindex="-1" data-bs-backdrop="static">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">✓ Registration Successful!</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <p>Your account has been created successfully.</p>
                    <div class="parent-id-box">
                        <small>Your Parent ID</small>
                        <div class="parent-id-number" id="parentIdDisplay"></div>
                    </div>
                    <div class="mt-2">
                        <small>Child: <strong id="childNameDisplay"></strong></small>
                    </div>
                    <p class="text-muted small mt-2">Please save this ID to login.</p>
                </div>
                <div class="modal-footer">
                    <a href="{{ url('/login') }}" class="auth-btn parent-btn" style="padding: 10px 30px; width: auto;">Go to Login</a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Auto-fill fields when child is selected
        document.getElementById('studentSelect').addEventListener('change', function() {
            var selectedOption = this.options[this.selectedIndex];
            
            document.getElementById('childName').value = selectedOption.getAttribute('data-name') || '';
            document.getElementById('parentName').value = selectedOption.getAttribute('data-parentname') || '';
            document.getElementById('parentPhone').value = selectedOption.getAttribute('data-parentphone') || '';
            document.getElementById('specialNeedType').value = selectedOption.getAttribute('data-special') || '';
            document.getElementById('severityLevel').value = selectedOption.getAttribute('data-severity') || '';
        });

        // Show modal on successful registration
        document.addEventListener('DOMContentLoaded', function() {
            @if(session('success') && session('parent_id'))
                var parentId = '{{ session('parent_id') }}';
                var childName = '{{ session('student_name') }}';
                
                var parentIdElement = document.getElementById('parentIdDisplay');
                if (parentIdElement) {
                    parentIdElement.innerText = parentId;
                }
                
                var childNameElement = document.getElementById('childNameDisplay');
                if (childNameElement && childName) {
                    childNameElement.innerText = childName;
                }
                
                var modalElement = document.getElementById('successModal');
                if (modalElement) {
                    var myModal = new bootstrap.Modal(modalElement);
                    myModal.show();
                }
            @endif
        });
    </script>
</body>
</html>