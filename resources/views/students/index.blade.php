<!DOCTYPE html>
<html>
<head>
<title>Student List</title>
</head>
<body>
<h2>Student List</h2>
<form action="/students" method="POST">
    @csrf
    <button>Add Students</button>
</form>
<ul>
@foreach($students as $student)
<li>
{{ $student['name'] }} - {{ $student['strand'] }}
</li>
@endforeach
</ul>
</body>
</html>