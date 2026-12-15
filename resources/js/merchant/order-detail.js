document.addEventListener('click', event => {
    const button = event.target.closest('[data-order-open]');
    if (!button) return;
    const panel = document.getElementById(button.dataset.orderOpen);
    if (!panel) return;
    const expanded = panel.hidden;
    panel.hidden = !expanded;
    button.setAttribute('aria-expanded', String(expanded));
    button.querySelector('span').textContent = expanded ? 'Tutup Detail' : 'Detail Pesanan';
});
