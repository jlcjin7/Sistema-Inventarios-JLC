@props(['label', 'value', 'desc', 'icon', 'colorClass' => 'icon-blue'])

<div class="stat-card">
    <div class="stat-info">
        <span class="stat-label">{{ $label }}</span>
        <h2 class="stat-value">{{ $value }}</h2>
        <span class="stat-desc">{{ $desc }}</span>
    </div>
    <div class="stat-icon {{ $colorClass }}">
        <i class="fas {{ $icon }}"></i>
    </div>
</div>
