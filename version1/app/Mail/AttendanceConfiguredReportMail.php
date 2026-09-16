<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">

    <title>Attendance Report</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 14px;
            color: #333;
            background: #f5f5f5;
            margin: 0;
            padding: 20px;
        }

        .container {
            max-width: 900px;
            margin: auto;
            background: #ffffff;
            padding: 25px;
        }

        .header {
            border-bottom: 2px solid #333;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }

        .header h2 {
            margin: 0;
        }

        .summary {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
        }

        .summary th,
        .summary td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }

        .summary th {
            background: #f2f2f2;
        }

        .section-title {
            margin-top: 25px;
            margin-bottom: 10px;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
        }

        .data-table th,
        .data-table td {
            border: 1px solid #ddd;
            padding: 8px;
        }

        .data-table th {
            background: #f2f2f2;
        }

        .footer {
            margin-top: 25px;
            font-size: 12px;
            color: #777;
        }
    </style>
</head>

<body>

<div class="container">

    {{-- ==========================================================
         HEADER
    =========================================================== --}}

    <div class="header">

        <h2>Attendance Report</h2>

        <p>
            <strong>Date:</strong>
            {{ $date ?? now()->format('Y-m-d') }}
        </p>

        <p>
            <strong>Branch:</strong>
            {{ !empty($branch) ? $branch : 'All Branches' }}
        </p>

    </div>


    {{-- ==========================================================
         ATTENDANCE SUMMARY
    =========================================================== --}}

    <h3>Attendance Summary</h3>

    <table class="summary">

        <tr>
            <th>Total Employees</th>
            <td>
                {{ $totalEmployees ?? 0 }}
            </td>
        </tr>

        <tr>
            <th>Present</th>
            <td>
                {{ $presentCount ?? 0 }}
            </td>
        </tr>

        <tr>
            <th>Absent</th>
            <td>
                {{ $absentCount ?? 0 }}
            </td>
        </tr>

        <tr>
            <th>Late Punch</th>
            <td>
                {{ $lateCount ?? 0 }}
            </td>
        </tr>

        <tr>
            <th>Leave (ML/CL)</th>
            <td>
                {{ ($medicalLeaveCount ?? 0) + ($casualLeaveCount ?? 0) }}
            </td>
        </tr>

    </table>


    {{-- ==========================================================
         ABSENT EMPLOYEES
    =========================================================== --}}

    <h3 class="section-title">
        Absent Employees
    </h3>

    @if(isset($absentEmployees) && $absentEmployees->count() > 0)

        <table class="data-table">

            <thead>
                <tr>
                    <th width="50">#</th>                  
                    <th>Employee Name</th>
                </tr>
            </thead>

            <tbody>
                @foreach($absentEmployees as $index => $employee)
                    <tr>
                        <td>{{ $index + 1 }}</td>                       
                        <td>{{ $employee['name'] ?? '' }}</td>
                    </tr>
                @endforeach
            </tbody>

        </table>

    @else

        <p>No absent employees.</p>

    @endif


    {{-- ==========================================================
         LATE PUNCH EMPLOYEES
    =========================================================== --}}

    <h3 class="section-title">
        Late Punch Employees
    </h3>

    @if(isset($lateEmployees) && $lateEmployees->count() > 0)

        <table class="data-table">

            <thead>
                <tr>
                    <th width="50">#</th>
                    <th>Employee Code</th>
                    <th>Employee Name</th>
                    <th>In Time</th>
                    <th>Late By</th>
                </tr>
            </thead>

            <tbody>
                @foreach($lateEmployees as $index => $employee)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $employee['employee_code'] ?? '' }}</td>
                        <td>{{ $employee['name'] ?? '' }}</td>
                        <td>{{ $employee['in_time'] ?? '' }}</td>
                        <td>
                            {{ $employee['late_time'] ?? '' }}
                            @if(!empty($employee['late_minutes']))
                                ({{ $employee['late_minutes'] }} min)
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>

        </table>

    @else

        <p>No late punch employees.</p>

    @endif


    {{-- ==========================================================
         LEAVE EMPLOYEES (ML / CL)
    =========================================================== --}}

    <h3 class="section-title">
        Leave Employees (ML / CL)
    </h3>

    @if(isset($leaveEmployees) && $leaveEmployees->count() > 0)

        <table class="data-table">

            <thead>
                <tr>
                    <th width="50">#</th>
                    <th>Employee Code</th>
                    <th>Employee Name</th>
                    <th>Leave Type</th>
                    <th>Reason</th>
                </tr>
            </thead>

            <tbody>
                @foreach($leaveEmployees as $index => $employee)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $employee['employee_code'] ?? '' }}</td>
                        <td>{{ $employee['name'] ?? '' }}</td>
                        <td>{{ $employee['leave_type'] ?? '' }}</td>
                        <td>{{ $employee['reason'] ?? '' }}</td>
                    </tr>
                @endforeach
            </tbody>

        </table>

    @else

        <p>No employees on leave.</p>

    @endif


    {{-- ==========================================================
         FOOTER
    =========================================================== --}}

    <div class="footer">
        <p>This is an automatically generated attendance report.</p>
    </div>

</div>

</body>
</html>
