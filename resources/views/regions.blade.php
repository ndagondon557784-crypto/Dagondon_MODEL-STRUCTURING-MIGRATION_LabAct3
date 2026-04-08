<!DOCTYPE html>
<html>
<head><title>Regions</title></head>
<body>
<h1>Regions</h1>
<ul>
@foreach($regions as $region)
    <li>{{ $region->region_name }}</li>
@endforeach
</ul>
</body>
</html>
