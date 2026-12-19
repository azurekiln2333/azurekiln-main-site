/* ============================================================
   studio.vessel.js — 程序化瓷器（自研软件卡片 / 页脚博古架）
   与公司站 kiln/js/vessels.js 同源：[高度, 半径] 关键点经 Catmull-Rom 生成轮廓，
   开片为种子随机游走，按 200px 周期平铺，悬停时横向循环 = 转轮转动。
   window.AKVessel = { svg, pick, rng, hash, FORMS, GLAZES }
   ============================================================ */
(function () {
  'use strict';

  const FORMS = {
    meiping: { cn: '梅瓶', top: 14, bot: 246, R: 76, p: [[0, .2], [.035, .2], [.06, .15], [.09, .17], [.16, .6], [.25, .88], [.36, .93], [.55, .79], [.78, .57], [.95, .45], [1, .47]] },
    yuhuchun: { cn: '玉壶春', top: 14, bot: 246, R: 80, p: [[0, .42], [.04, .34], [.12, .19], [.28, .17], [.42, .3], [.6, .72], [.76, .87], [.88, .74], [.95, .5], [1, .52]] },
    guan: { cn: '罐', top: 46, bot: 246, R: 82, p: [[0, .46], [.04, .48], [.1, .62], [.3, .97], [.52, 1], [.78, .82], [.94, .62], [1, .62]] },
    gu: { cn: '觚', top: 10, bot: 250, R: 64, p: [[0, 1], [.05, .86], [.2, .5], [.36, .3], [.44, .37], [.52, .4], [.6, .31], [.75, .36], [.92, .56], [1, .6]] },
    xi: { cn: '笔洗', top: 136, bot: 236, R: 92, mouth: .24, p: [[0, .98], [.1, 1], [.45, .97], [.75, .86], [.9, .64], [1, .62]] }
  };
  const GLAZES = {
    tianqing: { cn: '天青釉', en: 'Tianqing', base: '#9fc0b7', light: '#dbeae3', dark: '#56807b', crack: '#3c5652', fine: '#e9f0ea', foot: '#4a3426', tone: '#a9c7bf', ink: '#4d7a72', cracks: [26, 46] },
    jilan: { cn: '霁蓝釉', en: 'Jilan', base: '#21508f', light: '#6c9bd8', dark: '#0b1f48', crack: '#0a1a3a', fine: '#9cc0ee', foot: '#d8c6a6', tone: '#3d77b8', ink: '#2f69a8', cracks: [6, 14] },
    yuebai: { cn: '月白釉', en: 'Yuebai', base: '#dde3da', light: '#f8faf5', dark: '#9ea9a1', crack: '#4d4a40', fine: '#c9a35c', foot: '#4a3426', tone: '#c9d6cf', ink: '#6f7f78', cracks: [22, 50] },
    yaobian: { cn: '窑变釉', en: 'Yaobian', base: '#8f2a35', light: '#d9654d', dark: '#360b1e', crack: '#2a0812', fine: '#f0a37a', foot: '#d8c6a6', tone: '#d0604c', ink: '#9b2f2a', cracks: [8, 18], streak: '#5b62b8' },
    tianmu: { cn: '天目釉', en: 'Tenmoku', base: '#2b1e17', light: '#7a4a2a', dark: '#0d0907', crack: '#000', fine: '#d8a15a', foot: '#cdb08a', tone: '#b4743c', ink: '#a8662e', cracks: [0, 0], hare: true }
  };

  function rng(a) { return function () { a |= 0; a = a + 0x6D2B79F5 | 0; let t = Math.imul(a ^ a >>> 15, 1 | a); t = t + Math.imul(t ^ t >>> 7, 61 | t) ^ t; return ((t ^ t >>> 14) >>> 0) / 4294967296; }; }
  function hash(str) { // FNV-1a + murmur3 收尾混合，让短标题的低位也分布均匀
    let h = 2166136261; for (const ch of String(str)) { h ^= ch.codePointAt(0); h = Math.imul(h, 16777619); }
    h ^= h >>> 16; h = Math.imul(h, 0x85ebca6b); h ^= h >>> 13; h = Math.imul(h, 0xc2b2ae35); h ^= h >>> 16;
    return h >>> 0;
  }

  function profile(pts, n) {
    const out = [];
    for (let i = 0; i < pts.length - 1; i++) {
      const p0 = pts[Math.max(0, i - 1)], p1 = pts[i], p2 = pts[i + 1], p3 = pts[Math.min(pts.length - 1, i + 2)];
      for (let s = 0; s < n; s++) {
        const t = s / n, t2 = t * t, t3 = t2 * t;
        out.push([0, 1].map(k => .5 * (2 * p1[k] + (-p0[k] + p2[k]) * t + (2 * p0[k] - 5 * p1[k] + 4 * p2[k] - p3[k]) * t2 + (-p0[k] + 3 * p1[k] - 3 * p2[k] + p3[k]) * t3)));
      }
    }
    out.push(pts[pts.length - 1]);
    return out;
  }
  function bodyPath(f) {
    const h = f.bot - f.top, right = profile(f.p, 12).map(([y, r]) => [100 + r * f.R, f.top + y * h]);
    const left = right.slice().reverse().map(([x, y]) => [200 - x, y]);
    return 'M' + right.concat(left).map(p => p[0].toFixed(1) + ' ' + p[1].toFixed(1)).join('L') + 'Z';
  }
  function crackPath(rand, count, len) {
    let d = '';
    function walk(x, y, a, steps) {
      d += 'M' + x.toFixed(1) + ' ' + y.toFixed(1);
      for (let i = 0; i < steps; i++) {
        a += (rand() - .5) * 1.3;
        x = Math.max(-50, Math.min(250, x + Math.cos(a) * len * (.6 + rand() * .8)));
        y += Math.sin(a) * len * (.6 + rand() * .8);
        d += 'L' + x.toFixed(1) + ' ' + y.toFixed(1);
        if (rand() < .22 && steps > 2) { // 分叉：画完支线后回到当前点继续主线
          walk(x, y, a + (rand() < .5 ? 1.4 : -1.4), steps - i - 2);
          d += 'M' + x.toFixed(1) + ' ' + y.toFixed(1);
        }
      }
    }
    for (let i = 0; i < count; i++) walk(rand() * 200, rand() * 260, rand() * Math.PI * 2, 5 + (rand() * 6 | 0));
    return d;
  }
  const tile = (d, attrs) => d ? [-200, 0, 200, 400].map(o => `<path transform="translate(${o} 0)" d="${d}" ${attrs}/>`).join('') : '';

  /** 生成一件器物的 SVG 字符串。opts: { form, glaze, seed, id, lite, crop }
   *  crop：视窗裁到器身上下沿，配合 width/height:100% 让矮器型也能撑满容器 */
  function svg(opts) {
    const f = FORMS[opts.form] || FORMS.meiping, c = GLAZES[opts.glaze] || GLAZES.tianqing;
    const id = String(opts.id || 'v').replace(/[^\w-]/g, ''), rand = rng(opts.seed || 1), k = opts.lite ? .5 : 1;
    const body = bodyPath(f), h = f.bot - f.top;
    const coarse = c.cracks[0] ? crackPath(rand, Math.round(c.cracks[0] * k), 18) : '';
    const fine = c.cracks[1] ? crackPath(rand, Math.round(c.cracks[1] * k), 9) : '';
    const topR = f.p[0][1] * f.R, mouthRy = topR * (f.mouth || .12);
    let extra = '';
    if (c.streak) for (let i = 0; i < 9; i++) {
      const x = 20 + rand() * 160, w = 6 + rand() * 16, y0 = f.top + rand() * h * .4;
      extra += `<path d="M${x.toFixed(1)} ${y0.toFixed(1)} q${((rand() - .5) * 20).toFixed(1)} ${(h * .3).toFixed(1)} 0 ${(h * .7).toFixed(1)}" stroke="${c.streak}" stroke-width="${w.toFixed(1)}" stroke-linecap="round" fill="none" opacity="${(.25 + rand() * .3).toFixed(2)}"/>`;
    }
    if (c.hare) for (let i = 0; i < Math.round(70 * k); i++) { // 兔毫：自口沿向下流淌的细纹
      const x = rand() * 200, y0 = f.top + rand() * h * .25, len = h * (.25 + rand() * .55);
      extra += `<path d="M${x.toFixed(1)} ${y0.toFixed(1)} q${((rand() - .5) * 6).toFixed(1)} ${(len / 2).toFixed(1)} ${((rand() - .5) * 4).toFixed(1)} ${len.toFixed(1)}" stroke="${c.fine}" stroke-width="${(.5 + rand()).toFixed(2)}" fill="none" opacity="${(.2 + rand() * .45).toFixed(2)}"/>`;
    }
    const vb = opts.crop ? `-6 ${f.top - mouthRy - 6} 212 ${(h + mouthRy + 14).toFixed(1)}` : '0 0 200 260';
    return `<svg viewBox="${vb}" aria-hidden="true" focusable="false"><defs>
<clipPath id="${id}c"><path d="${body}"/></clipPath>
<linearGradient id="${id}s" x1="0" x2="1"><stop offset="0" stop-color="#000" stop-opacity=".55"/><stop offset=".2" stop-color="#000" stop-opacity=".12"/><stop offset=".36" stop-color="#fff" stop-opacity=".28"/><stop offset=".55" stop-color="#000" stop-opacity="0"/><stop offset=".85" stop-color="#000" stop-opacity=".35"/><stop offset="1" stop-color="#000" stop-opacity=".62"/></linearGradient>
<linearGradient id="${id}b" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="${c.light}"/><stop offset=".35" stop-color="${c.base}"/><stop offset="1" stop-color="${c.dark}"/></linearGradient>
<filter id="${id}f" x="-50%" y="-10%" width="200%" height="120%"><feGaussianBlur stdDeviation="5"/></filter></defs>
<g clip-path="url(#${id}c)"><rect width="200" height="260" fill="url(#${id}b)"/>
<g ${c.streak ? `filter="url(#${id}f)"` : ''}>${extra}</g>
<g class="crk">${tile(fine, `fill="none" stroke="${c.fine}" stroke-width=".7" opacity=".5"`)}${tile(coarse, `fill="none" stroke="${c.crack}" stroke-width="1.1" opacity=".55"`)}</g>
<rect width="200" height="260" fill="url(#${id}s)"/><rect y="${f.bot - 7}" width="200" height="8" fill="${c.foot}"/>
<rect x="66" y="${f.top}" width="12" height="${h}" rx="6" fill="#fff" opacity="${c.hare ? .22 : .5}" filter="url(#${id}f)"/></g>
<ellipse cx="100" cy="${f.top}" rx="${topR.toFixed(1)}" ry="${mouthRy.toFixed(1)}" fill="${c.dark}" stroke="${c.light}" stroke-width="1.2"/></svg>`;
  }

  /** 按标题稳定地选器型与釉色：同一个名字永远烧出同一件器物（卡片只用立件，不用笔洗） */
  function pick(title, theme) {
    const h = hash(title), forms = Object.keys(FORMS).filter(k => k !== 'xi'), glazes = Object.keys(GLAZES);
    const glaze = theme === 'primary' ? 'tianqing' : theme === 'inverse-surface' ? 'tianmu' : glazes[(h >>> 5) % glazes.length];
    return { form: forms[h % forms.length], glaze, seed: h };
  }

  window.AKVessel = { svg, pick, rng, hash, FORMS, GLAZES };
})();
