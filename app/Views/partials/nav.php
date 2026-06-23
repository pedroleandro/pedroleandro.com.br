<?php
/**
 * Partial: nav.php
 * @var string $currentPath
 */

$navItems = [
    ['label' => 'Home',       'path' => '/'],
    ['label' => 'Sobre',      'path' => '/sobre'],
    ['label' => 'Projetos',   'path' => '/projetos'],
    ['label' => 'Experiência', 'path' => '/experiencias'],
    ['label' => 'Contato',    'path' => '/contato'],
];
?>

<header class="fixed top-0 left-0 right-0 z-50 flex justify-center pt-5 px-4 pointer-events-none">
    <div class="pointer-events-auto w-full max-w-2xl">

        <!-- Pílula principal -->
        <nav class="flex items-center justify-between gap-1
                    bg-black/80 border border-white/10 rounded-full
                    px-2 py-1.5 backdrop-blur-md"
             aria-label="Navegação principal">

            <a href="<?= url('/') ?>"
               class="text-white text-sm font-medium px-3 py-1.5 rounded-full
                      hover:bg-white/10 transition-colors duration-150 whitespace-nowrap">
                Pedro Leandro
            </a>

            <!-- Links — visíveis só em desktop -->
            <ul class="hidden md:flex items-center gap-1 list-none" role="list">
                <?php foreach ($navItems as $item):
                    $isActive = ($currentPath ?? '') === $item['path'];
                    ?>
                    <li>
                        <a href="<?= url($item['path']) ?>"
                           class="text-xs px-3 py-1.5 rounded-full transition-colors duration-150
                              <?= $isActive
                               ? 'text-orange-500 bg-white/5'
                               : 'text-white/60 hover:text-white hover:bg-white/10' ?>"
                            <?= $isActive ? 'aria-current="page"' : '' ?>>
                            <?= htmlspecialchars($item['label'], ENT_QUOTES, 'UTF-8') ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>

            <!-- Botão menu mobile -->
            <button id="nav-toggle"
                    class="md:hidden flex flex-col justify-center gap-[5px]
                           w-9 h-9 px-2 rounded-full
                           hover:bg-white/10 transition-colors duration-150"
                    aria-expanded="false"
                    aria-controls="nav-mobile-menu"
                    aria-label="Abrir menu">
                <span class="block w-4 h-[1.5px] bg-white rounded-full transition-all duration-200"></span>
                <span class="block w-4 h-[1.5px] bg-white rounded-full transition-all duration-200"></span>
                <span class="block w-4 h-[1.5px] bg-white rounded-full transition-all duration-200"></span>
            </button>

        </nav>

        <!-- Menu mobile — expande abaixo da pílula -->
        <div id="nav-mobile-menu"
             class="md:hidden mt-2 overflow-hidden transition-all duration-300 max-h-0">
            <ul class="flex flex-col bg-black/90 border border-white/10 rounded-2xl
                       overflow-hidden list-none" role="list">
                <?php foreach ($navItems as $item):
                    $isActive = ($currentPath ?? '') === $item['path'];
                    ?>
                    <li class="border-b border-white/5 last:border-none">
                        <a href="<?= url($item['path']) ?>"
                           class="block px-5 py-3.5 text-sm transition-colors duration-150
                              <?= $isActive
                               ? 'text-orange-500'
                               : 'text-white/70 hover:text-white hover:bg-white/5' ?>"
                            <?= $isActive ? 'aria-current="page"' : '' ?>>
                            <?= htmlspecialchars($item['label'], ENT_QUOTES, 'UTF-8') ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>

    </div>
</header>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const toggle = document.getElementById('nav-toggle')
        const menu   = document.getElementById('nav-mobile-menu')

        if (!toggle || !menu) return

        toggle.addEventListener('click', () => {
            const isOpen = toggle.getAttribute('aria-expanded') === 'true'

            if (isOpen) {
                menu.style.maxHeight = '0'
                toggle.setAttribute('aria-expanded', 'false')
                toggle.setAttribute('aria-label', 'Abrir menu')
            } else {
                menu.style.maxHeight = menu.scrollHeight + 'px'
                toggle.setAttribute('aria-expanded', 'true')
                toggle.setAttribute('aria-label', 'Fechar menu')
            }
        })

        // Fecha ao clicar fora
        document.addEventListener('click', (e) => {
            if (!toggle.contains(e.target) && !menu.contains(e.target)) {
                menu.style.maxHeight = '0'
                toggle.setAttribute('aria-expanded', 'false')
            }
        })
    })
</script>