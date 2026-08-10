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

        .absent-title {
            margin-top: 25px;
            margin-bottom: 10px;
        }

        .absent-table {
            width: 100%;
            border-collapse: collapse;
        }

        .absent-table th,
        .absent-table td {
            border: 1px solid #ddd;
            padding: 8px;
        }

        .absent-table th {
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

    <div class="header">
        <h2>Attendance Report</h2>

        <p>
            <strong>Date:</strong>
            {{ $date }}
        </p>

        <p>
            <strong>Branch:</strong>
            {{ $branch ?: 'All Branches' }}
        </p>
    </div>


    <h3>Attendance Summary</h3>

    <table class="summary">

        <tr>
            <th>Total Employees</th>
            <td>{{ $totalEmployees }}</td>
        </tr>

        <tr>
            <th>Present</th>
            <td>{{ $presentCount }}</td>
        </tr>

        <tr>
            <th>Absent</th>
            <td>{{ $absentCount }}</td>
        </tr>

        <tr>
            <th>Half Day</th>
            <td>{{ $halfDayCount }}</td>
        </tr>

        <tr>
            <th>Medical Leave</th>
            <td>{{ $medicalLeaveCount }}</td>
        </tr>

        <tr>
            <th>Casual Leave</th>
            <td>{{ $casualLeaveCount }}</td>
        </tr>

        <tr>
            <th>Special Circumstances</th>
            <td>{{ $specialCircumstancesCount }}</td>
        </tr>

        <tr>
            <th>Extra Day</th>
            <td>{{ $extraDayCount }}</td>
        </tr>

        <tr>
            <th>Overtime</th>
            <td>{{ $overTimeCount }}</td>
        </tr>

        <tr>
            <th>Missed Punch</th>
            <td>{{ $missedPunchCount }}</td>
        </tr>

    </table>


    <h3 class="absent-title">
        Absent Employees
    </h3>

    @if($absentEmployees->count() > 0)

        <table class="absent-table">

            <thead>
                <tr>
                    <th width="50">#</th>
                    <th>Employee Code</th>
                    <th>Employee Name</th>
                </tr>
            </thead>

            <tbody>

                @foreach($absentEmployees as $index => $employee)

                    <tr>
                        <td>
                            {{ $index + 1 }}
                        </td>

                        <td>
                            {{ $employee['employee_code'] }}
                        </td>

                        <td>
                            {{ $employee['name'] }}
                        </td>
                    </tr>

                @endforeach

            </tbody>

        </table>

    @else

        <p>
            No absent employees.
        </p>

    @endif


    <div class="footer">

        <p>
            This is an automatically generated attendance report.
        </p>

    </div>

</div>

</body>
</html>