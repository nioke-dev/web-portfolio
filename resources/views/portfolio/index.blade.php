<!DOCTYPE html>
<html lang="id" class="dark">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="icon" type="image/svg+xml" href="{{ asset('assets/logo.svg') }}" />
  <title>Muhammad Nurul Mustofa — Software Engineer</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet" />
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      darkMode: 'class',
      theme: {
        extend: {
          colors: { navy: '#0a192f', 'light-navy': '#112240', 'lightest-navy': '#233554', mint: '#64ffda', teal: '#0f766e' },
          fontFamily: { sans: ['Inter', 'sans-serif'], mono: ['JetBrains Mono', 'monospace'] },
        },
      },
    };
  </script>
  <style>
    :root { --bg-main:#f8fafc; --bg-card:#ffffff; --border-card:#e2e8f0; --text-heading:#0f172a; --text-body:#475569; --accent:#0f766e; --accent-soft:rgba(15,118,110,0.1); }
    html.dark { --bg-main:#0a192f; --bg-card:#112240; --border-card:#233554; --text-heading:#ccd6f6; --text-body:#94a3b8; --accent:#64ffda; --accent-soft:rgba(100,255,218,0.1); }
    body { background-color:var(--bg-main); color:var(--text-body); font-family:'Inter',sans-serif; overflow-x:hidden; transition:background-color .25s ease, color .25s ease; }
    .theme-card { background-color:var(--bg-card); border-color:var(--border-card); }
    .theme-heading { color:var(--text-heading); }
    .theme-body { color:var(--text-body); }
    .theme-accent { color:var(--accent); }
    .theme-accent-bg { background-color:var(--accent); }
    .theme-accent-soft { background-color:var(--accent-soft); }
    .theme-border-accent { border-color:var(--accent); }
    #spotlight { pointer-events:none; position:fixed; inset:0; z-index:30; }
    html:not(.dark) #spotlight { display:none; }
  </style>
</head>
<body class="antialiased" x-data="{
  dark: localStorage.getItem('theme') !== 'light',
  lang: localStorage.getItem('lang') || 'en',
  activeExp: '{{ $experiences->first()->slug ?? 'sig' }}',
  showMoreProjects: false,
  mobileMenu: false,
  toggleTheme() { this.dark = !this.dark; document.documentElement.classList.toggle('dark', this.dark); localStorage.setItem('theme', this.dark ? 'dark' : 'light'); },
  toggleLang() { this.lang = this.lang === 'en' ? 'id' : 'en'; localStorage.setItem('lang', this.lang); }
}" x-init="document.documentElement.classList.toggle('dark', dark)">

  <!-- Opening Curtain (1.5s) -->
  <div id="preloader" class="fixed inset-0 z-50 flex items-center justify-center bg-[#0a192f]">
    <img id="preloader-logo" src="{{ asset('assets/logo.svg') }}" alt="Logo M" width="112" height="112" class="w-28 h-28 rounded-full object-cover border-2 border-[#64ffda] shadow-xl shadow-[#64ffda]/20" />
  </div>

  <div id="spotlight" class="hidden md:block"></div>

  <header class="fixed top-0 z-40 w-full backdrop-blur-md border-b transition-colors" style="background-color: color-mix(in srgb, var(--bg-main) 85%, transparent); border-color: var(--border-card);">
    <nav class="max-w-6xl mx-auto px-6 h-20 flex items-center justify-between">
      <a href="{{ route('home') }}" class="group relative flex items-center justify-center rounded-full p-0.5 transition-all duration-300 hover:-translate-y-0.5 hover:scale-105 focus:outline-none" aria-label="Home" style="box-shadow: 0 0 0 1.5px var(--accent), 0 0 16px rgba(100, 255, 218, 0.25);">
        <img src="{{ asset('assets/logo.svg') }}" alt="Logo Monogram M" width="42" height="42" class="w-[42px] h-[42px] rounded-full object-contain transition-all duration-300 group-hover:brightness-110" />
      </a>

      <div class="hidden md:flex items-center gap-7 font-mono text-xs">
        <a href="#about" class="theme-heading hover:opacity-80 transition-opacity"><span class="theme-accent">01.</span> About</a>
        <a href="#experience" class="theme-heading hover:opacity-80 transition-opacity"><span class="theme-accent">02.</span> Experience</a>
        <a href="#projects" class="theme-heading hover:opacity-80 transition-opacity"><span class="theme-accent">03.</span> Projects</a>
        <a href="#credentials" class="theme-heading hover:opacity-80 transition-opacity"><span class="theme-accent">04.</span> Certifications</a>
        <a href="#contact" class="theme-heading hover:opacity-80 transition-opacity"><span class="theme-accent">05.</span> Contact</a>

        <button @click="toggleLang()" class="h-11 px-3 rounded-lg border theme-card flex items-center justify-center theme-heading hover:opacity-80 transition-all cursor-pointer font-mono text-xs font-semibold" aria-label="Toggle Language">
          <span x-text="lang === 'en' ? 'EN' : 'ID'" class="theme-accent"></span>
        </button>
        <button @click="toggleTheme()" class="w-11 h-11 rounded-lg border theme-card flex items-center justify-center theme-heading hover:opacity-80 transition-all cursor-pointer" aria-label="Toggle Theme">
          <i x-show="dark" data-lucide="sun" class="w-4 h-4 theme-accent"></i>
          <i x-show="!dark" data-lucide="moon" class="w-4 h-4 theme-accent" style="display:none;"></i>
        </button>
        <a href="#contact" class="px-4 py-2.5 rounded border theme-border-accent theme-accent theme-accent-soft hover:opacity-90 transition-all font-semibold" x-text="lang === 'en' ? 'Resume' : 'Unduh CV'"></a>
      </div>

      <div class="flex md:hidden items-center gap-2">
        <button @click="toggleLang()" class="h-11 px-3 rounded-lg border theme-card flex items-center justify-center theme-accent font-mono text-xs font-semibold"><span x-text="lang === 'en' ? 'EN' : 'ID'"></span></button>
        <button @click="toggleTheme()" class="w-11 h-11 rounded-lg border theme-card flex items-center justify-center theme-heading"><i x-show="dark" data-lucide="sun" class="w-5 h-5 theme-accent"></i><i x-show="!dark" data-lucide="moon" class="w-5 h-5 theme-accent" style="display:none;"></i></button>
        <button @click="mobileMenu = !mobileMenu" class="w-11 h-11 rounded-lg border theme-card flex items-center justify-center theme-accent"><i data-lucide="menu" class="w-5 h-5"></i></button>
      </div>
    </nav>

    <div x-show="mobileMenu" x-transition class="md:hidden theme-card border-b px-6 py-5 space-y-3 font-mono text-sm">
      <a @click="mobileMenu = false" href="#about" class="block py-2 theme-heading"><span class="theme-accent">01.</span> About</a>
      <a @click="mobileMenu = false" href="#experience" class="block py-2 theme-heading"><span class="theme-accent">02.</span> Experience</a>
      <a @click="mobileMenu = false" href="#projects" class="block py-2 theme-heading"><span class="theme-accent">03.</span> Projects</a>
      <a @click="mobileMenu = false" href="#credentials" class="block py-2 theme-heading"><span class="theme-accent">04.</span> Certifications</a>
      <a @click="mobileMenu = false" href="#contact" class="block py-2 theme-heading"><span class="theme-accent">05.</span> Contact</a>
    </div>
  </header>

  <div class="hidden lg:flex fixed bottom-0 left-10 z-20 flex-col items-center gap-5">
    <a href="https://github.com/nioke-dev" target="_blank" class="theme-body hover:theme-accent hover:-translate-y-1 transition-all"><i data-lucide="github" class="w-5 h-5"></i></a>
    <a href="https://linkedin.com/in/muhammad-nurul-mustofa/" target="_blank" class="theme-body hover:theme-accent hover:-translate-y-1 transition-all"><i data-lucide="linkedin" class="w-5 h-5"></i></a>
    <a href="mailto:muhnurulmustofa@gmail.com" class="theme-body hover:theme-accent hover:-translate-y-1 transition-all"><i data-lucide="mail" class="w-5 h-5"></i></a>
    <div class="w-px h-24 bg-slate-500/40"></div>
  </div>

  <div class="hidden lg:flex fixed bottom-0 right-10 z-20 flex-col items-center gap-6">
    <a href="mailto:muhnurulmustofa@gmail.com" class="font-mono text-xs tracking-widest theme-body hover:theme-accent hover:-translate-y-1 transition-all" style="writing-mode: vertical-rl;">muhnurulmustofa@gmail.com</a>
    <div class="w-px h-24 bg-slate-500/40"></div>
  </div>

  <main class="max-w-5xl mx-auto px-6 md:px-16">
    <!-- HERO -->
    <section class="min-h-screen flex flex-col justify-center pt-24 pb-12">
      <div class="inline-flex items-center gap-2.5 px-3.5 py-1.5 rounded-full border theme-card font-mono text-xs w-fit mb-6">
        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
        <span class="theme-heading font-medium">OPEN TO WORK · SOFTWARE ENGINEER</span>
      </div>
      <p class="font-mono theme-accent text-sm md:text-base mb-3 hero-stagger">Hi, my name is</p>
      <h1 class="font-extrabold theme-heading tracking-tight leading-[1.1] mb-3 hero-stagger" style="font-size: clamp(2.25rem, 5vw, 4.25rem);">Muhammad Nurul Mustofa.</h1>
      <div class="mb-6 hero-stagger">
        <h2 class="font-bold theme-body tracking-tight" style="font-size: clamp(1.4rem, 3.2vw, 2.5rem);">I build <span id="typed-role" class="theme-accent"></span></h2>
      </div>
      <p class="max-w-[65ch] text-base md:text-[17px] theme-body leading-[1.65] mb-9 hero-stagger" x-text="lang === 'en' ? 'Fullstack Web & Mobile Developer with hands-on experience across state-owned enterprise and tech environments. Focused on translating business needs into structured systems, high-integrity APIs, and reliable architectures.' : 'Fullstack Web & Mobile Developer dengan pengalaman di lingkungan enterprise BUMN dan perusahaan teknologi. Berfokus menerjemahkan kebutuhan bisnis menjadi sistem terstruktur, API berintegritas tinggi, dan arsitektur yang andal.'"></p>
      <div class="flex flex-wrap items-center gap-4 font-mono text-sm hero-stagger">
        <a href="#projects" class="px-7 py-3.5 rounded font-semibold transition-all shadow-sm theme-accent-bg" style="color: var(--bg-main);" x-text="lang === 'en' ? 'View Projects' : 'Lihat Portofolio Proyek'"></a>
        <a href="#contact" class="px-7 py-3.5 rounded border theme-border-accent theme-accent theme-accent-soft hover:opacity-90 transition-all" x-text="lang === 'en' ? 'Get In Touch' : 'Hubungi Saya'"></a>
      </div>
    </section>

    <!-- 01. ABOUT -->
    <section id="about" class="py-24 gs-reveal">
      <div class="flex items-center gap-4 mb-10">
        <h2 class="text-2xl md:text-3xl font-bold theme-heading whitespace-nowrap"><span class="font-mono theme-accent text-xl mr-2">01.</span> About Me</h2>
        <div class="h-px w-full max-w-xs" style="background-color: var(--border-card);"></div>
      </div>
      <div class="grid md:grid-cols-3 gap-10 items-start">
        <div class="md:col-span-2 space-y-4 theme-body leading-[1.65] max-w-[65ch]">
          @php
            $p1En = $setting->about_p1_en ?? 'I am a Fullstack Web & Mobile Developer experienced in translating business requirements into clean system architectures, from database design (3NF ERD) and APIs to responsive user interfaces.';
            $p1Id = $setting->about_p1_id ?? 'Saya adalah Fullstack Web & Mobile Developer yang terbiasa menerjemahkan kebutuhan bisnis menjadi arsitektur sistem yang rapi, mulai dari perancangan database (ERD 3NF), API, hingga antarmuka pengguna yang responsif.';
            $p2En = $setting->about_p2_en ?? 'Beyond software engineering, I have practical experience in network infrastructure and hardware/OS troubleshooting to ensure systems run reliably in production.';
            $p2Id = $setting->about_p2_id ?? 'Selain pengembangan perangkat lunak, saya memiliki pengalaman praktis di bidang infrastruktur jaringan dan troubleshooting perangkat keras/OS untuk memastikan sistem berjalan stabil di operasional.';
            $skills = $setting->core_skills ?? ['Laravel / Lumen', 'PHP 8.x & MySQL', 'Next.js / React', 'Flutter (Mobile)', 'Tailwind CSS', 'Git & Testing', 'Network & Mikrotik', 'Linux & Server Ops', 'Hardware & OS Troubleshooting'];
          @endphp
          <p x-text="lang === 'en' ? {{ Js::from($p1En) }} : {{ Js::from($p1Id) }}"></p>
          <p x-text="lang === 'en' ? {{ Js::from($p2En) }} : {{ Js::from($p2Id) }}"></p>
          <div class="p-4 rounded-xl border theme-card mt-4 space-y-3">
            <p class="font-mono text-[11px] theme-accent uppercase tracking-wider" x-text="lang === 'en' ? 'Formal Education' : 'Pendidikan Formal'"></p>
            @forelse($educations as $edu)
              <div>
                <p class="font-semibold theme-heading text-sm" x-text="lang === 'en' ? '{{ addslashes($edu->institution) }} — {{ addslashes($edu->degree_en) }}' : '{{ addslashes($edu->institution) }} — {{ addslashes($edu->degree_id) }}'"></p>
                <p class="font-mono text-xs theme-body mt-0.5">{{ $edu->period }}@if($edu->score) · {{ $edu->score }}@endif</p>
              </div>
            @empty
              <div>
                <p class="font-semibold theme-heading text-sm" x-text="lang === 'en' ? 'State Polytechnic of Malang — B.A.Sc. in Informatics Engineering' : 'Politeknik Negeri Malang — D4 Teknik Informatika'"></p>
                <p class="font-mono text-xs theme-body mt-0.5">2022 – 2026 · GPA 3.76 / 4.00</p>
              </div>
            @endforelse
          </div>
          <p class="theme-heading font-semibold pt-3 text-sm">Core Tech Stack &amp; Skills:</p>
          <ul class="grid grid-cols-2 sm:grid-cols-3 gap-2.5 font-mono text-xs pt-1">
            @foreach($skills as $skill)
              <li class="flex items-center gap-2"><span class="theme-accent">▹</span> {{ $skill }}</li>
            @endforeach
          </ul>
        </div>
        <div class="relative group mx-auto w-60 h-60 md:w-full md:h-64">
          <div class="absolute inset-0 translate-x-3.5 translate-y-3.5 rounded-xl border-2 theme-border-accent group-hover:translate-x-5 group-hover:translate-y-5 transition-transform duration-300"></div>
          <div class="relative w-full h-full rounded-xl bg-[#64ffda] overflow-hidden shadow-xl transition-transform duration-300 group-hover:-translate-x-1 group-hover:-translate-y-1">
            <img src="{{ asset('assets/me.jpg') }}" alt="Muhammad Nurul Mustofa" class="w-full h-full object-cover object-top grayscale contrast-100 mix-blend-multiply transition-all duration-300 group-hover:grayscale-0 group-hover:mix-blend-normal" />
            <div class="absolute inset-0 bg-[#0a192f]/30 mix-blend-screen pointer-events-none transition-opacity duration-300 group-hover:opacity-0"></div>
          </div>
        </div>
      </div>
    </section>

    <!-- 02. EXPERIENCE (Dynamic from DB) -->
    <section id="experience" class="py-24 gs-reveal">
      <div class="flex items-center gap-4 mb-10">
        <h2 class="text-2xl md:text-3xl font-bold theme-heading whitespace-nowrap"><span class="font-mono theme-accent text-xl mr-2">02.</span> Where I've Worked</h2>
        <div class="h-px w-full max-w-xs" style="background-color: var(--border-card);"></div>
      </div>
      <div class="flex flex-col md:flex-row gap-6">
        <div class="flex md:flex-col overflow-x-auto border-b md:border-b-0 md:border-l font-mono text-xs shrink-0" style="border-color: var(--border-card);">
          @foreach($experiences as $exp)
          <button @click="activeExp = '{{ $exp->slug }}'" :class="activeExp === '{{ $exp->slug }}' ? 'theme-accent theme-card theme-border-accent font-semibold' : 'theme-body border-transparent'" class="px-5 py-3.5 text-left border-b-2 md:border-b-0 md:border-l-2 whitespace-nowrap cursor-pointer transition-all min-h-[44px]">{{ $exp->company }}</button>
          @endforeach
        </div>
        <div class="flex-1 min-h-[220px]">
          @foreach($experiences as $exp)
          <div x-show="activeExp === '{{ $exp->slug }}'" x-transition style="display:none;">
            <h3 class="text-xl font-bold theme-heading">
              <span x-text="lang === 'en' ? '{{ addslashes($exp->role_en) }}' : '{{ addslashes($exp->role_id) }}'"></span>
              <span class="theme-accent">@ {{ $exp->company }}</span>
            </h3>
            <p class="font-mono text-xs theme-body mt-1 mb-4">{{ $exp->period }} · {{ $exp->location }}</p>
            <ul class="space-y-2.5 text-sm theme-body" x-show="lang === 'en'">
              @foreach($exp->highlights_en as $h)
              <li class="flex gap-2.5"><span class="theme-accent">▹</span> <span>{{ $h }}</span></li>
              @endforeach
            </ul>
            <ul class="space-y-2.5 text-sm theme-body" x-show="lang === 'id'" style="display:none;">
              @foreach($exp->highlights_id as $h)
              <li class="flex gap-2.5"><span class="theme-accent">▹</span> <span>{{ $h }}</span></li>
              @endforeach
            </ul>
          </div>
          @endforeach
        </div>
      </div>
    </section>

    <!-- 03. FEATURED PROJECTS (Dynamic Z-Pattern + Other Projects) -->
    <section id="projects" class="py-24 gs-reveal">
      <div class="flex items-center gap-4 mb-12">
        <h2 class="text-2xl md:text-3xl font-bold theme-heading whitespace-nowrap"><span class="font-mono theme-accent text-xl mr-2">03.</span> Things I've Built</h2>
        <div class="h-px w-full max-w-xs" style="background-color: var(--border-card);"></div>
      </div>

      <div class="space-y-20">
        @foreach($featuredProjects as $idx => $proj)
        <article class="grid md:grid-cols-12 gap-6 items-center">
          <a href="{{ route('project.show', $proj->slug) }}" target="_blank" class="md:col-span-7 {{ $idx % 2 === 1 ? 'order-1 md:order-2' : '' }} relative rounded-xl overflow-hidden border theme-card aspect-video flex items-center justify-center group" style="background: linear-gradient(135deg, rgba(15,118,110,0.16), rgba(10,25,47,0.7));">
            <div class="text-center p-6 transition-transform duration-300 group-hover:scale-105">
              <p class="font-mono text-xs theme-accent mb-2">{{ $proj->category }} · {{ $proj->year }}</p>
              <p class="font-bold theme-heading text-xl" x-text="lang === 'en' ? '{{ addslashes($proj->title_en) }}' : '{{ addslashes($proj->title_id) }}'"></p>
            </div>
          </a>
          <div class="md:col-span-5 {{ $idx % 2 === 0 ? 'md:text-right' : 'order-2 md:order-1' }} z-10">
            <p class="font-mono text-xs theme-accent mb-1">Featured Project</p>
            <h3 class="text-2xl font-bold theme-heading mb-4">
              <a href="{{ route('project.show', $proj->slug) }}" target="_blank" class="hover:theme-accent transition-colors" x-text="lang === 'en' ? '{{ addslashes($proj->title_en) }}' : '{{ addslashes($proj->title_id) }}'"></a>
            </h3>
            <div class="theme-card border rounded-xl p-5 shadow-lg mb-4 {{ $idx % 2 === 0 ? 'md:-ml-12 text-left md:text-right' : 'md:-mr-12' }}">
              <p class="text-sm theme-body leading-relaxed" x-text="lang === 'en' ? {{ Js::from($proj->summary_en) }} : {{ Js::from($proj->summary_id) }}"></p>
              @if($proj->before_en || $proj->after_en)
                <div class="mt-3 pt-3 border-t border-slate-200/20 space-y-1.5 text-xs text-left">
                  @if($proj->before_en)
                    <p class="theme-body"><span class="font-mono theme-accent font-semibold" x-text="lang === 'en' ? 'Problem:' : 'Masalah:'"></span> <span x-text="lang === 'en' ? {{ Js::from($proj->before_en) }} : {{ Js::from($proj->before_id ?? $proj->before_en) }}"></span></p>
                  @endif
                  @if($proj->after_en)
                    <p class="theme-body"><span class="font-mono theme-accent font-semibold" x-text="lang === 'en' ? 'Result:' : 'Hasil:'"></span> <span x-text="lang === 'en' ? {{ Js::from($proj->after_en) }} : {{ Js::from($proj->after_id ?? $proj->after_en) }}"></span></p>
                  @endif
                </div>
              @endif
            </div>
            <div class="flex flex-wrap {{ $idx % 2 === 0 ? 'md:justify-end' : '' }} gap-3 font-mono text-xs theme-body mb-4">
              @foreach($proj->tech_stack as $t)<span>{{ $t }}</span>@endforeach
            </div>
            <div class="flex items-center {{ $idx % 2 === 0 ? 'md:justify-end' : '' }} gap-4">
              <a href="{{ route('project.show', $proj->slug) }}" target="_blank" class="inline-flex items-center gap-1.5 font-mono text-xs theme-accent hover:underline">
                <span x-text="lang === 'en' ? 'Details & Architecture' : 'Detail & Arsitektur'"></span> <i data-lucide="arrow-up-right" class="w-4 h-4"></i>
              </a>
              @if($proj->demo_url)<a href="{{ $proj->demo_url }}" target="_blank" class="theme-body hover:theme-accent"><i data-lucide="external-link" class="w-4 h-4"></i></a>@endif
              @if($proj->github_url)<a href="{{ $proj->github_url }}" target="_blank" class="theme-body hover:theme-accent"><i data-lucide="github" class="w-4 h-4"></i></a>@endif
            </div>
          </div>
        </article>
        @endforeach
      </div>

      @if($otherProjects->count())
      <div class="mt-24">
        <div class="text-center mb-10">
          <h3 class="text-xl md:text-2xl font-bold theme-heading" x-text="lang === 'en' ? 'Other Noteworthy Projects' : 'Proyek Lainnya'"></h3>
        </div>
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
          @foreach($otherProjects as $idx => $proj)
          <a @if($idx >= 3) x-show="showMoreProjects" x-transition style="display:none;" @endif href="{{ route('project.show', $proj->slug) }}" target="_blank" class="theme-card border rounded-xl p-6 flex flex-col justify-between hover:-translate-y-1 transition-transform">
            <div>
              <div class="flex items-center justify-between mb-4">
                <i data-lucide="folder" class="w-7 h-7 theme-accent"></i>
                <i data-lucide="arrow-up-right" class="w-4 h-4 theme-body"></i>
              </div>
              <h4 class="font-bold theme-heading mb-2" x-text="lang === 'en' ? '{{ addslashes($proj->title_en) }}' : '{{ addslashes($proj->title_id) }}'"></h4>
              <p class="text-xs theme-body leading-relaxed mb-4" x-text="lang === 'en' ? '{{ addslashes($proj->summary_en) }}' : '{{ addslashes($proj->summary_id) }}'"></p>
            </div>
            <div class="flex flex-wrap gap-2 font-mono text-[11px] theme-accent">
              @foreach($proj->tech_stack as $t)<span>{{ $t }}</span>@endforeach
            </div>
          </a>
          @endforeach
        </div>
        @if($otherProjects->count() > 3)
        <div class="text-center mt-8">
          <button @click="showMoreProjects = !showMoreProjects" class="px-6 py-3 rounded border theme-border-accent theme-accent theme-accent-soft font-mono text-xs font-semibold cursor-pointer hover:opacity-90 transition-all" x-text="showMoreProjects ? 'Show Less' : 'Show More'"></button>
        </div>
        @endif
      </div>
      @endif
    </section>

    <!-- 04. CERTIFICATIONS & AWARDS -->
    <section id="credentials" class="py-24 gs-reveal">
      <div class="flex flex-wrap items-center justify-between gap-4 mb-10">
        <div class="flex items-center gap-4">
          <h2 class="text-2xl md:text-3xl font-bold theme-heading whitespace-nowrap"><span class="font-mono theme-accent text-xl mr-2">04.</span> Certifications &amp; Awards</h2>
          <div class="h-px w-24 md:w-48" style="background-color: var(--border-card);"></div>
        </div>
        <a href="{{ route('certifications.index') }}" target="_blank" class="font-mono text-xs theme-accent hover:underline inline-flex items-center gap-1">
          <span x-text="lang === 'en' ? 'View All Credentials' : 'Lihat Semua Sertifikat'"></span> <i data-lucide="arrow-up-right" class="w-4 h-4"></i>
        </a>
      </div>
      <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
        @foreach($certifications as $cert)
        <div class="theme-card border rounded-xl p-5 flex flex-col justify-between gap-3 hover:-translate-y-1 transition-transform">
          <div>
            <p class="font-mono text-[11px] theme-accent mb-2">{{ strtoupper($cert->category) }} · {{ $cert->year }}</p>
            <h3 class="theme-heading font-semibold text-sm">{{ $cert->title }}</h3>
          </div>
          <p class="font-mono text-[11px] theme-body">{{ $cert->issuer }}</p>
        </div>
        @endforeach
      </div>
    </section>

    <!-- 05. CONTACT -->
    <section id="contact" class="py-28 text-center max-w-xl mx-auto gs-reveal">
      <p class="font-mono theme-accent text-sm mb-3">05. What's Next?</p>
      <h2 class="text-4xl md:text-5xl font-bold theme-heading mb-5" x-text="lang === 'en' ? 'Get In Touch' : 'Mari Berdiskusi'"></h2>
      <p class="theme-body text-base leading-relaxed mb-9" x-text="lang === 'en' ? 'I am currently open to full-time roles, internships, and web or mobile engineering collaborations. Feel free to reach out through any of the channels below:' : 'Saya terbuka untuk peluang kerja Full-time, Magang, maupun kolaborasi pengembangan sistem Web & Mobile. Silakan hubungi saya melalui kanal berikut:'"></p>
      <div class="flex flex-wrap justify-center gap-3 font-mono text-sm">
        <a href="mailto:muhnurulmustofa@gmail.com" class="px-6 py-3.5 rounded font-semibold theme-accent-bg transition-all" style="color: var(--bg-main);" x-text="lang === 'en' ? 'Send Email' : 'Kirim Email'"></a>
        <a href="https://wa.me/6282228035426" target="_blank" class="px-6 py-3.5 rounded border theme-border-accent theme-accent theme-accent-soft hover:opacity-90 transition-all">WhatsApp</a>
        <a href="https://linkedin.com/in/muhammad-nurul-mustofa/" target="_blank" class="px-6 py-3.5 rounded border theme-card theme-heading hover:opacity-80 transition-all">LinkedIn</a>
      </div>
    </section>
  </main>

  <footer class="py-8 text-center font-mono text-xs theme-body border-t" style="border-color: var(--border-card);">
    Designed &amp; Built by <span class="theme-accent">Muhammad Nurul Mustofa</span> · 2026
  </footer>

  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
  <script src="https://unpkg.com/lucide@latest"></script>
  <script src="https://unpkg.com/lenis@1.1.13/dist/lenis.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
  <script src="https://unpkg.com/typed.js@2.1.0/dist/typed.umd.js"></script>
  <script>
    lucide.createIcons();
    const spotlight = document.getElementById('spotlight');
    window.addEventListener('mousemove', (e) => {
      spotlight.style.background = `radial-gradient(600px at ${e.clientX}px ${e.clientY}px, rgba(100, 255, 218, 0.07), transparent 80%)`;
    });
    const lenis = new Lenis({ duration: 0.9, easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)), smoothWheel: true });
    lenis.on('scroll', ScrollTrigger.update);
    gsap.ticker.add((time) => lenis.raf(time * 1000));
    gsap.ticker.lagSmoothing(0);
    new Typed('#typed-role', {
      strings: ['scalable web applications.', 'clean backend architectures.', 'cross-platform mobile apps.', 'reliable enterprise systems.'],
      typeSpeed: 45, backSpeed: 28, backDelay: 1800, loop: true,
    });
    const tl = gsap.timeline();
    tl.from('#preloader-logo', { scale: 0.75, opacity: 0, duration: 0.45, ease: 'back.out(1.7)' })
      .to('#preloader', { yPercent: -100, duration: 0.5, delay: 0.55, ease: 'power4.inOut', onComplete: () => document.getElementById('preloader').remove() })
      .from('.hero-stagger', { y: 20, opacity: 0, duration: 0.55, stagger: 0.08, ease: 'power3.out' }, '-=0.15');
    gsap.registerPlugin(ScrollTrigger);
    gsap.utils.toArray('.gs-reveal').forEach((sec) => {
      gsap.from(sec, { y: 28, opacity: 0, duration: 0.7, ease: 'power3.out', scrollTrigger: { trigger: sec, start: 'top 86%', once: true } });
    });
  </script>
</body>
</html>
