{{-- Tukang Parkir Liar: exit-intent overlay --}}
<div x-data="exitTrap(@js($settings->exit_trap_every_time))"
     x-on:mampir-exit.window="trigger(true)"
     x-show="open" x-cloak
     x-transition.opacity
     class="fixed inset-0 z-50 grid place-items-center overflow-y-auto p-4"
     style="background: repeating-linear-gradient(-45deg, #FACC15 0 40px, #EF4444 40px 80px);"
     role="dialog" aria-modal="true" aria-labelledby="exit-trap-headline">
    <div class="w-full max-w-xl border-4 border-black bg-white p-6 text-center shadow-brutal-lg sm:p-10"
         x-show="open" x-transition:enter="transition duration-300" x-transition:enter-start="scale-50 rotate-12">
        <div class="mx-auto mb-4 grid size-20 animate-bounce place-items-center rounded-full border-4 border-black bg-stabilo">
            <i data-lucide="megaphone" class="size-10"></i>
        </div>

        <template x-if="! paid">
            <div>
                <h2 id="exit-trap-headline" class="text-2xl font-black uppercase leading-tight text-alarm sm:text-4xl">{{ $settings->exit_trap_headline }}</h2>
                <p class="mt-4 text-lg font-bold">{{ $settings->exit_trap_message }}</p>
                <div class="mt-6 flex flex-col items-center gap-3">
                    <button type="button" @click="pay()" class="btn btn-primary w-full text-lg sm:w-auto">
                        {{ $settings->exit_trap_button }}
                    </button>
                    <button type="button" @click="close()" class="text-xs underline opacity-70 hover:opacity-100">
                        Gak jadi pulang, Bang. Masih mau mampir.
                    </button>
                </div>
            </div>
        </template>

        <template x-if="paid">
            <div>
                <h2 class="text-2xl font-black uppercase sm:text-3xl">Makasih, Bos!</h2>
                <p class="mt-3 font-bold">Uangnya pura-pura diterima. Kembaliannya pura-pura juga gak ada. Hati-hati di jalan, kiri... kiri... yak lurus!</p>
                <p x-show="closeBlocked" x-cloak class="mt-4 border-2 border-black bg-stabilo p-3 text-sm font-bold">
                    Browser-nya ngeyel, gak ngebolehin tab ditutup otomatis. Tutup sendiri ya, Bang (Ctrl+W / ⌘+W).
                </p>
                <div class="mt-6 flex flex-col justify-center gap-3 sm:flex-row">
                    <button type="button" @click="leave()" class="btn btn-danger">Beneran Pergi</button>
                    <button type="button" @click="close()" class="btn btn-secondary">Balik Lagi Deh</button>
                </div>
            </div>
        </template>
    </div>
</div>
