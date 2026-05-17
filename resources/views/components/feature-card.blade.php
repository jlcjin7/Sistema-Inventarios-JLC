@props(['icon', 'title'])

<div class="feature-card">
    <i class="fas {{ $icon }}"></i>
    <h3>{{ $title }}</h3>
    <p>{{ $slot }}</p>
</div>
