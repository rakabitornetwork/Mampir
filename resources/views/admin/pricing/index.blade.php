@extends('admin.layout')

@section('title', 'Paket Harga')

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <p class="font-bold">Kartu harga yang tampil di halaman depan, urut dari angka urutan terkecil.</p>
        <a href="{{ route('admin.pricing.create') }}" class="btn btn-primary"><i data-lucide="plus" class="size-4"></i> Tambah Paket</a>
    </div>

    <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
        @forelse ($pricingTiers as $tier)
            <div @class(['card flex flex-col p-5', 'bg-stabilo!' => $tier->is_highlighted])>
                <div class="flex items-start justify-between gap-2">
                    <div>
                        <p class="text-xs font-bold uppercase opacity-70">Urutan #{{ $tier->sort_order }} @if ($tier->is_highlighted) · Disorot @endif</p>
                        <h2 class="text-xl font-black">{{ $tier->name }}</h2>
                    </div>
                    <p class="text-lg font-black whitespace-nowrap">{{ $tier->price_label }}</p>
                </div>
                <p class="mt-2 text-sm">{{ $tier->description }}</p>
                <ul class="mt-3 flex-1 list-disc pl-5 text-sm">
                    @foreach ($tier->features ?? [] as $feature)
                        <li>{{ $feature }}</li>
                    @endforeach
                </ul>
                <div class="mt-4 flex gap-2">
                    <a href="{{ route('admin.pricing.edit', $tier) }}" class="btn btn-blue btn-sm"><i data-lucide="pencil" class="size-4"></i> Edit</a>
                    <form method="POST" action="{{ route('admin.pricing.destroy', $tier) }}" onsubmit="return confirm('Hapus paket ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm"><i data-lucide="trash-2" class="size-4"></i> Hapus</button>
                    </form>
                </div>
            </div>
        @empty
            <p class="card p-6 md:col-span-2 xl:col-span-3">Belum ada paket. Gratis semua dong?</p>
        @endforelse
    </div>
@endsection
