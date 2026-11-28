@props(['name', 'label', 'type' => 'text', 'value' => null, 'hint' => null])
@php $fieldId = 'field-'.str_replace(['[', ']'], '-', $name); @endphp
<div class="field">
    <label for="{{ $fieldId }}">{{ $label }}</label>
    @if($type === 'textarea')
        <textarea id="{{ $fieldId }}" name="{{ $name }}" {{ $attributes }} @if($errors->has($name)) aria-invalid="true" aria-describedby="{{ $fieldId }}-error" @elseif($hint) aria-describedby="{{ $fieldId }}-hint" @endif>{{ old($name, $value) }}</textarea>
    @else
        <input id="{{ $fieldId }}" name="{{ $name }}" type="{{ $type }}" @if(!in_array($type, ['file', 'password'], true)) value="{{ old($name, $value) }}" @endif {{ $attributes }} @if($errors->has($name)) aria-invalid="true" aria-describedby="{{ $fieldId }}-error" @elseif($hint) aria-describedby="{{ $fieldId }}-hint" @endif>
    @endif
    @if($hint)<small id="{{ $fieldId }}-hint">{{ $hint }}</small>@endif
    @error($name)<small id="{{ $fieldId }}-error" class="field-error">{{ $message }}</small>@enderror
</div>
