<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Edit Employee</title>
</head>
<body>
    <h1>Edit Employee</h1>

    @if ($errors->any())
        <ul style="color: red;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('employees.update', $employee) }}" method="POST">
        @csrf
        @method('PUT')
        <p><input type="text" name="kode" value="{{ old('kode', $employee->kode) }}" required></p>
        <p><input type="text" name="nama" value="{{ old('nama', $employee->nama) }}" required></p>
        <p><textarea name="alamat">{{ old('alamat', $employee->alamat) }}</textarea></p>
        <p><input type="text" name="telp" value="{{ old('telp', $employee->telp) }}" required></p>
        <p><input type="text" name="jabatan" value="{{ old('jabatan', $employee->jabatan) }}" required></p>
        <button type="submit">Update</button>
    </form>
</body>
</html>
