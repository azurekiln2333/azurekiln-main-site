/* ============================================================
   studio.glaze.js — 月洞窗里的实时釉面（WebGL）
   日：汝窑天青，开片细淡；夜：霁蓝，窑火从开片里透出来。
   切换主题时两套釉色平滑过渡；鼠标/手指为釉面加温，点击投一把火。
   ============================================================ */
(function () {
  'use strict';
  const canvas = document.getElementById('glaze');
  if (!canvas) return;
  const gl = canvas.getContext('webgl', { antialias: false, alpha: false });
  if (!gl) { canvas.remove(); return; }
  const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;

  const FS = `precision highp float;
uniform vec2 u_res;uniform float u_time,u_heat,u_night;uniform vec2 u_mouse;uniform vec3 u_burst;
vec2 h2(vec2 p){p=vec2(dot(p,vec2(127.1,311.7)),dot(p,vec2(269.5,183.3)));return fract(sin(p)*43758.5453);}
float h1(vec2 p){return fract(sin(dot(p,vec2(41.3,289.1)))*45758.5453);}
float nz(vec2 p){vec2 i=floor(p),f=fract(p),u=f*f*(3.-2.*f);return mix(mix(h1(i),h1(i+vec2(1,0)),u.x),mix(h1(i+vec2(0,1)),h1(i+vec2(1,1)),u.x),u.y);}
float fbm(vec2 p){float v=0.,a=.5;mat2 m=mat2(1.6,1.2,-1.2,1.6);for(int i=0;i<5;i++){v+=a*nz(p);p=m*p;a*=.5;}return v;}
float crack(vec2 p){vec2 n=floor(p),f=fract(p),mg=vec2(0),mr=vec2(0);float md=8.;
  for(int j=-1;j<=1;j++)for(int i=-1;i<=1;i++){vec2 g=vec2(float(i),float(j)),r=g+h2(n+g)-f;float d=dot(r,r);if(d<md){md=d;mr=r;mg=g;}}
  md=8.;for(int j=-2;j<=2;j++)for(int i=-2;i<=2;i++){vec2 g=mg+vec2(float(i),float(j)),r=g+h2(n+g)-f;if(dot(mr-r,mr-r)>1e-5)md=min(md,dot(.5*(mr+r),normalize(r-mr)));}
  return md;}
void main(){
  vec2 uv=gl_FragCoord.xy/u_res,p=(gl_FragCoord.xy-.5*u_res)/u_res.y;float t=u_time*.045;
  float dm=length(p-u_mouse),bd=length(p-u_burst.xy),ba=u_burst.z;
  float heat=u_heat*exp(-dm*dm*6.)+exp(-pow((bd-ba*.7)*8.,2.))*exp(-ba*1.6)*.9+exp(-bd*bd*14.)*exp(-ba*2.);
  heat=clamp(heat,0.,1.5);
  vec2 q=vec2(fbm(p*1.8+vec2(0.,t)),fbm(p*1.8+vec2(5.2,1.3)-t));
  vec2 r=vec2(fbm(p*1.8+3.*q+vec2(1.7,9.2)+t*1.4),fbm(p*1.8+3.*q+vec2(8.3,2.8)-t*1.2));
  float f=fbm(p*1.8+3.2*r+vec2(heat*.9,-heat*.5));
  vec3 day=mix(vec3(.36,.52,.5),vec3(.55,.71,.67),smoothstep(.2,.5,f));
  day=mix(day,vec3(.73,.84,.8),smoothstep(.45,.72,f));
  day=mix(day,vec3(.9,.94,.9),smoothstep(.7,.95,f)*.6);
  vec3 ngt=mix(vec3(.02,.05,.11),vec3(.07,.2,.45),smoothstep(.15,.45,f));
  ngt=mix(ngt,vec3(.24,.47,.73),smoothstep(.4,.62,f));
  ngt=mix(ngt,vec3(.6,.77,.74),smoothstep(.6,.82,f)*.7);
  float st=fbm(vec2(p.x*3.,p.y*.6-t*.6)+r*1.5);
  ngt=mix(ngt,vec3(.42,.11,.2),smoothstep(.62,.8,st)*smoothstep(.5,.75,q.x)*.4);
  vec3 col=mix(day,ngt,u_night);
  vec2 cp=p*6.5+r*.75;float px=6.5/u_res.y;
  float c1=crack(cp),c2=crack(cp*2.6+7.);
  float big=1.-smoothstep(0.,px*1.7,c1),fine=1.-smoothstep(0.,px*3.,c2);
  col=mix(col,col*mix(.55,.3,u_night),big*mix(.6,.8,u_night));
  col=mix(col,mix(vec3(.62,.55,.42),vec3(.85,.69,.41),u_night),fine*mix(.18,.28,u_night));
  vec3 ember=vec3(1.,.4,.11);float seam=1.-smoothstep(0.,.1,c1);
  col+=ember*seam*heat*mix(.9,1.3,u_night);
  col=mix(col,ember*.85+col*.3,smoothstep(.15,1.,heat)*.4);
  col+=vec3(1.,.88,.66)*big*smoothstep(.45,1.2,heat)*1.3;
  float sh=smoothstep(.55,.95,fbm(p*2.+r*2.+vec2(t*2.,0.)));
  col+=vec3(.95,.97,1.)*sh*sh*sh*mix(.18,.28,u_night);
  col*=1.-.35*pow(length(uv-.5)*1.4,2.4);
  col+=(h1(gl_FragCoord.xy+fract(u_time))-.5)*.025;
  gl_FragColor=vec4(col,1.);
}`;
  function sh(type, src) {
    const s = gl.createShader(type); gl.shaderSource(s, src); gl.compileShader(s);
    if (!gl.getShaderParameter(s, gl.COMPILE_STATUS)) { console.warn('[AK glaze]', gl.getShaderInfoLog(s)); return null; }
    return s;
  }
  const vs = sh(gl.VERTEX_SHADER, 'attribute vec2 a;void main(){gl_Position=vec4(a,0.,1.);}'), fs = sh(gl.FRAGMENT_SHADER, FS);
  if (!vs || !fs) { canvas.remove(); return; }
  const prog = gl.createProgram(); gl.attachShader(prog, vs); gl.attachShader(prog, fs); gl.linkProgram(prog);
  if (!gl.getProgramParameter(prog, gl.LINK_STATUS)) { canvas.remove(); return; }
  gl.useProgram(prog);
  gl.bindBuffer(gl.ARRAY_BUFFER, gl.createBuffer());
  gl.bufferData(gl.ARRAY_BUFFER, new Float32Array([-1, -1, 3, -1, -1, 3]), gl.STATIC_DRAW);
  const loc = gl.getAttribLocation(prog, 'a'); gl.enableVertexAttribArray(loc); gl.vertexAttribPointer(loc, 2, gl.FLOAT, false, 0, 0);
  const U = {}; ['u_res', 'u_time', 'u_heat', 'u_night', 'u_mouse', 'u_burst'].forEach(n => (U[n] = gl.getUniformLocation(prog, n)));

  let scale = Math.min(window.devicePixelRatio || 1, 1.5) * .75;
  function resize() {
    const w = canvas.clientWidth, h = canvas.clientHeight;
    const s = Math.min(scale, Math.sqrt(3.6e5 / Math.max(1, w * h)));
    canvas.width = Math.max(1, (w * s) | 0); canvas.height = Math.max(1, (h * s) | 0);
    gl.viewport(0, 0, canvas.width, canvas.height);
  }
  resize();

  const isDark = () => document.documentElement.classList.contains('dark');
  let night = isDark() ? 1 : 0, nightTo = night;
  const win = canvas.parentElement;
  const m = { x: .18, y: .05, tx: .18, ty: .05 };
  let heat = 0, target = .15, burst = [0, 0, 9], lx = 0, ly = 0, lastMove = -1e9;
  const toP = (cx, cy) => { const r = canvas.getBoundingClientRect(); return [(cx - r.left - r.width / 2) / r.height, (r.height / 2 - (cy - r.top)) / r.height]; };
  win.addEventListener('pointermove', e => {
    const p = toP(e.clientX, e.clientY), v = Math.hypot(e.clientX - lx, e.clientY - ly);
    lx = e.clientX; ly = e.clientY; lastMove = performance.now(); m.tx = p[0]; m.ty = p[1];
    target = Math.min(1.1, target + Math.min(v, 60) * .006);
  });
  win.addEventListener('pointerdown', e => { const p = toP(e.clientX, e.clientY); burst = [p[0], p[1], 0]; target = Math.min(1.3, target + .5); });

  const tempEl = document.getElementById('gateTemp'), stateEl = document.getElementById('gateState'), glazeEl = document.getElementById('gateGlaze');
  let uiAt = 0, uiState = '';
  function readout(now, b) {
    if (!tempEl || now - uiAt < 100) return; uiAt = now;
    const hh = Math.max(heat, b), temp = Math.round(1180 + hh * 110 + Math.sin(now / 300) * 2);
    tempEl.textContent = temp;
    const s = hh > .6 ? '窑变中' : hh > .3 ? '升温' : '静置';
    if (s !== uiState) { uiState = s; stateEl.textContent = s; stateEl.classList.toggle('hot', hh > .6); }
  }
  function syncGlaze() { if (glazeEl) glazeEl.textContent = isDark() ? '霁蓝 · 夜窑' : '天青 · 雨后'; }
  syncGlaze();

  const t0 = performance.now();
  function draw(time) {
    gl.uniform2f(U.u_res, canvas.width, canvas.height); gl.uniform1f(U.u_time, time);
    gl.uniform1f(U.u_heat, heat); gl.uniform1f(U.u_night, night);
    gl.uniform2f(U.u_mouse, m.x, m.y); gl.uniform3f(U.u_burst, burst[0], burst[1], burst[2]);
    gl.drawArrays(gl.TRIANGLES, 0, 3);
  }

  let visible = true, raf = 0, last = t0;
  function frame(now) {
    raf = 0;
    const dt = Math.min(.05, (now - last) / 1000); last = now;
    if (now - lastMove > 2500) { m.tx = .26 * Math.cos(now / 4800); m.ty = .18 * Math.sin(now / 3500); target = Math.max(target, .22 + .1 * Math.sin(now / 1900)); }
    target *= Math.pow(.4, dt); heat += (target - heat) * Math.min(1, dt * 4);
    m.x += (m.tx - m.x) * Math.min(1, dt * 5); m.y += (m.ty - m.y) * Math.min(1, dt * 5);
    night += (nightTo - night) * Math.min(1, dt * 2.5);
    burst[2] += dt;
    draw((now - t0) / 1000 + 30);
    readout(now, Math.exp(-burst[2] * 1.5));
    if (visible && !document.hidden) raf = requestAnimationFrame(frame);
  }
  function wake() { if (!reduce && !raf && visible && !document.hidden) { last = performance.now(); raf = requestAnimationFrame(frame); } }

  new MutationObserver(() => { nightTo = isDark() ? 1 : 0; syncGlaze(); if (reduce) { night = nightTo; draw(30); } else wake(); })
    .observe(document.documentElement, { attributes: true, attributeFilter: ['class'] });
  addEventListener('resize', () => { resize(); if (reduce) draw(30); });
  if (reduce) { draw(30); return; }
  new IntersectionObserver(es => { visible = es[0].isIntersecting; wake(); }).observe(win);
  document.addEventListener('visibilitychange', wake);
  wake();
})();
