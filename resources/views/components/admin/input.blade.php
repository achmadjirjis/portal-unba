@props(['name', 'label', 'type' => 'text', 'value' => null, 'required' => false, 'help' => null])
<div {{ $attributes->only('class') }}>
    <label for="{{ $name }}" class="form-label">{{ $label }} @if ($required)<span class="text-rose-600">*</span>@endif</label>
    <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" value="{{ old($name, $value) }}" @required($required)
           {{ $attributes->except('class')->merge(['class' => 'form-input'.($errors->has($name) ? ' ring-2 ring-rose-400' : '')]) }}
           @error($name) aria-invalid="true" aria-describedby="{{ $name }}-error" @enderror>
    @if ($help)<p class="mt-1.5 text-xs text-slate-500">{{ $help }}</p>@endif
    @error($name) <p id="{{ $name }}-error" class="form-error">{{ $message }}</p> @enderror
</div>
