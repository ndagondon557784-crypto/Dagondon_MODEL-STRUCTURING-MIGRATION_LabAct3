<!DOCTYPE html>
<html>
<head><title>Dependents</title></head>
<body>
<h1>Dependents</h1>
<table>
<tr><th>Name</th><th>Relationship</th><th>Employee</th></tr>
@foreach($dependents as $dependent)
<tr>
    <td>{{ $dependent->first_name }} {{ $dependent->last_name }}</td>
    <td>{{ $dependent->relationship }}</td>
    <td>{{ $dependent->employee->first_name }} {{ $dependent->employee->last_name }}</td>
</tr>
@endforeach
</table>
</body>
</html>
