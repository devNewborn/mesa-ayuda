@props(['name', 'label', 'value' => null, 'type' => 'text'])
@php
    $current = old($name, $value);
    $current = is_scalar($current) ? $current : '';
@endphp
<div>
    <label for="{{ $name }}">{{ $label }}</label>
    <input type="{{ $type }}" name="{{ $name }}" id="{{ $name }}" value="{{ $current }}" >
    @error($name)
        <div><span>{{ $message }}</span></div>
    @enderror
</div>