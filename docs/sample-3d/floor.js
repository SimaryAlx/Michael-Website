import * as THREE from './vendor/three.module.min.js';

const clamp = (v, a = 0, b = 1) => Math.min(b, Math.max(a, v));
const ramp = (p, a, b) => { const t = clamp((p - a) / (b - a)); return t * t * (3 - 2 * t); };
const mix = (a, b, t) => a + (b - a) * t;

const X0 = -4, Z = 2.5;
const SMALL = Math.min(innerWidth, innerHeight) < 700; /* phones get a lighter model */
const LIP = 0.45, WOB = 0.55;

/* ---------- shared shader code: a layer that is poured along x ---------- */
const POUR = `
uniform float uFront, uT, uMixFront;
float wob(vec2 p){ return ${WOB.toFixed(2)}*(sin(p.y*1.7+1.)*.5+sin(p.y*3.9+.4)*.22+sin(p.y*.8+2.)*.4); }
float hAt(vec2 p){
  float d=clamp((uFront+wob(p)-p.x)/${LIP.toFixed(2)},0.,1.);
  float h=sqrt(max(0.,1.-(1.-d)*(1.-d)));
  float m=(uMixFront+wob(p)-p.x)/.22;
  return h*(1.+.7*exp(-m*m));
}`;
const NOISE = `
float hash(vec2 p){ p=fract(p*vec2(123.34,456.21)); p+=dot(p,p+45.32); return fract(p.x*p.y); }
float vnoise(vec2 p){ vec2 i=floor(p),f=fract(p); f=f*f*(3.-2.*f);
  return mix(mix(hash(i),hash(i+vec2(1,0)),f.x),mix(hash(i+vec2(0,1)),hash(i+vec2(1,1)),f.x),f.y); }
float fbm(vec2 p){ return vnoise(p)*.5+vnoise(p*2.1)*.3+vnoise(p*4.7)*.2; }
vec2 stones(vec2 p){ vec2 i=floor(p),f=fract(p); float d=9.,id=0.;
  for(int y=-1;y<=1;y++)for(int x=-1;x<=1;x++){ vec2 g=vec2(x,y); float h=hash(i+g);
    float q=length((g+vec2(h,hash(i+g+7.))-f)*vec2(1.,1.3))-h*.18; if(q<d){d=q;id=h;} }
  return vec2(d,id); }`;

function pouredLayer({ x1, thickness, segs, material, color, light = false }) {
  const len = x1 - X0;
  if (SMALL) segs = segs.map((n) => Math.round(n * 0.65));
  const geo = new THREE.BoxGeometry(len, 1, Z * 2, segs[0], 1, segs[1]);
  geo.translate(X0 + len / 2, 0.5, 0);
  const u = {
    uFront: { value: 20 }, uT: { value: thickness }, uMixFront: { value: -20 },
    uA: { value: new THREE.Color() }, uB: { value: new THREE.Color() }
  };
  const mat = new THREE.MeshStandardMaterial(material);
  mat.customProgramCacheKey = () => color; /* each layer keeps its own shader */
  mat.onBeforeCompile = (s) => {
    Object.assign(s.uniforms, u);
    s.vertexShader = s.vertexShader
      .replace('#include <common>', `#include <common>\n${POUR}\nvarying vec3 vL,vW,vWN; varying float vH;`)
      .replace('#include <beginnormal_vertex>', `
        vec3 objectNormal=normal; float hh=hAt(position.xz);
        if(normal.y>.5){ float e=.03;
          float hx=(hAt(position.xz+vec2(e,0.))-hAt(position.xz-vec2(e,0.)))*uT/(2.*e);
          float hz=(hAt(position.xz+vec2(0.,e))-hAt(position.xz-vec2(0.,e)))*uT/(2.*e);
          objectNormal=normalize(vec3(-hx,1.,-hz)); }`)
      .replace('#include <begin_vertex>', `
        vec3 transformed=vec3(position.x,position.y*hh*uT,position.z);
        vL=transformed; vH=hh; vW=(modelMatrix*vec4(transformed,1.)).xyz;
        vWN=normalize(mat3(modelMatrix)*objectNormal);`);
    s.fragmentShader = s.fragmentShader
      .replace('#include <common>', `#include <common>\nuniform vec3 uA,uB; uniform float uMixFront;\nvarying vec3 vL,vW,vWN; varying float vH;\n${NOISE}`)
      .replace('#include <clipping_planes_fragment>', '#include <clipping_planes_fragment>\nif(vH<.02) discard;')
      .replace('#include <color_fragment>', `#include <color_fragment>\n${color}`);
    if (light) {
      /* warehouse strip lights, mirrored in the surface with real parallax */
      s.fragmentShader = s.fragmentShader.replace('#include <opaque_fragment>', `
        vec3 wn=normalize(vWN+.0045*vec3(vnoise(vL.xz*2.3)-.5,0.,vnoise(vL.zx*2.3+9.)-.5));
        vec3 vd=normalize(vW-cameraPosition); vec3 r=reflect(vd,wn);
        if(r.y>.02){
          float t=(7.-vW.y)/r.y; vec2 c=vW.xz+r.xz*t;
          float sx=abs(mod(c.x+1.3,2.6)-1.3), sz=abs(mod(c.y+3.,6.)-3.);
          float soft=.24+t*.02;
          float strip=(1.-smoothstep(.02,.02+soft,sx))*(1.-smoothstep(1.9,1.9+soft*3.,sz));
          float glow=exp(-sx*1.5)*.2;
          float fr=.2+.8*pow(1.-max(dot(-vd,wn),0.),3.);
          outgoingLight+=vec3(1.,.985,.95)*(strip*1.25+glow)*fr*exp(-t*.028);
        }
        #include <opaque_fragment>`);
    }
  };
  const mesh = new THREE.Mesh(geo, mat);
  mesh.frustumCulled = false;
  mesh.userData = { u, x1, from: X0 - 1.2, to: x1 + LIP + 1.2 };
  return mesh;
}
const setPour = (m, t) => { m.userData.u.uFront.value = mix(m.userData.from, m.userData.to, t); m.visible = t > 0.001; };

/* ---------- solid parts ---------- */
function rng(seed) { return () => { seed = (seed * 16807) % 2147483647; return seed / 2147483647; }; }

function gravel(count) {
  const g = new THREE.Group(), r = rng(7);
  const core = new THREE.Mesh(new THREE.BoxGeometry(8.02, 0.5, 4.92), new THREE.MeshStandardMaterial({ color: 0x4a443b, roughness: 1 }));
  core.position.set(0.05, -0.33, 0);
  g.add(core);
  const geo = new THREE.IcosahedronGeometry(1, 0);
  const inst = new THREE.InstancedMesh(geo, new THREE.MeshStandardMaterial({ roughness: 0.95, flatShading: true }), count);
  const m = new THREE.Matrix4(), q = new THREE.Quaternion(), e = new THREE.Euler(), c = new THREE.Color();
  const tones = [0x9a9486, 0x7f7b72, 0xb3ab99, 0x6d6a64, 0xa08f76];
  for (let i = 0; i < count; i++) {
    const s = 0.05 + r() * 0.085;
    let x = -3.97 + r() * 8.04, y = -s * 0.7, z = -2.46 + r() * 4.92;
    const side = r();
    if (side > 0.62) { y = -0.56 + r() * 0.5; if (side > 0.88) x = r() > 0.5 ? 4.05 : -3.96; else z = r() > 0.3 ? 2.45 : -2.45; }
    e.set(r() * 6, r() * 6, r() * 6);
    m.compose(new THREE.Vector3(x, y, z), q.setFromEuler(e), new THREE.Vector3(s, s * (0.6 + r() * 0.4), s));
    inst.setMatrixAt(i, m);
    c.setHex(tones[(r() * tones.length) | 0]).multiplyScalar(0.55 + r() * 0.3 + clamp((y + 0.56) / 0.56) * 0.25);
    inst.setColorAt(i, c);
  }
  g.add(inst);
  return g;
}

function rebar() {
  const rows = [], a = new THREE.Vector3(1, 0, 0), b = new THREE.Vector3(0, 0, 1), up = new THREE.Vector3(0, 1, 0);
  for (let z = -2.2; z <= 2.21; z += 0.55) rows.push([new THREE.Vector3(-0.3, 0.2, z), a, 7.3]);
  for (let x = -3.7; x <= 3.2; x += 0.55) rows.push([new THREE.Vector3(x, 0.262, 0), b, 4.9]);
  const inst = new THREE.InstancedMesh(new THREE.CylinderGeometry(0.034, 0.034, 1, 8, 1),
    new THREE.MeshStandardMaterial({ color: 0x8a5a41, metalness: 0.65, roughness: 0.5 }), rows.length);
  const m = new THREE.Matrix4(), q = new THREE.Quaternion();
  rows.forEach(([p, d, l], i) => { m.compose(p, q.setFromUnitVectors(up, d), new THREE.Vector3(1, l, 1)); inst.setMatrixAt(i, m); });
  inst.frustumCulled = false;
  return inst;
}

function shadowPlane() {
  const c = document.createElement('canvas'); c.width = c.height = 128;
  const x = c.getContext('2d'), g = x.createRadialGradient(64, 64, 8, 64, 64, 64);
  g.addColorStop(0, 'rgba(20,28,30,.62)'); g.addColorStop(0.55, 'rgba(20,28,30,.32)'); g.addColorStop(1, 'rgba(20,28,30,0)');
  x.fillStyle = g; x.fillRect(0, 0, 128, 128);
  const m = new THREE.Mesh(new THREE.PlaneGeometry(13, 9), new THREE.MeshBasicMaterial({ map: new THREE.CanvasTexture(c), transparent: true, depthWrite: false }));
  m.rotation.x = -Math.PI / 2; m.position.y = -0.66;
  return m;
}

function studio(renderer) {
  const s = new THREE.Scene(); s.background = new THREE.Color(0x8f9a9b);
  const panel = (w, h, x, y, z, k) => { const m = new THREE.Mesh(new THREE.PlaneGeometry(w, h), new THREE.MeshBasicMaterial({ color: new THREE.Color(k, k, k), side: THREE.DoubleSide })); m.position.set(x, y, z); m.lookAt(0, 0, 0); s.add(m); };
  panel(8, 3, 0, 7, 0, 5); panel(4, 6, 8, 3, 3, 2.4); panel(6, 2, -7, 4, -4, 2); panel(20, 20, 0, -8, 0, 0.18);
  const pm = new THREE.PMREMGenerator(renderer), rt = pm.fromScene(s, 0.03);
  pm.dispose();
  return rt.texture;
}

/* ---------- camera views, one per chapter ---------- */
//             p     az    el    size  y
const VIEWS = [
  [0.00, 0.62, 0.46, 1.00, 0.0],
  [0.08, 0.66, 0.43, 1.00, 0.0],
  [0.19, 0.78, 0.26, 1.16, 1.35],
  [0.25, 0.74, 0.28, 1.14, 1.2],
  [0.34, 0.50, 0.62, 1.06, 0.0],
  [0.40, 0.46, 0.60, 1.06, 0.0],
  [0.51, 0.34, 0.48, 1.05, 0.1],
  [0.64, 0.02, 0.40, 1.00, 0.2],
  [0.79, -0.34, 0.27, 1.02, 0.2],
  [0.90, 0.40, 0.60, 1.04, 0.0],
  [1.00, 0.46, 0.58, 1.04, 0.0]
];
function viewAt(p) {
  let i = 0; while (i < VIEWS.length - 2 && p > VIEWS[i + 1][0]) i++;
  const a = VIEWS[i], b = VIEWS[i + 1], t = ramp(p, a[0], b[0]);
  return a.map((v, k) => mix(v, b[k], t));
}

export function createFloor(canvas, { color, labels, onDraw }) {
  const renderer = new THREE.WebGLRenderer({ canvas, alpha: true, antialias: true, powerPreference: 'high-performance' });
  renderer.toneMapping = THREE.NeutralToneMapping;
  const scene = new THREE.Scene();
  scene.environment = studio(renderer);
  scene.environmentIntensity = 0.55;
  const key = new THREE.DirectionalLight(0xfff4e6, 2.1); key.position.set(5, 8, 4); scene.add(key);
  const fill = new THREE.DirectionalLight(0xbfd9e0, 0.5); fill.position.set(-6, 3, 5); scene.add(fill);
  const camera = new THREE.PerspectiveCamera(28, 1, 0.5, 120);

  const base = gravel(SMALL ? 1100 : 2400), steel = rebar();
  const concrete = pouredLayer({
    x1: 2.75, thickness: 0.5, segs: [90, 40], material: { roughness: 0.88 },
    color: `
      float n=fbm(vL.xz*1.6), f=vnoise(vL.xz*42.);
      vec3 cc=mix(vec3(.36,.37,.36),vec3(.56,.57,.55),n)*(.92+.16*f);
      if(abs(vWN.y)<.5){ vec2 sp=vec2(abs(vWN.x)>.5?vL.z:vL.x,vL.y)*9.; vec2 st=stones(sp);
        cc*=.82; cc=mix(cc,mix(vec3(.24,.23,.21),vec3(.62,.58,.5),st.y),1.-smoothstep(.16,.24,st.x)); }
      diffuseColor.rgb=cc;`
  });
  const level = pouredLayer({
    x1: 1.95, thickness: 0.13, segs: [130, 50], material: { roughness: 0.42 },
    color: `diffuseColor.rgb=mix(vec3(.60,.63,.62),vec3(.70,.72,.70),fbm(vL.xz*.9));`
  });
  const epoxy = pouredLayer({
    x1: 1.15, thickness: 0.09, segs: [170, 60], material: { roughness: 0.16, envMapIntensity: 0.9 }, light: true,
    color: `
      float mw=${WOB.toFixed(2)}*(sin(vL.z*1.7+1.)*.5+sin(vL.z*3.9+.4)*.22+sin(vL.z*.8+2.)*.4);
      diffuseColor.rgb=mix(uA,uB,smoothstep(-.02,.05,uMixFront+mw-vL.x));`
  });
  const layers = [concrete, level, epoxy];
  const shadow = shadowPlane();
  scene.add(shadow, base, steel, ...layers);
  const eu = epoxy.userData.u;
  eu.uA.value.set(color); eu.uB.value.set(color);

  let w = 1, h = 1, target = 0, p = 0, px = 0, py = 0, tx = 0, ty = 0;
  let pour = null, queued = null, raf = 0, last = 0, onScreen = true, dirty = true;

  function pose() {
    /* 1. finished  2. taken apart  3. drained to the base  4. rebuilt layer by layer */
    const apart = ramp(p, 0.09, 0.19) * (1 - ramp(p, 0.255, 0.32));
    const gone = ramp(p, 0.25, 0.315);
    const steelIn = ramp(p, 0.32, 0.385), before = p < 0.3;
    setPour(concrete, before ? 1 - gone : ramp(p, 0.42, 0.51));
    setPour(level, before ? 1 - gone : ramp(p, 0.56, 0.64));
    setPour(epoxy, before ? 1 - gone : ramp(p, 0.68, 0.79));
    steel.position.y = apart * 0.62 + (before ? gone * 2.4 : (1 - steelIn) * 2.4);
    steel.visible = before ? gone < 0.98 : steelIn > 0.01;
    concrete.position.y = 0.002 + apart * 1.25;
    level.position.y = 0.502 + apart * 2.0;
    epoxy.position.y = 0.632 + apart * 2.75;
    shadow.material.opacity = 1 - apart * 0.25;
    return apart;
  }
  function look() {
    const [, az, el, size, y] = viewAt(p), portrait = w / h < 0.95;
    const half = Math.tan(THREE.MathUtils.degToRad(camera.fov / 2));
    const fw = portrait ? 0.95 : 0.59, fh = portrait ? 0.52 : 0.86;
    const d = Math.max(4.75 * size / (half * (w / h) * fw), 2.75 * size / (half * fh));
    const a = az + px * 0.09, e = el - py * 0.04;
    const c = new THREE.Vector3(0, y, 0);
    camera.aspect = w / h;
    camera.position.set(c.x + d * Math.sin(a) * Math.cos(e), c.y + d * Math.sin(e), c.z + d * Math.cos(a) * Math.cos(e));
    camera.lookAt(c);
    camera.setViewOffset(w, h, portrait ? 0 : w * 0.18, portrait ? h * 0.15 : -h * 0.02, w, h);
    camera.updateMatrixWorld();
  }
  const v = new THREE.Vector3();
  function placeLabels(apart) {
    const show = clamp((apart - 0.7) / 0.3);
    const at = [[0, -0.25], [concrete.position.y, 0.25], [level.position.y, 0.06], [epoxy.position.y, 0.05]];
    labels.forEach((el, i) => {
      el.style.opacity = show;
      if (!show) return;
      v.set(-1.4, at[i][0] + at[i][1], Z).project(camera);
      el.style.transform = `translate(${((v.x + 1) / 2 * w).toFixed(1)}px,${((1 - v.y) / 2 * h).toFixed(1)}px) translate(-50%,-50%)`;
    });
  }
  function startPour(hex) { eu.uB.value.set(hex); eu.uMixFront.value = X0 - 1; pour = 0; }

  function frame(now) {
    raf = 0;
    const dt = Math.min(0.05, (now - last) / 1000 || 0.016); last = now;
    const k = 1 - Math.exp(-dt * 9);
    p += (target - p) * k; px += (tx - px) * k * 0.6; py += (ty - py) * k * 0.6;
    if (Math.abs(target - p) < 0.0002) p = target;
    if (pour !== null) {
      pour += dt / (queued ? 0.4 : 1.5);
      const t = clamp(pour);
      eu.uMixFront.value = mix(X0 - 1, 1.15 + 1.4, t * t * (3 - 2 * t));
      if (t >= 1) { eu.uA.value.copy(eu.uB.value); eu.uMixFront.value = -20; pour = null; if (queued) { const q = queued; queued = null; startPour(q); } }
    }
    const apart = pose(); look(); placeLabels(apart);
    renderer.render(scene, camera);
    onDraw?.(p);
    dirty = false;
    if (p !== target || pour !== null || Math.abs(tx - px) + Math.abs(ty - py) > 0.004) wake();
  }
  function wake() { if (!raf && onScreen && !document.hidden) raf = requestAnimationFrame(frame); }

  function resize() {
    const r = canvas.parentElement.getBoundingClientRect();
    if (!r.width || !r.height) return;
    w = r.width; h = r.height;
    renderer.setPixelRatio(Math.min(devicePixelRatio || 1, 1.5));
    renderer.setSize(w, h, false);
    dirty = true; wake();
  }
  new ResizeObserver(resize).observe(canvas.parentElement);
  new IntersectionObserver(([e]) => { onScreen = e.isIntersecting; if (onScreen) wake(); }).observe(canvas.parentElement);
  document.addEventListener('visibilitychange', wake);
  if (matchMedia('(hover:hover) and (pointer:fine)').matches)
    addEventListener('pointermove', (e) => { tx = e.clientX / innerWidth * 2 - 1; ty = e.clientY / innerHeight * 2 - 1; wake(); }, { passive: true });
  resize();

  return {
    setProgress(v) { target = clamp(v); wake(); },
    jump(v) { target = p = clamp(v); wake(); },
    setColor(hex) { if (pour !== null) queued = hex; else startPour(hex); wake(); },
    info: () => ({ calls: renderer.info.render.calls, triangles: renderer.info.render.triangles, p, dirty }),
    /* draws n frames across the whole story and reports the average time of one */
    bench(n = 60) {
      const gl = renderer.getContext(), keep = p, px1 = new Uint8Array(4), t0 = performance.now();
      for (let i = 0; i < n; i++) { p = i / (n - 1); pose(); look(); renderer.render(scene, camera); gl.readPixels(0, 0, 1, 1, gl.RGBA, gl.UNSIGNED_BYTE, px1); }
      const ms = (performance.now() - t0) / n; p = keep; wake(); return ms;
    }
  };
}
