<script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
<style type="text/tailwindcss">
    @theme {
        --color-stabilo: #FACC15;
        --color-alarm: #EF4444;
        --color-spanduk: #2563EB;
        --color-tulang: #FEFCE8;
        --shadow-brutal: 4px 4px 0px 0px rgba(0, 0, 0, 1);
        --shadow-brutal-sm: 2px 2px 0px 0px rgba(0, 0, 0, 1);
        --shadow-brutal-lg: 8px 8px 0px 0px rgba(0, 0, 0, 1);
    }

    @layer components {
        .theme-chaos .card { @apply border-2 border-black bg-white shadow-brutal; }
        .theme-normal .card { @apply rounded-2xl border border-slate-200 bg-white shadow-sm; }

        .btn { @apply inline-flex items-center justify-center gap-2 px-5 py-2.5 text-center leading-snug font-bold transition select-none; }
        .theme-chaos .btn { @apply border-2 border-black shadow-brutal hover:translate-x-0.5 hover:translate-y-0.5 hover:shadow-brutal-sm active:translate-x-1 active:translate-y-1 active:shadow-none; }
        .theme-normal .btn { @apply rounded-lg font-semibold; }
        .theme-chaos .btn-primary { @apply bg-stabilo text-black; }
        .theme-normal .btn-primary { @apply bg-slate-900 text-white hover:bg-slate-700; }
        .theme-chaos .btn-secondary { @apply bg-white text-black; }
        .theme-normal .btn-secondary { @apply border border-slate-300 bg-white text-slate-700 hover:bg-slate-50; }
        .btn-sm { @apply px-3 py-1.5 text-sm; }
        .btn-danger { @apply bg-alarm text-white; }
        .btn-blue { @apply bg-spanduk text-white; }

        .form-input { @apply w-full px-3 py-2 outline-none; }
        .theme-chaos .form-input { @apply border-2 border-black bg-white focus:bg-tulang focus:shadow-brutal-sm; }
        .theme-normal .form-input { @apply rounded-lg border border-slate-300 focus:border-slate-900 focus:ring-2 focus:ring-slate-200; }

        .article-body { @apply space-y-5 text-lg leading-relaxed; }
        .article-body h2 { @apply pt-2 text-2xl font-black; }
        .article-body h3 { @apply text-xl font-bold; }
        .article-body a { @apply text-spanduk underline; }
        .article-body ul { @apply list-disc space-y-1 pl-6; }
        .article-body ol { @apply list-decimal space-y-1 pl-6; }
        .article-body code { @apply bg-black/10 px-1.5 py-0.5 font-mono text-base; }
        .article-body pre { @apply overflow-x-auto bg-black p-4 text-white; }
        .article-body pre code { @apply bg-transparent p-0; }
        .theme-chaos .article-body blockquote { @apply border-2 border-black border-l-8 bg-stabilo/40 p-4 font-bold italic; }
        .theme-normal .article-body blockquote { @apply border-l-4 border-slate-300 pl-4 italic text-slate-600; }
    }

    [x-cloak] { display: none !important; }
</style>
<script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js" defer></script>
