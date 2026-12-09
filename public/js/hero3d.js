/* Three.js hero: glowing dojang emblem, orbiting rings, ember particles, mouse + scroll parallax */
(function () {
  var canvas = document.getElementById('hero3d');
  if (!canvas || typeof THREE === 'undefined') return;

  var isMobile = window.matchMedia('(max-width: 768px)').matches;
  var renderer = new THREE.WebGLRenderer({ canvas: canvas, antialias: !isMobile, alpha: true });
  renderer.setPixelRatio(Math.min(window.devicePixelRatio, isMobile ? 1.5 : 2));

  var scene = new THREE.Scene();
  scene.fog = new THREE.FogExp2(0x07070b, 0.045);
  var camera = new THREE.PerspectiveCamera(50, 1, 0.1, 100);
  camera.position.set(0, 0, 9);

  var RED = 0xe8203e, SAFFRON = 0xff8a1f, BLUE = 0x1e6bff, GREEN = 0x17b04a;

  // Lights
  scene.add(new THREE.AmbientLight(0xffffff, 0.25));
  var l1 = new THREE.PointLight(RED, 2.2, 30); l1.position.set(-5, 3, 5); scene.add(l1);
  var l2 = new THREE.PointLight(SAFFRON, 2, 30); l2.position.set(5, -2, 4); scene.add(l2);
  var l3 = new THREE.PointLight(BLUE, 1.4, 30); l3.position.set(0, 5, -4); scene.add(l3);

  var group = new THREE.Group();
  group.position.x = isMobile ? 0 : 2.6;
  scene.add(group);

  // Core: faceted "taeguk" sphere — dark metal with red/saffron glow
  var core = new THREE.Mesh(
    new THREE.IcosahedronGeometry(1.6, 1),
    new THREE.MeshStandardMaterial({ color: 0x14141c, metalness: 0.9, roughness: 0.25, flatShading: true, emissive: 0x220006 })
  );
  group.add(core);
  var wire = new THREE.Mesh(
    new THREE.IcosahedronGeometry(1.95, 1),
    new THREE.MeshBasicMaterial({ color: SAFFRON, wireframe: true, transparent: true, opacity: 0.35 })
  );
  group.add(wire);

  // Belt-like rings (red / saffron / white / green)
  var rings = [];
  [[2.7, RED, 0.04, 1.2], [3.2, SAFFRON, 0.025, -0.8], [3.7, 0xffffff, 0.012, 0.5], [4.3, GREEN, 0.018, -0.35]].forEach(function (r, i) {
    var m = new THREE.Mesh(
      new THREE.TorusGeometry(r[0], r[2], 16, 160),
      new THREE.MeshBasicMaterial({ color: r[1], transparent: true, opacity: 0.85 })
    );
    m.rotation.x = Math.PI / 2 + (i - 1.5) * 0.35;
    m.rotation.y = i * 0.4;
    m.userData.speed = r[3];
    group.add(m); rings.push(m);
  });

  // Orbiting "strike" octahedrons
  var shards = [];
  for (var s = 0; s < 14; s++) {
    var sh = new THREE.Mesh(
      new THREE.OctahedronGeometry(0.08 + Math.random() * 0.12),
      new THREE.MeshStandardMaterial({ color: s % 2 ? RED : SAFFRON, emissive: s % 2 ? RED : SAFFRON, emissiveIntensity: 0.6, metalness: 0.6, roughness: 0.3 })
    );
    sh.userData = { r: 2.4 + Math.random() * 2.4, a: Math.random() * Math.PI * 2, s: 0.2 + Math.random() * 0.5, y: (Math.random() - 0.5) * 2.5 };
    group.add(sh); shards.push(sh);
  }

  // Ember particles
  var count = isMobile ? 700 : 1800;
  var geo = new THREE.BufferGeometry();
  var pos = new Float32Array(count * 3), col = new Float32Array(count * 3);
  var palette = [new THREE.Color(RED), new THREE.Color(SAFFRON), new THREE.Color(0xffffff)];
  for (var i = 0; i < count; i++) {
    pos[i * 3] = (Math.random() - 0.5) * 30;
    pos[i * 3 + 1] = (Math.random() - 0.5) * 20;
    pos[i * 3 + 2] = (Math.random() - 0.5) * 20;
    var c = palette[i % 3]; col[i * 3] = c.r; col[i * 3 + 1] = c.g; col[i * 3 + 2] = c.b;
  }
  geo.setAttribute('position', new THREE.BufferAttribute(pos, 3));
  geo.setAttribute('color', new THREE.BufferAttribute(col, 3));
  var particles = new THREE.Points(geo, new THREE.PointsMaterial({ size: 0.05, vertexColors: true, transparent: true, opacity: 0.8, depthWrite: false, blending: THREE.AdditiveBlending }));
  scene.add(particles);

  // Resize
  function resize() {
    var w = canvas.clientWidth, h = canvas.clientHeight;
    renderer.setSize(w, h, false);
    camera.aspect = w / h; camera.updateProjectionMatrix();
  }
  window.addEventListener('resize', resize); resize();

  // Input
  var mouse = { x: 0, y: 0 }, tgt = { x: 0, y: 0 }, scrollP = 0;
  window.addEventListener('pointermove', function (e) {
    tgt.x = (e.clientX / window.innerWidth - 0.5) * 2;
    tgt.y = (e.clientY / window.innerHeight - 0.5) * 2;
  });
  window.addEventListener('scroll', function () {
    scrollP = Math.min(window.scrollY / window.innerHeight, 1.5);
  }, { passive: true });

  // Intro pop
  group.scale.setScalar(0.01);
  window.__heroIntro = function () {
    if (window.gsap) gsap.to(group.scale, { x: 1, y: 1, z: 1, duration: 2.2, ease: 'elastic.out(1, 0.6)' });
    else group.scale.setScalar(1);
  };

  var visible = true;
  new IntersectionObserver(function (en) { visible = en[0].isIntersecting; }).observe(canvas);

  var clock = new THREE.Clock();
  (function loop() {
    requestAnimationFrame(loop);
    if (!visible) return;
    var t = clock.getElapsedTime();
    mouse.x += (tgt.x - mouse.x) * 0.05; mouse.y += (tgt.y - mouse.y) * 0.05;

    core.rotation.y = t * 0.25; core.rotation.x = t * 0.12;
    wire.rotation.y = -t * 0.15; wire.rotation.z = t * 0.1;
    rings.forEach(function (r) { r.rotation.z += 0.004 * r.userData.speed; });
    shards.forEach(function (sh) {
      var d = sh.userData; d.a += 0.005 * d.s;
      sh.position.set(Math.cos(d.a) * d.r, d.y + Math.sin(t + d.r) * 0.3, Math.sin(d.a) * d.r);
      sh.rotation.x += 0.02; sh.rotation.y += 0.03;
    });
    particles.rotation.y = t * 0.02;
    particles.position.y = (t * 0.15) % 2;

    group.rotation.y = mouse.x * 0.4;
    group.rotation.x = mouse.y * 0.25 + scrollP * 0.6;
    camera.position.z = 9 - scrollP * 4;
    camera.position.x = mouse.x * 0.5;
    camera.position.y = -mouse.y * 0.3;
    camera.lookAt(0, 0, 0);

    renderer.render(scene, camera);
  })();
})();
