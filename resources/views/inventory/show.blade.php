<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    @extends('layouts.app')
    @section('title', $item['name'])
    @section('content')
    <a href="{{ route('inventory.index') }}" class="btn btn-link px-0">&larr; Kembali</a>
    <h3>{{ $item['name'] }}</h3>
    <p class="mb-1">SKU: {{ $item['sku'] }}</p>
    <p>Stok saat ini: <strong>{{ $item['stock'] }}</strong> (minimum {{ $item['min_stock'] }})</p>
    @endsection
</body>

</html>