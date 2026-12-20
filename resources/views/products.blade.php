
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products - HikeTech</title>
</head>
<body>
    <h1>Katalog Produk HikeTech</h1>

    @forelse ($products as $product)
        <div>
            <h2>{{ $product->name }}</h2>
            <p>{{ $product->description }}</p>
            <p>Rp {{ number_format($product->price, 0, ',', '.') }}</p>
            <p>Stok: {{ $product->stock }}</p>
        </div>
    @empty
        <p>Belum ada produk tersedia.</p>
    @endforelse

</body>
</html>
