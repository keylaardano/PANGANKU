(() => {
    async function recover(img) {
        if (!(img instanceof HTMLImageElement) || img.dataset.scanPhotoRetried)
            return;
        const url = new URL(img.getAttribute('src') || '', location.href);
        const match = url.pathname.match(/^(.*\/merchant\/scan\/\d+)\/foto\/(atas|kanan|kiri)$/);
        if (url.origin !== location.origin || !match)
            return;
        img.dataset.scanPhotoRetried = '1';
        try {
            const res = await fetch(match[1] + '?photo_data=' + match[2], { headers: { 'Accept': 'application/json' }, credentials: 'same-origin', cache: 'no-store' });
            if (!res.ok)
                throw new Error('HTTP ' + res.status);
            const data = await res.json();
            if (!/^data:image\/(jpeg|png|webp);base64,/.test(data.src))
                throw new Error('Invalid image');
            img.src = data.src;
            if (img.parentElement?.tagName === 'A')
                img.parentElement.href = data.src;
        }
        catch (error) {
            console.warn('Foto scan tidak dapat dimuat:', error);
        }
    }
    document.addEventListener('error', event => recover(event.target), true);
    document.querySelectorAll('img').forEach(img => {
        if (img.complete && !img.naturalWidth)
            recover(img);
    });
})();
function initScanReview() {
    const q = s => {
        const node = document.querySelector(s);
        if (!node)
            throw new Error('Elemen Scan AI tidak ditemukan: ' + s);
        return node;
    }, panel = q('#pkReview');
    if (!panel)
        throw new Error('Panel review Scan AI tidak ditemukan.');
    const form = q('#pkForm'), base = panel.dataset.base;
    let current = null, busy = false, dirty = false, reviewGrade = '', reviewValid = false;
    form.addEventListener("input", () => dirty = true);
    const moneyNames = ['harga_normal', 'harga_jual'];
    const moneyFormat = v => {
        const n = Number(v);
        return v !== '' && v != null && Number.isSafeInteger(n) && n >= (panel.dataset.rescan ? 0 : 1) && n <= 9999999999 ? n.toLocaleString('id-ID') : '';
    };
    for (const name of moneyNames) {
        const input = form.elements[name];
        input.addEventListener('input', () => {
            const digits = input.value.replace(/[^0-9]/g, '').slice(0, 10);
            input.value = digits ? Number(digits).toLocaleString('id-ID') : '';
        });
    }
    const stock = form.elements.stok;
    form.querySelectorAll('[data-stock-step]').forEach(b => b.addEventListener('click', () => {
        const n = Number(stock.value);
        stock.value = String(Math.min(99999999, Math.max(panel.dataset.rescan ? 0 : 1, (Number.isInteger(n) ? n : 0) + Number(b.dataset.stockStep))));
        stock.dispatchEvent(new Event('input', { bubbles: true }));
    }));
    window.addEventListener("beforeunload", e => {
        if (dirty) {
            e.preventDefault();
            e.returnValue = "";
        }
    });
    const msg = t => {
        const n = q('#pkMessage');
        clearTimeout(n._timer);
        n.textContent = t;
        if (t)
            n._timer = setTimeout(() => n.textContent = '', 4000);
    };
    async function api(url, method = 'GET', body) {
        const r = await fetch(url, { method, headers: { Accept: 'application/json', 'X-CSRF-TOKEN': panel.dataset.token, 'Content-Type': 'application/json' }, ...(body ? { body: JSON.stringify(body) } : {}) });
        const d = await r.json().catch(() => null);
        if (!r.ok || !d)
            throw Error(d?.errors ? Object.values(d.errors).flat().join(' ') : d?.message || `Permintaan gagal (${r.status})`);
        return d;
    }
    function el(tag, text, cls) {
        const e = document.createElement(tag);
        e.textContent = text;
        if (cls)
            e.className = cls;
        return e;
    }
    const openScan = async (id) => {
        if (busy)
            return;
        if (dirty && !confirm("Tinggalkan perubahan yang belum disimpan?"))
            return;
        busy = true;
        try {
            const s = await api(base + '/' + encodeURIComponent(id));
            if (panel.dataset.rescan && (String(s.product_id) !== panel.dataset.rescan || s.status !== "rescan_pending"))
                throw Error("Hasil pembaruan tidak tersedia.");
            if (s.product_id && !panel.dataset.rescan) {
                dirty = false;
                location.assign(panel.dataset.products + "/" + s.product_id);
                return;
            }
            current = s.id;
            dirty = false;
            const url = new URL(location.href);
            url.searchParams.set('scan', s.id);
            url.searchParams.delete('review');
            history.replaceState(null, '', url);
            const newLink = document.querySelector("#scanNew");
            if (newLink)
                newLink.hidden = false;
            panel.hidden = false;
            q('#scanCapture').hidden = true;
            q('#stepPhoto').removeAttribute('aria-current');
            q('#stepReview').setAttribute('aria-current', 'step');
            document.dispatchEvent(new Event('scan:review'));
            form.reset();
            msg('');
            const r = q('#scanResultRoot');
            r.replaceChildren();
            const grade = String(s.grade ?? '').toUpperCase();
            const labels = { A: 'Sangat Baik', B: 'Baik', C: 'Cukup Baik', D: 'Perlu Perhatian', E: 'Perlu Pemeriksaan' };
            const score = Number(s.skor_kualitas);
            const hasScore = s.skor_kualitas != null && s.skor_kualitas !== '' && Number.isFinite(score) && score >= 0 && score <= 100 && s.hasil_analisis?.memadai !== false;
            const valid = Object.hasOwn(labels, grade) && hasScore;
            reviewGrade = grade;
            reviewValid = valid;
            const top = el('div', '', 'scan-grade-card grade-' + (valid ? grade : 'unknown'));
            const mark = el('div', '', 'scan-grade-mark');
            mark.append(el('small', 'GRADE'), el('strong', valid ? grade : '—'));
            const detail = el('div', '', 'scan-grade-detail');
            detail.append(el('small', 'HASIL ANALISIS AI'), el('strong', valid ? labels[grade] : 'Belum dapat dinilai'), el('small', 'Penilaian kualitas visual'));
            const value = el('div', '', 'scan-grade-value');
            value.append(el('strong', valid ? new Intl.NumberFormat('id-ID', { maximumFractionDigits: 2 }).format(score) : '—'), el('small', '/ 100'));
            top.append(mark, detail, value);
            r.append(top);
            const result = s.hasil_analisis || {};
            const field = (title, value) => {
                const n = el('div', '', 'ai-field');
                n.append(el('small', title), el('p', value || 'Belum tersedia.'));
                return n;
            };
            const group = (title, cls) => {
                const n = el('section', '', 'ai-group ' + cls);
                n.append(el('h4', title));
                r.append(n);
                return n;
            };
            const quality = group('Informasi Produk', 'ai-quality');
            quality.append(field('Nama Produk', result.nama_produk || s.nama_produk), field('Kondisi Produk', s.kondisi_visual), field('Catatan AI', [s.catatan_ai, result.alasan_skor].filter(Boolean).join(' ')), field('Saran Penyimpanan', valid && grade === 'E' ? 'Simpan terpisah dalam wadah tertutup sebelum disalurkan ke pengelola kompos atau pakan yang memenuhi syarat.' : result.saran_penyimpanan || ({ freezer: 'Freezer', kulkas: 'Kulkas', suhu_ruang: 'Suhu ruang' }[result.penyimpanan])));
            const sales = { A: ['Rumah tangga, restoran, dan katering.', 'Tawarkan untuk kebutuhan sehari-hari setelah pemeriksaan kondisi produk.'], B: ['Rumah tangga, warung makan, dan UMKM.', 'Periksa kekurangan fisik produk sebelum dijual.'], C: ['Rumah tangga dan usaha pengolahan makanan.', 'Utamakan sebagai bahan olahan jika keamanan pangan telah dipastikan.'], D: ['Usaha pengolahan makanan dan dapur komunitas.', 'Periksa keamanan terlebih dahulu dan segera manfaatkan jika masih layak.'], E: ['Pengelola kompos atau pengelola pakan yang memenuhi persyaratan.', 'Utamakan kompos jika sesuai. Produk busuk atau berjamur jangan dijadikan pakan.'] };
            const selling = group('Rekomendasi Penjualan', 'ai-selling');
            const policy = valid ? sales[grade] : ['Belum dapat ditentukan.', 'Hasil penilaian belum memadai.'];
            selling.append(field('Target Pembeli', policy[0]), field('Saran Penjualan', policy[1]));
            const advice = String(result.rekomendasi_penjualan || '').trim();
            if (valid && grade !== 'E' && advice && !/diskon|harga|rupiah|%|rp\s*\d/i.test(advice))
                selling.append(field('Saran AI untuk Produk', advice));
            r.append(el('p', 'Penilaian AI terbatas pada kondisi visual, bukan jaminan keamanan pangan.', 'ai-limit'));
            const model = s.model_ai || result.model_ai;
            const attribution = el('div', '', 'ai-attribution');
            const symbol = el('span', '', 'ai-attribution-icon');
            symbol.setAttribute('aria-hidden', 'true');
            if (model) {
                const logo = document.createElement('img');
                logo.src = panel.dataset.geminiLogo;
                logo.alt = '';
                symbol.append(logo);
            }
            else {
                symbol.textContent = '✦';
            }
            const meta = el('div', '', 'ai-attribution-meta');
            meta.append(el('strong', model ? 'Powered by Google Gemini' : 'Informasi model AI'), el('small', model || 'Model AI tidak tercatat.'));
            attribution.append(symbol, meta);
            r.append(attribution);
            const photos = q('#pkPhotos');
            photos.replaceChildren();
            for (const a of ['atas', 'kanan', 'kiri']) {
                const f = document.createElement('figure'), im = document.createElement('img');
                im.src = base + '/' + s.id + '/foto/' + a;
                im.alt = 'Foto ' + a;
                const link = el('a', '');
                link.href = im.src;
                link.target = '_blank';
                link.rel = 'noopener';
                link.setAttribute('aria-label', 'Lihat foto ' + a + ' ukuran penuh');
                link.append(im);
                f.append(link, el('figcaption', a));
                photos.append(f);
            }
            const ai = s.hasil_analisis || {};
            const category = Array.from(form.elements.category_id.options).find(o => o.textContent.trim().toLowerCase() === String(ai.kategori || '').toLowerCase());
            for (const [k, v] of Object.entries({ nama_produk: s.nama_produk, deskripsi: ai.deskripsi || s.kondisi_visual || '', category_id: category?.value || '', kondisi_penyimpanan: grade === 'E' ? '' : ai.penyimpanan || '', kondisi_penjual: '', ...(s.data_penjual || {}) })) {
                if (form.elements.namedItem(k))
                    form.elements.namedItem(k).value = v ?? '';
            }
            for (const name of moneyNames) {
                const input = form.elements[name];
                const old = input.value;
                input.value = moneyFormat(old);
                if (old && !input.value)
                    msg('Periksa kembali harga lama; masukkan rupiah bulat.');
            }
            form.elements.konfirmasi_kondisi.checked = false;
            const draftOnly = !valid;
            q('#pkConfirmText').textContent = grade === 'E' ? 'Saya memastikan produk hanya ditawarkan untuk pemanfaatan nonkonsumsi manusia.' : 'Saya telah memeriksa produk dan memastikan kelayakan konsumsi.';
            form.elements.konfirmasi_kondisi.required = !draftOnly;
            form.elements.konfirmasi_kondisi.disabled = draftOnly;
            form.elements.konfirmasi_kondisi.closest('label').hidden = draftOnly;
            q('#pkGradeWarning').hidden = valid && grade !== 'E' && grade !== 'D';
            q('#pkGradeWarning').textContent = valid ? (grade === 'E' ? 'Khusus pemanfaatan nonkonsumsi manusia.' : 'Grade D: pastikan keamanan pangan sebelum publikasi.') : 'Hasil analisis belum memadai. Publikasi tidak tersedia.';
            form.hidden = !!s.product_id && !panel.dataset.rescan;
            if (panel.dataset.rescan) {
                q("#pkGradeWarning").hidden = false;
                q("#pkGradeWarning").textContent = valid ? "Grade sebelumnya: " + panel.dataset.oldGrade + " → Grade terbaru: " + grade + (grade === "E" ? ". Khusus nonkonsumsi manusia." : "") : "Hasil analisis belum memadai. Ulangi pemeriksaan.";
                q("#pkConfirmText").textContent = grade === "E" ? "Saya memastikan produk hanya untuk nonkonsumsi manusia." : "Saya telah memeriksa kondisi aktual produk dan memastikan kelayakan konsumsi.";
                form.querySelector("[type=submit]").textContent = "Simpan Perubahan";
            }
            form.querySelector('[type=submit]').disabled = !valid;
            q('#pkState').textContent = panel.dataset.rescan ? 'Pembaruan' : s.product_id ? 'Sudah terbit' : '';
            const link = q('#pkPublished');
            link.hidden = !!panel.dataset.rescan || !s.product_id;
            if (s.product_id)
                link.href = panel.dataset.products + '/' + s.product_id;
            panel.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
        finally {
            busy = false;
        }
    };
    async function save() {
        const publish = true;
        if (busy || !current)
            return;
        if (publish && !reviewValid) {
            msg('Hasil analisis belum memadai.');
            return;
        }
        const data = Object.fromEntries(new FormData(form));
        for (const name of moneyNames) {
            data[name] = data[name].replace(/\./g, '');
        }
        for (const name of ['stok', ...moneyNames]) {
            const v = data[name];
            if (v !== '' && (!/^\d+$/.test(v) || Number(v) < 1 || Number(v) > (name === 'stok' ? 99999999 : 9999999999))) {
                msg('Stok dan harga harus berupa bilangan bulat positif.');
                return;
            }
        }
        if (!publish) {
            delete data.konfirmasi_kondisi;
        }
        if (publish && Number(data.harga_jual) > Number(data.harga_normal)) {
            msg('Harga jual tidak boleh melebihi harga normal.');
            return;
        }
        busy = true;
        const restoreBusy = window.merchantBusy?.(form.querySelector('[type=submit]'), 'Menerbitkan…') || (() => {
        });
        form.querySelectorAll('button').forEach(b => b.disabled = true);
        msg('');
        try {
            const d = await api(base + '/' + current + (publish ? '/publish' : ''), publish ? 'POST' : 'PATCH', data);
            dirty = false;
            if (publish) {
                q('#stepReview').removeAttribute('aria-current');
                q('#stepPublish').setAttribute('aria-current', 'step');
                location.assign(panel.dataset.products);
                return;
            }
            msg('');
        }
        catch (e) {
            msg(e.message);
        }
        finally {
            restoreBusy();
            busy = false;
            form.querySelectorAll('button').forEach(b => b.disabled = b.type === 'submit' && (!reviewValid));
        }
    }
    document.querySelector('#pkCancel')?.addEventListener('click', e => {
        if (busy) {
            e.preventDefault();
            return;
        }
        if (!confirm('Batalkan penambahan produk? Data produk tidak akan dipublikasikan.')) {
            e.preventDefault();
            return;
        }
        dirty = false;
    });
    form.onsubmit = async (e) => {
        e.preventDefault();
        if (!panel.dataset.rescan) {
            save();
            return;
        }
        if (busy || !current || !reviewValid || !form.elements.konfirmasi_kondisi.checked)
            return;
        busy = true;
        const btn = form.querySelector("[type=submit]");
        const restoreBusy = window.merchantBusy?.(btn, "Menyimpan…") || (() => {
        });
        btn.disabled = true;
        try {
            const d = await api(panel.dataset.apply.replace("SCAN_ID", encodeURIComponent(current)), "POST", { ...Object.fromEntries(new FormData(form)), harga_normal: form.elements.harga_normal.value.replace(/\./g, ''), harga_jual: form.elements.harga_jual.value.replace(/\./g, ''), konfirmasi: 1 });
            dirty = false;
            q("#stepReview").removeAttribute("aria-current");
            q("#stepPublish").setAttribute("aria-current", "step");
            location.assign(d.redirect);
        }
        catch (err) {
            msg(err.message);
        }
        finally {
            restoreBusy();
            busy = false;
            btn.disabled = false;
        }
    };
    document.querySelectorAll('[data-scan-id]').forEach(b => b.onclick = () => openScan(b.dataset.scanId).catch(e => {
        panel.hidden = false;
        msg(e.message);
    }));
    document.querySelectorAll('[data-delete]').forEach(b => b.onclick = async () => {
        if (!confirm('Hapus draft scan ini?'))
            return;
        try {
            await api(base + '/' + b.dataset.delete, 'DELETE');
            b.closest('article')?.remove();
        }
        catch (e) {
            let n = b.closest('article').querySelector('.draft-notice');
            if (!n) {
                n = el('p', '', 'draft-notice');
                b.closest('article').append(n);
            }
            n.textContent = e.message;
        }
    });
    window.pkOpenScan = openScan;
    return openScan;
}
function baseUrl(id) {
    const u = new URL(location.href);
    u.searchParams.set("scan", id);
    u.hash = "";
    return u.href;
}
function initScanCamera(openScan) {
    const q = s => {
        const node = document.querySelector(s);
        if (!node)
            throw new Error('Elemen Scan AI tidak ditemukan: ' + s);
        return node;
    }, video = q('#cameraVideo'), input = q('#scanAngleInput'), analyze = q('#scanAnalyze'), photos = new Map();
    let deviceId = "", devices = [], generation = 0, stream, slot = "tengah", busy = false, starting = false, facing = matchMedia("(pointer: coarse)").matches ? "environment" : "user";
    const angles = ["tengah", "kanan", "kiri"];
    const select = k => {
        slot = k;
        document.querySelectorAll("[data-select]").forEach(b => b.setAttribute("aria-pressed", String(b.dataset.select === k)));
        document.querySelectorAll("[data-slot]").forEach(b => b.classList.toggle("selected", b.dataset.slot === k));
        q("#activeAngle").textContent = "· " + ({ tengah: "Atas", kanan: "Kanan", kiri: "Kiri" }[k]) + " dipilih";
    };
    const sync = () => {
        analyze.disabled = busy || photos.size !== 3 || (!!document.querySelector("#rescanBatch") && !q("#rescanBatch").checked);
        q('#scanPhotoCount').textContent = photos.size + ' / 3 foto';
        q('#cameraShutter').disabled = busy || !stream || starting;
        q('#cameraFlip').disabled = busy || !stream || starting || devices.length < 2;
        q('#cameraUpload').disabled = busy;
        document.querySelectorAll('[data-remove],[data-select]').forEach(b => b.disabled = busy);
    };
    const notice = msg => {
        let e = q('#scanNotice');
        if (!e) {
            e = document.createElement('p');
            e.id = 'scanNotice';
            e.className = 'alert alert-light border';
            e.setAttribute('role', 'status');
            analyze.parentElement.after(e);
        }
        analyze.parentElement.after(e);
        clearTimeout(e._timer);
        e.textContent = msg;
        if (msg)
            e._timer = setTimeout(() => e.textContent = '', 4000);
    };
    const setPhoto = (k, file) => {
        if (!file || busy)
            return;
        if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type) || file.size > 5242880) {
            window.merchantFeedback?.(q('#cameraUpload'), 'Gunakan JPG, PNG atau WebP maksimal 5 MB.', true);
            return;
        }
        const img = q('[data-thumb="' + k + '"]');
        if (img.src.startsWith('blob:'))
            URL.revokeObjectURL(img.src);
        photos.set(k, file);
        img.src = URL.createObjectURL(file);
        img.hidden = false;
        q('[data-remove="' + k + '"]').hidden = false;
        select(angles.find(a => !photos.has(a)) || k);
        notice('');
        sync();
    };
    const capture = k => {
        if (busy || starting)
            return;
        slot = k;
        if (!stream) {
            input.value = '';
            input.click();
            return;
        }
        const vw = video.videoWidth, vh = video.videoHeight, w = video.clientWidth, h = video.clientHeight;
        if (!vw || !vh || !w || !h || video.readyState < 2) {
            cameraNotice('Kamera belum siap. Coba lagi.');
            return;
        }
        const ratio = w / h, sw = Math.min(vw, vh * ratio), sh = Math.min(vh, vw / ratio);
        const sx = (vw - sw) / 2, sy = (vh - sh) / 2, scale = Math.min(1, 1600 / Math.max(sw, sh));
        const c = document.createElement('canvas');
        c.width = Math.max(1, Math.round(sw * scale));
        c.height = Math.max(1, Math.round(sh * scale));
        const ctx = c.getContext('2d');
        if (!ctx) {
            cameraNotice('Foto tidak dapat diambil.');
            return;
        }
        if (video.classList.contains('mirror')) {
            ctx.translate(c.width, 0);
            ctx.scale(-1, 1);
        }
        ctx.drawImage(video, sx, sy, sw, sh, 0, 0, c.width, c.height);
        c.toBlob(b => {
            if (b)
                setPhoto(k, b);
            else
                cameraNotice('Foto gagal dibuat. Coba lagi.');
        }, 'image/jpeg', .85);
    };
    const stop = () => {
        generation++;
        stream?.getTracks().forEach(t => t.stop());
        stream = null;
        video.srcObject = null;
        video.hidden = true;
        q('#cameraOff').hidden = false;
        q('#cameraStop').hidden = true;
        q('#cameraMode').textContent = 'Kamera belum aktif';
        sync();
    };
    const cameraNotice = t => {
        const n = q('#cameraNotice');
        clearTimeout(n._timer);
        n.textContent = t;
        if (t)
            n._timer = setTimeout(() => n.textContent = '', 4000);
    };
    const fitPreview = () => {
        if (video.videoWidth && video.videoHeight)
            q('#cameraStage').style.setProperty('--preview-ratio', video.videoWidth + ' / ' + video.videoHeight);
    };
    video.addEventListener('loadedmetadata', fitPreview);
    video.addEventListener('resize', fitPreview);
    const mirror = () => video.classList.toggle('mirror', q('#cameraMirror').checked);
    const start = async () => {
        if (starting || busy)
            return;
        starting = true;
        stop();
        const ticket = generation;
        sync();
        try {
            if (!navigator.mediaDevices?.getUserMedia)
                throw Error('Kamera memerlukan HTTPS atau localhost.');
            const next = await navigator.mediaDevices.getUserMedia({ video: deviceId ? { deviceId: { exact: deviceId } } : { facingMode: { ideal: facing } }, audio: false });
            if (ticket !== generation) {
                next.getTracks().forEach(t => t.stop());
                return;
            }
            stream = next;
            video.srcObject = stream;
            await video.play();
            fitPreview();
            if (ticket !== generation)
                return;
            const settings = stream.getVideoTracks()[0].getSettings();
            devices = (await navigator.mediaDevices.enumerateDevices()).filter(d => d.kind === 'videoinput');
            if (ticket !== generation)
                return;
            const picker = q('#cameraDevice');
            picker.replaceChildren(new Option('Otomatis', ''));
            devices.forEach((d, i) => picker.add(new Option(d.label || 'Kamera ' + (i + 1), d.deviceId)));
            picker.value = settings.deviceId || '';
            deviceId = picker.value;
            q('#cameraMirror').checked = settings.facingMode === 'user' || (!settings.facingMode && facing === 'user');
            mirror();
            video.hidden = false;
            q('#cameraOff').hidden = true;
            q('#cameraStop').hidden = false;
            q('#cameraMode').textContent = settings.facingMode === 'environment' ? 'Kamera belakang' : settings.facingMode === 'user' ? 'Kamera depan' : 'Webcam aktif';
            cameraNotice('');
        }
        catch (e) {
            if (ticket === generation) {
                stop();
                cameraNotice(e.message || 'Kamera tidak tersedia. Gunakan galeri.');
            }
        }
        finally {
            starting = false;
            sync();
        }
    };
    q('#cameraOff button').addEventListener('click', start);
    q('#cameraStop').addEventListener('click', stop);
    document.addEventListener('scan:review', stop);
    q('#cameraMirror').onchange = mirror;
    q('#cameraGrid').onchange = e => q('.camera-grid').hidden = !e.target.checked;
    q('#cameraDevice').onchange = e => {
        deviceId = e.target.value;
        start();
    };
    q('#cameraFlip').onclick = () => {
        if (devices.length < 2)
            return;
        const i = devices.findIndex(d => d.deviceId === deviceId);
        deviceId = devices[(i + 1) % devices.length].deviceId;
        facing = facing === 'user' ? 'environment' : 'user';
        start();
    };
    document.addEventListener('keydown', e => {
        if (e.code === 'Space' && !e.repeat && e.target === document.body && !q('#scanCapture').hidden && !q('#cameraShutter').disabled) {
            e.preventDefault();
            capture(slot);
        }
    });
    q('#cameraUpload').onclick = () => {
        input.value = '';
        input.click();
    };
    q('#cameraShutter').onclick = () => capture(slot);
    document.querySelectorAll('[data-select]').forEach(b => b.onclick = () => select(b.dataset.select));
    select(slot);
    Array.from(document.querySelectorAll('[data-slot]'), row => row.dataset.slot).forEach(k => {
        q('[data-remove="' + k + '"]').addEventListener('click', () => {
            if (busy)
                return;
            const img = q('[data-thumb="' + k + '"]');
            if (img.src.startsWith('blob:'))
                URL.revokeObjectURL(img.src);
            img.removeAttribute('src');
            img.hidden = true;
            photos.delete(k);
            select(k);
            q('[data-remove="' + k + '"]').hidden = true;
            sync();
        });
    });
    input.onchange = () => {
        if (slot)
            setPhoto(slot, input.files[0]);
    };
    document.querySelector("#rescanBatch")?.addEventListener("change", sync);
    analyze.addEventListener('click', async () => {
        if (busy || photos.size !== 3)
            return;
        busy = true;
        sync();
        const loader = q('#scanProgress');
        const status = q('#aiLoadingStatus');
        status.textContent = 'Mengirim foto dan menunggu hasil analisis AI…';
        for (const im of loader.querySelectorAll('[data-ai-preview]'))
            im.src = q('[data-thumb="' + im.dataset.aiPreview + '"]').src;
        q("#scanInputs").hidden = true;
        loader.hidden = false;
        analyze.setAttribute('aria-busy', 'true');
        const form = new FormData();
        form.append('nama_produk', q('#scanNama').value);
        if (q('#pkReview').dataset.rescan) {
            if (!q('#rescanBatch').checked) {
                notice('Konfirmasi batch yang sama terlebih dahulu.');
                loader.hidden = true;
                q('#scanInputs').hidden = false;
                analyze.removeAttribute('aria-busy');
                busy = false;
                sync();
                return;
            }
            form.append('batch_sama', '1');
        }
        for (const [k, f] of photos)
            form.append('foto_' + (k === 'tengah' ? 'atas' : k), f, 'foto.' + ({ 'image/jpeg': 'jpg', 'image/png': 'png', 'image/webp': 'webp' }[f.type]));
        try {
            const res = await fetch(q('#pkReview').dataset.store, { method: 'POST', headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': q('#pkReview').dataset.token }, body: form });
            const data = await res.json().catch(() => null);
            if (!res.ok || !data?.hasil)
                throw new Error((data?.errors ? Object.values(data.errors).flat().join(' ') : data?.message) || ('Analisis gagal (HTTP ' + res.status + '). Periksa sesi, ukuran foto atau server.'));
            history.replaceState(null, "", baseUrl(data.id));
            status.textContent = "Analisis selesai. Menyiapkan hasil review…";
            try {
                await openScan(data.id);
            }
            catch (e) {
                throw new Error("Scan tersimpan. Muat ulang halaman untuk melihat hasil: " + e.message);
            }
            history.replaceState(null, '', baseUrl(data.id));
        }
        catch (e) {
            notice(e.message);
            q('#scanProgress').hidden = true;
        }
        finally {
            loader.hidden = true;
            q("#scanInputs").hidden = false;
            analyze.removeAttribute('aria-busy');
            loader.querySelectorAll('[data-ai-preview]').forEach(im => im.removeAttribute('src'));
            busy = false;
            sync();
        }
    });
    window.addEventListener('pagehide', () => {
        stop();
        document.querySelectorAll('[data-thumb]').forEach(i => {
            if (i.src.startsWith('blob:'))
                URL.revokeObjectURL(i.src);
        });
    });
    sync();
}
function bootScan() {
    if (window.__pkScanV8Booted)
        return;
    window.__pkScanV8Booted = true;
    try {
        const openScan = initScanReview();
        initScanCamera(openScan);
        const id = new URLSearchParams(location.search).get('scan') || new URLSearchParams(location.search).get('review');
        if (id && /^\d+$/.test(id))
            openScan(id).catch(e => window.merchantFeedback?.(document.querySelector('#scanAnalyze'), e.message, true));
    }
    catch (e) {
        console.error("PANGANKU Scan:", e);
        const n = document.createElement("p");
        n.className = "alert alert-danger";
        n.textContent = "Scan AI gagal dimuat: " + e.message;
        document.querySelector("#appView")?.prepend(n);
    }
}
if (document.readyState === "loading")
    document.addEventListener("DOMContentLoaded", bootScan, { once: true });
else
    bootScan();
