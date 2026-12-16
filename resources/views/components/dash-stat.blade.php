@props([
    'label',
    'value',
    'icon',
    'delta' => null,
    'tone' => 'up',
    'deltaIcon' => 'bi-arrow-up-right',
    'valueClass' => null,
])

<div class="dash-stat">
    <div class="stat-icon"><i class="bi {{ $icon }}"></i></div>
    <div class="dash-stat-body">
        <span class="dash-stat-label">{{ $label }}</span>
        <span class="dash-stat-value {{ $valueClass }}">{{ $value }}</span>
        @if ($delta !== null)
            <span class="dash-delta {{ $tone === 'up' ? '' : $tone }}">
                <i class="bi {{ $deltaIcon }}"></i> {{ $delta }}
            </span>
        @endif
    </div>
</div>
