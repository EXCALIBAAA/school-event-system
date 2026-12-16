@props([
    'label',
    'value',
    'icon',
    'stat' => null,
    'format' => null,
    'valueClass' => null,
])

<div {{ $attributes->merge(['class' => 'stat-card']) }}>
    <div class="stat-icon"><i class="bi {{ $icon }}"></i></div>
    <div>
        <span class="stat-label">{{ $label }}</span>
        <span class="stat-value {{ $valueClass }}"
              @if ($stat) data-stat="{{ $stat }}" @endif
              @if ($format) data-format="{{ $format }}" @endif>{{ $value }}</span>
    </div>
</div>
