
<style>
:root{--fx-a:#6366f1;--fx-b:#06b6d4;--fx-c:#f43f5e}
body::before{content:"";position:fixed;inset:-20%;z-index:-1;pointer-events:none;
 background:
  radial-gradient(40% 40% at 15% 20%,color-mix(in srgb,var(--fx-a) 22%,transparent),transparent 70%),
  radial-gradient(35% 35% at 85% 15%,color-mix(in srgb,var(--fx-b) 20%,transparent),transparent 70%),
  radial-gradient(40% 40% at 70% 90%,color-mix(in srgb,var(--fx-c) 14%,transparent),transparent 70%);
 animation:fxAurora 22s ease-in-out infinite alternate}
@keyframes fxAurora{to{transform:translate3d(4%,3%,0) rotate(6deg) scale(1.08)}}
.main-content{animation:fxPage .5s cubic-bezier(.2,.8,.2,1)}
@keyframes fxPage{from{opacity:0;transform:translateY(10px)}}
.card{border-radius:18px;border:1px solid color-mix(in srgb,var(--bs-border-color) 70%,transparent);
 background:color-mix(in srgb,var(--bs-body-bg) 80%,transparent);backdrop-filter:blur(10px);
 box-shadow:0 6px 24px -14px rgba(30,41,90,.35);transition:transform .35s cubic-bezier(.2,.8,.2,1),box-shadow .35s}
.card.h-100:hover{transform:translateY(-4px);box-shadow:0 18px 40px -18px color-mix(in srgb,var(--fx-a) 55%,transparent)}
.btn{border-radius:12px;transition:transform .2s,box-shadow .2s}.btn:hover{transform:translateY(-1px)}.btn:active{transform:scale(.97)}
.btn-primary{background:linear-gradient(135deg,var(--fx-a),var(--fx-b));border:0}
.sidebar .nav-link{border-radius:12px;transition:transform .25s,background .25s,box-shadow .25s}
.sidebar .nav-link:hover{transform:translateX(4px)}
.sidebar .nav-link.active{background:linear-gradient(135deg,var(--fx-a),var(--fx-b))!important;color:#fff!important;box-shadow:0 10px 22px -10px var(--fx-a)}
.table>tbody>tr{transition:background .2s}
.table-hover>tbody>tr:hover{background:color-mix(in srgb,var(--fx-a) 8%,transparent)}
.fx-reveal{opacity:0;transform:translateY(18px) scale(.98);transition:opacity .6s ease,transform .6s cubic-bezier(.2,.8,.2,1);transition-delay:var(--d,0ms)}
.fx-reveal.in{opacity:1;transform:none}
#fx-bar{position:fixed;top:0;left:0;height:3px;width:0;z-index:3000;background:linear-gradient(90deg,var(--fx-a),var(--fx-b),var(--fx-c));transition:width .4s ease,opacity .3s}
#fx-fab{position:fixed;right:22px;bottom:22px;z-index:1500;display:flex;flex-direction:column;align-items:flex-end;gap:10px}
.fx-fab-btn{display:inline-flex;align-items:center;gap:8px;border:0;border-radius:999px;padding:11px 16px;font-weight:600;font-size:.85rem;color:#fff;text-decoration:none;
 background:linear-gradient(135deg,var(--fx-a),var(--fx-b));box-shadow:0 12px 28px -10px var(--fx-a);animation:fxPop .5s cubic-bezier(.2,1.4,.4,1) both;cursor:pointer}
.fx-fab-btn:hover{color:#fff;filter:brightness(1.08)}.fx-fab-btn.alt{background:linear-gradient(135deg,#10b981,#06b6d4)}
.fx-fab-btn kbd{background:rgba(255,255,255,.22);color:#fff;border-radius:6px;padding:1px 6px;font-size:.7rem}
@keyframes fxPop{from{opacity:0;transform:translateY(14px) scale(.8)}}
#fx-cmd{position:fixed;inset:0;z-index:4000;display:none;align-items:flex-start;justify-content:center;padding-top:14vh;background:rgba(10,12,30,.5);backdrop-filter:blur(6px)}
#fx-cmd.open{display:flex;animation:fxPage .2s ease}
.fx-cmd-box{width:min(620px,92vw);border-radius:20px;overflow:hidden;background:var(--bs-body-bg);border:1px solid var(--bs-border-color);box-shadow:0 40px 80px -20px rgba(0,0,0,.5)}
#fx-cmd-input{width:100%;border:0;outline:0;padding:18px 22px;font-size:1.05rem;background:transparent;color:var(--bs-body-color);border-bottom:1px solid var(--bs-border-color)}
#fx-cmd-list{list-style:none;margin:0;padding:8px;max-height:46vh;overflow:auto}
#fx-cmd-list li{display:flex;align-items:center;gap:12px;padding:10px 14px;border-radius:12px;cursor:pointer}
#fx-cmd-list li.sel{background:linear-gradient(135deg,color-mix(in srgb,var(--fx-a) 18%,transparent),color-mix(in srgb,var(--fx-b) 14%,transparent))}
#fx-cmd-list .t{font-weight:600}#fx-cmd-list .s{font-size:.78rem;color:var(--bs-secondary-color)}
#fx-cmd-list .tag{margin-left:auto;font-size:.68rem;text-transform:uppercase;letter-spacing:.06em;color:var(--bs-secondary-color)}
.fx-cmd-foot{padding:9px 18px;font-size:.72rem;color:var(--bs-secondary-color);border-top:1px solid var(--bs-border-color)}
@media(max-width:768px){#fx-fab .fx-fab-btn kbd{display:none}}
@media print{#fx-fab,#fx-bar,#fx-cmd{display:none!important}}
</style>

<div id="fx-bar"></div>
<div id="fx-fab"></div>
<div id="fx-cmd" aria-modal="true" role="dialog">
    <div class="fx-cmd-box">
        <input id="fx-cmd-input" placeholder="Cari mahasiswa, prodi, atau aksi…" autocomplete="off">
        <ul id="fx-cmd-list"></ul>
        <div class="fx-cmd-foot">↑↓ pilih · Enter buka · Esc tutup</div>
    </div>
</div>

<?php if (! (auth()->user()?->isAdmin())): ?>
<style>form:has(> input[name="_method"][value="DELETE"]){display:none!important}</style>
<?php endif; ?>

<script>
(function () {
    const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
    const $ = (s, r = document) => r.querySelector(s);

    /* ---- Progress bar saat pindah halaman ---- */
    const bar = $('#fx-bar');
    const go = () => { bar.style.opacity = 1; bar.style.width = '70%'; };
    document.addEventListener('click', e => {
        const a = e.target.closest('a[href]');
        if (a && a.origin === location.origin && !a.target && !a.hasAttribute('data-bs-toggle') && !a.getAttribute('href').startsWith('#')) go();
    });
    document.addEventListener('submit', go);
    addEventListener('pageshow', () => { bar.style.width = 0; bar.style.opacity = 0; });

    /* ---- Reveal berurutan ---- */
    if (!reduce && 'IntersectionObserver' in window) {
        const io = new IntersectionObserver(es => es.forEach(en => {
            if (!en.isIntersecting) return;
            const el = en.target; el.classList.add('in'); io.unobserve(el);
            setTimeout(() => { el.classList.remove('fx-reveal', 'in'); el.style.removeProperty('--d'); }, 1200);
        }), { threshold: .08 });
        document.querySelectorAll('.main-content .card, .main-content .alert').forEach((el, i) => {
            el.classList.add('fx-reveal'); el.style.setProperty('--d', Math.min(i, 8) * 70 + 'ms'); io.observe(el);
        });
    }

    /* ---- Count-up angka statistik ---- */
    if (!reduce) {
        document.querySelectorAll('.main-content .card :is(h1,h2,h3,h4,.display-4,.display-5,.display-6,.fs-1,.fs-2)').forEach(el => {
            const t = el.textContent.trim();
            if (!/^\d{1,7}$/.test(t) || el.children.length) return;
            const n = +t, t0 = performance.now();
            const tick = now => {
                const p = Math.min((now - t0) / 900, 1);
                el.textContent = Math.round(n * (1 - Math.pow(1 - p, 3)));
                if (p < 1) requestAnimationFrame(tick);
            };
            el.textContent = '0'; requestAnimationFrame(tick);
        });
    }

    /* ---- FAB kontekstual ---- */
    const fab = $('#fx-fab'), path = location.pathname.replace(/\/+$/, '');
    const add = (html, href, cls = '') => {
        const el = document.createElement(href ? 'a' : 'button');
        el.className = 'fx-fab-btn ' + cls; el.innerHTML = html; if (href) el.href = href; fab.appendChild(el); return el;
    };
    let m;
    if (path.endsWith('/mahasiswa')) add('<i class="bi bi-file-earmark-spreadsheet"></i> Ekspor CSV', <?php echo json_encode(route('mahasiswa.export'), 15, 512) ?> + location.search, 'alt');
    if ((m = path.match(/\/mahasiswa\/(\d+)$/))) add('<i class="bi bi-person-vcard"></i> Kartu Mahasiswa', <?php echo json_encode(url('/mahasiswa'), 15, 512) ?> + '/' + m[1] + '/kartu', 'alt');
    add('<i class="bi bi-search"></i> Cari cepat <kbd>Ctrl K</kbd>').onclick = () => open();

    /* ---- Command palette ---- */
    const box = $('#fx-cmd'), input = $('#fx-cmd-input'), list = $('#fx-cmd-list');
    const actions = [
        { title: 'Dashboard', icon: 'bi-speedometer2', url: <?php echo json_encode(route('dashboard'), 15, 512) ?>, type: 'Aksi' },
        { title: 'Data Mahasiswa', icon: 'bi-people-fill', url: <?php echo json_encode(route('mahasiswa.index'), 15, 512) ?>, type: 'Aksi' },
        { title: 'Tambah Mahasiswa', icon: 'bi-person-plus', url: <?php echo json_encode(route('mahasiswa.create'), 15, 512) ?>, type: 'Aksi' },
        { title: 'Program Studi', icon: 'bi-journal-bookmark-fill', url: <?php echo json_encode(route('prodi.index'), 15, 512) ?>, type: 'Aksi' },
        { title: 'Ekspor semua mahasiswa (CSV)', icon: 'bi-download', url: <?php echo json_encode(route('mahasiswa.export'), 15, 512) ?>, type: 'Aksi' },
        <?php if(auth()->user()?->isAdmin()): ?>
        { title: 'Riwayat Aktivitas', icon: 'bi-clock-history', url: <?php echo json_encode(route('riwayat'), 15, 512) ?>, type: 'Admin' },
        <?php endif; ?>
    ];
    let items = actions, sel = 0, timer;
    const render = () => {
        list.replaceChildren(...items.map((it, i) => {
            const li = document.createElement('li'); if (i === sel) li.className = 'sel';
            li.innerHTML = '<i class="bi ' + (it.icon || 'bi-arrow-right') + ' fs-5"></i><div><div class="t"></div><div class="s"></div></div><span class="tag"></span>';
            li.querySelector('.t').textContent = it.title; li.querySelector('.s').textContent = it.sub || '';
            li.querySelector('.tag').textContent = it.type; li.onclick = () => { location.href = it.url; };
            li.onmousemove = () => { sel = i; [...list.children].forEach((c, j) => c.classList.toggle('sel', j === i)); };
            return li;
        }));
        if (!items.length) list.innerHTML = '<li style="cursor:default">Tidak ada hasil.</li>';
    };
    function open() { box.classList.add('open'); input.value = ''; items = actions; sel = 0; render(); input.focus(); }
    function close() { box.classList.remove('open'); }
    addEventListener('keydown', e => {
        if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') { e.preventDefault(); box.classList.contains('open') ? close() : open(); }
        if (!box.classList.contains('open')) return;
        if (e.key === 'Escape') close();
        if (e.key === 'ArrowDown') { e.preventDefault(); sel = Math.min(sel + 1, items.length - 1); render(); }
        if (e.key === 'ArrowUp') { e.preventDefault(); sel = Math.max(sel - 1, 0); render(); }
        if (e.key === 'Enter' && items[sel]) location.href = items[sel].url;
    });
    box.addEventListener('click', e => { if (e.target === box) close(); });
    input.addEventListener('input', () => {
        clearTimeout(timer); const q = input.value.trim();
        if (q.length < 2) { items = actions.filter(a => a.title.toLowerCase().includes(q.toLowerCase())); sel = 0; return render(); }
        timer = setTimeout(async () => {
            try {
                const r = await fetch(<?php echo json_encode(route('search'), 15, 512) ?> + '?q=' + encodeURIComponent(q), { headers: { Accept: 'application/json' } });
                const data = await r.json();
                items = data.concat(actions.filter(a => a.title.toLowerCase().includes(q.toLowerCase()))); sel = 0; render();
            } catch (_) {}
        }, 180);
    });
})();
</script>
<?php /**PATH C:\Users\ACER NITRO\Documents\STITEK\PBF Kelompok\SIM Update\resources\views/layouts/partials/fx.blade.php ENDPATH**/ ?>