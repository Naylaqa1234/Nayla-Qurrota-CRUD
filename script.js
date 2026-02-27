// ============================================================
//  script.js — Saveur Restaurant JavaScript
// ============================================================

// ── Navbar mobile toggle ──────────────────────────────────
function toggleNav() {
    const links = document.querySelector('.nav-links');
    if (links) links.classList.toggle('open');
}

// Tutup navbar mobile saat klik di luar
document.addEventListener('click', function (e) {
    const nav   = document.querySelector('.nav-links');
    const toggle = document.querySelector('.nav-mob');
    if (nav && nav.classList.contains('open')) {
        if (!nav.contains(e.target) && !toggle.contains(e.target)) {
            nav.classList.remove('open');
        }
    }
});

// ── Konfirmasi hapus (dari tabel index) ───────────────────
function konfirmasiHapus(namaMenu) {
    return confirm(
        '⚠️ Hapus Menu: "' + namaMenu + '"?\n\n' +
        'Tindakan ini tidak dapat dibatalkan.\n' +
        'Menu akan dihapus secara permanen dari database.\n\n' +
        'Klik OK untuk melanjutkan, atau Batal untuk membatalkan.'
    );
}

// ── Auto dismiss flash message ────────────────────────────
const flashMsg = document.getElementById('flashMsg');
if (flashMsg) {
    setTimeout(() => {
        flashMsg.style.transition = 'opacity .5s ease, transform .5s ease';
        flashMsg.style.opacity    = '0';
        flashMsg.style.transform  = 'translateY(-100%)';
        setTimeout(() => flashMsg.remove(), 500);
    }, 4500);
}

// ── Highlight row saat hover (tambahan smooth effect) ─────
document.querySelectorAll('.tbl-row').forEach(row => {
    row.style.transition = 'background .2s ease';
});

// ── Format angka harga (add thousand separator hint) ──────
const hargaInput = document.getElementById('harga');
if (hargaInput) {
    hargaInput.addEventListener('input', function () {
        const val = parseFloat(this.value) || 0;
        const hint = document.getElementById('harga-preview');
        if (hint && val > 0) {
            hint.textContent = '= Rp ' + val.toLocaleString('id-ID');
        } else if (hint) {
            hint.textContent = '';
        }
    });
}

// ── Stok warning color ────────────────────────────────────
const stokInput = document.getElementById('stok');
if (stokInput) {
    stokInput.addEventListener('input', function () {
        const val = parseInt(this.value) || 0;
        if (val === 0) {
            this.style.borderColor = 'rgba(248,113,113,.5)';
            this.style.color       = '#fca5a5';
        } else if (val <= 5) {
            this.style.borderColor = 'rgba(251,191,36,.5)';
            this.style.color       = '#fde68a';
        } else {
            this.style.borderColor = '';
            this.style.color       = '';
        }
    });
}

// ── Smooth scroll ke section error ───────────────────────
const alertBox = document.querySelector('.alert-error');
if (alertBox) {
    alertBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
}

// ── Table search (real-time, no reload) ──────────────────
// Digunakan jika ada input search dengan id="searchLive"
const searchLive = document.getElementById('searchLive');
if (searchLive) {
    searchLive.addEventListener('input', function () {
        const q = this.value.toLowerCase();
        document.querySelectorAll('.tbl-row').forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(q) ? '' : 'none';
        });
    });
}

// ── Tombol hapus (checkbox enable) ───────────────────────
const cbYakin  = document.getElementById('yakin');
const btnHapus = document.getElementById('btnHapus');
if (cbYakin && btnHapus) {
    cbYakin.addEventListener('change', function () {
        btnHapus.disabled = !this.checked;
        if (this.checked) {
            btnHapus.style.transform = 'scale(1.02)';
            setTimeout(() => btnHapus.style.transform = '', 200);
        }
    });
}

// ── Tooltip sederhana ─────────────────────────────────────
document.querySelectorAll('[title]').forEach(el => {
    el.addEventListener('mouseenter', function (e) {
        const tip = document.createElement('div');
        tip.className = 'custom-tooltip';
        tip.textContent = this.getAttribute('title');
        tip.style.cssText = `
            position:fixed;
            background:#1a1108;
            color:#EDE0C8;
            font-size:11px;
            padding:5px 10px;
            border-radius:7px;
            border:1px solid rgba(212,168,83,.2);
            pointer-events:none;
            z-index:9999;
            white-space:nowrap;
            box-shadow:0 4px 16px rgba(0,0,0,.5);
            transition:opacity .15s;
            font-family:'Outfit',sans-serif;
        `;
        document.body.appendChild(tip);
        this._tooltip = tip;

        const rect = this.getBoundingClientRect();
        tip.style.left = rect.left + rect.width / 2 - tip.offsetWidth / 2 + 'px';
        tip.style.top  = rect.top - tip.offsetHeight - 8 + 'px';
    });

    el.addEventListener('mouseleave', function () {
        if (this._tooltip) {
            this._tooltip.remove();
            this._tooltip = null;
        }
    });
});

// ── Page load animation ───────────────────────────────────
document.addEventListener('DOMContentLoaded', () => {
    // Stagger stat cards
    document.querySelectorAll('.stat-card').forEach((card, i) => {
        card.style.opacity    = '0';
        card.style.transform  = 'translateY(20px)';
        card.style.transition = `opacity .4s ease ${i * 0.08}s, transform .4s ease ${i * 0.08}s`;
        requestAnimationFrame(() => requestAnimationFrame(() => {
            card.style.opacity   = '1';
            card.style.transform = 'translateY(0)';
        }));
    });

    // Stagger table rows
    document.querySelectorAll('.tbl-row').forEach((row, i) => {
        row.style.opacity    = '0';
        row.style.transform  = 'translateX(-10px)';
        row.style.transition = `opacity .3s ease ${i * 0.04}s, transform .3s ease ${i * 0.04}s`;
        requestAnimationFrame(() => requestAnimationFrame(() => {
            row.style.opacity   = '1';
            row.style.transform = 'translateX(0)';
        }));
    });
});
