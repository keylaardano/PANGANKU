if (!window.pangankuDemoWithdrawalBound) {
window.pangankuDemoWithdrawalBound = true;
document.addEventListener('click', event => {
    const button = event.target.closest('#demoWithdrawToggle');
    if (!button) return;
    const panel = document.getElementById('withdrawPanel');
    if (!panel) return;
    panel.hidden = !panel.hidden;
    button.setAttribute('aria-expanded', String(!panel.hidden));
});
const updateWithdraw = (form) => {
    const amount = Number(form.elements.nominal.value);
    form.querySelector('[type=submit]').disabled = !(Number.isInteger(amount) && amount > 0 && amount <= Number(form.dataset.balance));
};
document.addEventListener('input', event => {
    if (event.target.id === 'withdrawAmount') updateWithdraw(event.target.form);
});
document.addEventListener('click', event => {
    if (!event.target.closest('#withdrawMax')) return;
    const form = document.getElementById('withdrawForm');
    form.elements.nominal.value = form.dataset.balance;
    updateWithdraw(form);
});
document.addEventListener('submit', async event => {
    const form = event.target;
    if (form.id !== 'withdrawForm') return;
    event.preventDefault();
    const button = form.querySelector('[type=submit]');
    if (button.disabled) return;
    const message = document.getElementById('withdrawMessage');
    const rupiah = value => 'Rp' + Number(value).toLocaleString('id-ID');
    button.disabled = true;
    try {
        const response = await fetch(form.action, {method: 'POST', body: new FormData(form), headers: {'Accept': 'application/json'}});
        if (response.redirected || response.status === 419 || response.status === 401) throw new Error('Sesi berakhir. Silakan masuk kembali.');
        const data = await response.json();
        if (!response.ok) throw new Error(data.message || 'Penarikan gagal.');
        document.getElementById('withdrawBalance').textContent = rupiah(data.saldo);
        document.getElementById('withdrawOut').textContent = rupiah(data.danaKeluar);
        form.dataset.balance = data.saldo;
        form.elements.nominal.max = data.saldo;
        document.getElementById('withdrawMax').disabled = Number(data.saldo) <= 0;
        const ledger = document.getElementById('ledgerRoot');
        if (ledger && ledger.dataset.jenis !== 'masuk') {
            ledger.querySelector('.empty-state')?.remove();
            const entry = document.createElement('div');
            entry.className = 'ledger-row';
            entry.innerHTML = '<span class="ledger-icon is-out"><i class="bi bi-arrow-up-right"></i></span><div class="ledger-main"><strong></strong><span></span></div><span class="ledger-amount is-out"></span>';
            entry.querySelector('strong').textContent = 'Penarikan #' + data.id + ' — tercatat';
            entry.querySelector('.ledger-main span').textContent = data.date;
            entry.querySelector('.ledger-amount').textContent = '-' + rupiah(data.amount);
            ledger.prepend(entry);
        }
        const row = document.createElement('div');
        row.className = 'withdraw-entry';
        row.innerHTML = '<span class="withdraw-icon"><i class="bi bi-arrow-up-right"></i></span><div class="withdraw-entry-main"><strong></strong><small></small></div><strong></strong>';
        row.querySelector('.withdraw-entry-main strong').textContent = `${data.bank} • ****${data.last4}`;
        row.querySelector('small').textContent = `${data.date} · Tercatat`;
        row.lastElementChild.textContent = '−' + rupiah(data.amount);
        document.getElementById('withdrawEmpty')?.remove();
        document.getElementById('withdrawHistory').prepend(row);
        message.textContent = data.message;
        document.getElementById('withdrawHistory').closest('details').open = true;
        form.reset();
        updateWithdraw(form);
        document.getElementById('withdrawPanel').hidden = true;
        document.getElementById('demoWithdrawToggle').setAttribute('aria-expanded', 'false');
    } catch (error) {
        message.textContent = error.message;
        updateWithdraw(form);
    }
});

}
