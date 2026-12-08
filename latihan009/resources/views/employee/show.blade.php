<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Detail Employee</title>
</head>
<body>
    <h1>Detail Employee</h1>

    <p>Kode: {{ $employee->kode }}</p>
    <p>Nama: {{ $employee->nama }}</p>
    <p>Alamat: {{ $employee->alamat }}</p>
    <p>Telp: {{ $employee->telp }}</p>
    <p>Jabatan: {{ $employee->jabatan }}</p>

    <a href="{{ route('employees.edit', $employee) }}">Edit</a>
    <a href="{{ route('employees.index') }}">Kembali</a>
</body>
</html>
