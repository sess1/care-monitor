@extends('layouts.teacher')

@section('title', 'Generate Report')
@section('report_active', 'active')

@section('styles')
    <style>
        .form-card {
            max-width: 900px;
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
        .preview-card {
            background-color: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            margin-top: 20px;
            border: 1px solid #dee2e6;
        }
        .record-count {
            background-color: #1E88E5;
            color: white;
            padding: 5px 10px;
            border-radius: 20px;
            display: inline-block;
        }
        .quick-date-btn {
            margin-right: 10px;
            cursor: pointer;
        }
        .action-buttons {
            margin-top: 20px;
            display: flex;
            gap: 10px;
            justify-content: center;
            flex-wrap: wrap;
        }
        .action-buttons .btn {
            min-width: 140px;
        }
        .btn-generate {
            background: linear-gradient(135deg, #ffc107, #f5a623);
            color: #1a2a3a;
            border: none;
        }
        .btn-generate:hover {
            background: linear-gradient(135deg, #f5a623, #e09500);
            color: #1a2a3a;
        }
        .btn-export {
            background: linear-gradient(135deg, #28a745, #1e7e34);
            color: #fff;
            border: none;
        }
        .btn-export:hover {
            background: linear-gradient(135deg, #1e7e34, #19692c);
            color: #fff;
        }
    </style>
@endsection

@section('content')
    <div class="form-card">
        <h2 class="text-center">Generate Behaviour Report</h2>

        <div class="info-banner">
            cOnly APPROVED behaviour records are included in reports.
        </div>

        <form id="reportForm">
            @csrf

            <div class="mb-3">
                <label class="form-label">Select Student</label>
                <select name="studentID" id="studentID" class="form-control" required>
                    <option value="">Choose Student</option>
                    @foreach($students as $student)
                        <option value="{{ $student->studentID }}">{{ $student->name }} ({{ $student->studentID }})</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Quick Date Range</label><br>
                <button type="button" class="btn btn-sm btn-outline-secondary quick-date-btn" id="btnWeek">This Week</button>
                <button type="button" class="btn btn-sm btn-outline-secondary quick-date-btn" id="btnMonth">This Month</button>
                <button type="button" class="btn btn-sm btn-outline-secondary quick-date-btn" id="btn3Months">Last 3 Months</button>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Date From</label>
                    <input type="date" name="start_date" id="start_date" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Date To</label>
                    <input type="date" name="end_date" id="end_date" class="form-control" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Teacher's Notes (Optional)</label>
                <textarea name="teacher_notes" id="teacher_notes" class="form-control" rows="4" placeholder="Enter your observations, recommendations, or notes for parents..."></textarea>
                <small class="text-muted">Example: Ahmad shows improvement in following instructions. Please practice deep breathing at home.</small>
            </div>

            <button type="button" id="previewBtn" class="btn btn-primary w-100">PREVIEW REPORT</button>
        </form>

        <div id="previewSection" style="display: none;">
            <div class="preview-card">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5>Report Preview</h5>
                    <span class="record-count" id="recordCount">0 records found</span>
                </div>
                
                <div id="previewTable"></div>
                
                <div id="summarySection" class="mt-3"></div>

                <div class="action-buttons">
                    <button type="button" id="generateReportBtn" class="btn btn-generate">
                        <i class="fas fa-save"></i> GENERATE REPORT
                    </button>
                    <button type="button" id="exportPdfBtn" class="btn btn-export">
                        <i class="fas fa-file-pdf"></i> EXPORT TO PDF
                    </button>
                    <button type="button" id="cancelBtn" class="btn btn-outline-secondary">
                        <i class="fas fa-times"></i> CANCEL
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
<script>
    // Date Range Function
    function setDateRange(range) {
        let today = new Date();
        let start = new Date();
        let daysToSubtract = 0;
        
        switch(range) {
            case 'week': daysToSubtract = 7; break;
            case 'month': daysToSubtract = 30; break;
            case '3months': daysToSubtract = 90; break;
            default: daysToSubtract = 30;
        }
        
        start.setDate(today.getDate() - daysToSubtract);
        
        let startYear = start.getFullYear();
        let startMonth = String(start.getMonth() + 1).padStart(2, '0');
        let startDay = String(start.getDate()).padStart(2, '0');
        
        let endYear = today.getFullYear();
        let endMonth = String(today.getMonth() + 1).padStart(2, '0');
        let endDay = String(today.getDate()).padStart(2, '0');
        
        document.getElementById('start_date').value = startYear + '-' + startMonth + '-' + startDay;
        document.getElementById('end_date').value = endYear + '-' + endMonth + '-' + endDay;
        
        document.querySelectorAll('.quick-date-btn').forEach(function(btn) {
            btn.classList.remove('btn-primary');
            btn.classList.add('btn-outline-secondary');
        });
        
        var clickedBtn = null;
        if (range === 'week') clickedBtn = document.getElementById('btnWeek');
        else if (range === 'month') clickedBtn = document.getElementById('btnMonth');
        else if (range === '3months') clickedBtn = document.getElementById('btn3Months');
        
        if (clickedBtn) {
            clickedBtn.classList.remove('btn-outline-secondary');
            clickedBtn.classList.add('btn-primary');
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        setDateRange('month');
        
        document.getElementById('btnWeek').addEventListener('click', function(e) {
            e.preventDefault();
            setDateRange('week');
        });
        
        document.getElementById('btnMonth').addEventListener('click', function(e) {
            e.preventDefault();
            setDateRange('month');
        });
        
        document.getElementById('btn3Months').addEventListener('click', function(e) {
            e.preventDefault();
            setDateRange('3months');
        });

        // ===== PREVIEW BUTTON =====
        document.getElementById('previewBtn').addEventListener('click', function() {
            let studentID = document.getElementById('studentID').value;
            let startDate = document.getElementById('start_date').value;
            let endDate = document.getElementById('end_date').value;
            let teacher_notes = document.getElementById('teacher_notes').value;
            
            if (!studentID) {
                toastr.warning('Please select a student.');
                return;
            }
            if (!startDate || !endDate) {
                toastr.warning('Please select date range.');
                return;
            }
            
            document.getElementById('previewSection').style.display = 'none';
            
            fetch('{{ route("teacher.report.preview") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    studentID: studentID,
                    start_date: startDate,
                    end_date: endDate,
                    teacher_notes: teacher_notes
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.records.length === 0) {
                    document.getElementById('previewTable').innerHTML = '<div class="alert alert-warning">No approved records found for the selected date range.</div>';
                    document.getElementById('recordCount').innerText = '0 records found';
                    document.getElementById('summarySection').innerHTML = '';
                    document.getElementById('previewSection').style.display = 'block';
                    toastr.info('No approved records found.');
                    return;
                }
                
                let tableHtml = '<table class="table table-bordered table-sm">';
                tableHtml += '<thead><tr><th>Date</th><th>Behaviour</th><th>Severity</th><th>Description</th></tr></thead><tbody>';
                data.records.forEach(record => {
                    let severityBadge = '';
                    if (record.severity === 'Mild' || record.severity === 'Low') {
                        severityBadge = '<span class="badge bg-success">' + record.severity + '</span>';
                    } else if (record.severity === 'Moderate' || record.severity === 'Medium') {
                        severityBadge = '<span class="badge bg-warning">' + record.severity + '</span>';
                    } else {
                        severityBadge = '<span class="badge bg-danger">' + record.severity + '</span>';
                    }
                    
                    tableHtml += `<tr>
                        <td>${record.date}</td>
                        <td>${record.behaviourType}</td>
                        <td>${severityBadge}</td>
                        <td>${record.description || '-'}</td>
                    </tr>`;
                });
                tableHtml += '</tbody></table>';
                document.getElementById('previewTable').innerHTML = tableHtml;
                document.getElementById('recordCount').innerText = data.records.length + ' records found';
                
                let summaryHtml = `<strong>Summary:</strong><br>
                    Total Incidents: ${data.summary.total}<br>
                    Most Common Behaviour: ${data.summary.mostCommon || 'N/A'}<br>
                    Severity: High: ${data.summary.high}, Medium: ${data.summary.medium}, Low: ${data.summary.low}`;
                document.getElementById('summarySection').innerHTML = summaryHtml;
                
                document.getElementById('previewSection').style.display = 'block';
                toastr.success(data.records.length + ' record(s) found.');
            })
            .catch(error => {
                toastr.error('Error loading records. Please try again.');
            });
        });

        // ===== GENERATE REPORT BUTTON (Toastr instead of Alert) =====
        document.getElementById('generateReportBtn').addEventListener('click', function() {
            let studentID = document.getElementById('studentID').value;
            let startDate = document.getElementById('start_date').value;
            let endDate = document.getElementById('end_date').value;
            let teacher_notes = document.getElementById('teacher_notes').value;
            
            if (!studentID) {
                toastr.warning('Please select a student.');
                return;
            }
            if (!startDate || !endDate) {
                toastr.warning('Please select date range.');
                return;
            }
            
            this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> GENERATING...';
            this.disabled = true;
            
            fetch('{{ route("teacher.report.save") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    studentID: studentID,
                    start_date: startDate,
                    end_date: endDate,
                    teacher_notes: teacher_notes
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    toastr.success('Report generated successfully!');
                    document.getElementById('generateReportBtn').innerHTML = '<i class="fas fa-save"></i> GENERATE REPORT';
                    document.getElementById('generateReportBtn').disabled = false;
                    setTimeout(function() {
                        location.reload();
                    }, 1500);
                } else {
                    toastr.error(data.message || 'Error generating report');
                    resetButton();
                }
            })
            .catch(error => {
                toastr.error('Error generating report. Please try again.');
                resetButton();
            });
            
            function resetButton() {
                document.getElementById('generateReportBtn').innerHTML = '<i class="fas fa-save"></i> GENERATE REPORT';
                document.getElementById('generateReportBtn').disabled = false;
            }
        });

        // ===== EXPORT TO PDF =====
        document.getElementById('exportPdfBtn').addEventListener('click', function() {
            let studentID = document.getElementById('studentID').value;
            let startDate = document.getElementById('start_date').value;
            let endDate = document.getElementById('end_date').value;
            let teacher_notes = document.getElementById('teacher_notes').value;
            
            if (!studentID) {
                toastr.warning('Please select a student.');
                return;
            }
            if (!startDate || !endDate) {
                toastr.warning('Please select date range.');
                return;
            }
            
            toastr.info('Exporting PDF...');
            window.location.href = '{{ route("teacher.report.export") }}?studentID=' + studentID + '&start_date=' + startDate + '&end_date=' + endDate + '&teacher_notes=' + encodeURIComponent(teacher_notes);
        });

        // ===== CANCEL / CLEAR =====
        document.getElementById('cancelBtn').addEventListener('click', function() {
            document.getElementById('previewSection').style.display = 'none';
            document.getElementById('studentID').value = '';
            document.getElementById('teacher_notes').value = '';
            setDateRange('month');
            toastr.info('Form cleared.');
        });
    });
</script>
@endsection