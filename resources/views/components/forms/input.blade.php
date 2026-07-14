@props(['label', 'name', 'value' => '', 'type' => 'text'])

<div class="mb-3 form-group">
    <label class="form-label">{{ __($label) }}</label>
    <input type="{{ $type }}" name="{{ $name }}" class="form-control"
        value="{{ old($name, $value) }}">
</div>
