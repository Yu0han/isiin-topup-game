import Alpine from 'alpinejs';
import QRCode from 'qrcode';

window.Alpine = Alpine;

// Tema gelap/terang, disimpan di localStorage
Alpine.store('theme', {
    dark: document.documentElement.classList.contains('dark'),
    toggle() {
        this.dark = !this.dark;
        document.documentElement.classList.toggle('dark', this.dark);
        localStorage.setItem('theme', this.dark ? 'dark' : 'light');
    },
});

// <div x-qr="'teks'"> menggambar kode QR sebagai SVG
Alpine.directive('qr', (el, { expression }, { evaluate }) => {
    QRCode.toString(evaluate(expression), { type: 'svg', margin: 0, color: { dark: '#0B0B0F', light: '#FFFFFF' } })
        .then((svg) => { el.innerHTML = svg; });
});

// Status pesanan yang diperbarui otomatis (polling)
Alpine.data('orderStatus', (url, initial) => ({
    ...initial,
    timer: null,
    init() {
        if (!this.final) this.timer = setInterval(() => this.refresh(), 3000);
    },
    async refresh() {
        const res = await fetch(url, { headers: { Accept: 'application/json' } });
        if (!res.ok) return;
        const data = await res.json();
        const changed = data.status !== this.status;
        Object.assign(this, data);
        if (this.final) clearInterval(this.timer);
        if (changed && (data.status === 'success' || data.status === 'failed' || data.status === 'expired')) window.location.reload();
    },
}));

Alpine.start();

// Animasi muncul saat elemen masuk layar
const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
        if (entry.isIntersecting) {
            entry.target.classList.add('is-visible');
            observer.unobserve(entry.target);
        }
    });
}, { threshold: 0.12 });

document.querySelectorAll('[data-reveal]').forEach((el) => observer.observe(el));
