@props(['data' => false, 'value' => false])

{{-- <input {{ $data ? 'name=' . $data[0] . ' id=' . $data[1] : '' }} {!! $attributes->merge(['class' => 'form-control text-dark']) !!} placeholder=" " /> --}}

<textarea {{ $data ? 'name=' . $data[0] . ' id=' . $data[1] : '' }} {!! $attributes->merge(['class' => 'form-control text-dark']) !!}>{{ $value }}</textarea>
