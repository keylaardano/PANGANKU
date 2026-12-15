import L from 'leaflet';
import 'leaflet/dist/leaflet.css';
import markerIcon from 'leaflet/dist/images/marker-icon.png';
import markerIcon2x from 'leaflet/dist/images/marker-icon-2x.png';
import markerShadow from 'leaflet/dist/images/marker-shadow.png';
L.Icon.Default.mergeOptions({iconUrl: markerIcon, iconRetinaUrl: markerIcon2x, shadowUrl: markerShadow});
'use strict';
(() => {
    const q = (s, r = document) => r.querySelector(s), root = q('#appView');
    if (!root)
        return;
    const notice = (s) => {
        const e = q('#demoNotice');
        e.textContent = s;
        e.hidden = false;
    };
    root.querySelectorAll('[data-dismiss-success]').forEach(e => setTimeout(() => e.hidden = true, 5000));
    const feedback = (e, msg, error = false) => message(e, msg, error);
    const form = q('#profilForm');
    let pickupMap, pickupPin;
    const latField = form.elements.namedItem('latitude');
    const lngField = form.elements.namedItem('longitude');
    const pickupPanel = q('.location-panel');
    function setPickup(lat, lng) {
        latField.value = Number(lat).toFixed(7);
        lngField.value = Number(lng).toFixed(7);
        if (pickupPin) pickupPin.setLatLng([lat, lng]);
        else pickupPin = L.marker([lat, lng], {draggable: true}).addTo(pickupMap);
        pickupPin.off('dragend').on('dragend', () => {
            const point = pickupPin.getLatLng();
            setPickup(point.lat, point.lng);
        });
        feedback(q('#pickupFeedback'), 'Titik dipilih. Pastikan alamat sesuai, lalu simpan lokasi.');
    }
    function openPickup() {
        
        q('#pickupMap').hidden = false;
        if (!pickupMap) {
            pickupMap = L.map('pickupMap').setView([-2.5, 118], 5);
            L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {maxZoom:19, attribution:'&copy; OpenStreetMap contributors'}).addTo(pickupMap);
            pickupMap.on('click', e => setPickup(e.latlng.lat, e.latlng.lng));
        }
        pickupMap.invalidateSize();
        if (latField.value && lngField.value) {
            setPickup(Number(latField.value), Number(lngField.value));
            pickupMap.setView([Number(latField.value), Number(lngField.value)], 16);
        }
    }
    q('#pickupLookup').addEventListener('click', async () => {
        if (!pickupPanel.classList.contains('is-editing')) q('.profile-edit', pickupPanel).click();
        if (!pickupPanel.classList.contains('is-editing')) return;
        const button = q('#pickupLookup');
        button.disabled = true;
        try {
            openPickup();
            const query = q('#pickupQuery').value.trim() || [form.elements.namedItem('alamat').value, form.elements.namedItem('kota').value].join(' ').trim();
            if (!query) return;
            const res = await fetch('https://nominatim.openstreetmap.org/search?format=jsonv2&addressdetails=1&limit=1&countrycodes=id&q=' + encodeURIComponent(query));
            if (!res.ok) throw new Error('Pencarian gagal. Pilih titik secara manual.');
            const [place] = await res.json();
            if (!place) throw new Error('Alamat tidak ditemukan. Pilih titik secara manual.');
            if (!pickupPanel.classList.contains('is-editing')) return;
            setPickup(Number(place.lat), Number(place.lon));
            pickupMap.setView([Number(place.lat), Number(place.lon)], 17);
            form.elements.namedItem('alamat').value = place.display_name;
            const a = place.address || {};
            form.elements.namedItem('kota').value = a.city || a.town || a.county || a.city_district || form.elements.namedItem('kota').value;
        } catch (error) { feedback(q('#pickupFeedback'), error.message, true); }
        finally { button.disabled = false; }
    });
    if (form.dataset.unavailable)
        form.addEventListener('submit', e => {
            e.preventDefault();
            notice('Penyimpanan belum terhubung.');
        });
    const shopToggle = q('#tokoAktif');
    let savedShop = shopToggle.checked, shopBusy = false;
    function renderShop(active) {
        shopToggle.checked = active;
        const state = q('.store-state');
        state.classList.toggle('is-active', active);
        state.lastChild.textContent = active ? ' Toko aktif' : ' Toko nonaktif';
    }
    shopToggle.addEventListener('change', async () => {
        if (shopBusy || busy || mediaBusy) {
            renderShop(savedShop);
            return;
        }
        const desired = shopToggle.checked, out = q('#statusNote');
        shopBusy = true;
        shopToggle.disabled = true;
        feedback(out, '');
        const data = new FormData();
        data.append('_token', form.elements.namedItem('_token').value);
        data.append('shop_visibility', desired ? '1' : '0');
        try {
            const res = await fetch(form.action, { method: 'POST', body: data, credentials: 'same-origin', headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' } });
            if (res.status === 419 || res.status === 401 || res.redirected)
                throw new Error('Sesi berakhir. Muat ulang halaman.');
            const json = await res.json();
            if (!res.ok || typeof json.active !== 'boolean')
                throw new Error('Status toko gagal disimpan.');
            savedShop = json.active;
            renderShop(savedShop);
            feedback(out, '');
        }
        catch (err) {
            renderShop(savedShop);
            feedback(out, 'Status belum dapat dikonfirmasi. ' + (err instanceof SyntaxError ? 'Muat ulang halaman.' : err.message), true);
        }
        finally {
            shopBusy = false;
            shopToggle.disabled = false;
        }
    });
    const foto = q('#tokoFoto');
    const avatar = q('.store-avatar'), photoRemove = q('#photoRemove'), photoNote = q('#photoNote'), photoLabel = q('#photoLabel');
    const photoToggle = q('#photoToggle'), photoMenu = q('#photoMenu');
    function togglePhoto(open) {
        photoMenu.hidden = !open;
        photoToggle.setAttribute('aria-expanded', String(open));
    }
    photoToggle.addEventListener('click', () => togglePhoto(photoMenu.hidden));
    document.addEventListener('click', e => {
        if (!e.target.closest('.store-avatar-wrap'))
            togglePhoto(false);
    });
    document.addEventListener('keydown', e => {
        if (e.key === 'Escape' && !photoMenu.hidden) {
            togglePhoto(false);
            photoToggle.focus({ preventScroll: true });
        }
    });
    q('#photoChoose').addEventListener('click', () => {
        togglePhoto(false);
        foto.click();
    });
    let mediaBusy = false;
    async function saveMedia(kind, file, removeFlag = false) {
        if (mediaBusy || busy || shopBusy)
            return;
        const out = kind === 'photo' ? photoNote : q('#coverNote');
        if (file && file.size > 5 * 1024 * 1024) {
            feedback(out, 'Maksimal 5 MB.', true);
            return;
        }
        const data = new FormData();
        data.append('_token', form.elements.namedItem('_token').value);
        data.append('media_kind', kind);
        data.append('remove_media', removeFlag ? '1' : '0');
        if (file)
            data.append('media', file);
        mediaBusy = true;
        feedback(out, '');
        try {
            const res = await fetch(new URL(form.getAttribute('action'), location.href).pathname, { method: 'POST', body: data, credentials: 'same-origin', headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' } });
            const json = await res.json();
            if (!res.ok)
                throw new Error(Object.values(json.errors || {}).flat().join(' ') || json.message || 'Gagal menyimpan foto.');
            if (kind === 'photo') {
                const pic = document.createElement(json.url ? 'img' : 'i');
                if (json.url) {
                    pic.src = json.url;
                    pic.alt = 'Foto profil';
                    pic.style.cssText = 'width:100%;height:100%;object-fit:cover;border-radius:inherit';
                }
                else
                    pic.className = 'bi bi-person';
                avatar.replaceChildren(pic);
                document.querySelectorAll('[data-merchant-avatar]').forEach(el => el.replaceChildren(pic.cloneNode(true)));
                photoRemove.hidden = !json.url;
                photoLabel.textContent = json.url ? 'Edit foto profil' : 'Unggah foto profil';
            }
            else {
                if (json.url)
                    preview.src = json.url;
                else
                    preview.removeAttribute('src');
                preview.hidden = !json.url;
                remove.hidden = !json.url;
                label.textContent = json.url ? 'Ganti sampul' : 'Unggah sampul toko';
            }
            feedback(out, '');
        }
        catch (err) {
            feedback(out, err.message || 'Gagal menyimpan foto.', true);
        }
        finally {
            mediaBusy = false;
            foto.value = '';
            cover.value = '';
        }
    }
    foto.addEventListener('change', () => {
        if (foto.files[0])
            saveMedia('photo', foto.files[0]);
    });
    photoRemove.addEventListener('click', () => {
        togglePhoto(false);
        saveMedia('photo', null, true);
    });
    const accountPanels = [...root.querySelectorAll('.account-settings details.account-inline')];
    accountPanels.forEach(panel => panel.addEventListener('toggle', () => {
        if (panel.open) {
            const y = panel.getBoundingClientRect().top;
            accountPanels.forEach(other => {
                if (other !== panel)
                    other.open = false;
            });
            const delta = panel.getBoundingClientRect().top - y;
            if (delta)
                window.scrollBy({ top: delta, behavior: 'instant' });
        }
    }));
    root.querySelectorAll('[data-close-inline]').forEach(btn => btn.addEventListener('click', () => {
        const details = btn.closest('details');
        btn.form.reset();
        const note = q('.ajax-note', btn.form);
        if (note)
            message(note, '');
        btn.form.querySelectorAll('.ajax-field-error').forEach(x => x.remove());
        details.open = false;
        details.querySelector('summary').focus({ preventScroll: true });
    }));
    const cover = q('#tokoCover'), preview = q('#coverPreview'), remove = q('#coverRemove'), choose = q('#coverChoose'), label = q('#coverLabel');
    let coverUrl = null;
    choose.addEventListener('click', () => cover.click());
    cover.addEventListener('change', () => {
        if (cover.files[0])
            saveMedia('cover', cover.files[0]);
    });
    remove.addEventListener('click', () => saveMedia('cover', null, true));
    const name = q('#profilForm input[name="nama"]');
    name.addEventListener('input', () => {
        q('#storeNamePreview').textContent = name.value.trim() || 'Nama toko belum diisi';
    });
    const timers = new WeakMap();
    function message(el, text, error = false) {
        clearTimeout(timers.get(el));
        el.textContent = text;
        el.hidden = !text;
        el.classList.toggle('profile-feedback-error', error);
        el.classList.toggle('profile-feedback-success', !error);
        if (text)
            timers.set(el, setTimeout(() => {
                el.hidden = true;
            }, 4000));
    }
    let busy = false;
    const targets = { foto_toko: photoNote, foto_sampul: q('#coverNote') };
    async function submit(e) {
        e.preventDefault();
        const f = e.currentTarget;
        if (busy || shopBusy || mediaBusy)
            return;
        if (f === form && editing) {
            const invalid = [...editing.querySelectorAll('.profile-data-input')].find(el => !el.checkValidity());
            if (invalid) {
                invalid.reportValidity();
                return;
            }
        }
        const profile = f === form, kind = f.dataset.ajax;
        let out = profile ? (e.submitter?.closest('.hours-actions') ? q('#hoursFeedback') : e.submitter?.closest('.pickup-actions') ? q('#pickupFeedback') : q('#demoNotice')) : q('.ajax-note', f);
        if (!out) {
            out = document.createElement('small');
            out.className = 'ajax-note local-feedback';
            out.setAttribute('role', 'status');
            out.hidden = true;
            q('.inline-actions', f).append(out);
        }
        if (f.dataset.unavailable) {
            message(out, 'Penyimpanan belum terhubung.', true);
            return;
        }
        const data = new FormData(f);
        if (profile && editing?.classList.contains('hours-panel')) {
            const start = q('#hours-open').value, end = q('#hours-close').value;
            if (!start || !end) {
                message(out, 'Isi jam buka dan jam tutup.', true);
                return;
            }
            data.set('jam_buka', start + ' - ' + end);
        }
        busy = true;
        const controls = [...root.querySelectorAll('button[type=submit]')].filter(x => !x.disabled);
        const restoreBusy = window.merchantBusy?.(e.submitter, "Menyimpan…") || (() => {
        });
        controls.forEach(x => x.disabled = true);
        root.querySelectorAll('[data-dismiss-success],.ajax-field-error').forEach(x => x.remove());
        message(out, '');
        try {
            const res = await fetch(f.action, { method: 'POST', body: data, credentials: 'same-origin', headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' } });
            if (res.status === 419 || res.status === 401 || res.redirected)
                throw new Error('Sesi berakhir. Muat ulang halaman untuk melanjutkan.');
            const json = await res.json();
            if (!res.ok) {
                if (res.status === 422 && json.errors) {
                    let count = 0;
                    for (const [key, values] of Object.entries(json.errors)) {
                        const text = values.join(' ');
                        if (profile && targets[key])
                            message(targets[key], text, true);
                        else {
                            const input = f.elements.namedItem(key);
                            if (input && input.closest('.field') && (!profile || input.closest('.is-editing'))) {
                                const note = document.createElement('small');
                                note.className = 'ajax-field-error profile-feedback-error';
                                note.textContent = text;
                                input.closest('.field').append(note);
                            }
                            else
                                message(out, text, true);
                        }
                        count++;
                    }
                    if (count && out.hidden)
                        message(out, 'Periksa kembali data yang ditandai.', true);
                    return;
                }
                throw new Error(json.message || 'Perubahan belum dapat disimpan. Coba lagi.');
            }
            if (kind === 'delete') {
                if (json.redirect)
                    location.assign(json.redirect);
                return;
            }
            if (kind === 'password') {
                f.reset();
                if (json.token) {
                    document.querySelectorAll('input[name="_token"]').forEach(x => x.value = json.token);
                    const meta = q('meta[name="csrf-token"]');
                    if (meta)
                        meta.content = json.token;
                }
                message(out, json.message);
                return;
            }
            if (editing?.classList.contains('hours-panel')) {
                form.elements.namedItem('jam_buka').value = String(data.get('jam_buka'));
                root.querySelectorAll('[data-hour]').forEach(el => el.querySelector('span').textContent = q('#hours-' + el.dataset.hour).value || 'Belum diisi');
            }
            finishEdit();
            const m = json.messages || {};
            message(out, m.status || 'Profil berhasil disimpan.');
            message(photoNote, '');
            message(q('#coverNote'), '');
            foto.value = '';
            cover.value = '';
            q('#hapusFoto').value = '0';
            q('#hapusSampul').value = '0';
            const pic = document.createElement(json.photo ? 'img' : 'i');
            if (json.photo) {
                pic.src = json.photo;
                pic.alt = 'Foto toko';
                pic.style.cssText = 'width:100%;height:100%;object-fit:cover;border-radius:inherit';
            }
            else
                pic.className = 'bi bi-person';
            avatar.replaceChildren(pic);
            document.querySelectorAll('[data-merchant-avatar]').forEach(navAvatar => {
                const navPic = pic.cloneNode(true);
                if (json.photo) {
                    navPic.alt = 'Foto profil';
                    navPic.addEventListener('error', () => {
                        const fallback = document.createElement('i');
                        fallback.className = 'bi bi-person';
                        fallback.setAttribute('aria-hidden', 'true');
                        navAvatar.replaceChildren(fallback);
                    }, { once: true });
                }
                navAvatar.replaceChildren(navPic);
            });
            photoRemove.hidden = !json.photo;
            photoLabel.textContent = json.photo ? 'Edit foto profil' : 'Unggah foto profil';
            if (coverUrl)
                URL.revokeObjectURL(coverUrl);
            coverUrl = null;
            if (json.cover)
                preview.src = json.cover;
            else
                preview.removeAttribute('src');
            preview.hidden = !json.cover;
            remove.hidden = !json.cover;
            label.textContent = json.cover ? 'Ganti sampul' : 'Unggah sampul toko';
            const val = k => String(data.get(k) || '').trim();
            const ps = root.querySelectorAll('.store-identity p');
            if (ps[0])
                ps[0].lastChild.textContent = ' ' + (val('alamat') || 'Alamat belum diisi');
            if (ps[1])
                ps[1].lastChild.textContent = ' ' + (val('kategori') || 'Kategori belum diisi');
            q('.location-panel .mini-note').lastChild.textContent = val('jam_buka') ? ' Buka ' + val('jam_buka') : ' Jam buka belum diisi.';
            const email = root.querySelectorAll('.account-settings > .account-row small');
            if (email[0])
                email[0].textContent = val('email');
            if (email[1])
                email[1].textContent = json.verified ? 'Terverifikasi' : 'Belum terverifikasi';
        }
        catch (err) {
            message(out, err instanceof SyntaxError ? 'Respons server tidak valid. Coba lagi.' : err.message || 'Koneksi gagal.', true);
        }
        finally {
            restoreBusy();
            controls.forEach(x => x.disabled = false);
            busy = false;
        }
    }
    form.noValidate = true;
    const panels = [...root.querySelectorAll('.information-panel,.location-panel,.hours-panel')];
    let editing = null, snapshot = [];
    function finishEdit(cancel = false) {
        if (!editing)
            return;
        if (cancel)
            snapshot.forEach(([el, v]) => el.value = v);
        if (editing === pickupPanel) q('#pickupMap').hidden = true;
        editing.classList.remove('is-editing');
        editing.querySelectorAll('input:not([type=hidden]):not([disabled]),textarea').forEach(el => el.readOnly = true);
        root.querySelectorAll('.profile-display').forEach(el => {
            const field = form.elements.namedItem(el.dataset.valueFor);
            if (field)
                el.textContent = field.value.trim() || 'Belum diisi';
        });
        editing = null;
        snapshot = [];
        q('#storeNamePreview').textContent = q('#profilForm input[name=nama]').value.trim() || 'Nama toko belum diisi';
    }
    panels.forEach(panel => {
        const fields = [...panel.querySelectorAll('input:not([type=hidden]):not([disabled]),textarea')];
        fields.forEach(el => el.readOnly = true);
        const head = q('.card-head', panel);
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'profile-edit';
        btn.innerHTML = '<i class="bi bi-pencil"></i> Edit';
        head.append(btn);
        const foot = q('.form-foot,.pickup-actions', panel);
        const cancel = document.createElement('button');
        cancel.type = 'button';
        cancel.className = 'profile-cancel';
        cancel.textContent = 'Batal';
        foot.prepend(cancel);
        cancel.onclick = () => {
            if (!busy)
                finishEdit(true);
        };
        btn.onclick = () => {
            if (busy || mediaBusy || shopBusy)
                return;
            finishEdit(true);
            editing = panel;
            snapshot = (panel === pickupPanel ? [...fields, latField, lngField] : fields).map(el => [el, el.value]);
            panel.classList.add('is-editing');
            fields.forEach(el => el.readOnly = false);
        };
    });
    form.addEventListener('submit', e => {
        if (mediaBusy) {
            e.preventDefault();
            e.stopImmediatePropagation();
            const out = e.submitter?.closest('.hours-actions') ? q('#hoursFeedback') : e.submitter?.closest('.pickup-actions') ? q('#pickupFeedback') : q('#demoNotice');
            message(out, 'Tunggu unggahan foto selesai.', true);
        }
    });
    form.addEventListener('submit', submit);
    root.querySelectorAll('form[data-ajax]').forEach(f => f.addEventListener('submit', submit));
})();
;
(() => {
    const form = document.querySelector('form[data-ajax="password"]');
    if (!form)
        return;
    const buttons = form.querySelectorAll('[data-password-toggle]');
    function setVisibility(button, visible) {
        const input = document.getElementById(button.getAttribute('aria-controls'));
        input.type = visible ? 'text' : 'password';
        button.setAttribute('aria-pressed', String(visible));
        button.setAttribute('aria-label', visible ? 'Sembunyikan password' : 'Tampilkan password');
        button.querySelector('i').className = visible ? 'bi bi-eye-slash' : 'bi bi-eye';
    }
    buttons.forEach(button => button.addEventListener('click', () => {
        setVisibility(button, button.getAttribute('aria-pressed') !== 'true');
    }));
    form.addEventListener('reset', () => buttons.forEach(button => setVisibility(button, false)));
    form.closest('details').addEventListener('toggle', event => {
        if (!event.currentTarget.open)
            buttons.forEach(button => setVisibility(button, false));
    });
})();
