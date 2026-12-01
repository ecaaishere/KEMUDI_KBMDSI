
/* =====================================
   PENGAJUAN LPJ / LAK
===================================== */

// Menu sidebar di layar kecil
const sidebar = document.getElementById('sidebar');
const overlay = document.getElementById('sidebar-overlay');

function setSidebar(open) {
    if (!sidebar || !overlay) return;
    sidebar.classList.toggle('-translate-x-full', !open);
    overlay.classList.toggle('hidden', !open);
    document.body.classList.toggle('overflow-hidden', open);
}

document.querySelectorAll('[data-sidebar-toggle]').forEach((el) => {
    el.addEventListener('click', () => {
        setSidebar(sidebar.classList.contains('-translate-x-full'));
    });
});

document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') setSidebar(false);
});

// Area unggah berkas (drag & drop)
document.querySelectorAll('[data-dropzone]').forEach((zone) => {
    const input = zone.querySelector('input[type="file"]');
    const label = zone.querySelector('[data-dropzone-label]');
    const defaultText = label ? label.textContent : '';

    if (!input) return;

    const tampilkan = () => {
        if (!label) return;
        label.textContent = input.files.length
            ? input.files[0].name
            : defaultText;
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

// Teks tombol kirim mengikuti tipe LPJ / LAK
document.querySelectorAll('input[name="tipe"]').forEach((radio) => {
    radio.addEventListener('change', () => {
        const label = document.querySelector('[data-submit-label]');
        if (label) {
            label.textContent =
                'Kirim Pengajuan ' + radio.value.toUpperCase();
        }
    });
});


/* =====================================
   MANAJEMEN KAS
===================================== */

const modal = document.getElementById('transactionModal');
const form = document.getElementById('transactionForm');
const title = document.getElementById('modalTitle');
const methodField = document.getElementById('methodField');

const openModal = () => {
    if (!modal) return;

    modal.classList.add('open');
    modal.setAttribute('aria-hidden', 'false');
    document.body.style.overflow = 'hidden';
};

const closeModal = () => {
    if (!modal) return;

    modal.classList.remove('open');
    modal.setAttribute('aria-hidden', 'true');
    document.body.style.overflow = '';
};

const resetForm = () => {
    if (!form || !methodField) return;

    form.action = '/transaksi';
    methodField.innerHTML = '';
    form.reset();

    const dateInput = document.getElementById('dateInput');
    if (dateInput) {
        dateInput.value = new Date().toISOString().slice(0, 10);
    }

    if (title) title.textContent = 'Input Transaksi';

    const saveButton = document.getElementById('saveTransaction');
    if (saveButton) {
        saveButton.textContent = 'Simpan Transaksi';
    }
};

document.getElementById('addTransaction')?.addEventListener('click', () => {
    resetForm();
    openModal();
});

document.getElementById('closeModal')?.addEventListener('click', closeModal);
document.getElementById('cancelModal')?.addEventListener('click', closeModal);

modal?.addEventListener('click', (event) => {
    if (event.target === modal) closeModal();
});

document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') closeModal();
});

document.querySelectorAll('.edit-btn').forEach((button) => {
    button.addEventListener('click', () => {
        if (!form || !methodField) return;

        const data = JSON.parse(button.dataset.transaction);

        form.action = `/transaksi/${data.id}`;
        methodField.innerHTML =
            '<input type="hidden" name="_method" value="PUT">';

        document.getElementById('dateInput').value = data.date.slice(0, 10);
        document.getElementById('typeInput').value = data.type;
        document.getElementById('descriptionInput').value = data.description;
        document.getElementById('relatedInput').value = data.related_party ?? '';
        document.getElementById('amountInput').value = data.amount;

        if (title) title.textContent = 'Edit Transaksi';

        const saveButton = document.getElementById('saveTransaction');
        if (saveButton) {
            saveButton.textContent = 'Simpan Perubahan';
        }

        openModal();
    });
});

// Menu mobile manajemen kas
document.getElementById('mobileMenu')?.addEventListener('click', () => {
    document.getElementById('sidebar')?.classList.toggle('open');
});

document.querySelectorAll('.side-nav a').forEach((link) => {
    link.addEventListener('click', () => {
        document.getElementById('sidebar')?.classList.remove('open');
    });
});
