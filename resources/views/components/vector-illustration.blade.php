@props([
    'name',
    'alt' => '',
    'class' => 'w-full h-auto',
    'loading' => 'lazy',
])

<img
    src="{{ asset('images/vectors/' . $name . '.svg') }}"
    alt="{{ $alt }}"
    loading="{{ $loading }}"
    width="520"
    height="400"
    {{ $attributes->merge(['class' => 'vector-illustration ' . $class]) }}
    decoding="async"
/>
