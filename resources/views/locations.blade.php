<!DOCTYPE html>
<html>
<head><title>Locations</title></head>
<body>
<h1>Locations</h1>
<table>
<tr><th>Street</th><th>City</th><th>Country</th></tr>
@foreach($locations as $location)
<tr>
    <td>{{ $location->street_address }}</td>
    <td>{{ $location->city }}</td>
    <td>{{ $location->country->country_name }}</td>
</tr>
@endforeach
</table>
</body>
</html>
