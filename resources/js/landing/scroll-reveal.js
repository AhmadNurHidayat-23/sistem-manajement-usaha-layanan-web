/**
 * Scroll Reveal Animation untuk Landing Page SIMAUL.
 *
 * Ketentuan:
 * 1. Scroll ke bawah: konten muncul dengan fade-in & slide-up halus (stagger untuk grid/card).
 * 2. Scroll ke atas: seluruh konten yang sudah terlihat tetap terlihat tanpa efek menghilang/flicker.
 * 3. Kembali ke Hero: elemen yang berada di bawah viewport di-reset secara senyap (di luar viewport)
 *    sehingga saat scroll ke bawah lagi, animasi berjalan kembali dengan mulus.
 * 4. Ringan, menggunakan IntersectionObserver dan requestAnimationFrame.
 */
export function initScrollReveal(root = document) {
    if (typeof window === 'undefined' || typeof IntersectionObserver === 'undefined') return;

    // Hormati preferensi aksesibilitas pengguna
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    const targets = root.querySelectorAll('.scroll-reveal, .reveal-group');
    if (!targets.length) return;

    if (prefersReducedMotion) {
        targets.forEach(el => el.classList.add('is-revealed'));
        return;
    }

    let lastScrollY = window.scrollY || window.pageYOffset;
    let scrollDirection = 'down';
    let ticking = false;

    // Reset elemen yang berada di luar layar (di bawah viewport) saat user kembali ke area Hero
    function resetOffscreenElements() {
        const viewportHeight = window.innerHeight;
        targets.forEach(el => {
            const rect = el.getBoundingClientRect();
            if (rect.top > viewportHeight + 40) {
                el.classList.remove('is-revealed');
            }
        });
    }

    // Deteksi arah scroll menggunakan requestAnimationFrame agar tidak lag
    window.addEventListener('scroll', () => {
        if (!ticking) {
            window.requestAnimationFrame(() => {
                const currentY = window.scrollY || window.pageYOffset;
                scrollDirection = currentY >= lastScrollY ? 'down' : 'up';
                lastScrollY = currentY;

                // Reset hanya saat kembali ke area atas/Hero (< 140px)
                if (currentY <= 140) {
                    resetOffscreenElements();
                }

                ticking = false;
            });
            ticking = true;
        }
    }, { passive: true });

    // IntersectionObserver untuk memicu kemunculan elemen
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            const el = entry.target;
            const rect = entry.boundingClientRect;

            if (entry.isIntersecting) {
                // Munculkan saat masuk viewport
                el.classList.add('is-revealed');
            } else {
                // Elemen keluar dari viewport:
                // HANYA reset jika elemen berada jauh di bawah viewport (rect.top > innerHeight + 40)
                // dan user sedang scroll ke atas. Jangan pernah reset elemen yang keluar ke atas (rect.bottom < 0).
                if (rect.top > window.innerHeight + 40 && scrollDirection === 'up') {
                    el.classList.remove('is-revealed');
                }
            }
        });
    }, {
        root: null,
        rootMargin: '0px 0px -40px 0px',
        threshold: 0.08
    });

    targets.forEach(el => {
        // Jika elemen sudah berada dalam viewport saat initial load, langsung tampilkan
        const rect = el.getBoundingClientRect();
        if (rect.top < window.innerHeight && rect.bottom > 0) {
            el.classList.add('is-revealed');
        }
        observer.observe(el);
    });
}

if (typeof window !== 'undefined') {
    window.initScrollReveal = initScrollReveal;
}
