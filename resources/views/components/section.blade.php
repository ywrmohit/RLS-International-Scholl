@props(['class' => ''])

<section class="section-padding {{ $class }}" {{ $attributes }}>
    <div class="container">
        {{ $slot }}
    </div>
</section>
