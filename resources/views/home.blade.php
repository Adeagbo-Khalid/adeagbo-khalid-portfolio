@extends('layouts.app')

@section('content')

    @php
        $tools = [
            ['name' => 'Laravel', 'icon' => 'laravel', 'color' => 'FF2D20'],
            ['name' => 'PHP', 'icon' => 'php', 'color' => '777BB4'],
            ['name' => 'MySQL', 'icon' => 'mysql', 'color' => '4479A1'],
            ['name' => 'Git', 'icon' => 'git', 'color' => 'F05032'],
            ['name' => 'GitHub', 'icon' => 'github', 'color' => '181717'],
            ['name' => 'VS Code', 'icon' => 'vscode', 'color' => null],
            ['name' => 'Figma', 'icon' => 'figma', 'color' => 'F24E1E'],
            ['name' => 'Docker', 'icon' => 'docker', 'color' => '2496ED'],
            ['name' => 'Vercel', 'icon' => 'vercel', 'color' => '000000'],
            ['name' => 'Render', 'icon' => 'render', 'color' => '000000'],
            ['name' => 'Vite', 'icon' => 'vite', 'color' => '646CFF'],
            ['name' => 'Tailwind CSS', 'icon' => 'tailwindcss', 'color' => '06B6D4'],
            ['name' => 'Livewire', 'icon' => 'livewire', 'color' => 'FB70A9'],
            ['name' => 'CapCut', 'icon' => 'capcut-local', 'color' => null],
        ];

        $projects = [
            [
                'name' => 'Daorader AI',
                'image' => 'daorader',
                'desc' => 'A recommendation engine that collects opportunities from DAOs and Web3 communities and sorts them for each user.',
                'tags' => ['Node.js', 'Web3'],
                'live' => 'https://dao-radar-ai.onrender.com',
                'github' => 'https://github.com/Adeagbo-Khalid/dao-radar-ai',
            ],
            [
                'name' => 'Client Portfolio Site',
                'image' => 'client-portfolio',
                'desc' => 'A one-page portfolio I built for a collaborator, designed to be fast and easy to read on phones.',
                'tags' => ['Laravel', 'Client Work'],
                'live' => 'https://nofiu-portfolio.vercel.app/',
                'github' => null,
            ],
            [
                'name' => 'RewriteAI',
                'image' => 'rewriteai',
                'desc' => 'A writing tool that rewrites text, fixes grammar, changes tone, and summarizes long passages.',
                'tags' => ['JavaScript', 'OpenRouter', 'LanguageTool'],
                'live' => 'https://rewrite-ai-nooi.onrender.com',
                'github' => null,
            ],
            [
                'name' => 'AlegeOfficial Platform',
                'image' => 'alegeofficial',
                'desc' => 'A website for a Web3 creator, covering his background, services, case studies, and a contact section.',
                'tags' => ['Web3', 'Client Work'],
                'live' => 'https://my-project-ms3v.onrender.com',
                'github' => null,
            ],
            [
                'name' => 'TinyHop',
                'image' => 'tinyhop',
                'desc' => 'A URL shortener that turns long links into short ones you can share.',
                'tags' => ['Laravel', 'URL Shortener'],
                'live' => 'https://tinyhop-64nx.onrender.com',
                'github' => null,
            ],
        ];

        $designs = [
            [
                'title' => 'Bolarinwa Couture',
                'subtitle' => 'Fashion flyer',
                'desc' => 'A service flyer for a tailoring and fashion business in Lagos, listing its services and sample outfits.',
                'image' => 'bolarinwa.jpeg',
            ],
            [
                'title' => 'Kassy Jewelry',
                'subtitle' => 'End of the year sales flyer',
                'desc' => 'A sales flyer for a jewelry store, promoting a December sale with free gifts on qualifying orders.',
                'image' => 'kassy.jpeg',
            ],
        ];

        $services = [
            ['title' => 'Laravel Web Applications', 'desc' => 'Internal tools, dashboards, and web apps built on Laravel, tested before handover.'],
            ['title' => 'Web3 Tools', 'desc' => 'Discovery and dashboard tools for DAOs and blockchain communities, like Daorader AI.'],
            ['title' => 'AI Features', 'desc' => 'Small AI features that do one job well, like the writing engine behind RewriteAI.'],
            ['title' => 'Portfolio and Business Sites', 'desc' => 'Fast, clean websites for individuals and small businesses.'],
            ['title' => 'Video Creation', 'desc' => 'Short videos for social media and brands, edited in CapCut.'],
            ['title' => 'Graphic Design', 'desc' => 'Clean visuals for projects and social content, made in Figma and Canva.'],
            ['title' => 'Biology Tutoring', 'desc' => 'Science tutoring that uses visual tools to make hard topics easier to picture.'],
        ];

        $count = count($tools);
    @endphp

    {{-- HERO: photo centered, tools orbit it, everything scatters on scroll --}}
    <section id="top" class="relative min-h-screen flex flex-col items-center justify-center px-6 py-24 overflow-hidden">

        <div id="orbit" class="relative w-[min(92vw,520px)] aspect-square">

            <div id="hero-photo" class="absolute w-44 h-44 md:w-56 md:h-56 rounded-full overflow-hidden z-10 border border-white/15"
                 style="left: 50%; top: 50%; transform: translate(-50%, -50%);">
                @if (file_exists(public_path('images/khalid.jpg')))
                    <img src="{{ asset('images/khalid.jpg') }}" alt="Adeagbo Khalid A." class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full bg-surface flex items-center justify-center">
                        <span class="font-display font-bold text-5xl text-text">AK</span>
                    </div>
                @endif
            </div>

            @foreach ($tools as $i => $tool)
                @php
                    $angle = deg2rad(($i / $count) * 360 - 90);
                    $x = 50 + 44 * cos($angle);
                    $y = 50 + 44 * sin($angle);
                @endphp
                <div class="orbit-item absolute w-12 h-12 md:w-16 md:h-16 rounded-2xl bg-white flex items-center justify-center p-2.5"
                     style="left: {{ number_format($x, 2) }}%; top: {{ number_format($y, 2) }}%; transform: translate(-50%, -50%);"
                     data-dx="{{ cos($angle) }}"
                     data-dy="{{ sin($angle) }}"
                     title="{{ $tool['name'] }}">

                    @if ($tool['icon'] === 'vscode')
                        <svg viewBox="0 0 24 24" class="max-w-full max-h-full" aria-label="VS Code" role="img">
                            <path fill="#007ACC" d="M23.15 2.587L18.21.21a1.494 1.494 0 0 0-1.705.29l-9.46 8.63-4.12-3.128a.999.999 0 0 0-1.276.057L.327 7.261A1 1 0 0 0 .326 8.74L3.899 12 .326 15.26a1 1 0 0 0 .001 1.479L1.65 17.94a.999.999 0 0 0 1.276.057l4.12-3.128 9.46 8.63a1.492 1.492 0 0 0 1.704.29l4.942-2.377A1.5 1.5 0 0 0 24 20.06V3.939a1.5 1.5 0 0 0-.85-1.352zm-5.146 14.861L10.826 12l7.178-5.448v10.896z"/>
                        </svg>
                    @elseif ($tool['icon'] === 'capcut-local')
                        <img src="{{ asset('images/tools/capcut.png') }}" alt="CapCut" class="max-w-full max-h-full">
                    @else
                        <img src="https://cdn.simpleicons.org/{{ $tool['icon'] }}/{{ $tool['color'] }}" alt="{{ $tool['name'] }}" class="max-w-full max-h-full" onerror="this.style.display='none'">
                    @endif
                </div>
            @endforeach

        </div>

        <div id="hero-text" class="relative z-20 text-center mt-10">
            <p class="text-sm text-muted tracking-wide mb-3">Full-Stack Laravel Developer</p>
            <h1 class="font-display font-bold text-4xl md:text-6xl leading-tight">Adeagbo Khalid A.</h1>
            <p class="text-muted mt-4 text-base md:text-lg">Problem Solver &middot; Builder &middot; Lifelong Learner</p>
            <div class="flex flex-wrap justify-center gap-4 mt-8">
                <a href="#projects" class="px-7 py-3.5 bg-accent text-ink font-semibold rounded-full hover:opacity-90 transition">See my work</a>
                <a href="#contact" class="px-7 py-3.5 border border-white/20 text-text font-semibold rounded-full hover:border-accent transition">Get in touch</a>
            </div>
        </div>

    </section>

    {{-- ABOUT --}}
    <section id="about" class="px-6 md:px-16 py-28 border-t border-white/10">
        <div class="max-w-3xl mx-auto md:mx-0">
            <h2 class="font-display font-bold text-3xl md:text-4xl mb-8">Who I am</h2>

            <p class="text-text text-lg leading-relaxed mb-6">
                I'm Khalid, a graduate of Biology Education from the University of Nigeria, Nsukka. Teaching taught me how to explain hard ideas clearly, and I've carried that into software.
            </p>
            <p class="text-muted text-base leading-relaxed mb-6">
                Today I'm a full-stack developer who builds with Laravel and PHP. I'm a Junior Software Developer Intern at Peldarg Consulting, where I help build, test, and document web applications. My recent projects include a Web3 recommendation engine, an AI writing tool, and a URL shortener.
            </p>
            <p class="text-muted text-base leading-relaxed mb-10">
                Outside of code, I create videos and graphics for clients and tutor students using educational technology tools.
            </p>

            <div class="border border-white/10 rounded-2xl p-6">
                <p class="text-xs font-mono text-accent mb-2">EDUCATION</p>
                <h3 class="font-display font-semibold text-lg mb-1">B.Sc. (Education) in Biology</h3>
                <p class="text-sm text-muted">University of Nigeria, Nsukka. Graduated 2026.</p>
            </div>
        </div>
    </section>

    {{-- SKILLS --}}
    <section id="skills" class="px-6 md:px-16 py-28 border-t border-white/10">
        <div class="max-w-4xl mx-auto md:mx-0">
            <h2 class="font-display font-bold text-3xl md:text-4xl mb-12">Tools I work with</h2>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                @foreach ($tools as $tool)
                    <div class="border border-white/10 rounded-xl p-5 flex flex-col items-center gap-3 text-center hover:border-accent/60 transition">
                        <span class="text-sm font-medium text-text">{{ $tool['name'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- PROJECTS --}}
    <section id="projects" class="px-6 md:px-16 py-28 border-t border-white/10">
        <div class="max-w-5xl mx-auto md:mx-0">
            <h2 class="font-display font-bold text-3xl md:text-4xl mb-12">Selected work</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach ($projects as $project)
                    @php
                        $imagePath = 'images/projects/' . $project['image'] . '.png';
                        $hasImage = file_exists(public_path($imagePath));
                    @endphp

                    <div class="border border-white/10 rounded-2xl overflow-hidden hover:border-accent/50 transition flex flex-col">
                        <div class="h-44 overflow-hidden bg-surface">
                            @if ($hasImage)
                                <img src="{{ asset($imagePath) }}" alt="{{ $project['name'] }} screenshot" loading="lazy" class="w-full h-full object-cover object-top">
                            @else
                                <div class="w-full h-full flex items-center justify-center px-6">
                                    <span class="font-display font-semibold text-xl text-muted text-center">{{ $project['name'] }}</span>
                                </div>
                            @endif
                        </div>

                        <div class="p-6 flex flex-col flex-1">
                            <h3 class="font-display font-semibold text-xl mb-2">{{ $project['name'] }}</h3>
                            <p class="text-muted text-sm leading-relaxed mb-4">{{ $project['desc'] }}</p>

                            <div class="flex flex-wrap gap-2 mb-5">
                                @foreach ($project['tags'] as $tag)
                                    <span class="text-[11px] font-mono px-2.5 py-1 rounded-full border border-white/10 text-muted">{{ $tag }}</span>
                                @endforeach
                            </div>

                            <div class="flex items-center gap-5 text-sm font-medium mt-auto">
                                <a href="{{ $project['live'] }}" target="_blank" rel="noopener" class="text-accent hover:underline">Live demo &rarr;</a>
                                @if ($project['github'])
                                    <a href="{{ $project['github'] }}" target="_blank" rel="noopener" class="text-muted hover:text-text transition">GitHub</a>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- DESIGN --}}
    <section id="design" class="px-6 md:px-16 py-28 border-t border-white/10">
        <div class="max-w-5xl mx-auto md:mx-0">
            <h2 class="font-display font-bold text-3xl md:text-4xl mb-4">Design work</h2>
            <p class="text-muted mb-12 max-w-2xl">Flyers and promotional graphics I designed for clients.</p>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                @foreach ($designs as $design)
                    <div class="border border-white/10 rounded-2xl overflow-hidden hover:border-accent/50 transition flex flex-col">
                        <div class="bg-surface flex items-center justify-center p-4">
                            <img src="{{ asset('images/design/' . $design['image']) }}" alt="{{ $design['title'] }}: {{ $design['subtitle'] }}" loading="lazy" class="w-full h-auto rounded-lg">
                        </div>

                        <div class="p-6 flex flex-col flex-1">
                            <div class="flex items-center gap-3 mb-2">
                                <span class="text-[11px] font-mono px-2.5 py-1 rounded-full border border-accent/40 text-accent">Client work</span>
                            </div>
                            <h3 class="font-display font-semibold text-xl mb-1">{{ $design['title'] }}</h3>
                            <p class="text-sm text-text mb-3">{{ $design['subtitle'] }}</p>
                            <p class="text-muted text-sm leading-relaxed">{{ $design['desc'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- SERVICES --}}
    <section id="services" class="px-6 md:px-16 py-28 border-t border-white/10">
        <div class="max-w-5xl mx-auto md:mx-0">
            <h2 class="font-display font-bold text-3xl md:text-4xl mb-12">What I can do for you</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                @foreach ($services as $service)
                    <div class="border border-white/10 rounded-xl p-6 hover:border-accent/50 transition">
                        <h3 class="font-display font-semibold mb-2">{{ $service['title'] }}</h3>
                        <p class="text-muted text-sm leading-relaxed">{{ $service['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- EXPERIENCE --}}
    <section id="experience" class="px-6 md:px-16 py-28 border-t border-white/10">
        <div class="max-w-3xl mx-auto md:mx-0">
            <h2 class="font-display font-bold text-3xl md:text-4xl mb-12">Where I've worked</h2>
            <div class="relative border-l border-white/10 pl-8 space-y-12">
                <div class="relative">
                    <span class="absolute -left-[37px] top-1.5 w-3 h-3 rounded-full bg-accent"></span>
                    <p class="text-xs font-mono text-muted mb-1">2026 &ndash; Present</p>
                    <h3 class="font-display font-semibold text-lg mb-1">Junior Software Developer Intern</h3>
                    <p class="text-sm text-muted mb-2">Peldarg Consulting Ltd</p>
                    <p class="text-muted text-sm leading-relaxed">Helping build, test, and document web applications, and taking part in QA.</p>
                </div>
                <div class="relative">
                    <span class="absolute -left-[37px] top-1.5 w-3 h-3 rounded-full bg-white/40"></span>
                    <p class="text-xs font-mono text-muted mb-1">2024 &ndash; 2025</p>
                    <h3 class="font-display font-semibold text-lg mb-1">Campus Ambassador</h3>
                    <p class="text-sm text-muted mb-2">HAUTHUB</p>
                    <p class="text-muted text-sm leading-relaxed">Promoted tech training and career development to students on campus.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- CONTACT --}}
    <section id="contact" class="px-6 md:px-16 py-28 border-t border-white/10">
        <div class="max-w-2xl mx-auto md:mx-0">
            <h2 class="font-display font-bold text-3xl md:text-4xl mb-6">Have a project? Let's talk.</h2>
            <p class="text-muted mb-10">WhatsApp is the fastest way to reach me. Email works too.</p>

            <div class="border border-white/10 rounded-2xl p-8 mb-6">
                <p class="text-xs font-mono text-muted mb-2">WHATSAPP</p>
                <p class="text-lg md:text-xl font-medium text-text mb-6">+234 915 950 4236</p>
                <a href="https://wa.me/2349159504236?text=Hi%20Khalid%2C%20I%27d%20like%20to%20discuss%20a%20project." target="_blank" rel="noopener" class="inline-block px-7 py-3.5 bg-accent text-ink font-semibold rounded-full hover:opacity-90 transition">Chat on WhatsApp</a>
            </div>

            <div class="border border-white/10 rounded-2xl p-6 mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <p class="text-xs font-mono text-muted mb-1">EMAIL</p>
                    <p class="text-text break-all">adeagboadedolapo121@gmail.com</p>
                </div>
                <a href="mailto:adeagboadedolapo121@gmail.com" class="inline-block px-6 py-3 border border-white/20 text-text font-semibold rounded-full hover:border-accent transition text-center">Send email</a>
            </div>

            <div class="flex flex-wrap gap-4 text-sm font-medium">
                <a href="https://x.com/Mallam_Khalid" target="_blank" rel="noopener" class="border border-white/10 rounded-full px-5 py-2.5 text-text hover:border-accent transition">X (Twitter)</a>
                <a href="https://linkedin.com/in/adeagbo-adedolapo-2a49aa310" target="_blank" rel="noopener" class="border border-white/10 rounded-full px-5 py-2.5 text-text hover:border-accent transition">LinkedIn</a>
                <a href="https://github.com/Adeagbo-Khalid" target="_blank" rel="noopener" class="border border-white/10 rounded-full px-5 py-2.5 text-text hover:border-accent transition">GitHub</a>
            </div>
        </div>
    </section>

    <footer class="px-6 md:px-16 py-10 border-t border-white/10">
        <div class="max-w-5xl mx-auto md:mx-0 flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
            <p class="font-display font-semibold">Adeagbo Khalid A.</p>
            <p class="text-sm text-muted">Full-Stack Laravel Developer</p>
            <p class="text-sm text-muted">&copy; {{ date('Y') }}</p>
        </div>
    </footer>

    {{-- Scatter the ring and fade the intro as the visitor scrolls --}}
    <script>
        (function () {
            var items = document.querySelectorAll('.orbit-item');
            var text = document.getElementById('hero-text');
            var photo = document.getElementById('hero-photo');
            var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            if (!items.length || reduce) { return; }

            function update() {
                var range = window.innerHeight * 0.9;
                var p = Math.min(Math.max(window.scrollY / range, 0), 1);

                items.forEach(function (el) {
                    var dx = parseFloat(el.dataset.dx);
                    var dy = parseFloat(el.dataset.dy);
                    var dist = p * 340;
                    el.style.transform = 'translate(calc(-50% + ' + (dx * dist) + 'px), calc(-50% + ' + (dy * dist) + 'px)) scale(' + (1 - p * 0.3) + ')';
                    el.style.opacity = String(1 - p);
                });

                if (photo) { photo.style.transform = 'translate(-50%, -50%) scale(' + (1 - p * 0.2) + ')'; }
                if (text) { text.style.opacity = String(1 - p * 1.6); }
            }

            window.addEventListener('scroll', update, { passive: true });
            update();
        })();
    </script>

@endsection
