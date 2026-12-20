<nav class="bg-dark p-3 d-flex flex-column" style="width: 240px">
    <a href="{{ route('dashboard') }}" class="text-white text-decoration-none fs-5 mb-4">
        Inventory
    </a>
    <ul class="nav nav-pills flex-column gap-1 mb-auto">
        <x-nav-link route="dashboard">Dashboard</x-nav-link>
        <x-nav-link route="inventory.index" active="inventory.*">Stok Barang</x-nav-link>
    </ul>
</nav>