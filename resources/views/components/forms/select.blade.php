@props(['label', 'name', 'options' => [], 'selected' => '', 'placeholder' => 'Select one'])

<div class="mb-3 form-group">
    <label class="form-label">{{ __($label) }}</label>
    <select name="{{ $name }}" class="form-control">
        <option value="">{{ __($placeholder) }}</option>
        @foreach ($options as $option)
            <option value="{{ $option['id'] }}" {{ $selected == $option['id'] ? 'selected' : '' }}>
                {{ $option['title'] }}
            </option>
        @endforeach
    </select>
</div>
