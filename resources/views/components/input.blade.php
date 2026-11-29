@props(['name', 'label', 'type' => 'text', 'value' => null, 'hint' => null])
@php
    $fieldId = trim('field-'.preg_replace('/[^a-zA-Z0-9_-]+/', '-', $name), '-');
    $errorKey = rtrim(str_replace('[]', '', $name), '.');
    $hasError = $errors->has($errorKey) || $errors->has($errorKey.'.*');
    $describedBy = trim(($hint ? $fieldId.'-hint ' : '').($hasError ? $fieldId.'-error' : ''));
@endphp
<div class="field">
    <label for="{{ $fieldId }}">{{ $label }}</label>
    @if($type === 'textarea')
        <textarea id="{{ $fieldId }}" name="{{ $name }}" {{ $attributes }} @if($hasError) aria-invalid="true" @endif @if($describedBy !== '') aria-describedby="{{ $describedBy }}" @endif>{{ old($errorKey, $value) }}</textarea>
    @else
        <input id="{{ $fieldId }}" name="{{ $name }}" type="{{ $type }}" @if(!in_array($type, ['file', 'password'], true)) value="{{ old($errorKey, $value) }}" @endif {{ $attributes }} @if($hasError) aria-invalid="true" @endif @if($describedBy !== '') aria-describedby="{{ $describedBy }}" @endif>
    @endif
    @if($hint)<small id="{{ $fieldId }}-hint">{{ $hint }}</small>@endif
    @if($errors->has($errorKey))
        <small id="{{ $fieldId }}-error" class="field-error">{{ $errors->first($errorKey) }}</small>
    @elseif($errors->has($errorKey.'.*'))
        <small id="{{ $fieldId }}-error" class="field-error">{{ $errors->first($errorKey.'.*') }}</small>
    @endif
</div>
