@extends('layouts.teacher')

@section('title', 'Record Behaviour')
@section('behaviour_active', 'active')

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
        .status-banner {
            background-color: #fff3cd;
            color: #856404;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
            text-align: center;
        }
    </style>
@endsection

@section('content')
    <div class="form-card">
        <h2 class="text-center">Record Student Behaviour</h2>

        <div class="status-banner">
            ⚠️ Status: PENDING — Waiting for supervisor approval
        </div>

        <form method="POST" action="{{ route('teacher.behaviour.store') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label">Select Student</label>
                <select name="studentID" id="studentID" class="form-control" required>
                    <option value="">Choose Student</option>
                    @foreach($students as $student)
                        <option value="{{ $student->studentID }}" data-special-need="{{ $student->specialNeedType }}">
                            {{ $student->name }} ({{ $student->studentID }}) - {{ $student->specialNeedType }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Date</label>
                <input type="date" name="date" class="form-control" value="{{ date('Y-m-d') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Behaviour Type</label>
                <select name="behaviourType" id="behaviourType" class="form-control" required>
                    <option value="">Choose Behaviour</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Severity</label><br>
                <div class="form-check form-check-inline">
                    <input type="radio" name="severity" value="High" class="form-check-input" required>
                    <label class="form-check-label">High</label>
                </div>
                <div class="form-check form-check-inline">
                    <input type="radio" name="severity" value="Medium" class="form-check-input" checked>
                    <label class="form-check-label">Medium</label>
                </div>
                <div class="form-check form-check-inline">
                    <input type="radio" name="severity" value="Low" class="form-check-input">
                    <label class="form-check-label">Low</label>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="3" placeholder="Describe the behaviour..."></textarea>
            </div>

            <div class="mb-3">
                <input type="checkbox" name="isUnusual" value="1" class="form-check-input" id="unusual">
                <label class="form-check-label" for="unusual">Mark as unusual behaviour</label>
            </div>

            <button type="submit" class="btn btn-primary w-100">Save</button>
        </form>
    </div>
@endsection

@section('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        console.log('jQuery loaded');
        
        $('#studentID').change(function() {
            var studentID = $(this).val();
            console.log('Student selected:', studentID);
            
            if (studentID) {
                // First, try a simple fetch to test
                fetch('/teacher/get-behaviour-options/' + studentID)
                    .then(response => response.json())
                    .then(data => {
                        console.log('FETCH Data:', data);
                        
                        var $behaviourType = $('#behaviourType');
                        $behaviourType.empty();
                        $behaviourType.append('<option value="">Choose Behaviour</option>');
                        
                        if (data && data.length > 0) {
                            data.forEach(function(option) {
                                $behaviourType.append('<option value="' + option.behaviourType + '">' + option.behaviourType + '</option>');
                            });
                        } else {
                            $behaviourType.append('<option value="">No behaviours found</option>');
                        }
                    })
                    .catch(error => {
                        console.log('FETCH Error:', error);
                        $('#behaviourType').empty().append('<option value="">Error loading behaviours</option>');
                    });
            } else {
                $('#behaviourType').empty().append('<option value="">Choose Behaviour</option>');
            }
        });
    });
</script>
@endsection