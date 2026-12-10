@extends('admin.layout')

@section('title', $pricingTier->exists ? 'Edit Paket Harga' : 'Tambah Paket Harga')

@section('content')
    <form method="POST" action="{{ $pricingTier->exists ? route('admin.pricing.update', $pricingTier) : route('admin.pricing.store') }}"
          class="card grid max-w-3xl gap-5 p-6">
        @csrf
        @if ($pricingTier->exists)
            @method('PUT')
        @endif

        <div class="grid gap-5 md:grid-cols-2">
            <x-admin.field name="name" label="Nama Paket" :value="$pricingTier->name" required maxlength="100" />
            <x-admin.field name="price_label" label="Label Harga" :value="$pricingTier->price_label" required maxlength="100" hint="Contoh: Rp 99.000/bln" />
        </div>
        <x-admin.field name="description" label="Deskripsi" :value="$pricingTier->description" rows="2" maxlength="500" />
        <div class="grid gap-2">
            <span class="font-bold">Daftar Fitur</span>
            <x-admin.list-input name="features" :items="old('features', $pricingTier->features ?? [])" placeholder="Contoh: Gratis ongkir ke hati" add-label="Tambah Fitur" />
        </div>
        <div class="grid gap-5 md:grid-cols-2">
            <x-admin.field name="button_text" label="Teks Tombol" :value="$pricingTier->button_text" required maxlength="100" />
            <x-admin.field name="sort_order" label="Urutan" type="number" min="0" :value="$pricingTier->sort_order" required />
        </div>
        <x-admin.toggle name="is_highlighted" label="Sorot paket ini" :checked="$pricingTier->is_highlighted" />

        <div class="flex items-center justify-end gap-4">
            <a href="{{ route('admin.pricing.index') }}" class="text-sm underline">Batal</a>
            <button type="submit" class="btn btn-primary"><i data-lucide="save" class="size-4"></i> Simpan</button>
        </div>
    </form>
@endsection
