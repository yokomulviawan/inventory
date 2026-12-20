@props(['title', 'value', 'color' => 'primary'])
<div class="card border-0 shadow-sm h-100">
    <div class="card-body">
        <div class="text-muted small">{{ $title }}</div>
        <div class="fs-3 fw-bold text-{{ $color }}">{{ $value }}</div>
        {{ $slot }}
    </div>
</div>