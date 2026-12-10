@props([
    'name',
    'items' => [],
    'placeholder' => '',
    'addLabel' => 'Tambah Item',
])

{{-- Dynamic list of text inputs submitted as {{ $name }}[] --}}
<div x-data="{ items: @js(array_values($items ?: [''])) }" class="grid gap-2">
    <template x-for="(item, index) in items" :key="index">
        <div class="flex gap-2">
            <input type="text" name="{{ $name }}[]" x-model="items[index]" placeholder="{{ $placeholder }}" class="form-input">
            <button type="button" @click="items.splice(index, 1)" class="btn btn-danger btn-sm shrink-0" aria-label="Hapus">
                <svg xmlns="http://www.w3.org/2000/svg" class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" d="M6 6l12 12M18 6L6 18"/></svg>
            </button>
        </div>
    </template>
    <p x-show="items.length === 0" x-cloak class="text-sm italic opacity-70">Kosong. Tambahin dulu dong.</p>
    <div>
        <button type="button" @click="items.push('')" class="btn btn-secondary btn-sm">+ {{ $addLabel }}</button>
    </div>
</div>
