
const modal = document.getElementById('transactionModal');
const form = document.getElementById('transactionForm');
const title = document.getElementById('modalTitle');
const methodField = document.getElementById('methodField');

const openModal = () => {
    modal.classList.add('open');
    modal.setAttribute('aria-hidden', 'false');
    document.body.style.overflow = 'hidden';
};

const closeModal = () => {
    modal.classList.remove('open');
    modal.setAttribute('aria-hidden', 'true');
    document.body.style.overflow = '';
};

const resetForm = () => {
    form.action = '/transaksi';
    methodField.innerHTML = '';
    form.reset();
    document.getElementById('dateInput').value = new Date().toISOString().slice(0, 10);
    title.textContent = 'Input Transaksi';
    document.getElementById('saveTransaction').textContent = 'Simpan Transaksi';
};

document.getElementById('addTransaction')?.addEventListener('click', () => {
    resetForm();
    openModal();
});

document.getElementById('closeModal')?.addEventListener('click', closeModal);
document.getElementById('cancelModal')?.addEventListener('click', closeModal);

modal?.addEventListener('click', event => {
    if (event.target === modal) closeModal();
});

document.addEventListener('keydown', event => {
    if (event.key === 'Escape') closeModal();
});

document.querySelectorAll('.edit-btn').forEach(button => button.addEventListener('click', () => {
    const data = JSON.parse(button.dataset.transaction);

    form.action = `/transaksi/${data.id}`;
    methodField.innerHTML = '<input type="hidden" name="_method" value="PUT">';

    document.getElementById('dateInput').value = data.date.slice(0, 10);
    document.getElementById('typeInput').value = data.type;
    document.getElementById('descriptionInput').value = data.description;
    document.getElementById('relatedInput').value = data.related_party ?? '';
    document.getElementById('amountInput').value = data.amount;

    title.textContent = 'Edit Transaksi';
    document.getElementById('saveTransaction').textContent = 'Simpan Perubahan';

    openModal();
}));

document.getElementById('mobileMenu')?.addEventListener('click', () => {
    document.getElementById('sidebar').classList.toggle('open');
});

document.querySelectorAll('.side-nav a').forEach(link => link.addEventListener('click', () => {
    document.getElementById('sidebar').classList.remove('open');
}));
