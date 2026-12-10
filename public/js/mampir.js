/*
 * mampir.my.id — sound engine & Alpine components.
 * Plain JavaScript, no build step. Load before Alpine (both deferred).
 */
(function () {
    const config = window.mampirConfig || {};

    /**
     * Synthesised sound effects via the Web Audio API (no audio files).
     * Browsers only allow audio after a user gesture, so the context is
     * unlocked on the first pointer/key interaction.
     */
    const Sound = {
        context: null,

        enabled() {
            return Boolean(config.soundEnabled) && Boolean(window.AudioContext || window.webkitAudioContext);
        },

        ctx() {
            if (!this.enabled()) {
                return null;
            }

            if (!this.context) {
                const AudioCtx = window.AudioContext || window.webkitAudioContext;
                this.context = new AudioCtx();
            }

            if (this.context.state === 'suspended') {
                this.context.resume();
            }

            return this.context;
        },

        /** One blast of a parking attendant's whistle, with the trilling pea. */
        blast(ctx, start, duration) {
            const tone = ctx.createOscillator();
            const trill = ctx.createOscillator();
            const trillDepth = ctx.createGain();
            const volume = ctx.createGain();

            tone.type = 'sine';
            tone.frequency.setValueAtTime(2850, start);

            trill.type = 'sine';
            trill.frequency.setValueAtTime(28, start);
            trillDepth.gain.setValueAtTime(180, start);
            trill.connect(trillDepth).connect(tone.frequency);

            volume.gain.setValueAtTime(0.0001, start);
            volume.gain.exponentialRampToValueAtTime(0.35, start + 0.02);
            volume.gain.setValueAtTime(0.35, start + duration - 0.05);
            volume.gain.exponentialRampToValueAtTime(0.0001, start + duration);

            tone.connect(volume).connect(ctx.destination);
            tone.start(start);
            trill.start(start);
            tone.stop(start + duration);
            trill.stop(start + duration);
        },

        /** "PRIIITTT... PRIIIIIIITTT!" */
        whistle() {
            const ctx = this.ctx();
            if (!ctx) return;

            const now = ctx.currentTime + 0.02;
            this.blast(ctx, now, 0.22);
            this.blast(ctx, now + 0.32, 0.7);
        },

        /** Two descending, grumpy error beeps. */
        error() {
            const ctx = this.ctx();
            if (!ctx) return;

            const now = ctx.currentTime + 0.02;
            [[330, 0], [165, 0.18]].forEach(([frequency, offset]) => {
                const osc = ctx.createOscillator();
                const volume = ctx.createGain();
                osc.type = 'square';
                osc.frequency.setValueAtTime(frequency, now + offset);
                volume.gain.setValueAtTime(0.12, now + offset);
                volume.gain.exponentialRampToValueAtTime(0.0001, now + offset + 0.16);
                osc.connect(volume).connect(ctx.destination);
                osc.start(now + offset);
                osc.stop(now + offset + 0.17);
            });
        },

        /** A short, slightly off-key and annoying click. */
        click() {
            const ctx = this.ctx();
            if (!ctx) return;

            const now = ctx.currentTime + 0.01;
            const osc = ctx.createOscillator();
            const volume = ctx.createGain();
            osc.type = 'square';
            osc.frequency.setValueAtTime(900 + Math.random() * 900, now);
            osc.frequency.exponentialRampToValueAtTime(220, now + 0.06);
            volume.gain.setValueAtTime(0.1, now);
            volume.gain.exponentialRampToValueAtTime(0.0001, now + 0.07);
            osc.connect(volume).connect(ctx.destination);
            osc.start(now);
            osc.stop(now + 0.08);
        },
    };

    window.MampirSound = Sound;

    const unlock = () => {
        Sound.ctx();
        window.removeEventListener('pointerdown', unlock);
        window.removeEventListener('keydown', unlock);
    };
    window.addEventListener('pointerdown', unlock);
    window.addEventListener('keydown', unlock);

    const lockScroll = (locked) => document.documentElement.classList.toggle('overflow-hidden', locked);

    document.addEventListener('alpine:init', () => {
        /** Birokrasi: queue-number modal shown on page load. */
        window.Alpine.data('bureaucracyGate', () => ({
            open: true,
            step: 'intro',

            init() {
                lockScroll(true);
            },

            takeNumber() {
                Sound.error();
                this.step = 'ticket';
            },

            bypass() {
                Sound.click();
                this.open = false;
                lockScroll(false);
            },
        }));

        /** Tuan Rumah Malas: a CTA that runs from the cursor before giving up. */
        window.Alpine.data('dodgingButton', (maxDodges) => ({
            dodges: 0,
            left: 50,
            top: 50,

            get surrendered() {
                return this.dodges >= maxDodges;
            },

            dodge() {
                if (this.surrendered) return;

                let left;
                let top;
                do {
                    left = 15 + Math.random() * 70;
                    top = 20 + Math.random() * 60;
                } while (Math.abs(left - this.left) < 20 && Math.abs(top - this.top) < 20);

                this.left = left;
                this.top = top;
                this.dodges++;
                Sound.click();
            },

            attempt(event) {
                if (!this.surrendered) {
                    event.preventDefault();
                    this.dodge();
                }
            },
        }));

        /** Fake server status checker with a fake 1.5 s loading animation. */
        window.Alpine.data('serverCheck', (statuses) => ({
            loading: false,
            status: null,
            checks: 0,

            check() {
                if (this.loading) return;

                Sound.click();
                this.loading = true;

                setTimeout(() => {
                    const options = statuses.length > 1 ? statuses.filter((s) => s !== this.status) : statuses;
                    this.status = options[Math.floor(Math.random() * options.length)];
                    this.checks++;
                    this.loading = false;
                    Sound.error();
                }, 1500);
            },
        }));

        /** Tukang Parkir: exit-intent overlay demanding a parking fee. */
        window.Alpine.data('exitTrap', (everyTime) => ({
            open: false,
            paid: false,
            closeBlocked: false,
            storageKey: 'mampir_parkir_dipalak',

            init() {
                document.addEventListener('mouseleave', (event) => {
                    if (event.clientY <= 0) this.trigger(false);
                });
            },

            trigger(forced) {
                if (this.open) return;

                if (!forced && !everyTime && sessionStorage.getItem(this.storageKey)) return;

                sessionStorage.setItem(this.storageKey, '1');
                this.paid = false;
                this.closeBlocked = false;
                this.open = true;
                lockScroll(true);
                Sound.whistle();
            },

            pay() {
                Sound.click();
                this.paid = true;
            },

            close() {
                this.open = false;
                lockScroll(false);
            },

            /**
             * Close the tab. Browsers only allow this for tabs opened by a
             * script or with a single history entry, so tell the visitor to
             * close it themselves when the browser refuses.
             */
            leave() {
                window.close();
                setTimeout(() => {
                    if (!window.closed) this.closeBlocked = true;
                }, 300);
            },
        }));
    });

    document.addEventListener('alpine:initialized', () => {
        if (window.lucide) window.lucide.createIcons();
    });
})();
