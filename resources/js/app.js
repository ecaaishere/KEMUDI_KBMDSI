//
/* ---------- Menu sidebar di layar kecil (< lg) ---------- */
const sidebar = document.getElementById('sidebar');
const overlay = document.getElementById('sidebar-overlay');

function setSidebar(open) {
    if (!sidebar || !overlay) return;
    sidebar.classList.toggle('-translate-x-full', !open);
    overlay.classList.toggle('hidden', !open);
    document.body.classList.toggle('overflow-hidden', open);
}

document.querySelectorAll('[data-sidebar-toggle]').forEach((el) => {
    el.addEventListener('click', () => setSidebar(sidebar.classList.contains('-translate-x-full')));
});

document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') setSidebar(false);
});

/* ---------- Area unggah berkas (drag & drop) ---------- */
document.querySelectorAll('[data-dropzone]').forEach((zone) => {
    const input = zone.querySelector('input[type="file"]');
    const label = zone.querySelector('[data-dropzone-label]');
    const defaultText = label ? label.textContent : '';

    const tampilkan = () => {
        if (!label) return;
        label.textContent = input.files.length ? input.files[0].name : defaultText;
    };

    input.addEventListener('change', tampilkan);

    ['dragenter', 'dragover'].forEach((nama) =>
        zone.addEventListener(nama, (e) => {
            e.preventDefault();
            zone.classList.add('ring-2', 'ring-primary/40');
        }),
    );
    ['dragleave', 'drop'].forEach((nama) =>
        zone.addEventListener(nama, (e) => {
            e.preventDefault();
            zone.classList.remove('ring-2', 'ring-primary/40');
        }),
    );
    zone.addEventListener('drop', (e) => {
        if (e.dataTransfer.files.length) {
            input.files = e.dataTransfer.files;
            tampilkan();
        }
    });
});

/* ---------- Teks tombol kirim mengikuti tipe (LPJ / LAK) ---------- */
document.querySelectorAll('input[name="tipe"]').forEach((radio) => {
    radio.addEventListener('change', () => {
        const label = document.querySelector('[data-submit-label]');
        if (label) label.textContent = 'Kirim Pengajuan ' + radio.value.toUpperCase();
    });
});
