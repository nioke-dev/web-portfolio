<!DOCTYPE html>
<html lang="id" class="dark">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="icon" type="image/svg+xml" href="{{ asset('assets/logo.svg') }}" />
  <title>Arsip Blueprint &amp; ERD — Muhammad Nurul Mustofa</title>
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
  filter: 'all',
  toggleTheme() { this.dark = !this.dark; document.documentElement.classList.toggle('dark', this.dark); localStorage.setItem('theme', this.dark ? 'dark' : 'light'); }
}" x-init="document.documentElement.classList.toggle('dark', dark)">

  <header class="sticky top-0 z-40 w-full backdrop-blur-md border-b" style="background-color: color-mix(in srgb, var(--bg-main) 85%, transparent); border-color: var(--border-card);">
    <nav class="max-w-5xl mx-auto px-6 h-20 flex items-center justify-between">
      <a href="{{ route('home') }}"><img src="{{ asset('assets/logo.svg') }}" alt="Logo M" width="40" height="40" class="w-10 h-10 rounded-full object-contain" /></a>
      <div class="flex items-center gap-3">
        <button @click="toggleTheme()" class="w-11 h-11 rounded-lg border theme-card flex items-center justify-center theme-heading cursor-pointer"><i x-show="dark" data-lucide="sun" class="w-4 h-4 theme-accent"></i><i x-show="!dark" data-lucide="moon" class="w-4 h-4 theme-accent" style="display:none;"></i></button>
        <a href="{{ route('home') }}#projects" class="px-4 py-2.5 rounded border theme-card theme-heading mono text-xs inline-flex items-center gap-2"><i data-lucide="arrow-left" class="w-4 h-4"></i> Kembali</a>
      </div>
    </nav>
  </header>

  <main class="max-w-5xl mx-auto px-6 py-14 space-y-8">
    <div>
      <p class="mono text-xs theme-accent mb-2">BLUEPRINT &amp; ERD LAB</p>
      <h1 class="text-3xl font-extrabold theme-heading mb-2">Dokumentasi, ERD &amp; Arsitektur Sistem</h1>
    </div>
    <div class="flex flex-wrap gap-2 mono text-xs">
      <button @click="filter = 'all'" :class="filter === 'all' ? 'theme-accent-soft theme-accent' : 'theme-card'" class="px-4 py-2.5 rounded-lg border cursor-pointer">Semua</button>
      <button @click="filter = 'ERD'" :class="filter === 'ERD' ? 'theme-accent-soft theme-accent' : 'theme-card'" class="px-4 py-2.5 rounded-lg border cursor-pointer">ERD</button>
      <button @click="filter = 'Flowchart'" :class="filter === 'Flowchart' ? 'theme-accent-soft theme-accent' : 'theme-card'" class="px-4 py-2.5 rounded-lg border cursor-pointer">Flowchart</button>
      <button @click="filter = 'BRD'" :class="filter === 'BRD' ? 'theme-accent-soft theme-accent' : 'theme-card'" class="px-4 py-2.5 rounded-lg border cursor-pointer">BRD</button>
    </div>
    <div class="grid md:grid-cols-3 gap-5">
      @foreach($documents as $doc)
      <div x-show="filter === 'all' || filter === '{{ $doc->category }}'" x-transition class="theme-card border rounded-xl p-6 flex flex-col justify-between gap-4">
        <div>
          <span class="mono text-[11px] theme-accent">{{ $doc->category }} · {{ $doc->format }}</span>
          <h2 class="text-base font-bold theme-heading mt-2">{{ $doc->title }}</h2>
          @if($doc->project)<p class="text-xs mt-1">Proyek: {{ $doc->project->title_en }}</p>@endif
        </div>
      </div>
      @endforeach
    </div>
  </main>

  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
  <script src="https://unpkg.com/lucide@latest"></script>
  <script>lucide.createIcons();</script>
</body>
</html>
