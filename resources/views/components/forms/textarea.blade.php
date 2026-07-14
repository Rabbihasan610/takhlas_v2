@props(['label', 'name', 'value' => '', 'rows' => 5, 'editor' => false])

<div class="mb-3 form-group">
    <label class="form-label">{{ __($label) }}</label>
    <textarea class="form-control {{ $editor ? 'nicEdit' : '' }}" name="{{ $name }}" rows="{{ $rows }}">{{ old($name, $value) }}</textarea>
</div>
