<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    @props(['route', 'active' => null])
    @php
    // Menu aktif jika nama route saat ini cocok dengan pola $active (atau $route)
    $isActive = request()->routeIs($active ?? $route);
    @endphp
    <li class="nav-item">
        <a href="{{ route($route) }}"
            class="nav-link text-white {{ $isActive ? 'active' : '' }}">
            {{ $slot }}
        </a>
    </li>
</body>

</html>