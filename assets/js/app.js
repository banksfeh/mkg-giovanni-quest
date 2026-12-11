(function () {
    'use strict';
    document.documentElement.classList.add('js');

    var $ = function (s, c) { return (c || document).querySelector(s); };
    var $$ = function (s, c) { return Array.prototype.slice.call((c || document).querySelectorAll(s)); };
    var reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var finePointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches;

    /* ================= Toast ================= */
    var toast = $('.toast'), toastTimer;
    function showToast(msg) {
        toast.textContent = msg;
        toast.classList.add('show');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(function () { toast.classList.remove('show'); }, 2000);
    }

    /* ================= Confete ================= */
    var cv = $('.confetti'), cx = cv.getContext('2d'), bits = [], raf = null;
    var colors = ['#22e5ff', '#a855f7', '#f472b6', '#fbbf24', '#4ade80'];
    function sizeConfetti() { cv.width = innerWidth * devicePixelRatio; cv.height = innerHeight * devicePixelRatio; }
    sizeConfetti(); addEventListener('resize', sizeConfetti);
    function confetti(x, y, amount) {
        if (reduced) return;
        var r = devicePixelRatio;
        for (var i = 0; i < (amount || 40); i++) {
            var a = Math.random() * Math.PI * 2, s = 4 + Math.random() * 8;
            bits.push({ x: x * r, y: y * r, vx: Math.cos(a) * s * r, vy: (Math.sin(a) * s - 6) * r, w: (4 + Math.random() * 5) * r, h: (6 + Math.random() * 8) * r,
                rot: Math.random() * 6, vr: (Math.random() - .5) * .4, c: colors[i % colors.length], life: 1 });
        }
        if (!raf) raf = requestAnimationFrame(tick);
    }
    function tick() {
        cx.clearRect(0, 0, cv.width, cv.height);
        bits = bits.filter(function (b) { return b.life > 0; });
        bits.forEach(function (b) {
            b.vy += .35 * devicePixelRatio; b.vx *= .985; b.x += b.vx; b.y += b.vy; b.rot += b.vr; b.life -= .012;
            cx.save(); cx.globalAlpha = Math.max(b.life, 0); cx.translate(b.x, b.y); cx.rotate(b.rot);
            cx.fillStyle = b.c; cx.fillRect(-b.w / 2, -b.h / 2, b.w, b.h); cx.restore();
        });
        raf = bits.length ? requestAnimationFrame(tick) : null;
        if (!raf) cx.clearRect(0, 0, cv.width, cv.height);
    }
    function burstFrom(el, amount) {
        var r = el.getBoundingClientRect();
        confetti(r.left + r.width / 2, r.top + r.height / 2, amount);
    }

    /* ================= Copiar coordenadas ================= */
    function fallbackCopy(text) {
        var ta = document.createElement('textarea');
        ta.value = text; ta.style.position = 'fixed'; ta.style.opacity = '0';
        document.body.appendChild(ta); ta.select();
        var ok = false;
        try { ok = document.execCommand('copy'); } catch (e) { ok = false; }
        document.body.removeChild(ta);
        return ok;
    }
    document.addEventListener('click', function (ev) {
        var btn = ev.target.closest('.coord');
        if (!btn) return;
        var text = btn.getAttribute('data-copy');
        var label = $('.coord-action', btn);
        var done = function () {
            btn.classList.remove('copied'); void btn.offsetWidth; btn.classList.add('copied');
            label.textContent = 'copiado!';
            showToast('📍 ' + text + ' copiado. Agora é só colar no jogo.');
            burstFrom(btn, 14);
            setTimeout(function () { btn.classList.remove('copied'); label.textContent = 'copiar'; }, 1800);
        };
        var fail = function () { showToast('Não deu pra copiar. Copie a coordenada na mão.'); };
        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(text).then(done, function () { fallbackCopy(text) ? done() : fail(); });
        } else {
            fallbackCopy(text) ? done() : fail();
        }
    });

    /* ================= Efeito ripple nos botões ================= */
    document.addEventListener('pointerdown', function (ev) {
        var b = ev.target.closest('.btn');
        if (!b || reduced) return;
        var r = b.getBoundingClientRect(), d = Math.max(r.width, r.height);
        var s = document.createElement('span');
        s.className = 'ripple';
        s.style.width = s.style.height = d + 'px';
        s.style.left = (ev.clientX - r.left - d / 2) + 'px';
        s.style.top = (ev.clientY - r.top - d / 2) + 'px';
        b.appendChild(s);
        setTimeout(function () { s.remove(); }, 650);
    });

    /* ================= Botões magnéticos ================= */
    if (finePointer && !reduced) {
        $$('.magnetic').forEach(function (b) {
            b.addEventListener('mousemove', function (ev) {
                var r = b.getBoundingClientRect();
                b.style.transform = 'translate(' + (ev.clientX - r.left - r.width / 2) * .25 + 'px,' + (ev.clientY - r.top - r.height / 2) * .35 + 'px)';
            });
            b.addEventListener('mouseleave', function () { b.style.transform = ''; });
        });
    }

    /* ================= Holofote + inclinação 3D nos cards ================= */
    if (finePointer && !reduced) {
        var glow = $('.cursor-glow');
        addEventListener('mousemove', function (ev) {
            glow.style.setProperty('--mx', ev.clientX + 'px');
            glow.style.setProperty('--my', ev.clientY + 'px');
            var card = ev.target.closest && ev.target.closest('.glass, .clan-card, .lab');
            if (!card) return;
            var r = card.getBoundingClientRect();
            card.style.setProperty('--x', (ev.clientX - r.left) + 'px');
            card.style.setProperty('--y', (ev.clientY - r.top) + 'px');
        }, { passive: true });
        $$('.tilt').forEach(function (el) {
            el.addEventListener('mousemove', function (ev) {
                var r = el.getBoundingClientRect();
                var px = (ev.clientX - r.left) / r.width - .5, py = (ev.clientY - r.top) / r.height - .5;
                var k = r.width > 500 ? 3 : 8; // cards grandes inclinam menos
                el.style.transform = 'perspective(900px) rotateX(' + (-py * k) + 'deg) rotateY(' + (px * k) + 'deg) translateY(-4px)';
            });
            el.addEventListener('mouseleave', function () { el.style.transform = ''; });
        });
    }

    /* ================= Texto digitando no hero ================= */
    var typed = $('.typed');
    if (typed) {
        var words = JSON.parse(typed.getAttribute('data-words')), wi = 0, ci = 0, del = false;
        if (reduced) { typed.textContent = words[0]; }
        else (function type() {
            var w = words[wi];
            typed.textContent = w.slice(0, ci);
            if (!del && ci < w.length) { ci++; setTimeout(type, 45 + Math.random() * 40); }
            else if (!del) { del = true; setTimeout(type, 1800); }
            else if (ci > 0) { ci--; setTimeout(type, 22); }
            else { del = false; wi = (wi + 1) % words.length; setTimeout(type, 300); }
        })();
    }

    /* ================= Partículas no hero ================= */
    var pc = $('.hero-particles');
    if (pc && !reduced) {
        var px = pc.getContext('2d'), pts = [], W, H, mouse = { x: -999, y: -999 }, heroVisible = true;
        var sizeP = function () {
            W = pc.width = pc.offsetWidth * devicePixelRatio; H = pc.height = pc.offsetHeight * devicePixelRatio;
            var n = Math.min(90, Math.floor(pc.offsetWidth * pc.offsetHeight / 16000));
            pts = [];
            for (var i = 0; i < n; i++) pts.push({ x: Math.random() * W, y: Math.random() * H, vx: (Math.random() - .5) * .4, vy: (Math.random() - .5) * .4, r: (Math.random() * 1.8 + .6) * devicePixelRatio });
        };
        sizeP(); addEventListener('resize', sizeP);
        pc.parentElement.addEventListener('mousemove', function (ev) { var r = pc.getBoundingClientRect(); mouse.x = (ev.clientX - r.left) * devicePixelRatio; mouse.y = (ev.clientY - r.top) * devicePixelRatio; });
        pc.parentElement.addEventListener('mouseleave', function () { mouse.x = mouse.y = -999; });
        new IntersectionObserver(function (e) { heroVisible = e[0].isIntersecting; if (heroVisible) requestAnimationFrame(drawP); }).observe(pc);
        var link = 130 * devicePixelRatio;
        var drawP = function () {
            if (!heroVisible) return;
            px.clearRect(0, 0, W, H);
            var i, j, p, q, dx, dy, d2, link2 = link * link, flee2 = Math.pow(120 * devicePixelRatio, 2);
            // move os pontos
            for (i = 0; i < pts.length; i++) {
                p = pts[i];
                dx = p.x - mouse.x; dy = p.y - mouse.y; d2 = dx * dx + dy * dy;
                if (d2 < flee2) { var dm = Math.sqrt(d2) || 1; p.x += dx / dm * 1.6; p.y += dy / dm * 1.6; } // foge do mouse
                p.x += p.vx; p.y += p.vy;
                if (p.x < 0 || p.x > W) p.vx *= -1;
                if (p.y < 0 || p.y > H) p.vy *= -1;
            }
            // linhas agrupadas em 4 níveis de opacidade: 4 traços por quadro em vez de um por linha
            var buckets = [new Path2D(), new Path2D(), new Path2D(), new Path2D()];
            for (i = 0; i < pts.length; i++) {
                p = pts[i];
                for (j = i + 1; j < pts.length; j++) {
                    q = pts[j]; dx = p.x - q.x; dy = p.y - q.y; d2 = dx * dx + dy * dy;
                    if (d2 < link2) { var b = buckets[Math.min(3, Math.floor(Math.sqrt(d2) / link * 4))]; b.moveTo(p.x, p.y); b.lineTo(q.x, q.y); }
                }
            }
            px.lineWidth = devicePixelRatio * .6;
            for (i = 0; i < 4; i++) { px.strokeStyle = 'rgba(168,85,247,' + ((1 - (i + .5) / 4) * .35).toFixed(3) + ')'; px.stroke(buckets[i]); }
            // pontos, um traço por cor
            var purple = new Path2D(), cyan = new Path2D();
            for (i = 0; i < pts.length; i++) { p = pts[i]; var t = i % 3 ? purple : cyan; t.moveTo(p.x + p.r, p.y); t.arc(p.x, p.y, p.r, 0, 7); }
            px.fillStyle = '#a855f7'; px.fill(purple);
            px.fillStyle = '#22e5ff'; px.fill(cyan);
            requestAnimationFrame(drawP);
        };
    }

    /* ================= Contadores animados ================= */
    function countUp(el) {
        var target = parseFloat(el.getAttribute('data-count')), suffix = el.getAttribute('data-suffix') || '';
        if (reduced) { el.textContent = target + suffix; return; }
        var start = performance.now(), dur = 1200 + Math.min(target, 200) * 4;
        (function step(now) {
            var t = Math.min((now - start) / dur, 1), e = 1 - Math.pow(1 - t, 4);
            el.textContent = Math.round(target * e) + suffix;
            if (t < 1) requestAnimationFrame(step);
        })(start);
    }

    /* ================= Revelar ao rolar ================= */
    var io = new IntersectionObserver(function (entries) {
        entries.forEach(function (en) {
            if (!en.isIntersecting) return;
            en.target.classList.add('is-visible');
            $$('[data-count]', en.target).forEach(function (c) { if (!c.dataset.counted) { c.dataset.counted = 1; countUp(c); } });
            io.unobserve(en.target);
        });
    }, { rootMargin: '0px 0px -10% 0px' });
    $$('[data-reveal], .path-step').forEach(function (el) { io.observe(el); });

    /* Performance: pausa as animações das seções que estão fora da tela */
    var pauseIO = new IntersectionObserver(function (entries) {
        entries.forEach(function (en) { en.target.classList.toggle('offscreen', !en.isIntersecting); });
    }, { rootMargin: '200px 0px' });
    $$('.part, .hero').forEach(function (el) { el.classList.add('offscreen'); pauseIO.observe(el); });
    // contadores do hero aparecem logo de cara
    setTimeout(function () { $$('.hero [data-count]').forEach(function (c) { c.dataset.counted = 1; countUp(c); }); }, 600);

    /* ================= Abas dos clãs ================= */
    var tabs = $$('.clan-card');
    function selectTab(tab) {
        tabs.forEach(function (t) {
            var on = t === tab;
            t.setAttribute('aria-selected', on ? 'true' : 'false');
            t.tabIndex = on ? 0 : -1;
            var panel = document.getElementById(t.getAttribute('aria-controls'));
            panel.hidden = !on;
            if (on) { panel.style.animation = 'none'; void panel.offsetWidth; panel.style.animation = ''; }
        });
    }
    tabs.forEach(function (tab, i) {
        tab.tabIndex = i === 0 ? 0 : -1;
        tab.addEventListener('click', function () { selectTab(tab); });
        tab.addEventListener('keydown', function (ev) {
            var dir = ev.key === 'ArrowRight' ? 1 : ev.key === 'ArrowLeft' ? -1 : 0;
            if (!dir) return;
            var next = tabs[(i + dir + tabs.length) % tabs.length];
            selectTab(next); next.focus(); ev.preventDefault();
        });
    });

    /* ================= Loja: Gold x Silver ================= */
    $$('.shop-tab').forEach(function (tab) {
        tab.addEventListener('click', function () {
            $$('.shop-tab').forEach(function (t) { t.setAttribute('aria-selected', t === tab ? 'true' : 'false'); });
            var metal = tab.getAttribute('data-shop');
            $$('.shop-item').forEach(function (it) {
                it.hidden = it.getAttribute('data-metal') !== metal;
                if (!it.hidden) { it.style.animation = 'none'; void it.offsetWidth; it.style.animation = ''; }
            });
        });
    });

    /* ================= Player de vídeo ================= */
    var player = $('#player'), frame = $('.player-frame', player), lastTrigger = null;
    function openVideo(id, title, trigger) {
        lastTrigger = trigger;
        $('#player-title').textContent = title || 'Vídeo';
        $('#player-link').href = 'https://www.youtube.com/watch?v=' + encodeURIComponent(id);
        frame.innerHTML = '<iframe src="https://www.youtube-nocookie.com/embed/' + encodeURIComponent(id) +
            '?autoplay=1&rel=0" title="' + (title || 'Vídeo').replace(/"/g, '&quot;') +
            '" allow="autoplay; encrypted-media; picture-in-picture; fullscreen" allowfullscreen></iframe>';
        player.showModal ? player.showModal() : player.setAttribute('open', '');
    }
    function closeVideo() { frame.innerHTML = ''; if (player.open) player.close(); if (lastTrigger) lastTrigger.focus(); }
    document.addEventListener('click', function (ev) {
        var t = ev.target.closest('[data-video]');
        if (t) { ev.preventDefault(); openVideo(t.getAttribute('data-video'), t.getAttribute('data-title'), t); return; }
        if (ev.target.closest('#player [data-close]')) closeVideo();
    });
    player.addEventListener('click', function (ev) { if (ev.target === player) closeVideo(); }); // clique fora fecha
    player.addEventListener('close', function () { frame.innerHTML = ''; });

    /* ================= Progresso (salvo no navegador) ================= */
    var KEY = 'mkg-giovanni-progress';
    var total = $$('.check-item').length;
    var done = {};
    try { done = JSON.parse(localStorage.getItem(KEY)) || {}; } catch (e) { done = {}; }
    function save() { try { localStorage.setItem(KEY, JSON.stringify(done)); } catch (e) { /* modo privado */ } }
    function render() {
        var n = 0;
        $$('[data-done]').forEach(function (b) {
            var on = !!done[b.getAttribute('data-done')];
            b.setAttribute('aria-pressed', on ? 'true' : 'false');
            var lbl = $('.done-label', b);
            if (lbl) lbl.textContent = on ? 'Feita!' : 'Marcar como feita';
        });
        Object.keys(done).forEach(function (k) { if (done[k]) n++; });
        $$('.part').forEach(function (p) { p.classList.toggle('is-done', !!done[p.id]); });
        $$('.topnav a').forEach(function (a) { a.classList.toggle('done', !!done[a.getAttribute('data-nav')]); });
        var pct = total ? n / total : 0;
        $('.progress-count').textContent = n + '/' + total;
        $('.ring .ring-fill').style.strokeDashoffset = 94.2 * (1 - pct);
        $('.drawer-ring .ring-fill').style.strokeDashoffset = 326.7 * (1 - pct);
        $('.drawer-pct').textContent = Math.round(pct * 100) + '%';
        return n;
    }
    document.addEventListener('click', function (ev) {
        var b = ev.target.closest('[data-done]');
        if (!b) return;
        var id = b.getAttribute('data-done');
        done[id] = !done[id];
        save();
        var n = render();
        if (done[id]) {
            burstFrom(b, n === total ? 160 : 50);
            showToast(n === total ? '🏆 Quest zerada! Orgulho da MKG.' : '✔ Etapa concluída: ' + n + '/' + total);
        }
    });
    /* ---- Marcação de clãs (Parte 01) e dungeons dos labs (Parte 07), salvos separado ---- */
    var TICK_GROUPS = {
        clans: { key: 'mkg-giovanni-clans', label: 'Clã concluído', all: '🏆 Os 10 clãs foram! Pode marcar a Parte 01.' },
        labs:  { key: 'mkg-giovanni-labs',  label: 'Dungeon concluída', all: '🏆 As 10 dungeons dos clãs foram! Pode marcar a Parte 07.' }
    };
    var ticks = {};
    Object.keys(TICK_GROUPS).forEach(function (g) {
        try { ticks[g] = JSON.parse(localStorage.getItem(TICK_GROUPS[g].key)) || {}; } catch (e) { ticks[g] = {}; }
    });
    function saveTicks(g) { try { localStorage.setItem(TICK_GROUPS[g].key, JSON.stringify(ticks[g])); } catch (e) { /* modo privado */ } }
    function tickParts(v) { var i = v.indexOf(':'); return [v.slice(0, i), v.slice(i + 1)]; }
    function renderTicks() {
        var stats = {};
        Object.keys(TICK_GROUPS).forEach(function (g) { stats[g] = { n: 0, total: 0 }; });
        $$('[data-tick-cell]').forEach(function (c) {
            var p = tickParts(c.getAttribute('data-tick-cell')), on = !!(ticks[p[0]] || {})[p[1]];
            if (!stats[p[0]]) return;
            stats[p[0]].total++; if (on) stats[p[0]].n++;
            c.classList.toggle('is-done', on);
        });
        $$('[data-tick]').forEach(function (b) {
            var p = tickParts(b.getAttribute('data-tick')), on = !!(ticks[p[0]] || {})[p[1]];
            b.setAttribute('aria-pressed', on ? 'true' : 'false');
            var lbl = $('.clan-done-label', b);
            if (lbl) lbl.textContent = on ? 'Feito!' : 'Marcar como feito';
        });
        $$('[data-tick-count]').forEach(function (el) { var s = stats[el.getAttribute('data-tick-count')]; if (s) el.textContent = s.n + '/' + s.total; });
        $$('[data-tick-bar]').forEach(function (el) { var s = stats[el.getAttribute('data-tick-bar')]; if (s) el.style.setProperty('--cp', s.total ? s.n / s.total : 0); });
        return stats;
    }
    document.addEventListener('click', function (ev) {
        var b = ev.target.closest('[data-tick]');
        if (!b) return;
        ev.preventDefault();
        var p = tickParts(b.getAttribute('data-tick')), g = p[0], id = p[1], cfg = TICK_GROUPS[g];
        if (!cfg) return;
        ticks[g][id] = !ticks[g][id];
        saveTicks(g);
        var s = renderTicks()[g];
        if (ticks[g][id]) {
            burstFrom(b, s.n === s.total ? 120 : 30);
            showToast(s.n === s.total ? cfg.all : '✔ ' + cfg.label + ': ' + s.n + '/' + s.total);
        }
    });
    renderTicks();

    $('[data-reset]').addEventListener('click', function () {
        done = {}; save(); render();
        Object.keys(TICK_GROUPS).forEach(function (g) { ticks[g] = {}; saveTicks(g); }); renderTicks();
        showToast('Progresso zerado.');
    });
    render();

    /* ================= Gaveta ================= */
    var drawer = $('#drawer');
    function openDrawer() { drawer.hidden = false; drawer.classList.remove('closing'); $('.drawer-panel .icon-btn').focus(); }
    function closeDrawer() {
        if (drawer.hidden) return;
        drawer.classList.add('closing');
        setTimeout(function () { drawer.hidden = true; drawer.classList.remove('closing'); }, reduced ? 0 : 280);
    }
    $('[data-drawer-open]').addEventListener('click', openDrawer);
    drawer.addEventListener('click', function (ev) { if (ev.target.closest('[data-drawer-close]')) closeDrawer(); });
    addEventListener('keydown', function (ev) { if (ev.key === 'Escape') closeDrawer(); });

    /* ================= Topo: rolagem, parte ativa, linha do tempo ================= */
    var topbar = $('.topbar'), bar = $('.scroll-bar span'), timeline = $('.timeline');
    var parts = $$('.part'), navLinks = $$('.topnav a'), ticking = false;
    var tfill = document.createElement('div'); tfill.className = 'timeline-fill'; tfill.setAttribute('aria-hidden', 'true'); timeline.prepend(tfill);
    function onScroll() {
        ticking = false;
        var y = scrollY, max = document.documentElement.scrollHeight - innerHeight;
        topbar.classList.toggle('scrolled', y > 20);
        bar.style.setProperty('--p', max > 0 ? y / max : 0);
        var tr = timeline.getBoundingClientRect();
        tfill.style.setProperty('--tp', Math.min(Math.max((innerHeight * .5 - tr.top) / tr.height, 0), 1));
        var mark = innerHeight * .4, active = null;
        parts.forEach(function (p) { var r = p.getBoundingClientRect(); if (r.top < mark) active = p; p.classList.toggle('in-view', r.top < mark && r.bottom > mark); });
        navLinks.forEach(function (a) {
            var on = active && a.getAttribute('data-nav') === active.id;
            if (on && !a.classList.contains('active')) {
                var nav = a.parentElement; // centraliza o item ativo só no menu, sem mexer na página
                nav.scrollTo({ left: a.offsetLeft - nav.clientWidth / 2 + a.offsetWidth / 2, behavior: reduced ? 'auto' : 'smooth' });
            }
            a.classList.toggle('active', !!on);
        });
    }
    addEventListener('scroll', function () { if (!ticking) { ticking = true; requestAnimationFrame(onScroll); } }, { passive: true });
    addEventListener('resize', onScroll);
    onScroll();
})();
