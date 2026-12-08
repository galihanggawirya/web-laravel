<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Edit Produk</title>
</head>
<body>
    <h1>Edit Produk</h1>
    @if ($errors->any())
        <ul style="color: red;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('products.update', $product) }}" method="POST">
        @csrf
        @method('PUT')
        <p><input type="text" name="name" value="{{ old('name', $product->name) }}" required></p>
        <p><textarea name="description">{{ old('description', $product->description) }}</textarea></p>
        <p><input type="number" name="price" value="{{ old('price', $product->price) }}" required></p>
        <p><input type="number" name="stock" value="{{ old('stock', $product->stock) }}" required></p>
        <button type="submit">Update</button>
    </form>
</body>
</html>