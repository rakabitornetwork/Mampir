@props(['name', 'label', 'value' => null, 'type' => 'text', 'rows' => null, 'hint' => null])

<label class="grid gap-1">
    <span class="font-bold">{{ $label }}</span>
    @if ($hint)
        <span class="text-xs opacity-70">{{ $hint }}</span>
    @endif
    @if ($rows)
        <textarea name="{{ $name }}" rows="{{ $rows }}" {{ $attributes->merge(['class' => 'form-input']) }}>{{ old($name, $value) }}</textarea>
    @else
        <input type="{{ $type }}" name="{{ $name }}" value="{{ old($name, $value) }}" {{ $attributes->merge(['class' => 'form-input']) }}>
    @endif
    @error($name)
        <span class="text-sm font-bold text-alarm">{{ $message }}</span>
    @enderror
</label>
