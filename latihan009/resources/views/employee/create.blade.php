<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Tambah Employee</title>
</head>
<body>
    <h1>Tambah Employee</h1>

    @if ($errors->any())
        <ul style="color: red;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('employees.store') }}" method="POST">
        @csrf
        <p><input type="text" name="kode" placeholder="Kode" value="{{ old('kode') }}" required></p>
        <p><input type="text" name="nama" placeholder="Nama" value="{{ old('nama') }}" required></p>
        <p><textarea name="alamat" placeholder="Alamat">{{ old('alamat') }}</textarea></p>
        <p><input type="text" name="telp" placeholder="Telp" value="{{ old('telp') }}" required></p>
        <p><input type="text" name="jabatan" placeholder="Jabatan" value="{{ old('jabatan') }}" required></p>
        <button type="submit">Simpan</button>
    </form>
</body>
</html>
