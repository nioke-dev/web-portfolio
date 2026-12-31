<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" href="{{ asset('assets/logo.svg') }}">
    <title>{{ $post->title }} — Notes</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.11.1/styles/github-dark.min.css">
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
    <style>
        .article-body pre {
            position: relative;
            border-radius: 0.75rem;
            overflow-x: auto;
            margin: 1.25rem 0;
            background: #0d1117;
            padding: 1rem 1.25rem;
        }
        .article-body pre code {
            font-size: 0.875rem;
            line-height: 1.6;
        }
        .copy-code-btn {
            position: absolute;
            top: 0.6rem;
            right: 0.6rem;
            padding: 0.25rem 0.6rem;
            font-size: 0.75rem;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            border-radius: 0.375rem;
            background: rgba(255, 255, 255, 0.12);
            color: #e2e8f0;
            border: 1px solid rgba(255, 255, 255, 0.2);
            cursor: pointer;
            transition: background 0.15s;
        }
        .copy-code-btn:hover {
            background: rgba(100, 255, 218, 0.2);
            color: #64ffda;
        }
    </style>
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

    @php
        $wordCount = str_word_count(strip_tags($post->content));
        $readingMinutes = max(1, (int) ceil($wordCount / 200));
    @endphp

    <article class="max-w-4xl mx-auto px-6 py-12">
        <div class="mb-8">
            <div class="flex flex-wrap items-center gap-3 mb-3">
                <span class="text-xs font-mono px-2.5 py-0.5 rounded bg-teal-50 text-teal-800 dark:bg-mint/10 dark:text-mint">
                    {{ $post->category }}
                </span>
                <span class="text-xs font-mono text-slate-500 dark:text-slate">
                    {{ ($post->published_at ?? $post->created_at)?->format('d M Y') }}
                </span>
                <span class="text-xs font-mono text-slate-500 dark:text-slate">
                    &bull; {{ $readingMinutes }} min read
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

        <div class="article-body rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-navy-light p-6 md:p-8 max-w-none leading-relaxed space-y-4">
            {!! $post->content !!}
        </div>
    </article>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.11.1/highlight.min.js"></script>
    <script>
        const html = document.documentElement;
        if (localStorage.getItem('theme') !== 'light') html.classList.add('dark');
        document.getElementById('theme-toggle').addEventListener('click', () => {
            html.classList.toggle('dark');
            localStorage.setItem('theme', html.classList.contains('dark') ? 'dark' : 'light');
        });

        hljs.highlightAll();

        document.querySelectorAll('.article-body pre').forEach((pre) => {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'copy-code-btn';
            btn.textContent = 'Copy';
            btn.addEventListener('click', async () => {
                const code = pre.querySelector('code')?.innerText ?? pre.innerText;
                await navigator.clipboard.writeText(code);
                btn.textContent = 'Copied!';
                setTimeout(() => (btn.textContent = 'Copy'), 1500);
            });
            pre.appendChild(btn);
        });
    </script>
</body>
</html>
