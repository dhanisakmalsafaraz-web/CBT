import { animate, createTimeline, stagger } from 'animejs';

export function jalankanAnimasi() {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        return;
    }

    // 1. Hero Home: baris judul, deskripsi, tombol, dan log terbaru
    const heroJudul = document.querySelectorAll('[data-hero-baris]');
    const heroLanjutan = document.querySelectorAll('[data-hero-lanjutan]');
    const logBaris = document.querySelectorAll('[data-log-baris]');

    if (heroJudul.length > 0) {
        const tl = createTimeline({
            defaults: { ease: 'outExpo', duration: 580 },
        });

        tl.add(heroJudul, {
            y: ['100%', '0%'],
            opacity: [0, 1],
            delay: stagger(90),
        });

        if (heroLanjutan.length > 0) {
            tl.add(
                heroLanjutan,
                {
                    y: [16, 0],
                    opacity: [0, 1],
                    duration: 480,
                    delay: stagger(70),
                },
                '-=280'
            );
        }

        if (logBaris.length > 0) {
            tl.add(
                logBaris,
                {
                    y: [14, 0],
                    opacity: [0, 1],
                    duration: 420,
                    delay: stagger(90),
                },
                '-=320'
            );
        }
    }

    // 2. Count-up angka statistik saat terlihat di layar
    const angkaHitung = document.querySelectorAll('[data-hitung]');
    if (angkaHitung.length > 0 && 'IntersectionObserver' in window) {
        const observerAngka = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) {
                        return;
                    }
                    const el = entry.target;
                    const target = Number(el.dataset.hitung || 0);
                    const akhiran = el.dataset.akhiran || '';
                    const state = { nilai: 0 };

                    animate(state, {
                        nilai: target,
                        duration: 650,
                        ease: 'outQuart',
                        onUpdate: () => {
                            el.textContent = Math.round(state.nilai).toLocaleString('id-ID') + akhiran;
                        },
                    });

                    observerAngka.unobserve(el);
                });
            },
            { threshold: 0.25 }
        );

        angkaHitung.forEach((el) => observerAngka.observe(el));
    }

    // 3. Scroll reveal pada bagian Cara Kerja dan Per Jurusan (sekali saja)
    const elemenUngkap = document.querySelectorAll('[data-ungkap]');
    if (elemenUngkap.length > 0 && 'IntersectionObserver' in window) {
        const observerUngkap = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) {
                        return;
                    }
                    animate(entry.target, {
                        y: [16, 0],
                        opacity: [0, 1],
                        duration: 480,
                        ease: 'outQuart',
                    });
                    observerUngkap.unobserve(entry.target);
                });
            },
            { threshold: 0.15 }
        );

        elemenUngkap.forEach((el) => observerUngkap.observe(el));
    }

    // 4. Stagger singkat untuk baris tabel di panel kerja (maksimal 12 baris pertama)
    const barisTabel = Array.from(document.querySelectorAll('[data-baris-tabel]')).slice(0, 12);
    if (barisTabel.length > 0) {
        animate(barisTabel, {
            y: [8, 0],
            opacity: [0, 1],
            duration: 360,
            delay: stagger(30),
            ease: 'outQuart',
        });
    }
}
