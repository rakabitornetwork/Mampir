@props(['name', 'label', 'checked' => false, 'hint' => null])

<label class="flex cursor-pointer items-start gap-3">
    <input type="hidden" name="{{ $name }}" value="0">
    <input type="checkbox" name="{{ $name }}" value="1" @checked(old($name, $checked)) class="peer sr-only">
    <span class="relative mt-0.5 h-6 w-11 shrink-0 border-2 border-black bg-white transition peer-checked:bg-spanduk peer-focus-visible:ring-2 peer-focus-visible:ring-black after:absolute after:top-0.5 after:left-0.5 after:size-4 after:border-2 after:border-black after:bg-stabilo after:transition peer-checked:after:translate-x-5"></span>
    <span>
        <span class="block font-bold">{{ $label }}</span>
        @if ($hint)
            <span class="block text-sm opacity-70">{{ $hint }}</span>
        @endif
    </span>
</label>
