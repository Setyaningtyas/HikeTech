document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-password-toggle]').forEach((button) => {
        button.addEventListener('click', () => {
            const input = document.getElementById(button.dataset.passwordToggle);
            if (!input) return;

            const showPassword = input.type === 'password';
            input.type = showPassword ? 'text' : 'password';
            button.setAttribute('aria-pressed', String(showPassword));
            button.setAttribute('aria-label', showPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
            button.title = showPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi';
        });
    });

    document.querySelectorAll('[data-hero-slider]').forEach((slider) => {
        const slides = [...slider.querySelectorAll('.hero-slide')];
        const dots = [...slider.querySelectorAll('[data-hero-dot]')];
        const pauseButton = slider.querySelector('[data-hero-toggle]');
        const previousButton = slider.querySelector('[data-hero-previous]');
        const nextButton = slider.querySelector('[data-hero-next]');
        const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
        let activeIndex = 0;
        let timer;
        let userPaused = reducedMotion.matches;
        let pointerInside = false;
        let focusInside = false;

        if (slides.length < 2) {
            slider.querySelector('.hero-controls')?.setAttribute('hidden', '');
            return;
        }

        const showSlide = (index) => {
            activeIndex = (index + slides.length) % slides.length;
            slides.forEach((slide, slideIndex) => {
                slide.classList.toggle('is-active', slideIndex === activeIndex);
            });
            dots.forEach((dot, dotIndex) => {
                const isActive = dotIndex === activeIndex;
                dot.classList.toggle('is-active', isActive);
                dot.setAttribute('aria-current', String(isActive));
            });
        };

        const stopTimer = () => {
            window.clearInterval(timer);
            timer = undefined;
        };

        const syncPauseButton = () => {
            if (!pauseButton) return;
            pauseButton.setAttribute('aria-pressed', String(userPaused));
            pauseButton.setAttribute('aria-label', userPaused ? 'Mulai slideshow' : 'Jeda slideshow');
            pauseButton.textContent = userPaused ? '▶' : 'Ⅱ';
        };

        const syncTimer = () => {
            stopTimer();
            if (!userPaused && !pointerInside && !focusInside && !document.hidden) {
                timer = window.setInterval(() => showSlide(activeIndex + 1), 6000);
            }
        };

        previousButton?.addEventListener('click', () => {
            showSlide(activeIndex - 1);
            syncTimer();
        });
        nextButton?.addEventListener('click', () => {
            showSlide(activeIndex + 1);
            syncTimer();
        });
        dots.forEach((dot) => {
            dot.addEventListener('click', () => {
                showSlide(Number(dot.dataset.heroDot));
                syncTimer();
            });
        });
        pauseButton?.addEventListener('click', () => {
            userPaused = !userPaused;
            syncPauseButton();
            syncTimer();
        });
        slider.addEventListener('pointerenter', () => {
            pointerInside = true;
            syncTimer();
        });
        slider.addEventListener('pointerleave', () => {
            pointerInside = false;
            syncTimer();
        });
        slider.addEventListener('focusin', () => {
            focusInside = true;
            syncTimer();
        });
        slider.addEventListener('focusout', (event) => {
            if (!slider.contains(event.relatedTarget)) {
                focusInside = false;
                syncTimer();
            }
        });
        document.addEventListener('visibilitychange', syncTimer);
        reducedMotion.addEventListener?.('change', (event) => {
            userPaused = event.matches;
            syncPauseButton();
            syncTimer();
        });

        syncPauseButton();
        syncTimer();
    });
});
