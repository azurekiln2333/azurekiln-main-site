/* ============================================================
   studio.js — 窑主书房的交互：导航吸顶 / 滚动显现 / 十二时辰刻度盘 / 博古架 / 回到顶部
   依赖 studio.vessel.js（window.AKVessel）
   ============================================================ */
(function () {
  'use strict';
  const $ = (s, r = document) => r.querySelector(s), $$ = (s, r = document) => [...r.querySelectorAll(s)];
  const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
  const STATIC = location.search.includes('static');
  document.documentElement.classList.add('js');

  /* ---------- 导航：滚动后加底 ---------- */
  const nav = $('.nav');
  const onScroll = () => {
    if (nav) nav.classList.toggle('scrolled', scrollY > 8);
    const top = $('#back-top'); if (top) top.classList.toggle('show', scrollY > 500);
  };
  addEventListener('scroll', onScroll, { passive: true }); onScroll();

  /* ---------- 滚动显现（?static=1 直接呈现最终态） ---------- */
  if (STATIC || reduce) {
    document.documentElement.classList.add('force-final');
    $$('.rv').forEach(el => el.classList.add('in'));
  } else {
    const io = new IntersectionObserver(es => es.forEach(e => { if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); } }),
      { threshold: .05, rootMargin: '0px 0px -6% 0px' });
    $$('.rv').forEach(el => io.observe(el));
  }
  // 离开视口的装饰动画暂停
  const animIO = new IntersectionObserver(es => es.forEach(e => e.target.classList.toggle('anim-off', !e.isIntersecting)), { rootMargin: '80px 0px' });
  $$('.hero-art,.marquee,.sw-grid,.shelf__board').forEach(el => animIO.observe(el));

  /* ---------- 跑马灯：复制一份无缝循环 ---------- */
  const mq = $('#mqTrack'); if (mq) mq.innerHTML += mq.innerHTML;

  /* ---------- 月洞窗刻度盘：十二时辰，子时在正上方 ---------- */
  const dial = $('#gateDial');
  if (dial) {
    const C = 300, R = 286, BR = ['子', '丑', '寅', '卯', '辰', '巳', '午', '未', '申', '酉', '戌', '亥'];
    const pt = (deg, r) => { const a = (deg - 90) * Math.PI / 180; return [C + r * Math.cos(a), C + r * Math.sin(a)]; };
    let s = `<circle class="ring" cx="${C}" cy="${C}" r="${R}"/><circle class="ring" cx="${C}" cy="${C}" r="${R - 30}"/>`;
    for (let i = 0; i < 96; i++) { // 每刻一格（古制一昼夜 96 刻）
      const deg = i * 3.75, major = i % 8 === 0, [x1, y1] = pt(deg, R - (major ? 14 : 7)), [x2, y2] = pt(deg, R);
      s += `<line class="tick${major ? ' major' : ''}" x1="${x1.toFixed(1)}" y1="${y1.toFixed(1)}" x2="${x2.toFixed(1)}" y2="${y2.toFixed(1)}"/>`;
    }
    BR.forEach((b, i) => { const [x, y] = pt(i * 30, R - 32); s += `<text class="lbl" data-i="${i}" x="${x.toFixed(1)}" y="${y.toFixed(1)}" text-anchor="middle" dominant-baseline="central">${b}</text>`; });
    s += `<circle class="hand-halo" id="gateHalo" r="9" cx="${C}" cy="${C - R}"/><circle class="hand" id="gateHand" r="5" cx="${C}" cy="${C - R}"/>`;
    dial.innerHTML = s;
    const hand = $('#gateHand'), halo = $('#gateHalo'), lbls = $$('.lbl', dial), hourEl = $('#gateHour');
    const tick = () => {
      const d = new Date(), mins = d.getHours() * 60 + d.getMinutes(), deg = mins / 1440 * 360;
      const [x, y] = pt(deg, R);
      [hand, halo].forEach(el => { el.setAttribute('cx', x.toFixed(1)); el.setAttribute('cy', y.toFixed(1)); });
      const idx = Math.floor(((d.getHours() + 1) % 24) / 2); // 子时 23:00–01:00
      lbls.forEach((el, i) => el.classList.toggle('on', i === idx));
      if (hourEl) hourEl.textContent = BR[idx] + '时';
    };
    tick(); setInterval(tick, 30000);
  }

  /* ---------- 博古架：点一下，烧一只小瓶 ---------- */
  const board = $('#shelfBoard'), V = window.AKVessel;
  if (board && V) {
    const forms = Object.keys(V.FORMS), glazes = Object.keys(V.GLAZES), countEl = $('#shelfCount');
    let uid = 0, fired = 0;
    function place(xPct, seed, hot) {
      const r = V.rng(seed), form = forms[(r() * forms.length) | 0], glaze = glazes[(r() * glazes.length) | 0];
      const tall = form === 'xi' ? .42 : form === 'guan' ? .62 : 1, h = Math.round((70 + r() * 70) * tall + 26);
      const el = document.createElement('div');
      el.className = 'pot' + (hot ? ' hot' : '');
      el.style.cssText = `left:${xPct}%;height:${h}px;margin-left:${-h * .385}px`;
      el.innerHTML = V.svg({ form, glaze, seed, id: 'pot' + (uid++), lite: true });
      board.insertBefore(el, board.querySelector('.shelf__plank'));
      if (hot) setTimeout(() => el.classList.remove('hot'), reduce ? 0 : 60);
      return el;
    }
    [[6, 11], [14, 23], [27, 5], [39, 71], [52, 3], [63, 42], [74, 17], [85, 88], [94, 9]].forEach(([x, s]) => place(x, s, false));
    function fire(clientX) {
      const rect = board.getBoundingClientRect();
      const x = Math.min(97, Math.max(3, (clientX - rect.left) / rect.width * 100));
      place(x, (Math.random() * 1e9) | 0, true);
      fired++; if (countEl) countEl.textContent = '本次已烧 ' + fired + ' 件';
      const pots = $$('.pot', board); if (pots.length > 40) pots[9].remove(); // 保留初始九件
    }
    board.addEventListener('click', e => fire(e.clientX));
    board.addEventListener('keydown', e => {
      if (e.key !== 'Enter' && e.key !== ' ') return;
      e.preventDefault(); const r = board.getBoundingClientRect(); fire(r.left + Math.random() * r.width);
    });
  }

  /* ---------- 回到顶部 ---------- */
  const back = $('#back-top');
  if (back) back.addEventListener('click', () => scrollTo({ top: 0, behavior: reduce ? 'auto' : 'smooth' }));
})();
