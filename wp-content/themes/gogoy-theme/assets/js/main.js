/**
 * GO GOY Theme Main JavaScript
 */

document.addEventListener('DOMContentLoaded', function() {
    // Слайдер
    const slider = document.getElementById('mainSlider');
    if (slider) {
        const slides = document.querySelectorAll('.slide');
        const prevBtn = document.getElementById('prevBtn');
        const nextBtn = document.getElementById('nextBtn');
        const dotsContainer = document.getElementById('sliderDots');
        let currentIndex = 0;
        let autoInterval;

        function updateSlider() {
            slider.style.transform = `translateX(-${currentIndex * 100}%)`;
            document.querySelectorAll('.dot').forEach((dot, i) => {
                dot.classList.toggle('active', i === currentIndex);
            });
        }

        function nextSlide() {
            currentIndex = (currentIndex + 1) % slides.length;
            updateSlider();
        }

        function prevSlide() {
            currentIndex = (currentIndex - 1 + slides.length) % slides.length;
            updateSlider();
        }

        // Создание точек
        slides.forEach((_, i) => {
            const dot = document.createElement('span');
            dot.classList.add('dot');
            dot.addEventListener('click', () => {
                currentIndex = i;
                updateSlider();
                resetAuto();
            });
            dotsContainer.appendChild(dot);
        });

        if (prevBtn) prevBtn.addEventListener('click', () => { prevSlide(); resetAuto(); });
        if (nextBtn) nextBtn.addEventListener('click', () => { nextSlide(); resetAuto(); });

        function startAuto() {
            autoInterval = setInterval(nextSlide, 5000);
        }

        function resetAuto() {
            clearInterval(autoInterval);
            startAuto();
        }

        startAuto();
        updateSlider();
    }

    // Форма обратной связи
    const feedbackForm = document.getElementById('feedbackForm');
    if (feedbackForm) {
        feedbackForm.addEventListener('submit', function(e) {
            e.preventDefault();
            alert('Спасибо! Ваша заявка отправлена. Мы свяжемся с вами в ближайшее время.');
            this.reset();
        });
    }
});