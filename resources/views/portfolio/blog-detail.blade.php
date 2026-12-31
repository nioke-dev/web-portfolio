<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $post->title }} — Notes</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        navy: '#0a192f',
                        'navy-light': '#112240',
                        mint: '#64ffda',
                        slate: '#8892b0',
                        'slate-light': '#ccd6f6',
                    }
                }
            }
        };
    </script>
</head>
<body class="bg-slate-50 text-slate-800 dark:bg-navy dark:text-slate-light min-h-screen font-sans antialiased">
    <header class="border-b border-slate-200 dark:border-slate-800 bg-white/80 dark:bg-navy/90 backdrop-blur sticky top-0 z-30">
        <div class="max-w-4xl mx-auto px-6 py-4 flex items-center justify-between gap-4">
            <a href="{{ route('blog.index') }}" class="text-sm font-mono text-teal-700 dark:text-mint hover:underline">
                &larr; Semua Catatan
            </a>
            <button id="theme-toggle" type="button" class="px-3 py-1.5 rounded-lg border border-slate-300 dark:border-slate-700 text-xs font-mono">
                Theme
            </button>
        </div>
    </header>

    <article class="max-w-4xl mx-auto px-6 py-12">
        <div class="mb-8">
            <div class="flex items-center gap-3 mb-3">
                <span class="text-xs font-mono px-2.5 py-0.5 rounded bg-teal-50 text-teal-800 dark:bg-mint/10 dark:text-mint">
                    {{ $post->category }}
                </span>
                <span class="text-xs font-mono text-slate-500 dark:text-slate">
                    {{ ($post->published_at ?? $post->created_at)?->format('d M Y') }}
                </span>
            </div>
            <h1 class="text-3xl md:text-4xl font-bold text-slate-900 dark:text-white">{{ $post->title }}</h1>
            @if(!empty($post->tags))
                <div class="flex flex-wrap gap-2 mt-4">
                    @foreach($post->tags as $tag)
                        <span class="text-xs font-mono text-slate-600 dark:text-slate">#{{ $tag }}</span>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-navy-light p-6 md:p-8 prose dark:prose-invert max-w-none leading-relaxed whitespace-pre-line">
            {!! $post->content !!}
        </div>
    </article>

    <script>
        const html = document.documentElement;
        if (localStorage.getItem('theme') !== 'light') html.classList.add('dark');
        document.getElementById('theme-toggle').addEventListener('click', () => {
            html.classList.toggle('dark');
            localStorage.setItem('theme', html.classList.contains('dark') ? 'dark' : 'light');
        });
    </script>
</body>
</html>
