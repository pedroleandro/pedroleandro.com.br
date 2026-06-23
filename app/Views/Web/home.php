<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title><?= $title ?? "Home | Pedro Leandro" ?></title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-black text-white overflow-hidden">

<main id="main-content">

    <section class="relative w-full h-screen" aria-label="Hero">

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

        <!-- Overlay -->
        <div class="absolute inset-0 bg-black/60"></div>

        <!-- Nome no topo esquerdo -->
        <div class="absolute top-8 left-8 z-10">
            <h1 class="font-black uppercase leading-none tracking-tight text-white"
                style="font-size: clamp(3rem, 8vw, 1rem); line-height: 0.9;">
                Pedro
            </h1>
            <div class="border-b-2 border-white w-full mt-2 mb-3"></div>
            <div class="text-xs uppercase tracking-[0.15em] text-white/80 leading-relaxed">
                <p>Desenvolvedor Web</p>
            </div>
        </div>

        <!-- CTA centralizado -->
        <div class="absolute inset-0 z-10 flex flex-col items-center justify-center text-center px-6">
            <h2 class="text-4xl sm:text-5xl md:text-6xl lg:text-7xl font-bold leading-tight mb-6 max-w-4xl">
                Ideias que viram<br>
                <span class="text-orange-500">realidade.</span>
            </h2>
            <p class="text-lg sm:text-xl text-white/70 font-light max-w-xl mb-10">
                Desenvolvimento web sob medida para o seu negócio.
            </p>
            <a href="<?= url('/contato') ?>"
               class="px-8 py-4 bg-orange-500 hover:bg-orange-600 text-white text-sm uppercase tracking-[0.15em] font-medium transition-colors duration-200 rounded">
                Entrar em Contato
            </a>
        </div>

        <!-- Links inferiores esquerdo — estilo Patrick Heng -->
        <div class="absolute bottom-8 left-8 z-10 flex items-center gap-2 text-white">
            <a href="<?= url('/projetos') ?>"
               class="text-sm font-medium italic px-2 py-0.5
                      underline underline-offset-4 decoration-white/60
                      hover:no-underline hover:bg-orange-500 hover:text-white
                      transition-all duration-300 ease-in-out rounded">
                Projetos
            </a>
            <span class="text-white/40">,</span>
            <a href="<?= url('/sobre') ?>"
               class="text-sm font-medium italic px-2 py-0.5
                      underline underline-offset-4 decoration-white/60
                      hover:no-underline hover:bg-orange-500 hover:text-white
                      transition-all duration-300 ease-in-out rounded">
                Sobre
            </a>
        </div>

        <!-- Indicadores do carrossel -->
        <div class="absolute bottom-8 left-1/2 -translate-x-1/2 z-10 flex gap-3">
            <button class="carousel-dot w-1.5 h-1.5 rounded-full bg-white transition-all duration-300" data-index="0"
                    aria-label="Vídeo 1"></button>
            <button class="carousel-dot w-1.5 h-1.5 rounded-full bg-white/40 transition-all duration-300" data-index="1"
                    aria-label="Vídeo 2"></button>
            <button class="carousel-dot w-1.5 h-1.5 rounded-full bg-white/40 transition-all duration-300" data-index="2"
                    aria-label="Vídeo 3"></button>
        </div>

    </section>

</main>

<script src="<?= assets('/js/carousel.js') ?>"></script>

</body>
</html>