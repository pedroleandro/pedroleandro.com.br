<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? "About | Pedro Leandro" ?></title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="<?= assets('/css/about.css') ?>">
</head>
<body class="bg-black text-white">

<header class="fixed top-0 left-0 right-0 z-50 bg-black/80 backdrop-blur-sm">
    <nav class="max-w-6xl mx-auto px-6 flex items-center justify-between h-16">

        <a href="<?= url('/') ?>"
           class="text-white font-semibold text-lg tracking-wide hover:opacity-75 transition-opacity">
            Pedro Leandro
        </a>

        <ul class="flex items-center gap-2 list-none">
            <li><a href="<?= url('/') ?>"
                   class="px-3 py-2 rounded text-white text-sm hover:bg-white/10 transition-colors">Home</a></li>
            <li><a href="<?= url('/sobre') ?>"
                   class="px-3 py-2 rounded text-white text-sm hover:bg-white/10 transition-colors" aria-current="page">Sobre</a>
            </li>
            <li><a href="<?= url('/projetos') ?>"
                   class="px-3 py-2 rounded text-white text-sm hover:bg-white/10 transition-colors">Projetos</a></li>
            <li><a href="<?= url('/experiencias') ?>"
                   class="px-3 py-2 rounded text-white text-sm hover:bg-white/10 transition-colors">Experiências</a>
            </li>
            <li><a href="<?= url('/contato') ?>"
                   class="px-3 py-2 rounded text-white text-sm hover:bg-white/10 transition-colors">Contato</a></li>
        </ul>

    </nav>
</header>

<div class="slides-wrapper" id="slides">

    <section class="slide flex items-center justify-center px-10" aria-label="Quem sou eu">
        <div class="max-w-2xl text-center">
            <p class="text-sm uppercase tracking-[0.2em] text-orange-500 mb-4">Quem sou eu</p>
            <h1 class="text-5xl md:text-7xl font-bold mb-6">Pedro Leandro</h1>
            <p class="text-xl text-white/60 font-light text-justify">Sou desenvolvedor web com mais de 7 anos de
                experiência. Crio sites e sistemas que ajudam você a alcançar resultados ainda maiores.</p>
        </div>
    </section>

    <section class="slide flex items-center justify-center px-10" aria-label="Trajetória">
        <div class="max-w-2xl">
            <p class="text-sm uppercase tracking-[0.2em] text-orange-500 mb-4">Trajetória</p>
            <h2 class="text-4xl md:text-5xl font-bold mb-8">De onde vim</h2>
            <p class="text-lg text-white/60 font-light leading-relaxed text-justify">
                Trabalhei em empresas como CredVip, Quero Meus Direitos, eÓtica, Noronha, UniFacema e outras criando e
                integrando sistemas, gerando resultados, facilitando processos e
                resolvendo problemas reais com tecnologia. Cada projeto me tornou um profissional melhor.
            </p>
        </div>
    </section>

    <section class="slide flex items-center justify-center px-10" aria-label="Habilidades">
        <div class="max-w-2xl">
            <p class="text-sm uppercase tracking-[0.2em] text-orange-500 mb-4">Habilidades</p>
            <h2 class="text-4xl md:text-5xl font-bold mb-8">O que faço</h2>
            <p class="text-lg text-white/60 font-light leading-relaxed text-justify">
                Criação de sites · Sistemas Web · Aplicativos · Integração entre sistemas · Banco de dados
            </p>
        </div>
    </section>

    <section class="slide flex items-center justify-center px-10" aria-label="Valores">
        <div class="max-w-2xl text-center">
            <p class="text-sm uppercase tracking-[0.2em] text-orange-500 mb-4">Valores</p>
            <h2 class="text-4xl md:text-5xl font-bold mb-8">No que acredito</h2>
            <p class="text-lg text-white/60 font-light leading-relaxed text-justify">
                Acredito que tecnologia só faz sentido quando serve às pessoas. Por isso ensino e programo da mesma
                forma — com clareza, simplicidade e respeito por quem está do outro lado.
            </p>
        </div>
    </section>

</div>

<!-- Pontos indicadores -->
<div class="fixed bottom-8 left-1/2 -translate-x-1/2 z-50 flex gap-3">
    <button class="slide-dot w-2 h-2 rounded-full bg-white transition-all duration-300" data-index="0"
            aria-label="Slide 1"></button>
    <button class="slide-dot w-2 h-2 rounded-full bg-white/30 transition-all duration-300" data-index="1"
            aria-label="Slide 2"></button>
    <button class="slide-dot w-2 h-2 rounded-full bg-white/30 transition-all duration-300" data-index="2"
            aria-label="Slide 3"></button>
    <button class="slide-dot w-2 h-2 rounded-full bg-white/30 transition-all duration-300" data-index="3"
            aria-label="Slide 4"></button>
</div>

<!-- Botão voltar -->
<button id="prev-slide"
        class="fixed left-8 top-1/2 -translate-y-1/2 z-50 w-12 h-12 flex items-center justify-center border border-white/20 rounded-full hover:bg-white/10 transition-all duration-300"
        aria-label="Slide anterior">
    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 19l-7-7 7-7"/>
    </svg>
</button>

<!-- Botão avançar -->
<button id="next-slide"
        class="fixed right-8 top-1/2 -translate-y-1/2 z-50 w-12 h-12 flex items-center justify-center border border-white/20 rounded-full hover:bg-white/10 transition-all duration-300"
        aria-label="Próximo slide">
    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5l7 7-7 7"/>
    </svg>
</button>

<script src="<?= assets('/js/about.js') ?>"></script>

</body>
</html>