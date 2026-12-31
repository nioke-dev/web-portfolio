<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" href="{{ asset('assets/logo.svg') }}">
    <title>Notes &amp; Knowledge Base — Muhammad Nurul Mustofa</title>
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
        <div class="max-w-5xl mx-auto px-6 py-4 flex items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="text-sm font-mono text-teal-700 dark:text-mint hover:underline">
                &larr; Kembali ke Portfolio
            </a>
            <button id="theme-toggle" type="button" class="px-3 py-1.5 rounded-lg border border-slate-300 dark:border-slate-700 text-xs font-mono">
                Theme
            </button>
        </div>
    </header>

    <main class="max-w-5xl mx-auto px-6 py-12">
        <div class="mb-8">
            <p class="font-mono text-xs uppercase tracking-widest text-teal-700 dark:text-mint mb-2">Personal Knowledge Base</p>
            <h1 class="text-3xl md:text-4xl font-bold text-slate-900 dark:text-white">Catatan &amp; Referensi Teknis</h1>
            <p class="text-slate-600 dark:text-slate mt-2">Arsip pribadi snippet kode, solusi bug, dan catatan belajar.</p>
        </div>

        <form method="GET" action="{{ route('blog.index') }}" class="mb-8 flex flex-col sm:flex-row gap-3">
            <input
                type="text"
                name="q"
                value="{{ $search }}"
                placeholder="Cari judul, isi catatan, atau kategori..."
                class="flex-1 px-4 py-2.5 rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-navy-light text-sm focus:outline-none focus:ring-2 focus:ring-teal-600 dark:focus:ring-mint"
            >
            @if($category !== '')
                <input type="hidden" name="category" value="{{ $category }}">
            @endif
            <button type="submit" class="px-5 py-2.5 rounded-lg bg-teal-700 text-white dark:bg-mint dark:text-navy font-semibold text-sm hover:opacity-90 transition">
                Cari
            </button>
            @if($search !== '' || $category !== '')
                <a href="{{ route('blog.index') }}" class="px-4 py-2.5 rounded-lg border border-slate-300 dark:border-slate-700 text-sm text-center hover:bg-slate-100 dark:hover:bg-navy-light">
                    Reset
                </a>
            @endif
        </form>

        @if($categories->isNotEmpty())
            <div class="flex flex-wrap gap-2 mb-8">
                <a href="{{ route('blog.index', array_filter(['q' => $search])) }}"
                   class="px-3 py-1 rounded-full text-xs font-mono border {{ $category === '' ? 'bg-teal-700 text-white border-teal-700 dark:bg-mint dark:text-navy dark:border-mint' : 'border-slate-300 dark:border-slate-700' }}">
                    Semua
                </a>
                @foreach($categories as $cat)
                    <a href="{{ route('blog.index', array_filter(['q' => $search, 'category' => $cat])) }}"
                       class="px-3 py-1 rounded-full text-xs font-mono border {{ $category === $cat ? 'bg-teal-700 text-white border-teal-700 dark:bg-mint dark:text-navy dark:border-mint' : 'border-slate-300 dark:border-slate-700' }}">
                        {{ $cat }}
                    </a>
                @endforeach
            </div>
        @endif

        @if($posts->isEmpty())
            <div class="rounded-xl border border-dashed border-slate-300 dark:border-slate-700 p-10 text-center">
                <p class="text-slate-600 dark:text-slate">Belum ada catatan yang cocok. Tambahkan lewat <span class="font-mono">/admin/posts</span>.</p>
            </div>
        @else
            <div class="grid gap-5">
                @foreach($posts as $post)
                    <a href="{{ route('blog.show', $post->slug) }}" class="block rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-navy-light p-6 hover:border-teal-600 dark:hover:border-mint transition">
                        <div class="flex items-center justify-between gap-3 mb-2">
                            <span class="text-xs font-mono px-2.5 py-0.5 rounded bg-teal-50 text-teal-800 dark:bg-mint/10 dark:text-mint">
                                {{ $post->category }}
                            </span>
                            <span class="text-xs font-mono text-slate-500 dark:text-slate">
                                {{ ($post->published_at ?? $post->created_at)?->format('d M Y') }}
                            </span>
                        </div>
                        <h2 class="text-xl font-bold text-slate-900 dark:text-white mb-2">{{ $post->title }}</h2>
                        @if($post->excerpt)
                            <p class="text-sm text-slate-600 dark:text-slate line-clamp-2">{{ $post->excerpt }}</p>
                        @endif
                    </a>
                @endforeach
            </div>
        @endif
    </main>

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
