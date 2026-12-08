<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Tambah Produk</title>
</head>
<body>
    <h1>Tambah Produk</h1>
    @if ($errors->any())
        <ul style="color: red;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('products.store') }}" method="POST">
        @csrf
        <p><input type="text" name="name" placeholder="Nama Produk" value="{{ old('name') }}" required></p>
        <p><textarea name="description" placeholder="Deskripsi">{{ old('description') }}</textarea></p>
        <p><input type="number" name="price" placeholder="Harga" value="{{ old('price') }}" required></p>
        <p><input type="number" name="stock" placeholder="Stok" value="{{ old('stock', 0) }}" required></p>
        <button type="submit">Simpan</button>
    </form>
</body>
</html>