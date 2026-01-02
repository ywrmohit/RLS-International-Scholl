@props(['title', 'subtitle' => null, 'align' => 'center'])

<div class="{{ $align === 'center' ? 'text-center' : '' }}" style="margin-bottom: 3rem;">
    <h2 class="text-primary">{{ $title }}</h2>
    @if($subtitle)
        <p style="color: var(--text-muted);">{{ $subtitle }}</p>
    @endif
</div>
