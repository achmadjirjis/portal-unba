@props(['name', 'label', 'value' => null, 'rows' => 4, 'required' => false, 'help' => null])
<div {{ $attributes->only('class') }}>
    <label for="{{ $name }}" class="form-label">{{ $label }} @if ($required)<span class="text-rose-600">*</span>@endif</label>
    <textarea id="{{ $name }}" name="{{ $name }}" rows="{{ $rows }}" @required($required)
              {{ $attributes->except('class')->merge(['class' => 'form-input leading-relaxed'.($errors->has($name) ? ' ring-2 ring-rose-400' : '')]) }}
              @error($name) aria-invalid="true" @enderror>{{ old($name, $value) }}</textarea>
    @if ($help)<p class="mt-1.5 text-xs text-slate-500">{{ $help }}</p>@endif
    @error($name) <p class="form-error">{{ $message }}</p> @enderror
</div>
