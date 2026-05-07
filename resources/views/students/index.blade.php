<!DOCTYPE html>
<html>
<head>
    <title>Students</title>
</head>
<body>

<h1>List of Students</h1>

<a href="{{ route('students.create') }}">Add Student</a>

<ul>
    @foreach ($students as $student)
        <li>{{ $student->name }} - {{ $student->prodi }}</li>
    @endforeach
</ul>

</body>
</html>