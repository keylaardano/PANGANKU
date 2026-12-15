document.querySelectorAll('[data-stock-step]').forEach(b => b.addEventListener('click', () => {
    const i = document.querySelector('#pkForm [name=stok]');
    i.value = Math.max(0, Math.min(99999999, (Number(i.value) || 0) + Number(b.dataset.stockStep)));
}));
document.querySelector('#pkForm').addEventListener('submit', () => {
    for (const n of ['harga_normal', 'harga_jual']) {
        const i = document.querySelector('#pkForm [name=' + n + ']');
        i.value = i.value.replace(/\./g, '');
    }
});
document.querySelectorAll('.edit-photo-inputs input').forEach(input => input.addEventListener('change', () => {
    const file = input.files[0];
    if (!file)
        return;
    const figure = document.querySelector('figure[data-angle="' + input.id.replace('edit-photo-', '') + '"]');
    if (!figure)
        return;
    let img = figure.querySelector('img');
    if (!img) {
        img = document.createElement('img');
        figure.querySelector('.pk-photo-empty')?.replaceWith(img);
    }
    if (img.dataset.preview)
        URL.revokeObjectURL(img.dataset.preview);
    img.dataset.preview = URL.createObjectURL(file);
    img.src = img.dataset.preview;
    const link = img.closest('a');
    if (link)
        link.href = img.src;
}));
;
(() => {
    const form = document.getElementById('pkForm');
    const save = form.querySelector('button[type="submit"]');
    const cancel = form.querySelector('.edit-save-actions .pk-quiet');
    const list = new URL(cancel.href, location.href);
    const key = 'panganku.product.return';
    try {
        const ref = new URL(document.referrer);
        if (ref.origin === list.origin && ref.pathname === list.pathname)
            sessionStorage.setItem(key, ref.href);
        const previous = new URL(sessionStorage.getItem(key) || list.href);
        if (previous.origin === list.origin && previous.pathname === list.pathname)
            cancel.href = previous.href;
    }
    catch (_) {
    }
    let busy = false;
    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        if (busy)
            return;
        busy = true;
        const data = new FormData(form);
        const restore = window.merchantBusy ? window.merchantBusy(save, 'Menyimpan…') : (() => {
            save.disabled = true;
            return () => {
                save.disabled = false;
            };
        })();
        cancel.setAttribute('aria-disabled', 'true');
        let success = false;
        try {
            const response = await fetch(form.action, { method: 'POST', body: data, credentials: 'same-origin', headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' } });
            const result = await response.json().catch(() => ({}));
            if (!response.ok || response.redirected || !result.message)
                throw new Error(Object.values(result.errors || {}).flat()[0] || (response.status === 419 ? 'Sesi berakhir. Silakan masuk kembali.' : 'Perubahan belum dapat disimpan. Coba lagi.'));
            success = true;
            window.merchantFeedback?.(save, result.message);
            await new Promise(resolve => setTimeout(resolve, 650));
            location.assign(cancel.href);
        }
        catch (error) {
            window.merchantFeedback?.(save, error.message || 'Gagal menyimpan perubahan.', true);
        }
        finally {
            if (!success) {
                restore();
                busy = false;
                cancel.removeAttribute('aria-disabled');
            }
        }
    });
    cancel.addEventListener('click', event => {
        if (busy)
            event.preventDefault();
    });
})();
