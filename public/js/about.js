document.addEventListener('DOMContentLoaded', () => {

    const wrapper = document.getElementById('slides')
    const dots    = document.querySelectorAll('.slide-dot')
    const nextBtn = document.getElementById('next-slide')
    const prevBtn = document.getElementById('prev-slide')
    const total   = dots.length
    let current   = 0

    function updateDots(index) {
        dots.forEach((dot, i) => {
            dot.classList.toggle('bg-white',    i === index)
            dot.classList.toggle('bg-white/30', i !== index)
        })
    }

    function updateArrows() {
        prevBtn.style.opacity = current === 0         ? '0' : '1'
        nextBtn.style.opacity = current === total - 1 ? '0' : '1'
    }

    function goTo(index) {
        current = Math.max(0, Math.min(index, total - 1))
        wrapper.style.transform = `translateX(-${current * 100}vw)`
        updateDots(current)
        updateArrows()
    }

    dots.forEach((dot) => {
        dot.addEventListener('click', () => goTo(parseInt(dot.dataset.index)))
    })

    nextBtn.addEventListener('click', () => goTo(current + 1))
    prevBtn.addEventListener('click', () => goTo(current - 1))

    window.addEventListener('wheel', (e) => {
        e.preventDefault()
        if (e.deltaY > 0) goTo(current + 1)
        else              goTo(current - 1)
    }, { passive: false })

    updateArrows()

})