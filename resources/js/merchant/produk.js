(() => {
    const f = document.getElementById('sp-filter'), results = document.getElementById('sp-results'), buttons = document.querySelectorAll('.sp-view button');
    const count = document.querySelector('.sp-heading span');
    let timer, controller, version = 0, mode = matchMedia('(max-width: 767px)').matches ? 'list' : 'cards';
    const notice = document.createElement('div');
    notice.setAttribute('role', 'status');
    notice.className = 'small text-danger mb-2';
    notice.hidden = true;
    results.before(notice);
    function view(v) {
        mode = v === 'list' ? 'list' : 'cards';
        results.classList.toggle('sp-list', mode === 'list');
        document.querySelector('.sp-list-head').classList.toggle('is-visible', mode === 'list' && !!results.querySelector('.sp-card'));
        buttons.forEach(b => b.setAttribute('aria-pressed', String(b.dataset.view === mode)));
        try {
            localStorage.setItem('panganku-product-view', mode);
        }
        catch (e) {
        }
    }
    try {
        mode = localStorage.getItem('panganku-product-view') || mode;
    }
    catch (e) {
    }
    view(mode);
    buttons.forEach(b => b.addEventListener('click', () => view(b.dataset.view)));
    function url() {
        const u = new URL(f.action, location.href);
        for (const [k, v] of new FormData(f)) {
            if (v !== '')
                u.searchParams.set(k, v);
        }
        return u;
    }
    async function load(u) {
        clearTimeout(timer);
        controller?.abort();
        controller = new AbortController();
        const id = ++version;
        results.setAttribute('aria-busy', 'true');
        notice.hidden = true;
        try {
            const response = await fetch(u, { signal: controller.signal, credentials: 'same-origin', headers: { Accept: 'text/html' } });
            if (!response.ok)
                throw Error('HTTP ' + response.status);
            const doc = new DOMParser().parseFromString(await response.text(), 'text/html');
            const next = doc.querySelector('#sp-results'), nextCount = doc.querySelector('.sp-heading span');
            if (!next || !nextCount)
                throw Error('Invalid response');
            if (id !== version)
                return;
            results.replaceChildren(...Array.from(next.childNodes));
            count.textContent = nextCount.textContent;
            const summary = doc.querySelector('.sp-summary');
            if (summary)
                document.querySelector('.sp-summary').innerHTML = summary.innerHTML;
            view(mode);
            history.replaceState(history.state, '', u);
        }
        catch (e) {
            if (e.name !== 'AbortError' && id === version) {
                notice.textContent = 'Produk gagal diperbarui. Coba ubah filter atau pilih Atur Ulang.';
                notice.hidden = false;
                setTimeout(() => notice.hidden = true, 4000);
            }
        }
        finally {
            if (id === version)
                results.removeAttribute('aria-busy');
        }
    }
    results.addEventListener('submit', e => {
        if (!e.target.matches('.sp-delete-form'))
            return;
        if (!window.confirm('Hapus produk ini secara permanen? Produk dengan riwayat pesanan tidak dapat dihapus.')) {
            e.preventDefault();
            return;
        }
    });
    f.addEventListener('submit', e => {
        e.preventDefault();
        load(url());
    });
    f.addEventListener('change', e => {
        if (e.target.matches('select,input[type=radio]'))
            load(url());
    });
    f.querySelector('[name=cari]').addEventListener('input', () => {
        clearTimeout(timer);
        controller?.abort();
        version++;
        timer = setTimeout(() => load(url()), 350);
    });
    document.querySelector('.sp-panel').addEventListener('click', e => {
        const reset = e.target.closest('a.sf-reset');
        if (!reset)
            return;
        e.preventDefault();
        for (const el of f.elements) {
            if (el.type === 'radio')
                el.checked = el.value === '';
            else if (el.matches('select,input[type=search]'))
                el.value = '';
        }
        load(url());
        f.querySelectorAll('select').forEach(el => el.dispatchEvent(new Event('product:sync')));
    });
})();
;
(() => {
    const f = document.getElementById('sp-filter');
    if (!f)
        return;
    const closers = [];
    f.querySelectorAll('.sf-select select').forEach((select, i) => {
        const label = select.parentElement;
        const host = document.createElement('div');
        host.className = 'sf-select';
        while (label.firstChild)
            host.append(label.firstChild);
        label.replaceWith(host);
        const wrap = document.createElement('div');
        wrap.className = 'pd-wrap';
        const trigger = document.createElement('button');
        trigger.type = 'button';
        trigger.className = 'pd-trigger';
        trigger.setAttribute('aria-haspopup', 'listbox');
        trigger.setAttribute('aria-expanded', 'false');
        trigger.setAttribute('aria-label', select.getAttribute('aria-label'));
        const text = document.createElement('span');
        const arrow = document.createElement('i');
        arrow.className = 'bi bi-chevron-down';
        arrow.setAttribute('aria-hidden', 'true');
        trigger.append(text, arrow);
        const menu = document.createElement('div');
        menu.className = 'pd-menu';
        menu.id = 'pd-menu-' + i;
        menu.setAttribute('role', 'listbox');
        menu.setAttribute('aria-label', select.getAttribute('aria-label'));
        trigger.setAttribute('aria-controls', menu.id);
        menu.hidden = true;
        const options = Array.from(select.options).map(o => {
            const b = document.createElement('button');
            b.type = 'button';
            b.className = 'pd-option';
            b.setAttribute('role', 'option');
            b.textContent = o.text;
            const check = document.createElement('i');
            check.className = 'bi bi-check2';
            check.setAttribute('aria-hidden', 'true');
            b.append(check);
            b.addEventListener('click', () => {
                select.value = o.value;
                select.dispatchEvent(new Event('change', { bubbles: true }));
                close(true);
            });
            menu.append(b);
            return b;
        });
        function sync() {
            text.textContent = select.selectedOptions[0]?.text || '';
            options.forEach((b, j) => {
                b.setAttribute('aria-selected', String(j === select.selectedIndex));
                b.lastChild.style.visibility = j === select.selectedIndex ? 'visible' : 'hidden';
            });
        }
        function close(focus = false) {
            menu.hidden = true;
            trigger.setAttribute('aria-expanded', 'false');
            if (focus)
                trigger.focus();
        }
        function open() {
            closers.forEach(c => c());
            menu.hidden = false;
            trigger.setAttribute('aria-expanded', 'true');
            options[Math.max(0, select.selectedIndex)]?.focus();
        }
        closers.push(close);
        trigger.addEventListener('click', () => menu.hidden ? open() : close());
        trigger.addEventListener('keydown', e => {
            if (['ArrowDown', 'ArrowUp'].includes(e.key)) {
                e.preventDefault();
                open();
            }
        });
        menu.addEventListener('keydown', e => {
            let n = options.indexOf(document.activeElement);
            if (e.key === 'Escape') {
                e.preventDefault();
                close(true);
            }
            else if (['ArrowDown', 'ArrowUp', 'Home', 'End'].includes(e.key)) {
                e.preventDefault();
                n = e.key === 'Home' ? 0 : e.key === 'End' ? options.length - 1 : (n + (e.key === 'ArrowDown' ? 1 : -1) + options.length) % options.length;
                options[n]?.focus();
            }
            else if (e.key === 'Tab')
                close();
        });
        document.addEventListener('pointerdown', e => {
            if (!wrap.contains(e.target))
                close();
        });
        select.addEventListener('change', sync);
        select.addEventListener('product:sync', sync);
        wrap.append(trigger, menu);
        host.append(wrap);
        select.hidden = true;
        sync();
    });
})();

(() => {
    const form = document.querySelector('#sp-filter');
    const toggle = form.querySelector('.mobile-filter-toggle');
    const panel = form.querySelector('.mobile-filter-panel');
    const backdrop = form.querySelector('.mobile-filter-backdrop');
    const apply = form.querySelector('.mobile-filter-apply');
    const mobile = matchMedia('(max-width: 767px)');
    const search = form.querySelector('.sp-search');
    const bottom = form.querySelector('.sf-bottom');
    const bar = form.querySelector('.mobile-filter-bar');
    function placeSearch() { if (mobile.matches) bar.prepend(search); else bottom.prepend(search); }
    placeSearch();
    form.classList.add('mobile-filter-ready');
    function setOpen(open) {
        open = open && mobile.matches;
        form.classList.toggle('mobile-filter-open', open);
        toggle.setAttribute('aria-expanded', String(open));
        backdrop.hidden = !open;
        document.body.classList.toggle('mobile-filter-lock', open);
        if (open) panel.querySelector('.sf-reset').focus();
    }
    toggle.addEventListener('click', () => setOpen(true));
    [apply, backdrop].forEach(el => el.addEventListener('click', () => { setOpen(false); toggle.focus(); }));
    document.addEventListener('keydown', e => { if (e.key === 'Escape' && form.classList.contains('mobile-filter-open')) { setOpen(false); toggle.focus(); } });
    mobile.addEventListener('change', () => { setOpen(false); placeSearch(); });
})();
