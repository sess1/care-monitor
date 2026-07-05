@extends('layouts.parent')

@section('title', 'Manage Child Info')
@section('child_info_active', 'active')

@section('styles')
    <style>
        .form-card {
            max-width: 700px;
            margin: 0 auto;
            background: white;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .info-banner {
            background-color: #cfe2ff;
            color: #084298;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
            text-align: center;
        }
        .readonly-field {
            background-color: #e9ecef;
        }
        .section-title {
            background-color: #f0f0f0;
            padding: 10px;
            margin: 15px 0 10px 0;
            font-weight: bold;
            border-radius: 5px;
        }
    </style>
@endsection

@section('content')
    <div class="form-card">
        <h2 class="text-center mb-4">Manage Child Information</h2>

        <div class="info-banner">
            ℹ️ Changes will be reviewed by teacher.
        </div>

        @if($errors->any())
            <div class="alert alert-danger">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('parent.child.update') }}">
            @csrf

            <div class="section-title">CHILD INFORMATION</div>

            <div class="mb-3">
                <label class="form-label">Child's Full Name</label>
                <input type="text" name="child_name" class="form-control" value="{{ $child->name }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Age</label>
                <input type="number" name="child_age" class="form-control" value="{{ $child->age }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Date of Birth</label>
                <input type="date" name="child_dob" class="form-control" value="{{ $child->dateOfBirth }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Special Need Type</label>
                <input type="text" class="form-control readonly-field" value="{{ $child->specialNeedType }}" readonly disabled>
                <small class="text-muted">Cannot be changed. Contact teacher for updates.</small>
            </div>

            <div class="mb-3">
                <label class="form-label">Severity Level</label>
                <input type="text" class="form-control readonly-field" value="{{ $child->severityLevel }}" readonly disabled>
                <small class="text-muted">Cannot be changed. Contact teacher for updates.</small>
            </div>

            <div class="section-title">PARENT INFORMATION</div>

            <div class="mb-3">
                <label class="form-label">Parent Full Name</label>
                <input type="text" name="parent_name" class="form-control" value="{{ $child->parentName }}">
                <small class="text-muted">Your name as registered with the school.</small>
            </div>

            <div class="mb-3">
                <label class="form-label">Parent Phone Number</label>
                <input type="text" name="parent_phone" class="form-control" value="{{ $child->parentPhone }}">
                <small class="text-muted">For emergency contact.</small>
            </div>

            <div class="mb-3">
                <label class="form-label">Parent Email</label>
                <input type="email" name="parent_email" class="form-control" value="{{ $child->parentEmail }}">
                <small class="text-muted">For communication and notifications.</small>
            </div>

            <div class="alert alert-warning">
                <strong>Note:</strong> Any changes you make will be recorded and notified to the teacher.
            </div>

            <button type="submit" class="btn btn-primary w-100">UPDATE INFORMATION</button>
            <a href="{{ route('parent.dashboard') }}" class="btn btn-secondary w-100 mt-2">CANCEL</a>
        </form>
    </div>
@endsection