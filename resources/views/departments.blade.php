<!DOCTYPE html>
<html>
<head><title>Departments</title></head>
<body>
<h1>Departments</h1>
<table>
<tr><th>Department</th><th>Location</th></tr>
@foreach($departments as $department)
<tr>
    <td>{{ $department->department_name }}</td>
    <td>{{ $department->location->city }}</td>
</tr>
@endforeach
</table>
</body>
</html>
