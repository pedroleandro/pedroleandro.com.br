<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title><?= $title ?? "Home | Pedro Leandro" ?></title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-black text-white overflow-x-hidden">

<!-- ============================================================
     HEADER — transparente sobre o hero, sólido ao rolar
============================================================ -->
<header id="site-header" class="fixed top-0 left-0 right-0 z-50 transition-all duration-300">
    <nav class="max-w-6xl mx-auto px-6 flex items-center justify-between h-16">

        <a href="<?= url('/') ?>"
           class="text-white font-semibold text-lg tracking-wide hover:opacity-75 transition-opacity">
            Pedro Leandro
        </a>

        <ul class="flex items-center gap-2 list-none">
            <li><a href="<?= url('/') ?>"
                   class="px-3 py-2 rounded text-white text-sm hover:bg-white/10 transition-colors duration-150">Home</a>
            </li>
            <li><a href="<?= url('/sobre') ?>"
                   class="px-3 py-2 rounded text-white text-sm hover:bg-white/10 transition-colors duration-150">About</a>
            </li>
            <li><a href="<?= url('/projetos') ?>"
                   class="px-3 py-2 rounded text-white text-sm hover:bg-white/10 transition-colors duration-150">Projects</a>
            </li>
            <li><a href="<?= url('/experiencias') ?>"
                   class="px-3 py-2 rounded text-white text-sm hover:bg-white/10 transition-colors duration-150">Experience</a>
            </li>
            <li><a href="<?= url('/contato') ?>"
                   class="px-3 py-2 rounded text-white text-sm hover:bg-white/10 transition-colors duration-150">Contact</a>
            </li>
        </ul>

    </nav>
</header>

<main id="main-content">

    <section class="relative w-full h-screen overflow-hidden" aria-label="Hero">

        <!-- Vídeos do carrossel -->
        <div id="video-carousel" class="absolute inset-0">

            <video class="carousel-video absolute inset-0 w-full h-full object-cover opacity-100 transition-opacity duration-1000"
                   src="<?= assets('/videos/hero-1.mp4') ?>"
                   autoplay muted loop playsinline></video>

            <video class="carousel-video absolute inset-0 w-full h-full object-cover opacity-0 transition-opacity duration-1000"
                   src="<?= assets('/videos/hero-2.mp4') ?>"
                   muted loop playsinline></video>

            <video class="carousel-video absolute inset-0 w-full h-full object-cover opacity-0 transition-opacity duration-1000"
                   src="<?= assets('/videos/hero-3.mp4') ?>"
                   muted loop playsinline></video>

        </div>

        <!-- Overlay escuro sobre o vídeo -->
        <div class="absolute inset-0 bg-black/60"></div>

        <!-- Conteúdo central -->
        <div class="relative z-10 flex flex-col items-center justify-center h-full text-center px-6">

            <p class="text-sm uppercase tracking-[0.2em] text-white/60 mb-4">
                Desenvolvedor Web
            </p>

            <h1 class="text-4xl sm:text-5xl md:text-6xl lg:text-7xl font-bold leading-tight mb-6 max-w-4xl">
                Ideias que viram<br>
                <span class="text-orange-500">realidade.</span>
            </h1>

            <p class="text-lg sm:text-xl text-white/70 font-light max-w-xl mb-10">
                Desenvolvimento web sob medida para o seu negócio.
            </p>

            <a href="<?= url('/contato') ?>"
               class="px-8 py-4 bg-orange-500 hover:bg-orange-600 text-white text-sm uppercase tracking-[0.15em] font-medium transition-colors duration-200">
                Entrar em Contato
            </a>

        </div>

        <!-- Indicadores do carrossel -->
        <div class="absolute bottom-8 left-1/2 -translate-x-1/2 z-10 flex gap-3">
            <button class="carousel-dot w-2 h-2 rounded-full bg-white transition-all duration-300" data-index="0"
                    aria-label="Vídeo 1"></button>
            <button class="carousel-dot w-2 h-2 rounded-full bg-white/40 transition-all duration-300" data-index="1"
                    aria-label="Vídeo 2"></button>
            <button class="carousel-dot w-2 h-2 rounded-full bg-white/40 transition-all duration-300" data-index="2"
                    aria-label="Vídeo 3"></button>
        </div>

    </section>

</main>

<footer>
</footer>

<!-- ============================================================
     SCRIPTS
============================================================ -->
<script>
    // ----------------------------------------------------------
    // Header — fica transparente no topo, escuro ao rolar
    // ----------------------------------------------------------
    const header = document.getElementById('site-header')

    window.addEventListener('scroll', () => {
        if (window.scrollY > 50) {
            header.classList.add('bg-black/90', 'shadow-lg', 'backdrop-blur-sm')
        } else {
            header.classList.remove('bg-black/90', 'shadow-lg', 'backdrop-blur-sm')
        }
    })

    // ----------------------------------------------------------
    // Carrossel de vídeos — troca a cada 6 segundos
    // ----------------------------------------------------------
    const videos = document.querySelectorAll('.carousel-video')
    const dots = document.querySelectorAll('.carousel-dot')
    let current = 0

    function goToSlide(index) {
        // esconde o vídeo atual
        videos[current].classList.replace('opacity-100', 'opacity-0')
        videos[current].pause()

        dots[current].classList.replace('bg-white', 'bg-white/40')

        // mostra o próximo
        current = index
        videos[current].classList.replace('opacity-0', 'opacity-100')
        videos[current].play()

        dots[current].classList.replace('bg-white/40', 'bg-white')
    }

    // troca automática a cada 6 segundos
    setInterval(() => {
        const next = (current + 1) % videos.length
        goToSlide(next)
    }, 6000)

    // clique nos indicadores
    dots.forEach((dot) => {
        dot.addEventListener('click', () => {
            goToSlide(parseInt(dot.dataset.index))
        })
    })
</script>

</body>
</html>