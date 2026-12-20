<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    @extends('layouts.app')
    @section('title', 'Stok Barang')
    @section('content')
    <h3 class="mb-3">Stok Barang</h3>
    <form method="GET" class="row g-2 mb-3">
        <div class="col-md-4">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control"
                placeholder="Cari nama barang...">
        </div>
        <div class="col-auto">
            <button class="btn btn-outline-secondary">Cari</button>
        </div>
    </form>
    <table class="table table-bordered bg-white align-middle">
        <thead class="table-light">
            <tr>
                <th>SKU</th>
                <th>Nama Barang</th>
                <th class="text-end">Stok</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($items as $item)
            <tr>
                <td>
                    <a href="{{ route('inventory.show', $item['sku']) }}">{{ $item['sku'] }}</a>
                </td>
                <td>{{ $item['name'] }}</td>
                <td class="text-end">{{ $item['stock'] }}</td>
                <td>
                    @if ($item['stock'] <= $item['min_stock'])
                        <span class="badge bg-danger">Stok menipis</span>
                        @else
                        <span class="badge bg-success">Aman</span>
                        @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="text-center text-muted">Barang tidak ditemukan.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    @endsection
</body>

</html>