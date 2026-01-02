@props(['large' => false, 'wide' => false, 'tall' => false, 'image' => null])
@php
    $classes = 'bento-item';
    if ($large) $classes .= ' bento-large';
    if ($wide) $classes .= ' bento-wide';
    if ($tall) $classes .= ' bento-tall';
@endphp

<div {{ $attributes->merge(['class' => $classes]) }} @if($image) style="background: url('{{ $image }}') center/cover;" @endif>
    {{ $slot }}
</div>
