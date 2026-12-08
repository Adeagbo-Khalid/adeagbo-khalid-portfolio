<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#0B0B0C">

    <title>@yield('title', 'Adeagbo Khalid A. | Full-Stack Laravel Developer')</title>
    <meta name="description" content="@yield('description', 'Full-stack Laravel developer building web applications, AI-powered tools, and Web3 platforms.')">

    <meta property="og:type" content="website">
    <meta property="og:title" content="@yield('title', 'Adeagbo Khalid A. | Full-Stack Laravel Developer')">
    <meta property="og:description" content="@yield('description', 'Full-stack Laravel developer building web applications, AI-powered tools, and Web3 platforms.')">
    <meta property="og:url" content="{{ url('/') }}">
    <meta name="twitter:card" content="summary">

    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='14' fill='%230B0B0C'/%3E%3Ctext x='32' y='45' font-family='Arial' font-size='38' font-weight='700' text-anchor='middle' fill='%23C8F169'%3EA%3C/text%3E%3C/svg%3E">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-ink text-text font-body antialiased">

    {{-- TOP BAR: fixed while scrolling --}}
    <header id="site-nav" class="fixed top-0 inset-x-0 z-50 transition-colors duration-300">
        <nav class="max-w-6xl mx-auto px-6 md:px-16 h-16 flex items-center justify-between">

            <a href="#top" class="font-display font-semibold text-sm tracking-wide">Adeagbo Khalid A.</a>

            <ul class="hidden lg:flex items-center gap-7 text-sm text-muted">
                <li><a href="#about" class="hover:text-text transition">About</a></li>
                <li><a href="#skills" class="hover:text-text transition">Skills</a></li>
                <li><a href="#projects" class="hover:text-text transition">Projects</a></li>
                <li><a href="#services" class="hover:text-text transition">Services</a></li>
                <li><a href="#experience" class="hover:text-text transition">Experience</a></li>
                <li><a href="#contact" class="hover:text-text transition">Contact</a></li>
            </ul>

            <a href="#contact" class="hidden md:inline-flex px-5 py-2 bg-accent text-ink text-sm font-semibold rounded-full hover:opacity-90 transition">Hire me</a>

            <button id="menu-btn" type="button" aria-label="Open menu" aria-expanded="false" class="lg:hidden p-2 text-text">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 12h16M4 17h16" />
                </svg>
            </button>

        </nav>

        <div id="mobile-menu" class="hidden lg:hidden">
            <div class="px-6 py-5 flex flex-col gap-4 text-sm nav-solid">
                <a href="#about" class="text-muted hover:text-text transition">About</a>
                <a href="#skills" class="text-muted hover:text-text transition">Skills</a>
                <a href="#projects" class="text-muted hover:text-text transition">Projects</a>
                <a href="#services" class="text-muted hover:text-text transition">Services</a>
                <a href="#experience" class="text-muted hover:text-text transition">Experience</a>
                <a href="#contact" class="text-muted hover:text-text transition">Contact</a>
                <a href="#contact" class="inline-flex justify-center px-5 py-2.5 bg-accent text-ink font-semibold rounded-full">Hire me</a>
            </div>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <script>
        (function () {
            var header = document.getElementById('site-nav');
            var btn = document.getElementById('menu-btn');
            var menu = document.getElementById('mobile-menu');

            function onScroll() {
                if (window.scrollY > 40) { header.classList.add('nav-solid'); }
                else { header.classList.remove('nav-solid'); }
            }
            window.addEventListener('scroll', onScroll, { passive: true });
            onScroll();

            btn.addEventListener('click', function () {
                var hidden = menu.classList.toggle('hidden');
                btn.setAttribute('aria-expanded', hidden ? 'false' : 'true');
            });
            menu.querySelectorAll('a').forEach(function (link) {
                link.addEventListener('click', function () {
                    menu.classList.add('hidden');
                    btn.setAttribute('aria-expanded', 'false');
                });
            });
        })();
    </script>

</body>
</html>
