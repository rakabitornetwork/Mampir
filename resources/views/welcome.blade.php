@extends('layouts.public')

@php
    $normal = $settings->isNormalMode();
    $ctaUrl = auth()->check()
        ? route('admin.dashboard')
        : ($settings->registration_enabled ? route('register') : route('login'));
@endphp

@section('content')
    {{-- Hero --}}
    <section class="mx-auto max-w-6xl px-4 pt-12 pb-8 sm:pt-20">
        @if ($normal)
            <div class="mx-auto max-w-3xl text-center">
                <h1 class="text-4xl font-bold tracking-tight text-slate-900 sm:text-6xl">{{ $settings->normal_hero_title }}</h1>
                <p class="mt-6 text-lg text-slate-600 sm:text-xl">{{ $settings->normal_hero_subtitle }}</p>
                <div class="mt-10 flex flex-wrap justify-center gap-3">
                    <a href="{{ $ctaUrl }}" class="btn btn-primary">{{ $settings->cta_text }} <i data-lucide="arrow-right" class="size-4"></i></a>
                    <a href="#artikel" class="btn btn-secondary">Baca Artikel</a>
                </div>
            </div>
        @else
            <div class="grid items-center gap-10 lg:grid-cols-[3fr_2fr]">
                <div>
                    <span class="inline-block -rotate-2 border-2 border-black bg-alarm px-3 py-1 text-sm font-black uppercase text-white shadow-brutal-sm">
                        Tamu wajib lapor 1×24 jam
                    </span>
                    <h1 class="mt-6 text-4xl font-black uppercase leading-none sm:text-6xl">{{ $settings->hero_title }}</h1>
                    <p class="mt-6 max-w-xl border-l-8 border-spanduk pl-4 text-lg font-bold">{{ $settings->hero_subtitle }}</p>
                </div>

                @if ($settings->showsLazyHost())
                    <div class="card relative h-56 overflow-hidden bg-[radial-gradient(#00000022_1px,transparent_1px)] bg-[size:16px_16px]"
                         x-data="dodgingButton(@js($settings->cta_dodge_count))">
                        <p class="absolute top-2 left-3 text-xs font-bold uppercase opacity-60"
                           x-text="surrendered ? 'Tombol sudah menyerah.' : 'Coba aja klik kalau bisa.'">Coba aja klik kalau bisa.</p>
                        <a href="{{ $ctaUrl }}"
                           @mouseenter="dodge()"
                           @click="attempt($event)"
                           class="btn btn-primary absolute -translate-x-1/2 -translate-y-1/2 text-center whitespace-nowrap transition-all duration-200"
                           :class="surrendered && 'bg-spanduk! text-white!'"
                           :style="`left: ${left}%; top: ${top}%`"
                           style="left: 50%; top: 50%">
                            <span x-text="surrendered ? @js($settings->cta_surrender_text) : @js($settings->cta_text)">{{ $settings->cta_text }}</span>
                        </a>
                    </div>
                @else
                    <div class="card grid h-56 place-items-center p-6">
                        <a href="{{ $ctaUrl }}" class="btn btn-primary text-lg">{{ $settings->cta_text }}</a>
                    </div>
                @endif
            </div>
        @endif
    </section>

    {{-- Fake server status widget --}}
    @if ($settings->showsLazyHost())
        <section class="mx-auto max-w-6xl px-4 py-8">
            <div class="card flex flex-col gap-4 bg-white p-6 sm:flex-row sm:items-center sm:justify-between"
                 x-data="serverCheck(@js(array_values($settings->server_statuses ?? [])))">
                <div class="flex items-start gap-4">
                    <div class="grid size-12 shrink-0 place-items-center border-2 border-black bg-spanduk text-white">
                        <i data-lucide="server" class="size-6"></i>
                    </div>
                    <div>
                        <h2 class="text-xl font-black uppercase">Cek Status Server</h2>
                        <p class="mt-1 font-bold" aria-live="polite">
                            <span x-show="loading" x-cloak class="inline-flex items-center gap-2">
                                <span class="inline-block size-3 animate-spin border-2 border-black border-t-transparent"></span>
                                Lagi ngecek... sabar, pelan-pelan aja.
                            </span>
                            <span x-show="! loading && status" x-cloak class="text-alarm" x-text="status"></span>
                            <span x-show="! loading && ! status">Belum dicek. Biasanya sih lagi gak mood.</span>
                        </p>
                    </div>
                </div>
                <button type="button" @click="check()" :disabled="loading" class="btn btn-blue shrink-0 disabled:opacity-60">
                    <i data-lucide="refresh-cw" class="size-4"></i>
                    <span x-text="checks ? 'Cek Lagi (Ngarep)' : 'Cek Sekarang'">Cek Sekarang</span>
                </button>
            </div>
        </section>
    @endif

    {{-- Roasting the host's own photo (not shown in normal mode) --}}
    @unless ($normal)
        @php
            $roasts = [
                ['top: 10%; left: 42%', 'Rambut', 'Habis kesetrum colokan, belum sempat nyisir. Gaya ini dinamakan "Wi-Fi putus".'],
                ['top: 52%; left: 58%', 'Mata', 'Nunduk terus. Bukan rendah hati, lagi nyari sinyal di layar HP.'],
                ['top: 56%; left: 22%', 'Kacamata', 'Dipakai biar kelihatan pinter. Hasilnya: kelihatan ngantuk versi HD.'],
                ['top: 28%; left: 86%', 'Tembok', 'Satu-satunya hal di foto ini yang lebih terawat dari servernya.'],
                ['top: 86%; left: 12%', 'Tali Tas', 'Isinya cuma charger, struk parkir Rp 2.000, dan harapan.'],
            ];
        @endphp
        <section class="mx-auto max-w-6xl px-4 py-8">
            <h2 class="text-3xl font-black uppercase">Kenalan Sama Tuan Rumah (Terpaksa)</h2>
            <p class="mt-1 font-bold">Foto ini ditemukan di folder <span class="bg-black px-1 text-stabilo">/sampah</span>. Kami cuma memindahkan ke tempat yang lebih layak. Kayaknya.</p>

            <div class="mt-6 grid items-center gap-10 lg:grid-cols-[2fr_3fr]">
                <figure class="relative mx-auto w-full max-w-sm rotate-2 border-4 border-black bg-white p-3 pb-12 shadow-brutal-lg">
                    <div class="relative">
                        <img src="{{ asset('images/tuan-rumah.jpg') }}" alt="Foto tuan rumah mampir.my.id yang sedang di-roasting"
                             width="717" height="1100" loading="lazy" class="block w-full border-2 border-black grayscale-[30%]">
                        @foreach ($roasts as $index => [$position, $label])
                            <span class="absolute grid size-8 -translate-x-1/2 -translate-y-1/2 place-items-center rounded-full border-2 border-black bg-alarm text-sm font-black text-white shadow-brutal-sm"
                                  style="{{ $position }}" title="{{ $label }}">{{ $index + 1 }}</span>
                        @endforeach
                        <span class="absolute -top-3 -right-3 rotate-12 border-2 border-black bg-stabilo px-2 py-1 text-xs font-black uppercase shadow-brutal-sm">Barang Bukti</span>
                    </div>
                    <figcaption class="absolute inset-x-3 bottom-3 text-center text-sm font-black">
                        "Ngakunya ganteng maksimal."
                    </figcaption>
                </figure>

                <div class="grid gap-4">
                    <ol class="grid gap-3">
                        @foreach ($roasts as $index => [$position, $label, $roast])
                            <li class="card flex items-start gap-3 p-4">
                                <span class="grid size-8 shrink-0 place-items-center rounded-full border-2 border-black bg-alarm font-black text-white">{{ $index + 1 }}</span>
                                <p><span class="font-black uppercase">{{ $label }}:</span> {{ $roast }}</p>
                            </li>
                        @endforeach
                    </ol>
                    <div class="card flex flex-wrap items-center justify-between gap-3 bg-black! p-4 text-stabilo">
                        <span class="font-black uppercase">Rating Kegantengan</span>
                        <span class="text-xl tracking-widest" aria-label="2 dari 5 bintang">★★☆☆☆</span>
                        <span class="w-full text-xs">Tim verifikasi masih menolak klaim "ganteng maksimal". Banding bisa diajukan lewat loket antrean.</span>
                    </div>
                </div>
            </div>
        </section>
    @endunless

    {{-- Latest posts --}}
    <section id="artikel" class="mx-auto max-w-6xl scroll-mt-20 px-4 py-8">
        <div class="mb-6 flex items-end justify-between gap-4">
            <h2 @class(['text-3xl font-black', 'uppercase' => ! $normal, 'font-bold text-slate-900' => $normal])>
                {{ $normal ? 'Artikel Terbaru' : 'Tulisan Terbaru (Kalau Sempat Baca)' }}
            </h2>
        </div>

        @if ($posts->isEmpty())
            <div class="card p-8 text-center">
                {{ $normal ? 'Belum ada artikel yang diterbitkan.' : 'Belum ada tulisan. Penulisnya lagi rebahan.' }}
            </div>
        @else
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($posts as $post)
                    <a href="{{ route('posts.show', $post) }}" @class([
                        'card group flex flex-col overflow-hidden transition',
                        'hover:-translate-y-1 hover:shadow-brutal-lg' => ! $normal,
                        'hover:shadow-md' => $normal,
                    ])>
                        @if ($post->featuredImageUrl())
                            <img src="{{ $post->featuredImageUrl() }}" alt="" loading="lazy"
                                 @class(['aspect-video w-full object-cover', 'border-b-2 border-black' => ! $normal])>
                        @endif
                        <div class="flex flex-1 flex-col gap-3 p-5">
                            <h3 class="text-lg leading-snug font-black group-hover:underline">{{ $post->title }}</h3>
                            <p @class(['flex-1 text-sm', 'text-slate-600' => $normal])>{{ $post->summary() }}</p>
                            <p @class(['flex items-center gap-3 text-xs font-bold', 'opacity-70' => ! $normal, 'text-slate-500' => $normal])>
                                <span class="inline-flex items-center gap-1"><i data-lucide="calendar" class="size-3.5"></i> {{ $post->created_at->translatedFormat('d M Y') }}</span>
                                <span class="inline-flex items-center gap-1"><i data-lucide="eye" class="size-3.5"></i> {{ number_format($post->views_count, 0, ',', '.') }}</span>
                            </p>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </section>

    {{-- Pricing --}}
    @if ($pricingTiers->isNotEmpty())
        <section id="harga" class="mx-auto max-w-6xl scroll-mt-20 px-4 py-8">
            <h2 @class(['mb-2 text-3xl font-black', 'uppercase' => ! $normal, 'font-bold text-slate-900' => $normal])>
                {{ $normal ? 'Paket Harga' : 'Paket Harga (Jangan Kaget)' }}
            </h2>
            <p @class(['mb-6', 'font-bold' => ! $normal, 'text-slate-600' => $normal])>
                {{ $normal ? 'Pilih paket yang sesuai kebutuhan Anda.' : 'Semua paket sama-sama gak ada suguhan.' }}
            </p>

            <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($pricingTiers as $tier)
                    <div @class([
                        'card relative flex flex-col p-6',
                        'bg-stabilo! -rotate-1' => $tier->is_highlighted && ! $normal,
                        'ring-2 ring-slate-900' => $tier->is_highlighted && $normal,
                    ])>
                        @if ($tier->is_highlighted)
                            <span @class([
                                'absolute -top-3 right-4 px-2 py-0.5 text-xs font-black uppercase',
                                'border-2 border-black bg-alarm text-white' => ! $normal,
                                'rounded-full bg-slate-900 text-white' => $normal,
                            ])>{{ $normal ? 'Populer' : 'Paling Nyesel' }}</span>
                        @endif
                        <h3 class="text-xl font-black">{{ $tier->name }}</h3>
                        <p class="mt-2 text-3xl font-black">{{ $tier->price_label }}</p>
                        @if ($tier->description)
                            <p @class(['mt-2 text-sm', 'font-bold' => ! $normal, 'text-slate-600' => $normal])>{{ $tier->description }}</p>
                        @endif
                        <ul class="mt-5 flex-1 space-y-2 text-sm">
                            @foreach ($tier->features ?? [] as $feature)
                                <li class="flex gap-2"><i data-lucide="check" class="size-4 shrink-0"></i> {{ $feature }}</li>
                            @endforeach
                        </ul>
                        <a href="{{ $ctaUrl }}" @class([
                            'btn mt-6 w-full',
                            'btn-blue' => $tier->is_highlighted,
                            'btn-secondary' => ! $tier->is_highlighted,
                            'rotate-1' => $tier->is_highlighted && ! $normal,
                        ])>{{ $tier->button_text }}</a>
                    </div>
                @endforeach
            </div>
        </section>
    @endif
@endsection

@if ($settings->showsBureaucracyGate())
    @push('overlays')
        {{-- Birokrasi Ribet: queue gate --}}
        <div x-data="bureaucracyGate" x-show="open" x-transition.opacity
             class="fixed inset-0 z-40 grid place-items-center overflow-y-auto bg-black/70 p-4 backdrop-blur-sm"
             role="dialog" aria-modal="true" aria-labelledby="gate-title">
            <div class="w-full max-w-lg border-4 border-black bg-white shadow-brutal-lg">
                <div class="flex items-center gap-2 border-b-4 border-black bg-spanduk px-4 py-3 text-white">
                    <i data-lucide="landmark" class="size-5"></i>
                    <h2 id="gate-title" class="font-black uppercase">{{ $settings->gate_title }}</h2>
                </div>

                <div class="p-6 text-center">
                    <div x-show="step === 'intro'">
                        <p class="font-bold">{{ $settings->gate_message }}</p>
                        <p class="mt-3 text-xs opacity-70">Harap siapkan fotokopi KTP 3 lembar, materai 10.000, dan kesabaran ekstra.</p>
                        <button type="button" @click="takeNumber()" class="btn btn-primary mt-6 text-lg">
                            <i data-lucide="ticket" class="size-5"></i> Ambil Nomor Antrean
                        </button>
                    </div>

                    <div x-show="step === 'ticket'" x-cloak>
                        <p class="text-sm font-bold uppercase">Nomor antrean Anda</p>
                        <p class="mx-auto mt-2 w-fit -rotate-3 border-4 border-dashed border-black bg-stabilo px-8 py-4 text-6xl font-black">
                            {{ $settings->gate_queue_number }}
                        </p>
                        <p class="mt-5 font-bold text-alarm">{{ $settings->gate_wait_estimate }}</p>
                        <p class="mt-2 text-xs opacity-70">Silakan duduk manis. Jangan tanya-tanya ke petugas.</p>
                    </div>

                    <button type="button" @click="bypass()" class="mt-8 text-[11px] underline opacity-50 hover:opacity-100">
                        {{ $settings->gate_bypass_text }}
                    </button>
                </div>
            </div>
        </div>
    @endpush
@endif
