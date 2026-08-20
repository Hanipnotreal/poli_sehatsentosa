@extends('layouts.app')

@section('title', 'Poliklinik Sehat Sentosa — Beranda')

@section('content')

    <!-- ============ HERO SECTION ============ -->
    <section id="beranda" class="relative overflow-hidden px-4 sm:px-6">
        <div class="max-w-6xl mx-auto pt-14 lg:pt-20 pb-16 lg:pb-24">
            <div class="grid lg:grid-cols-2 gap-14 items-center">

                <!-- Teks Hero -->
                <div>
                    <span class="hero-badge inline-flex items-center gap-2 px-4 py-1.5 rounded-full glass text-teal-700 text-xs font-semibold tracking-wide">
                        <span class="w-1.5 h-1.5 rounded-full bg-teal-500 animate-pulse"></span>
                        Poliklinik #1 Pilihan Keluarga
                    </span>

                    <h1 class="hero-title mt-6 text-4xl sm:text-5xl lg:text-[3.4rem] font-extrabold text-slate-800 leading-tight tracking-tight">
                        Layanan Kesehatan <span class="bg-gradient-to-r from-teal-500 to-cyan-500 bg-clip-text text-transparent">Modern</span> &amp; Terpercaya
                    </h1>

                    <p class="hero-sub mt-5 text-base sm:text-lg text-slate-500 leading-relaxed max-w-lg">
                        Kami hadir untuk memberikan pelayanan medis yang cepat, nyaman, dan profesional — didukung oleh tenaga medis berpengalaman dan fasilitas yang lengkap.
                    </p>

                    <div class="hero-cta mt-9 flex flex-wrap items-center gap-4">
                        <a href="{{ route('register') }}"
                           class="inline-flex items-center gap-2 px-7 py-3.5 bg-gradient-to-r from-teal-500 to-teal-600 text-white text-sm font-semibold rounded-full hover:shadow-xl hover:shadow-teal-600/30 hover:-translate-y-1 active:translate-y-0 transition-all duration-300">
                            Buat Janji Temu
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 12h14M13 6l6 6-6 6" />
                            </svg>
                        </a>
                        <a href="#layanan"
                           class="inline-flex items-center px-7 py-3.5 text-sm font-semibold text-slate-600 glass rounded-full hover:text-teal-700 hover:-translate-y-1 transition-all duration-300">
                            Lihat Layanan
                        </a>
                    </div>

                    <!-- Trust indicators -->
                    <div class="hero-stats mt-12 flex items-center gap-8">
                        <div>
                            <p class="text-2xl font-bold text-slate-800" data-counter="15">0</p>
                            <p class="text-xs text-slate-500 mt-0.5">Tahun Pengalaman</p>
                        </div>
                        <div class="w-px h-10 bg-slate-300/50"></div>
                        <div>
                            <p class="text-2xl font-bold text-slate-800" data-counter="20">0</p>
                            <p class="text-xs text-slate-500 mt-0.5">Dokter Profesional</p>
                        </div>
                        <div class="w-px h-10 bg-slate-300/50"></div>
                        <div>
                            <p class="text-2xl font-bold text-slate-800" data-counter="10000">0</p>
                            <p class="text-xs text-slate-500 mt-0.5">Pasien Puas</p>
                        </div>
                    </div>
                </div>

                <!-- ==== OBJEK 3D INTERAKTIF (4 POLI BADGES THREE.JS) ==== -->
                <div class="hero-3d relative">
                    <div class="relative aspect-square rounded-[2.5rem] glass shadow-2xl shadow-teal-900/10 overflow-hidden">
                        <div class="absolute left-1/2 bottom-[8%] -translate-x-1/2 w-2/3 h-10 bg-teal-400/40 blur-3xl rounded-full pointer-events-none"></div>
                        <canvas id="hero-canvas" class="absolute inset-0 w-full h-full cursor-grab active:cursor-grabbing"></canvas>
                    </div>

                    <!-- Kartu Mengambang Informatif -->
                    <div class="floating-card absolute -bottom-6 -left-6 glass rounded-2xl shadow-xl px-5 py-4 flex items-center gap-3">
                        <div class="w-11 h-11 rounded-full bg-teal-500/15 flex items-center justify-center shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-teal-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 6 9 17l-5-5" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-slate-800">Jadwal Fleksibel</p>
                            <p class="text-xs text-slate-500">Booking online 24/7</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ============ SERVICES SECTION ============ -->
    <section id="layanan" class="max-w-6xl mx-auto px-4 sm:px-6 py-16 lg:py-24">
        <div class="reveal-up text-center max-w-xl mx-auto mb-14">
            <span class="text-teal-600 text-sm font-semibold tracking-wide uppercase">Layanan Kami</span>
            <h2 class="mt-3 text-3xl sm:text-4xl font-bold text-slate-800 tracking-tight">
                Poli yang Tersedia
            </h2>
            <p class="mt-4 text-slate-500 leading-relaxed">
                Kami menyediakan berbagai layanan poliklinik untuk memenuhi kebutuhan kesehatan Anda dan keluarga.
            </p>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6" style="perspective: 1200px;">

            <!-- Card: Poli Umum -->
            <div class="service-card reveal-up tilt-card glass rounded-2xl p-7 hover:shadow-2xl hover:shadow-teal-900/10">
                <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-teal-400 to-teal-600 flex items-center justify-center shadow-lg shadow-teal-600/20">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M6 3v3a3 3 0 0 0 6 0V3M9 6v3a6 6 0 0 0 6 6M17 6a2 2 0 1 0 0-4 2 2 0 0 0 0 4ZM15 19a4 4 0 1 0 0-8 4 4 0 0 0 0 8Z" />
                    </svg>
                </div>
                <h3 class="mt-5 text-lg font-semibold text-slate-800">Poli Umum</h3>
                <p class="mt-2 text-sm text-slate-500 leading-relaxed">
                    Pemeriksaan dan konsultasi kesehatan umum untuk segala usia dengan penanganan cepat.
                </p>
            </div>

            <!-- Card: Poli Gigi -->
            <div class="service-card reveal-up tilt-card glass rounded-2xl p-7 hover:shadow-2xl hover:shadow-teal-900/10">
                <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-cyan-400 to-cyan-600 flex items-center justify-center shadow-lg shadow-cyan-600/20">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 5.5c-1.5-2-6-2.5-8 0-2.5 3-.5 9 1.5 13 1 2 2 2.5 3 1s1-4 3.5-4 2.5 3.5 3.5 4 2-.5 3-2c2-4 4-10 1.5-13-2-2.5-6.5-2-8 0Z" />
                    </svg>
                </div>
                <h3 class="mt-5 text-lg font-semibold text-slate-800">Poli Gigi</h3>
                <p class="mt-2 text-sm text-slate-500 leading-relaxed">
                    Perawatan gigi dan mulut oleh dokter gigi berpengalaman dengan peralatan modern.
                </p>
            </div>

            <!-- Card: KIA -->
            <div class="service-card reveal-up tilt-card glass rounded-2xl p-7 hover:shadow-2xl hover:shadow-teal-900/10">
                <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-teal-400 to-cyan-500 flex items-center justify-center shadow-lg shadow-teal-600/20">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M8 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6ZM8 21v-4a5 5 0 0 1 10 0M16 12a2.2 2.2 0 1 0 0-4.4 2.2 2.2 0 0 0 0 4.4ZM12.5 21v-2.5a3.5 3.5 0 0 1 7 0" />
                    </svg>
                </div>
                <h3 class="mt-5 text-lg font-semibold text-slate-800">Poli KIA</h3>
                <p class="mt-2 text-sm text-slate-500 leading-relaxed">
                    Layanan kesehatan ibu dan anak, termasuk imunisasi dan pemeriksaan kehamilan.
                </p>
            </div>

            <!-- Card: Poli Gizi -->
            <div class="service-card reveal-up tilt-card glass rounded-2xl p-7 hover:shadow-2xl hover:shadow-teal-900/10">
                <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-cyan-400 to-teal-500 flex items-center justify-center shadow-lg shadow-cyan-600/20">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 8c-1.8-2.2-5-2.6-6.8-.6C3 10 3.6 15 6 18.5c1.3 1.9 2.4 3 3.6 3s1.7-.8 2.4-.8 1.2.8 2.4.8 2.3-1.1 3.6-3C20.4 15 21 10 18.8 7.4 17 5.4 13.8 5.8 12 8ZM12 8V5.5M12 5.5c0-1.4 1-2.3 2.3-2.5" />
                    </svg>
                </div>
                <h3 class="mt-5 text-lg font-semibold text-slate-800">Poli Gizi</h3>
                <p class="mt-2 text-sm text-slate-500 leading-relaxed">
                    Konsultasi gizi dan pola makan sehat bersama ahli gizi profesional kami.
                </p>
            </div>

        </div>
    </section>

    <!-- ============ CTA BAND ============ -->
    <section id="tentang" class="max-w-6xl mx-auto px-4 sm:px-6 pb-16 lg:pb-24">
        <div class="reveal-up relative overflow-hidden rounded-3xl glass-dark px-8 py-14 sm:px-16 sm:py-16 text-center">
            <div class="absolute -top-10 -right-10 w-64 h-64 bg-teal-400 rounded-full opacity-30 blur-3xl"></div>
            <div class="absolute -bottom-10 -left-10 w-64 h-64 bg-cyan-400 rounded-full opacity-30 blur-3xl"></div>
            <div class="relative">
                <h2 class="text-2xl sm:text-3xl font-bold text-slate-800 tracking-tight">
                    Siap untuk konsultasi kesehatan Anda?
                </h2>
                <p class="mt-3 text-slate-600 max-w-md mx-auto">
                    Daftar sekarang dan dapatkan jadwal janji temu dengan dokter pilihan Anda hari ini.
                </p>
                <a href="{{ route('register') }}"
                   class="mt-7 inline-flex items-center gap-2 px-7 py-3.5 bg-gradient-to-r from-teal-500 to-teal-600 text-white text-sm font-semibold rounded-full hover:shadow-xl hover:shadow-teal-600/30 hover:-translate-y-1 transition-all duration-300">
                    Daftar Sekarang
                </a>
            </div>
        </div>
    </section>

    <div id="kontak"></div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {

    /* =========================================================
       1) OBJEK 3D INTERAKTIF (Three.js) — IKON SELARAS DENGAN LAYANAN
       ========================================================= */
    const canvas = document.getElementById('hero-canvas');
    if (canvas && window.THREE) {
        const container = canvas.parentElement;
        const scene = new THREE.Scene();

        // Kamera Isometrik dari sudut atas agar 4 kartu tidak bertumpuk
        const camera = new THREE.PerspectiveCamera(42, container.clientWidth / container.clientHeight, 0.1, 100);
        camera.position.set(0, 2.6, 6.5);
        camera.lookAt(0, -0.2, 0);

        const renderer = new THREE.WebGLRenderer({ canvas, alpha: true, antialias: true });
        renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
        renderer.setSize(container.clientWidth, container.clientHeight);

        // Pencahayaan
        scene.add(new THREE.AmbientLight(0xffffff, 0.9));
        
        const mainDirLight = new THREE.DirectionalLight(0xffffff, 1.2);
        mainDirLight.position.set(2, 6, 4);
        scene.add(mainDirLight);

        const cyanFillLight = new THREE.PointLight(0x06b6d4, 1.5, 15);
        cyanFillLight.position.set(-4, -2, 4);
        scene.add(cyanFillLight);

        const mainGroup = new THREE.Group();
        mainGroup.rotation.x = 0.22; // Kemiringan sudut orbit
        scene.add(mainGroup);

        // =========================================================
        // SVG PATH DATA (SAMA PERSIS DENGAN KARTU SECTION LAYANAN)
        // =========================================================
        const PATH_UMUM = 'M6 3v3a3 3 0 0 0 6 0V3M9 6v3a6 6 0 0 0 6 6M17 6a2 2 0 1 0 0-4 2 2 0 0 0 0 4ZM15 19a4 4 0 1 0 0-8 4 4 0 0 0 0 8Z'; // Stetoskop
        const PATH_GIGI = 'M12 5.5c-1.5-2-6-2.5-8 0-2.5 3-.5 9 1.5 13 1 2 2 2.5 3 1s1-4 3.5-4 2.5 3.5 3.5 4 2-.5 3-2c2-4 4-10 1.5-13-2-2.5-6.5-2-8 0Z'; // Gigi
        const PATH_KIA  = 'M8 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6ZM8 21v-4a5 5 0 0 1 10 0M16 12a2.2 2.2 0 1 0 0-4.4 2.2 2.2 0 0 0 0 4.4ZM12.5 21v-2.5a3.5 3.5 0 0 1 7 0'; // Ibu & Anak
        const PATH_GIZI = 'M12 8c-1.8-2.2-5-2.6-6.8-.6C3 10 3.6 15 6 18.5c1.3 1.9 2.4 3 3.6 3s1.7-.8 2.4-.8 1.2.8 2.4.8 2.3-1.1 3.6-3C20.4 15 21 10 18.8 7.4 17 5.4 13.8 5.8 12 8ZM12 8V5.5M12 5.5c0-1.4 1-2.3 2.3-2.5'; // Apel Gizi
        const PATH_CROSS = 'M12 5v14M5 12h14'; // Palang Medis Core

        // Generator Tekstur Ikon menggunakan Canvas Path2D Native
        function buildSvgPathTexture(svgPath, strokeWidth = 2.2) {
            const size = 512;
            const cnv = document.createElement('canvas');
            cnv.width = size; cnv.height = size;
            const ctx = cnv.getContext('2d');
            
            ctx.clearRect(0, 0, size, size);

            // Skala & Atur Posisi Path2D tepat di tengah (ViewBox 24x24)
            ctx.translate(size / 2, size / 2);
            const scale = size / 32; 
            ctx.scale(scale, scale);
            ctx.translate(-12, -12);

            ctx.lineWidth = strokeWidth;
            ctx.lineCap = 'round';
            ctx.lineJoin = 'round';
            ctx.strokeStyle = '#FFFFFF';

            // Bayangan halus pada garis ikon
            ctx.shadowColor = 'rgba(0, 0, 0, 0.35)';
            ctx.shadowBlur = 4;
            ctx.shadowOffsetX = 1;
            ctx.shadowOffsetY = 2;

            ctx.stroke(new Path2D(svgPath));

            const tex = new THREE.CanvasTexture(cnv);
            tex.anisotropy = renderer.capabilities.getMaxAnisotropy();
            return tex;
        }

        function roundedRectShape(w, h, r) {
            const s = new THREE.Shape();
            const x = -w / 2, y = -h / 2;
            s.moveTo(x, y + r);
            s.lineTo(x, y + h - r);
            s.quadraticCurveTo(x, y + h, x + r, y + h);
            s.lineTo(x + w - r, y + h);
            s.quadraticCurveTo(x + w, y + h, x + w, y + h - r);
            s.lineTo(x + w, y + r);
            s.quadraticCurveTo(x + w, y, x + w - r, y);
            s.lineTo(x + r, y);
            s.quadraticCurveTo(x, y, x, y + r);
            return s;
        }

        // Builder Badge 3D
        function buildBadge(pathData, colorTop, colorBottom, size, strokeWidth = 2.2) {
            const depth = size * 0.16;
            const geo = new THREE.ExtrudeGeometry(roundedRectShape(size, size, size * 0.3), {
                depth, bevelEnabled: true, bevelThickness: size * 0.02, bevelSize: size * 0.02, bevelSegments: 3, curveSegments: 8,
            });
            geo.center();

            const pos = geo.attributes.position;
            const colors = [];
            const top = new THREE.Color(colorTop), bottom = new THREE.Color(colorBottom);
            for (let i = 0; i < pos.count; i++) {
                const t = (pos.getY(i) + size / 2) / size;
                const c = top.clone().lerp(bottom, 1 - Math.max(0, Math.min(1, t)));
                colors.push(c.r, c.g, c.b);
            }
            geo.setAttribute('color', new THREE.Float32BufferAttribute(colors, 3));

            const mat = new THREE.MeshPhysicalMaterial({
                vertexColors: true, metalness: 0.1, roughness: 0.2, clearcoat: 0.6, clearcoatRoughness: 0.15,
            });
            const card = new THREE.Mesh(geo, mat);

            const iconTex = buildSvgPathTexture(pathData, strokeWidth);

            // Ikon Depan
            const iconFront = new THREE.Mesh(
                new THREE.PlaneGeometry(size * 0.62, size * 0.62),
                new THREE.MeshBasicMaterial({ map: iconTex, transparent: true, depthWrite: false })
            );
            iconFront.position.z = depth / 2 + 0.02;
            card.add(iconFront);

            // Ikon Belakang
            const iconBack = iconFront.clone();
            iconBack.position.z = -(depth / 2 + 0.02);
            iconBack.rotation.y = Math.PI;
            card.add(iconBack);

            return card;
        }

        // ===== 1. CORE EMBLEM (Pusat Medis) =====
        const coreGroup = new THREE.Group();
        const glassSphere = new THREE.Mesh(
            new THREE.SphereGeometry(0.8, 32, 32),
            new THREE.MeshPhysicalMaterial({ color: 0xccfbf1, transparent: true, opacity: 0.22, roughness: 0.1, clearcoat: 1 })
        );
        coreGroup.add(glassSphere);

        const coreBadge = buildBadge(PATH_CROSS, 0x0d9488, 0x0284c7, 0.78, 3.5); 
        coreGroup.add(coreBadge);
        mainGroup.add(coreGroup);

        // ===== 2. CINCIN LINTASAN ORBIT =====
        const orbitRing = new THREE.Mesh(
            new THREE.TorusGeometry(2.35, 0.01, 8, 100),
            new THREE.MeshBasicMaterial({ color: 0x2dd4bf, transparent: true, opacity: 0.45 })
        );
        orbitRing.rotation.x = Math.PI / 2;
        mainGroup.add(orbitRing);

        // ===== 3. 4 BADGE POLI DENGAN IKON LAYANAN SAMA PERSIS =====
        const POLI_BADGES_DATA = [
            { path: PATH_UMUM, top: 0x2dd4bf, bottom: 0x0d9488 }, // Poli Umum
            { path: PATH_GIGI, top: 0x38bdf8, bottom: 0x0284c7 }, // Poli Gigi
            { path: PATH_KIA,  top: 0x34d399, bottom: 0x059669 }, // Poli KIA
            { path: PATH_GIZI, top: 0x22d3ee, bottom: 0x0f766e }, // Poli Gizi
        ];

        const ORBIT_RADIUS = 2.35;
        const poliGroup = new THREE.Group();

        POLI_BADGES_DATA.forEach((item, index) => {
            const badge = buildBadge(item.path, item.top, item.bottom, 0.88);
            
            const pivot = new THREE.Group();
            const angle = (index / POLI_BADGES_DATA.length) * Math.PI * 2;
            pivot.position.set(Math.cos(angle) * ORBIT_RADIUS, 0, Math.sin(angle) * ORBIT_RADIUS);
            
            pivot.userData = { angle: angle, speed: 0.25, offset: index * 1.5 };
            pivot.add(badge);
            pivot.userData.cardMesh = badge; 
            
            poliGroup.add(pivot);
        });
        mainGroup.add(poliGroup);

        // ===== 4. PARTIKEL DEKORATIF =====
        const particlesGroup = new THREE.Group();
        const pGeo = new THREE.OctahedronGeometry(1, 0);
        const pColors = [0x14b8a6, 0x06b6d4, 0x34d399, 0x38bdf8];

        for (let i = 0; i < 18; i++) {
            const pMat = new THREE.MeshPhysicalMaterial({
                color: pColors[i % pColors.length],
                metalness: 0.2, roughness: 0.1, transparent: true, opacity: 0.75,
            });
            const pMesh = new THREE.Mesh(pGeo, pMat);
            const scale = 0.035 + Math.random() * 0.04;
            pMesh.scale.setScalar(scale);

            const r = 1.6 + Math.random() * 1.4;
            const theta = Math.random() * Math.PI * 2;
            const y = (Math.random() - 0.5) * 2.0;

            pMesh.position.set(r * Math.cos(theta), y, r * Math.sin(theta));
            pMesh.userData = { baseY: y, speed: 0.4 + Math.random() * 0.5, offset: Math.random() * Math.PI * 2 };
            particlesGroup.add(pMesh);
        }
        mainGroup.add(particlesGroup);

        // Mouse Parallax
        let targetX = 0, targetY = 0;
        container.addEventListener('mousemove', (e) => {
            const rect = container.getBoundingClientRect();
            targetY = (((e.clientX - rect.left) / rect.width) * 2 - 1) * 0.3;
            targetX = (((e.clientY - rect.top) / rect.height) * 2 - 1) * 0.15;
        });
        container.addEventListener('mouseleave', () => { targetX = 0; targetY = 0; });

        // Loop Animasi 3D
        const clock = new THREE.Clock();
        function animate() {
            requestAnimationFrame(animate);
            const t = clock.getElapsedTime();

            mainGroup.rotation.y += (targetY - mainGroup.rotation.y) * 0.05;
            mainGroup.rotation.x += ((targetX + 0.22) - mainGroup.rotation.x) * 0.05;

            coreGroup.rotation.y = t * 0.3;
            coreGroup.position.y = Math.sin(t * 1.2) * 0.08;

            orbitRing.rotation.z = -t * 0.05;

            poliGroup.children.forEach((pivot) => {
                const currentAngle = pivot.userData.angle + t * pivot.userData.speed;
                pivot.position.x = Math.cos(currentAngle) * ORBIT_RADIUS;
                pivot.position.z = Math.sin(currentAngle) * ORBIT_RADIUS;
                pivot.position.y = Math.sin(t * 1.4 + pivot.userData.offset) * 0.18;

                // Memastikan kartu selalu menghadap lurus ke kamera
                const card = pivot.userData.cardMesh;
                card.lookAt(camera.position.x, camera.position.y, camera.position.z);
            });

            particlesGroup.children.forEach((p) => {
                p.position.y = p.userData.baseY + Math.sin(t * p.userData.speed + p.userData.offset) * 0.2;
                p.rotation.x += 0.02;
                p.rotation.y += 0.01;
            });

            renderer.render(scene, camera);
        }
        animate();

        window.addEventListener('resize', () => {
            const w = container.clientWidth, h = container.clientHeight;
            camera.aspect = w / h;
            camera.updateProjectionMatrix();
            renderer.setSize(w, h);
        });
    }

    /* =========================================================
       2) ANIMASI GSAP HERO & SCROLL
       ========================================================= */
    if (window.gsap) {
        gsap.timeline({ defaults: { ease: 'power3.out' } })
            .from('.hero-badge', { opacity: 0, y: -20, duration: 0.6 })
            .from('.hero-title', { opacity: 0, y: 30, duration: 0.7 }, '-=0.35')
            .from('.hero-sub', { opacity: 0, y: 30, duration: 0.7 }, '-=0.45')
            .from('.hero-cta', { opacity: 0, y: 30, duration: 0.7 }, '-=0.45')
            .from('.hero-stats', { opacity: 0, y: 30, duration: 0.7 }, '-=0.45')
            .from('.hero-3d', { opacity: 0, scale: 0.85, duration: 0.9 }, '-=0.9')
            .from('.floating-card', { opacity: 0, x: -30, duration: 0.6 }, '-=0.3');

        gsap.registerPlugin(ScrollTrigger);

        gsap.utils.toArray('.reveal-up').forEach((el) => {
            gsap.to(el, {
                opacity: 1, y: 0, duration: 0.8, ease: 'power3.out',
                scrollTrigger: { trigger: el, start: 'top 85%' },
            });
        });

        gsap.to('.service-card', {
            opacity: 1, y: 0, duration: 0.7, ease: 'power3.out', stagger: 0.12,
            scrollTrigger: { trigger: '#layanan', start: 'top 75%' },
        });

        document.querySelectorAll('[data-counter]').forEach((el) => {
            const target = parseInt(el.getAttribute('data-counter'), 10);
            const obj = { val: 0 };
            ScrollTrigger.create({
                trigger: el, start: 'top 90%', once: true,
                onEnter: () => {
                    gsap.to(obj, {
                        val: target, duration: 1.6, ease: 'power2.out',
                        onUpdate: () => {
                            const v = Math.floor(obj.val);
                            el.textContent = target >= 1000 ? (v / 1000).toFixed(v >= target ? 0 : 1) + 'rb+' : v + '+';
                        },
                    });
                },
            });
        });
    }

    /* =========================================================
       3) TILT 3D CARD INTERACTION
       ========================================================= */
    document.querySelectorAll('.tilt-card').forEach((card) => {
        card.addEventListener('mousemove', (e) => {
            const rect = card.getBoundingClientRect();
            const rotateX = (((e.clientY - rect.top) / rect.height) - 0.5) * -14;
            const rotateY = (((e.clientX - rect.left) / rect.width) - 0.5) * 14;
            card.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) translateY(-6px) scale(1.02)`;
        });
        card.addEventListener('mouseleave', () => {
            card.style.transform = 'perspective(1000px) rotateX(0) rotateY(0) translateY(0) scale(1)';
        });
    });

});
</script>
@endpush