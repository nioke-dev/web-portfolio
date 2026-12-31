<!DOCTYPE html>
<html lang="id" class="dark">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="icon" type="image/svg+xml" href="{{ asset('assets/logo.svg') }}" />
  <title>{{ $project->title_en }} — Muhammad Nurul Mustofa</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet" />
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    :root { --bg-main:#f8fafc; --bg-card:#ffffff; --border-card:#e2e8f0; --text-heading:#0f172a; --text-body:#475569; --accent:#0f766e; --accent-soft:rgba(15,118,110,0.1); }
    html.dark { --bg-main:#0a192f; --bg-card:#112240; --border-card:#233554; --text-heading:#ccd6f6; --text-body:#94a3b8; --accent:#64ffda; --accent-soft:rgba(100,255,218,0.1); }
    body { background:var(--bg-main); color:var(--text-body); font-family:'Inter',sans-serif; }
    .mono { font-family:'JetBrains Mono',monospace; }
    .theme-card { background:var(--bg-card); border-color:var(--border-card); }
    .theme-heading { color:var(--text-heading); }
    .theme-accent { color:var(--accent); }
    .theme-accent-soft { background:var(--accent-soft); }
  </style>
</head>
<body class="antialiased" x-data="{
  dark: localStorage.getItem('theme') !== 'light',
  lang: localStorage.getItem('lang') || 'en',
  toggleTheme() { this.dark = !this.dark; document.documentElement.classList.toggle('dark', this.dark); localStorage.setItem('theme', this.dark ? 'dark' : 'light'); },
  toggleLang() { this.lang = this.lang === 'en' ? 'id' : 'en'; localStorage.setItem('lang', this.lang); }
}" x-init="document.documentElement.classList.toggle('dark', dark)">

  <header class="sticky top-0 z-40 w-full backdrop-blur-md border-b" style="background-color: color-mix(in srgb, var(--bg-main) 85%, transparent); border-color: var(--border-card);">
    <nav class="max-w-5xl mx-auto px-6 h-20 flex items-center justify-between">
      <a href="{{ route('home') }}"><img src="{{ asset('assets/logo.svg') }}" alt="Logo M" width="40" height="40" class="w-10 h-10 rounded-full object-contain" /></a>
      <div class="flex items-center gap-3">
        <button @click="toggleLang()" class="h-11 px-3 rounded-lg border theme-card flex items-center justify-center theme-accent mono text-xs font-semibold cursor-pointer"><span x-text="lang === 'en' ? 'EN' : 'ID'"></span></button>
        <button @click="toggleTheme()" class="w-11 h-11 rounded-lg border theme-card flex items-center justify-center theme-heading cursor-pointer"><i x-show="dark" data-lucide="sun" class="w-4 h-4 theme-accent"></i><i x-show="!dark" data-lucide="moon" class="w-4 h-4 theme-accent" style="display:none;"></i></button>
        <a href="{{ route('home') }}#projects" class="px-4 py-2.5 rounded border theme-card theme-heading mono text-xs inline-flex items-center gap-2"><i data-lucide="arrow-left" class="w-4 h-4"></i> Kembali</a>
      </div>
    </nav>
  </header>

  <main class="max-w-4xl mx-auto px-6 py-14 space-y-10">
    <div>
      <div class="flex flex-wrap items-center gap-3 mono text-xs theme-accent mb-3">
        <span class="px-3 py-1 rounded-full theme-accent-soft">{{ $project->category }}</span>
        <span>· {{ $project->year }} ·</span>
        <span class="px-2.5 py-0.5 rounded bg-emerald-500/15 text-emerald-400">{{ strtoupper($project->status) }}</span>
      </div>
      <h1 class="text-3xl md:text-4xl font-extrabold theme-heading mb-4" x-text="lang === 'en' ? '{{ addslashes($project->title_en) }}' : '{{ addslashes($project->title_id) }}'"></h1>
      <p class="text-base leading-relaxed mb-6" x-text="lang === 'en' ? '{{ addslashes($project->summary_en) }}' : '{{ addslashes($project->summary_id) }}'"></p>
      <div class="flex flex-wrap gap-3 mono text-xs">
        @if($project->demo_url)
        <a href="{{ $project->demo_url }}" target="_blank" class="px-5 py-3 rounded font-semibold inline-flex items-center gap-2" style="background: var(--accent); color: var(--bg-main);">Live Demo <i data-lucide="external-link" class="w-4 h-4"></i></a>
        @endif
        @if($project->github_url)
        <a href="{{ $project->github_url }}" target="_blank" class="px-5 py-3 rounded border theme-card theme-heading inline-flex items-center gap-2">GitHub <i data-lucide="github" class="w-4 h-4"></i></a>
        @endif
      </div>
    </div>

    @if($project->before_en || $project->after_en)
    <div class="grid md:grid-cols-2 gap-6">
      <div class="theme-card border rounded-xl p-6">
        <p class="mono text-xs text-rose-400 mb-2">BEFORE · PROBLEM</p>
        <p class="text-sm leading-relaxed" x-text="lang === 'en' ? '{{ addslashes($project->before_en) }}' : '{{ addslashes($project->before_id) }}'"></p>
      </div>
      <div class="theme-card border rounded-xl p-6">
        <p class="mono text-xs theme-accent mb-2">AFTER · SOLUTION &amp; IMPACT</p>
        <p class="text-sm leading-relaxed" x-text="lang === 'en' ? '{{ addslashes($project->after_en) }}' : '{{ addslashes($project->after_id) }}'"></p>
      </div>
    </div>
    @endif

    <div class="theme-card border rounded-xl p-6">
      <h2 class="text-lg font-bold theme-heading mb-4">Tech Stack</h2>
      <div class="flex flex-wrap gap-2 mono text-xs theme-accent">
        @foreach($project->tech_stack as $t)
        <span class="px-3 py-1.5 rounded theme-accent-soft">{{ $t }}</span>
        @endforeach
      </div>
    </div>

    @if($project->documents->count())
    <div class="theme-card border rounded-xl p-6">
      <h2 class="text-lg font-bold theme-heading mb-4">Blueprint &amp; ERD</h2>
      <div class="space-y-3">
        @foreach($project->documents as $doc)
        <div class="flex items-center justify-between p-3 rounded-lg border" style="border-color: var(--border-card);">
          <div>
            <span class="mono text-[11px] theme-accent">{{ $doc->category }} · {{ $doc->format }}</span>
            <p class="text-sm font-semibold theme-heading">{{ $doc->title }}</p>
          </div>
          <a href="{{ route('documents.index') }}" class="mono text-xs theme-accent hover:underline">Arsip &rarr;</a>
        </div>
        @endforeach
      </div>
    </div>
    @endif
  </main>

  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
  <script src="https://unpkg.com/lucide@latest"></script>
  <script>lucide.createIcons();</script>
</body>
</html>
