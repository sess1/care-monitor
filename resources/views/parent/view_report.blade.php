@extends('layouts.parent')

@section('title', 'View Child Report')
@section('view_active', 'active')

@section('content')
    <div class="d-flex justify-content-between align-items-center">
        <h2>Behaviour Report for {{ $student->name }}</h2>
        <form method="POST" action="{{ route('parent.report.generate') }}">
            @csrf
            <button type="submit" class="btn btn-success"> DOWNLOAD FULL REPORT (PDF)</button>
        </form>
    </div>

    <div class="info-banner">
        Showing only APPROVED reports
    </div>

    <div class="row mb-3">
        <div class="col-md-4">
            <label>Date From</label>
            <input type="date" id="dateFrom" class="form-control">
        </div>
        <div class="col-md-4">
            <label>Date To</label>
            <input type="date" id="dateTo" class="form-control">
        </div>
        <div class="col-md-4">
            <label>&nbsp;</label><br>
            <button id="filterBtn" class="btn btn-primary">Search</button>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered" id="reportTable">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Behaviour Type</th>
                    <th>Severity</th>
                    <th>Description</th>
                </tr>
            </thead>
            <tbody>
                @forelse($records as $record)
                <tr>
                    <td>{{ $record->date }}</td>
                    <td>{{ $record->behaviourType }}</td>
                    <td>{{ $record->severity }}</td>
                    <td>{{ $record->description ?? '-' }}</td>
                </tr>
                @empty
                <tr><td colspan="4" class="text-center">No approved behaviour records found</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        <strong>Summary:</strong> Total: {{ $records->count() }} approved records
    </div>
@endsection

@section('scripts')
<script>
    document.getElementById('filterBtn').addEventListener('click', function() {
        let fromDate = document.getElementById('dateFrom').value;
        let toDate = document.getElementById('dateTo').value;
        let rows = document.querySelectorAll('#reportTable tbody tr');
        
        rows.forEach(row => {
            let dateCell = row.cells[0].innerText;
            let show = true;
            
            if (fromDate && dateCell < fromDate) show = false;
            if (toDate && dateCell > toDate) show = false;
            
            row.style.display = show ? '' : 'none';
        });
    });
</script>
@endsection