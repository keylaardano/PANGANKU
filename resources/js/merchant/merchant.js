import('./revenue.js').catch(error => console.error('Grafik:', error));
(() => {
    'use strict';
    let active = false;
    window.merchantBusy = (button, label) => {
        if (!button || button.tagName !== 'BUTTON')
            return () => {
            };
        const style = button.getAttribute('style'), html = button.innerHTML, disabled = button.disabled, r = button.getBoundingClientRect();
        button.style.width = r.width + 'px';
        button.style.minWidth = r.width + 'px';
        button.style.maxWidth = r.width + 'px';
        button.style.height = r.height + 'px';
        button.style.flexShrink = '0';
        button.disabled = true;
        button.setAttribute('aria-busy', 'true');
        const spinner = document.createElement('span');
        spinner.className = 'merchant-spinner';
        spinner.setAttribute('aria-hidden', 'true');
        button.replaceChildren(spinner, document.createTextNode(label || 'Memproses…'));
        return () => {
            button.innerHTML = html;
            style === null ? button.removeAttribute('style') : button.setAttribute('style', style);
            button.disabled = disabled;
            button.removeAttribute('aria-busy');
        };
    };
    window.merchantFeedback = (anchor, message, error = false) => {
        if (!message || !anchor?.isConnected)
            return;
        const host = anchor.closest('button,a,input,select') || anchor;
        const old = host.nextElementSibling;
        if (old?.classList.contains('merchant-local-feedback'))
            old.remove();
        const n = document.createElement('small');
        n.className = 'merchant-local-feedback' + (error ? ' is-error' : '');
        n.setAttribute('role', error ? 'alert' : 'status');
        const mark = document.createElement('span');
        mark.setAttribute('aria-hidden', 'true');
        mark.textContent = error ? '!' : '✓';
        n.append(mark, document.createTextNode(message));
        const actions = host.closest('.sp-actions');
        if (actions) {
            if (actions.nextElementSibling?.classList.contains('merchant-local-feedback'))
                actions.nextElementSibling.remove();
            actions.after(n);
            n.classList.add('sp-action-feedback');
        }
        else {
            const parent = host.parentElement;
            const group = host.closest('.edit-save-actions,.page-head-actions,.pickup-actions,.inline-actions,.pk-actions');
            if (group && group.contains(host)) {
                group.querySelectorAll(':scope > .merchant-local-feedback').forEach(e => e.remove());
                group.classList.add('merchant-feedback-row-host');
                group.append(n);
            }
            else if (parent) {
                const display = getComputedStyle(parent).display;
                if (display.includes('flex') || display.includes('grid'))
                    parent.classList.add('merchant-feedback-row-host');
                host.after(n);
            }
        }
        setTimeout(() => n.remove(), 4000);
    };
    const feedback = (a, m, e, r) => window.merchantFeedback(a, m, e, r);
    async function request(url, options, anchor, mutation) {
        if (active) {
            feedback(anchor, "Tunggu proses sebelumnya selesai.", true);
            return;
        }
        active = true;
        const wasDisabled = anchor?.disabled;
        const originalAnchor = anchor;
        const label = anchor?.textContent.toLowerCase() || '';
        const restore = mutation ? window.merchantBusy(anchor, label.includes('hapus') ? 'Menghapus…' : label.includes('simpan') ? 'Menyimpan…' : 'Memproses…') : () => {
        };
        const x = scrollX, y = scrollY;
        const action = anchor?.form?.action;
        const name = anchor?.name;
        const value = anchor?.value;
        const deleting = anchor?.closest('.sp-delete-form');
        const card = deleting?.closest('.sp-card');
        let deferred = false;
        try {
            const res = await fetch(url, { credentials: 'same-origin', ...options, headers: { Accept: 'text/html' } });
            if (!res.ok)
                throw Error(res.status === 419 ? 'Sesi berakhir. Silakan masuk kembali.' : res.status === 422 ? 'Data atau status tidak valid.' : 'Permintaan gagal (' + res.status + ').');
            let doc = new DOMParser().parseFromString(await res.text(), 'text/html');
            if (mutation && location.pathname.endsWith('/pesanan') && location.search) {
                const oldFlashes = [...doc.querySelectorAll('[data-merchant-flash]')];
                const filtered = await fetch(location.href, { credentials: 'same-origin' });
                if (filtered.ok) {
                    const parsed = new DOMParser().parseFromString(await filtered.text(), 'text/html');
                    if (parsed.querySelector('.seller-content')) {
                        doc = parsed;
                        oldFlashes.forEach(n => doc.body.append(n));
                    }
                }
            }
            const flashes = [...doc.querySelectorAll('[data-merchant-flash]')];
            const error = flashes.some(n => n.dataset.merchantFlash === 'error');
            const current = document.querySelector('.seller-content'), next = doc.querySelector('.seller-content');
            if (!current || !next || new URL(res.url).pathname.includes('/login'))
                throw Error('Sesi berakhir atau respons tidak sesuai.');
            if (!error) {
                if (document.querySelector('#sp-results')) {
                    const u = new URL(location.href);
                    const rr = await fetch(u, { credentials: 'same-origin' });
                    if (!rr.ok)
                        throw Error('Daftar produk gagal diperbarui.');
                    const dd = new DOMParser().parseFromString(await rr.text(), 'text/html');
                    for (const sel of ['#sp-results', '.sp-summary', '.sp-heading span']) {
                        const a = document.querySelector(sel), b = dd.querySelector(sel);
                        if (a && b) {
                            if (sel === '#sp-results' && card && flashes.length) {
                                deferred = true;
                                const msg = flashes.map(n => n.textContent.trim()).join(' ');
                                feedback(anchor, msg, false);
                                card.querySelectorAll('button,a').forEach(el => {
                                    if (el.tagName === 'BUTTON')
                                        el.disabled = true;
                                    else {
                                        el.setAttribute('aria-disabled', 'true');
                                        el.removeAttribute('href');
                                    }
                                });
                                setTimeout(() => {
                                    if (card.isConnected) {
                                        card.remove();
                                        if (!a.querySelector('.sp-card'))
                                            a.replaceChildren(...b.childNodes);
                                        document.querySelector('.sp-list-head')?.classList.toggle('is-visible', a.classList.contains('sp-list') && !!a.querySelector('.sp-card'));
                                    }
                                }, 4000);
                            }
                            else
                                a.innerHTML = b.innerHTML;
                        }
                    }
                    const list = document.querySelector('#sp-results').classList.contains('sp-list');
                    document.querySelector('.sp-list-head')?.classList.toggle('is-visible', list && !!document.querySelector('.sp-card'));
                }
                else if (document.querySelector('#pkForm')) {
                    if (mutation) {
                    }
                }
                else {
                    const selectors = location.pathname.endsWith('/pesanan') ? ['.filter-tabs', '.toolbar-note', '#orderListBody'] : location.pathname.endsWith('/keuangan') ? ['#appView'] : location.pathname.endsWith('/notifikasi') ? ['#appView'] : [];
                    if (selectors.length) {
                        for (const sel of selectors) {
                            const a = current.querySelector(sel), b = next.querySelector(sel);
                            if (a && b)
                                a.replaceChildren(...b.childNodes);
                        }
                        const search = current.querySelector('#orderSearch'), newSearch = next.querySelector('#orderSearch');
                        if (search && newSearch && document.activeElement !== search)
                            search.value = newSearch.value;
                    }
                    else {
                        location.assign(res.url);
                        return;
                    }
                    if (!mutation)
                        history.replaceState(history.state, '', res.url);
                }
            }
            window.scrollTo(x, y);
            if (!deferred) {
                if (!anchor?.isConnected && action) {
                    const form = [...document.forms].find(f => f.action === action);
                    anchor = [...document.querySelectorAll("button,input[type=submit]")].find(b => b.form === form && b.name === name && b.value === value) || form?.querySelector("button");
                }
                for (const n of flashes) {
                    const failed = n.dataset.merchantFlash === 'error';
                    if (failed || mutation)
                        feedback(anchor, n.textContent.trim(), failed);
                }
            }
        }
        catch (e) {
            feedback(anchor, e.message, true);
        }
        finally {
            restore();
            if (deferred && originalAnchor?.isConnected)
                originalAnchor.disabled = true;
            active = false;
            if (anchor?.tagName === 'BUTTON' && anchor.isConnected && !deferred)
                anchor.disabled = !!wasDisabled;
        }
    }
    document.addEventListener('submit', e => {
        if (e.defaultPrevented)
            return;
        const f = e.target;
        if (!(f instanceof HTMLFormElement) || f.closest('.profile-page') || f.id === 'withdrawForm' || f.id === 'profilForm' || f.dataset.ajax || f.id === 'sp-filter' || f.closest('#pkReview'))
            return;
        const u = new URL(f.action, location.href);
        if (u.origin !== location.origin || !u.pathname.startsWith('/merchant/') || /\/(login|register|logout)$/.test(u.pathname))
            return;
        const a = e.submitter || f.querySelector('button[type=submit]') || f;
        const data = new FormData(f);
        if (e.submitter?.name)
            data.append(e.submitter.name, e.submitter.value);
        e.preventDefault();
        const method = f.method.toUpperCase();
        if (method === 'GET') {
            u.search = new URLSearchParams(data).toString();
            request(u, {}, a, false);
        }
        else
            request(u, { method, body: data }, a, true);
    });
    document.addEventListener('click', e => {
        const a = e.target.closest('a[href]');
        if (!a || e.defaultPrevented || e.ctrlKey || e.metaKey || e.shiftKey || a.target === '_blank')
            return;
        const u = new URL(a.href, location.href);
        if (u.origin !== location.origin || u.pathname !== location.pathname || !u.pathname.startsWith('/merchant/') || u.hash || document.querySelector('#sp-filter') || document.querySelector('#pkForm') || document.querySelector('#profilForm'))
            return;
        e.preventDefault();
        request(u, {}, a, false);
    });
})();
