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