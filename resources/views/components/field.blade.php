{{-- Поле формы: подпись, ввод, прежнее значение и сообщение об ошибке. <x-field name="email" label="E-mail" type="email" /> --}}
@props(['name', 'label', 'type' => 'text', 'value' => null, 'hint' => null])
<label for="{{ $name }}">{{ $label }}</label>
@if($type === 'textarea')
    <textarea id="{{ $name }}" name="{{ $name }}" {{ $attributes->class(['is-invalid' => $errors->has($name)]) }}>{{ old($name, $value) }}</textarea>
@else
    <input type="{{ $type }}" id="{{ $name }}" name="{{ $name }}"
           @unless($type === 'password') value="{{ old($name, $value) }}" @endunless
           {{ $attributes->class(['is-invalid' => $errors->has($name)]) }}>
@endif
@if($errors->has($name))
    <p class="field-error">{{ $errors->first($name) }}</p>
@elseif($hint)
    <p class="small muted">{{ $hint }}</p>
@endif
