<!DOCTYPE html>
<html>
<head><title>Countries</title></head>
<body>
<h1>Countries</h1>
<table>
<tr><th>Country</th><th>Region</th></tr>
@foreach($countries as $country)
<tr>
    <td>{{ $country->country_name }}</td>
    <td>{{ $country->region->region_name }}</td>
</tr>
@endforeach
</table>
</body>
</html>
