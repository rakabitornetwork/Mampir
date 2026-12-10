@extends('admin.layout')

@section('title', 'Pengaturan Jebakan')

@php
    $tabs = [
        'mode' => ['Mode Utama & Audio', 'sliders-horizontal'],
        'gate' => ['Gerbang Birokrasi', 'landmark'],
        'lazy' => ['Tuan Rumah Malas & CTA', 'sofa'],
        'parking' => ['Tukang Parkir', 'megaphone'],
        'normal' => ['Mode Tobat', 'sparkles'],
    ];
    $errorTab = collect([
        'gate' => ['gate_'],
        'lazy' => ['hero_', 'cta_', 'server_statuses'],
        'parking' => ['exit_trap_'],
        'normal' => ['normal_'],
    ])->search(fn (array $prefixes) => collect($errors->keys())->contains(fn (string $key) => str($key)->startsWith($prefixes)));
@endphp

@section('content')
    <form method="POST" action="{{ route('admin.settings.update') }}" x-data="{ tab: @js($errorTab ?: 'mode') }">
        @csrf
        @method('PUT')

        <div class="mb-6 flex flex-wrap gap-2" role="tablist">
            @foreach ($tabs as $key => [$label, $icon])
                <button type="button" role="tab" @click="tab = '{{ $key }}'" :aria-selected="tab === '{{ $key }}'"
                        :class="tab === '{{ $key }}' ? 'bg-stabilo' : 'bg-white'" class="btn btn-sm">
                    <i data-lucide="{{ $icon }}" class="size-4"></i> {{ $label }}
                </button>
            @endforeach
        </div>

        <div class="card p-6">
            {{-- Tab 1: Mode & audio --}}
            <div x-show="tab === 'mode'" class="grid gap-6">
                <x-admin.field name="site_name" label="Nama Situs" :value="$settings->site_name" required />

                <fieldset class="grid gap-3">
                    <legend class="mb-2 font-bold">Mode Global</legend>
                    <div class="grid gap-3 md:grid-cols-2 xl:grid-cols-3">
                        @foreach ($modes as $mode)
                            <label class="flex cursor-pointer gap-3 border-2 border-black p-4 has-[:checked]:bg-stabilo has-[:checked]:shadow-brutal">
                                <input type="radio" name="active_mode" value="{{ $mode->value }}" class="mt-1 accent-black"
                                       @checked(old('active_mode', $settings->active_mode->value) === $mode->value)>
                                <span>
                                    <span class="block font-black">{{ $mode->label() }}</span>
                                    <span class="block text-sm">{{ $mode->description() }}</span>
                                </span>
                            </label>
                        @endforeach
                    </div>
                    <p class="text-sm opacity-70">Kombo Tiga Dosa = semua jebakan aktif. Mode lain cuma mengaktifkan jebakannya masing-masing. Mode Tobat mematikan semuanya dan memakai tampilan bersih.</p>
                </fieldset>

                <x-admin.toggle name="enable_sound_effects" label="Efek Suara" :checked="$settings->enable_sound_effects"
                                hint="Peluit tukang parkir, nada error, dan klik menyebalkan (Web Audio API)." />
                <x-admin.toggle name="registration_enabled" label="Buka Pendaftaran Publik (/register)" :checked="$settings->registration_enabled"
                                hint="Pengguna terdaftar hanya bisa mengelola artikel miliknya sendiri." />
            </div>

            {{-- Tab 2: Bureaucracy gate --}}
            <div x-show="tab === 'gate'" x-cloak class="grid gap-5">
                <x-admin.toggle name="gate_enabled" label="Aktifkan Gerbang Antrean" :checked="$settings->gate_enabled" />
                <x-admin.field name="gate_title" label="Judul Loket" :value="$settings->gate_title" required />
                <x-admin.field name="gate_message" label="Pesan Sambutan" :value="$settings->gate_message" rows="3" required />
                <div class="grid gap-5 md:grid-cols-[200px_1fr]">
                    <x-admin.field name="gate_queue_number" label="Nomor Antrean" :value="$settings->gate_queue_number" required />
                    <x-admin.field name="gate_wait_estimate" label="Estimasi Tunggu" :value="$settings->gate_wait_estimate" required />
                </div>
                <x-admin.field name="gate_bypass_text" label="Teks Jalur Orang Dalam" :value="$settings->gate_bypass_text" required
                               hint="Satu-satunya cara menutup modal. Tampil kecil di bawah." />
            </div>

            {{-- Tab 3: Lazy host & CTA --}}
            <div x-show="tab === 'lazy'" x-cloak class="grid gap-5">
                <x-admin.field name="hero_title" label="Judul Hero" :value="$settings->hero_title" required />
                <x-admin.field name="hero_subtitle" label="Subjudul Hero" :value="$settings->hero_subtitle" rows="2" required />
                <div class="grid gap-5 md:grid-cols-3">
                    <x-admin.field name="cta_text" label="Teks Tombol CTA" :value="$settings->cta_text" required />
                    <x-admin.field name="cta_dodge_count" label="Jumlah Kabur" type="number" min="0" max="50" :value="$settings->cta_dodge_count" required
                                   hint="Berapa kali tombol menghindar sebelum pasrah." />
                    <x-admin.field name="cta_surrender_text" label="Teks Pasrah" :value="$settings->cta_surrender_text" required />
                </div>
                <div class="grid gap-2">
                    <span class="font-bold">Daftar Status Server Palsu</span>
                    <span class="text-xs opacity-70">Diacak setiap kali pengunjung menekan "Cek Status Server".</span>
                    <x-admin.list-input name="server_statuses" :items="old('server_statuses', $settings->server_statuses)"
                                        placeholder="Contoh: Server lagi kondangan" add-label="Tambah Status" />
                </div>
            </div>

            {{-- Tab 4: Parking attendant --}}
            <div x-show="tab === 'parking'" x-cloak class="grid gap-5">
                <x-admin.toggle name="exit_trap_enabled" label="Aktifkan Tukang Parkir (Exit Intent)" :checked="$settings->exit_trap_enabled" />
                <x-admin.toggle name="exit_trap_every_time" label="Palak Setiap Kali" :checked="$settings->exit_trap_every_time"
                                hint="Mati: hanya sekali per sesi browser. Hidup: setiap kali kursor kabur ke atas." />
                <x-admin.field name="exit_trap_headline" label="Headline" :value="$settings->exit_trap_headline" required />
                <x-admin.field name="exit_trap_message" label="Pesan Palak" :value="$settings->exit_trap_message" rows="2" required />
                <x-admin.field name="exit_trap_button" label="Teks Tombol Bayar" :value="$settings->exit_trap_button" required />
            </div>

            {{-- Tab 5: Normal mode --}}
            <div x-show="tab === 'normal'" x-cloak class="grid gap-5">
                <p class="text-sm opacity-70">Teks ini dipakai saat Mode Tobat (Normal) aktif.</p>
                <x-admin.field name="normal_hero_title" label="Judul Hero (Normal)" :value="$settings->normal_hero_title" required />
                <x-admin.field name="normal_hero_subtitle" label="Subjudul Hero (Normal)" :value="$settings->normal_hero_subtitle" rows="2" required />
            </div>
        </div>

        <div class="mt-6 flex justify-end">
            <button type="submit" class="btn btn-primary text-lg"><i data-lucide="save" class="size-5"></i> Simpan Pengaturan</button>
        </div>
    </form>
@endsection
