<!DOCTYPE html>
<html>
<head>
    <title>Employees</title>
    <style>table{border-collapse:collapse;width:100%}th,td{border:1px solid #ccc;padding:8px;text-align:left}th{background:#f4f4f4}</style>
</head>
<body>
<h1>Employees</h1>
<table>
<tr><th>Name</th><th>Email</th><th>Job</th><th>Department</th></tr>
@foreach($employees as $employee)
<tr>
    <td>{{ $employee->first_name }} {{ $employee->last_name }}</td>
    <td>{{ $employee->email }}</td>
    <td>{{ $employee->job->job_title }}</td>
    <td>{{ $employee->department->department_name }}</td>
</tr>
@endforeach
</table>
</body>
</html>
