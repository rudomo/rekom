@props(['data' => false])

<input {{ $data ? ($data[1] ? 'name=' . $data[0] . ' id=' . $data[1] : 'name=' . $data[0]) : '' }} {!! $attributes->merge(['class' => 'form-control text-dark']) !!} placeholder=" " />


{{-- $data ? 'name=' . $data[0] . ' id=' . $data[1] : '' --}}
