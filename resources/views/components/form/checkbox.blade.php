@props(['name', 'label', 'value' => 1])
<div>
    <input type="checkbox" name="{{ $name }}" id="{{ $name }}" value="{{ $value }}" @checked(old($name))>
    <label for="{{ $name }}">{{ $label }}</label>
</div>