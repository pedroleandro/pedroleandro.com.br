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

<!-- Slides -->
<div class="slides-wrapper" id="slides">

    <section class="slide flex items-center justify-center px-10" aria-label="Quem sou eu">
        <div class="max-w-2xl">
            <p class="text-sm uppercase tracking-[0.2em] text-orange-500 mb-4">01 — Quem sou</p>
            <h1 class="text-4xl md:text-7xl font-bold mb-6">Pedro Leandro</h1>
            <p class="text-xl text-white/60 font-light leading-relaxed">
                Sou desenvolvedor web com mais de 7 anos de experiência.
                Crio sites e sistemas que ajudam você a alcançar resultados ainda maiores.
            </p>
        </div>
    </section>

    <section class="slide flex items-center justify-center px-10" aria-label="Trajetória">
        <div class="max-w-2xl">
            <p class="text-sm uppercase tracking-[0.2em] text-orange-500 mb-4">02 — Trajetória</p>
            <h2 class="text-4xl md:text-5xl font-bold mb-8">De onde vim</h2>
            <p class="text-lg text-white/60 font-light leading-relaxed">
                Trabalhei em empresas como CredVip, Quero Meus Direitos, eÓtica, Noronha, UniFacema e outras
                criando e integrando sistemas, gerando resultados e resolvendo problemas reais com tecnologia.
                Cada projeto me tornou um profissional melhor.
            </p>
        </div>
    </section>

    <section class="slide flex items-center justify-center px-10" aria-label="Habilidades">
        <div class="max-w-2xl">
            <p class="text-sm uppercase tracking-[0.2em] text-orange-500 mb-4">03 — O que faço</p>
            <h2 class="text-4xl md:text-5xl font-bold mb-8">Habilidades</h2>
            <p class="text-lg text-white/60 font-light leading-relaxed">
                Criação de sites · Sistemas Web · Aplicativos ·
                Integração entre sistemas · Banco de dados
            </p>
        </div>
    </section>

    <section class="slide flex items-center justify-center px-10" aria-label="Valores">
        <div class="max-w-2xl">
            <p class="text-sm uppercase tracking-[0.2em] text-orange-500 mb-4">04 — No que acredito</p>
            <h2 class="text-4xl md:text-5xl font-bold mb-8">Valores</h2>
            <p class="text-lg text-white/60 font-light leading-relaxed">
                Acredito que tecnologia só faz sentido quando serve às pessoas.
                Por isso ensino e programo da mesma forma — com clareza,
                simplicidade e respeito por quem está do outro lado.
            </p>
        </div>
    </section>

</div>

<!-- Links inferiores esquerdo — mesmo padrão da home -->
<div class="fixed bottom-8 left-8 z-50 flex items-center gap-2 text-white">
    <a href="<?= url('/') ?>"
       class="text-sm font-medium italic px-2 py-0.5 rounded
              underline underline-offset-4 decoration-white/60
              hover:no-underline hover:bg-orange-500 hover:text-white
              transition-all duration-300 ease-in-out">
        Pedro
    </a>
    <span class="text-white/40">,</span>
    <a href="<?= url('/projetos') ?>"
       class="text-sm font-medium italic px-2 py-0.5 rounded
              underline underline-offset-4 decoration-white/60
              hover:no-underline hover:bg-orange-500 hover:text-white
              transition-all duration-300 ease-in-out">
        Projetos
    </a>
</div>

<!-- Pontos indicadores -->
<div class="fixed bottom-8 left-1/2 -translate-x-1/2 z-50 flex gap-3">
    <button class="slide-dot w-1.5 h-1.5 rounded-full bg-white transition-all duration-300" data-index="0"
            aria-label="Slide 1"></button>
    <button class="slide-dot w-1.5 h-1.5 rounded-full bg-white/30 transition-all duration-300" data-index="1"
            aria-label="Slide 2"></button>
    <button class="slide-dot w-1.5 h-1.5 rounded-full bg-white/30 transition-all duration-300" data-index="2"
            aria-label="Slide 3"></button>
    <button class="slide-dot w-1.5 h-1.5 rounded-full bg-white/30 transition-all duration-300" data-index="3"
            aria-label="Slide 4"></button>
</div>

<!-- Botão voltar -->
<button id="prev-slide"
        class="fixed left-8 top-1/2 -translate-y-1/2 z-50 w-12 h-12
               flex items-center justify-center
               border border-white/20 rounded-full
               hover:bg-white/10 transition-all duration-300"
        aria-label="Slide anterior">
    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 19l-7-7 7-7"/>
    </svg>
</button>

<!-- Botão avançar -->
<button id="next-slide"
        class="fixed right-8 top-1/2 -translate-y-1/2 z-50 w-12 h-12
               flex items-center justify-center
               border border-white/20 rounded-full
               hover:bg-white/10 transition-all duration-300"
        aria-label="Próximo slide">
    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5l7 7-7 7"/>
    </svg>
</button>

<script src="<?= assets('/js/about.js') ?>"></script>

</body>
</html>