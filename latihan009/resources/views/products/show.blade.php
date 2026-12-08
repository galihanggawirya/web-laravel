<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Detail Produk</title>
</head>
<body>
    <h1>Detail Produk</h1>

    <p>Nama: {{ $product->name }}</p>
    <p>Deskripsi: {{ $product->description }}</p>
    <p>Harga: Rp {{ number_format($product->price, 0, ',', '.') }}</p>
    <p>Stok: {{ $product->stock }}</p>

    <a href="{{ route('products.edit', $product) }}">Edit</a>
    <a href="{{ route('products.index') }}">Kembali</a>
</body>
</html>
