@props(['name' => false])

<input {{ $name ? 'name=' . $name : '' }} {!! $attributes->merge(['class' => 'form-control text-dark']) !!} placeholder=" " />
