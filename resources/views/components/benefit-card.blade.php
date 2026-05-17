@props(['icon', 'title'])

<div class="benefit-card">
    <div class="benefit-icon">
        <i class="fas {{ $icon }}"></i>
    </div>
    <h3>{{ $title }}</h3>
    <p>{{ $slot }}</p>
</div>
