<!DOCTYPE html>
<html>
<head>
    <title>Create Student</title>
</head>
<body>

<h1>Create Student</h1>

<form action="{{ route('students.store') }}" method="POST">
    @csrf

    <input type="text" name="name" placeholder="Name"><br><br>
    <input type="text" name="prodi" placeholder="Prodi"><br><br>
    <input type="password" name="password" placeholder="Password"><br><br>

    <button type="submit">Save</button>
</form>

</body>
</html>