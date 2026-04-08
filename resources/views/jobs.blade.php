<!DOCTYPE html>
<html>
<head><title>Jobs</title></head>
<body>
<h1>Jobs</h1>
<table>
<tr><th>Title</th><th>Min Salary</th><th>Max Salary</th></tr>
@foreach($jobs as $job)
<tr>
    <td>{{ $job->job_title }}</td>
    <td>{{ $job->min_salary }}</td>
    <td>{{ $job->max_salary }}</td>
</tr>
@endforeach
</table>
</body>
</html>
