<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class InventoryController extends Controller
{
    // Data contoh sementara. Pertemuan 3 akan menggantinya dengan data dari database.
    private array $items = [
        ['sku' => 'ATK-001', 'name' => 'Kertas HVS A4', 'stock' => 25, 'min_stock' => 10],
        ['sku' => 'ATK-002', 'name' => 'Pulpen Hitam', 'stock' => 4, 'min_stock' => 12],
        ['sku' => 'ELK-001', 'name' => 'Mouse USB', 'stock' => 8, 'min_stock' => 5],
    ];
    public function index(Request $request)
    {
        $q = $request->query('q'); // isi dari ?q=... di URL, atau null jika kosong
        $items = [];
        foreach ($this->items as $item) {
            // Tanpa kata kunci: semua barang masuk.
            // Dengan kata kunci: hanya barang yang namanya mengandung kata itu.
            if (! $q || str_contains(strtolower($item['name']), strtolower($q))) {
                $items[] = $item;
            }
        }
        return view('inventory.index', ['items' => $items]);
    }
    public function show(string $sku)
    {
        foreach ($this->items as $item) {
            if ($item['sku'] === $sku) {
                return view('inventory.show', ['item' => $item]);
            }
        }
        abort(404); // SKU tidak ditemukan → halaman 404
    }
}
