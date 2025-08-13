<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Portofolio Parhan</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>

    <style>
        :root {
            --primary-color: #4da6ff;
            --secondary-color: #c9e6ff;
            --background-start: #000428;
            --background-end: #004e92;
            --card-bg: rgba(255, 255, 255, 0.05);
            --card-border: 1px solid rgba(255, 255, 255, 0.1);
            --text-light: #f1f1f1;
            --text-muted-dark: #b8b8b8;
            --project-card-bg: rgba(255, 255, 255, 0.08);
            --project-card-border: 1px solid rgba(77, 166, 255, 0.2);
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(to bottom, var(--background-start), var(--background-end));
            color: var(--text-light);
            padding-top: 60px;
            position: relative;
            overflow-x: hidden;
            min-height: 100vh;
        }

        #planet-canvas {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            display: block;
            z-index: -1;
        }

        .profile-section {
            background-color: var(--card-bg);
            border-radius: 20px;
            border: var(--card-border);
            backdrop-filter: blur(5px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
            padding: 50px 30px;
            width: 100%;
        }

        .profile-img {
            border: 5px solid var(--primary-color);
            padding: 5px;
            background: var(--card-bg);
            width: 160px;
            height: 160px;
            object-fit: cover;
            box-shadow: 0 0 20px rgba(77, 166, 255, 0.5);
            transition: transform 0.3s ease-in-out;
        }

        .profile-img:hover {
            transform: scale(1.05);
        }

        h1, h2 {
            font-weight: 700;
            color: var(--text-light);
        }

        h1 strong {
            color: var(--primary-color);
        }
        
        p, .list-unstyled {
            color: var(--text-muted-dark);
        }

        .contact-icon {
            margin-right: 8px;
            color: var(--primary-color);
        }

        .badge-info {
            background-color: var(--primary-color);
            color: #fff;
            font-size: 0.9rem;
        }

        .skill-card {
            background-color: var(--project-card-bg);
            border-radius: 20px;
            border: var(--project-card-border);
            backdrop-filter: blur(8px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            padding: 20px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }

        .skill-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 25px 60px rgba(77, 166, 255, 0.25), 0 0 40px rgba(77, 166, 255, 0.4);
        }
        
        .section-footer {
            text-align: center;
            font-size: 0.9rem;
            margin-top: 60px;
            color: var(--secondary-color);
        }
        
        .project-card {
            background-color: var(--project-card-bg);
            border-radius: 20px;
            border: var(--project-card-border);
            backdrop-filter: blur(8px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            overflow: hidden;
        }

        .project-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 25px 60px rgba(77, 166, 255, 0.25), 0 0 40px rgba(77, 166, 255, 0.4);
        }

        .project-card .project-image-container {
            height: 200px;
            overflow: hidden;
            border-bottom: var(--project-card-border);
        }

        .project-card .project-image-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .project-card:hover .project-image-container img {
            transform: scale(1.1);
        }

        .project-card .project-content {
            padding: 25px;
            display: flex;
            flex-direction: column;
            height: auto;
        }

        .project-card h3 {
            color: var(--primary-color);
            font-weight: 600;
            margin-bottom: 10px;
            line-height: 1.3;
        }

        .project-card p {
            color: var(--text-muted-dark);
            font-size: 0.95rem;
            line-height: 1.6;
            flex-grow: 1;
            margin-bottom: 20px;
        }

        .project-card .btn-project {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 10px 20px;
            background-color: var(--primary-color);
            color: var(--text-light);
            font-weight: 600;
            border-radius: 8px;
            text-decoration: none;
            transition: background-color 0.3s ease, transform 0.2s ease;
            box-shadow: 0 5px 15px rgba(77, 166, 255, 0.3);
            margin-top: auto;
        }

        .project-card .btn-project:hover {
            background-color: #3b82f6;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(77, 166, 255, 0.5);
        }

        .project-card .btn-project svg {
            margin-left: 8px;
            width: 18px;
            height: 18px;
            color: var(--text-light);
        }

        .no-image-placeholder {
            background-color: rgba(255, 255, 255, 0.03);
            color: var(--text-muted-dark);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            font-weight: 500;
        }

        @media (max-width: 768px) {
            .profile-section {
                padding: 30px 20px;
            }
            .project-card .project-image-container {
                height: 180px;
            }
        }
    </style>
</head>
<body>

<canvas id="planet-canvas"></canvas>

<div class="container-fluid px-5">
    @if ($informasi)
        <div class="profile-section text-center mb-5" data-aos="zoom-in" data-aos-duration="1000">
            <img src="{{ asset('storage/' . $informasi->foto) }}" class="rounded-circle profile-img mb-3" alt="Foto Profil">
            <h1 class="mt-3" data-aos="fade-up">Hi, I'm <strong>{{ $informasi->nama_lengkap }}</strong></h1>
            <p class="text-muted fst-italic" data-aos="fade-up" data-aos-delay="100">{{ $informasi->status }}</p>

            <hr class="my-4">

            <div class="text-start mt-4 mx-auto" style="max-width: 800px;" data-aos="fade-up" data-aos-delay="200">
                <p><i class="bi bi-calendar-check contact-icon"></i><strong>Tanggal Lahir:</strong> {{ \Carbon\Carbon::parse($informasi->tanggal_lahir)->translatedFormat('d F Y') }}</p>
                <p><i class="bi bi-geo-alt contact-icon"></i><strong>Alamat:</strong> {{ $informasi->alamat }}</p>
                <p><i class="bi bi-telephone contact-icon"></i><strong>Telepon:</strong> {{ $informasi->telepon }}</p>
                <p><i class="bi bi-envelope contact-icon"></i><strong>Email:</strong> {{ $informasi->email }}</p>
            </div>
        </div>
    @else
        <div class="alert alert-warning mt-5" role="alert">
            Belum ada informasi yang ditambahkan.
        </div>
    @endif
</div>

@if ($kemampuans->count())
    <div class="container-fluid mt-5 px-5">
        <h2 class="text-center mb-4 fw-bold" data-aos="fade-down">✨ Kemampuan Saya</h2>
        <div class="row">
            @foreach ($kemampuans as $item)
                <div class="col-md-3 col-sm-6 mb-4" data-aos="fade-up" data-aos-delay="{{ $loop->index * 150 }}">
                    <div class="skill-card h-100">
                        <div class="card-body text-center">
                            <h5 class="card-title fs-5" style="color: var(--primary-color);">{{ $item->nama }}</h5>
                            <span class="badge bg-primary fs-6">{{ $item->tingkat }}</span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@else
    <p class="text-center mt-5 text-muted">Belum ada kemampuan yang ditambahkan.</p>
@endif

<section class="py-16 sm:py-20 lg:py-24">
    <div class="container-fluid mx-auto px-5 max-w-7xl">
        <h2 class="text-4xl sm:text-5xl font-extrabold text-center text-white mb-12 sm:mb-16 tracking-tight" data-aos="fade-down">
            🌌 Projek Saya
        </h2>
        
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
            @foreach(\App\Models\Projek::latest()->get() as $item)
                <div class="col" data-aos="fade-up" data-aos-duration="800" data-aos-delay="{{ $loop->index * 150 }}">
                    <div class="project-card h-100">
                        @if($item->gambar)
                            <div class="project-image-container">
                                <img src="{{ asset('storage/' . $item->gambar) }}" onerror="this.onerror=null;this.src='https://placehold.co/600x200/2c3e50/ecf0f1?text=Gambar+Tidak+Tersedia';" alt="Gambar projek: {{ $item->judul }}">
                            </div>
                        @else
                            <div class="project-image-container no-image-placeholder">
                                <span>Tidak Ada Gambar</span>
                            </div>
                        @endif

                        <div class="project-content">
                            <h3>{{ $item->judul }}</h3>
                            <p>{{ Str::limit($item->deskripsi, 120) }}</p>

                            @if($item->link)
                                <a href="{{ $item->link }}" target="_blank" class="btn-project">
                                    Lihat Projek
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                    </svg>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<div class="section-footer mt-5">
    &copy; {{ date('Y') }} Parhan's Portofolio. Dibuat dengan Laravel ⚽
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({
        once: true,
        duration: 1000,
    });

    window.onload = function () {
        const canvas = document.getElementById('planet-canvas');
        const scene = new THREE.Scene();
        const camera = new THREE.PerspectiveCamera(75, window.innerWidth / window.innerHeight, 0.1, 1000);
        const renderer = new THREE.WebGLRenderer({ canvas: canvas, antialias: true, alpha: true });

        renderer.setSize(window.innerWidth, window.innerHeight);
        renderer.setPixelRatio(window.devicePixelRatio);

        // Tambahkan bintang-bintang statis sebagai latar belakang
        const starGeometry = new THREE.BufferGeometry();
        const starVertices = [];
        for (let i = 0; i < 10000; i++) {
            const x = (Math.random() - 0.5) * 2000;
            const y = (Math.random() - 0.5) * 2000;
            const z = (Math.random() - 0.5) * 2000;
            starVertices.push(x, y, z);
        }
        starGeometry.setAttribute('position', new THREE.Float32BufferAttribute(starVertices, 3));
        const starMaterial = new THREE.PointsMaterial({ color: 0xffffff, size: 0.5 });
        const stars = new THREE.Points(starGeometry, starMaterial);
        scene.add(stars);

        // --- Matahari ---
        const sunGeometry = new THREE.SphereGeometry(1.5, 32, 32);
        const sunMaterial = new THREE.MeshBasicMaterial({ color: 0xffe082 });
        const sun = new THREE.Mesh(sunGeometry, sunMaterial);
        scene.add(sun);

        // Cahaya dari matahari
        const pointLight = new THREE.PointLight(0xffffff, 2, 100);
        pointLight.position.set(0, 0, 0);
        scene.add(pointLight);

        const ambientLight = new THREE.AmbientLight(0x404040, 0.5);
        scene.add(ambientLight);

        // --- Planet-planet (8 planet dan bulan) ---
        const planets = [];
        const planetConfigs = [
            // Merkurius
            { radius: 0.1, color: 0x8b7e7e, orbitRadius: 2.5, speed: 0.007 },
            // Venus
            { radius: 0.25, color: 0xffe680, orbitRadius: 3.5, speed: 0.005 },
            // Bumi
            { radius: 0.3, color: 0x0077be, orbitRadius: 4.5, speed: 0.004 },
            // Mars
            { radius: 0.2, color: 0xc1440e, orbitRadius: 5.5, speed: 0.003 },
            // Jupiter
            { radius: 0.9, color: 0xd6c2a8, orbitRadius: 7.5, speed: 0.002 },
            // Saturnus
            { radius: 0.7, color: 0xf5f5dc, orbitRadius: 10.0, speed: 0.0015 },
            // Uranus
            { radius: 0.5, color: 0xa8c2c9, orbitRadius: 12.0, speed: 0.001 },
            // Neptunus
            { radius: 0.5, color: 0x3b5998, orbitRadius: 14.0, speed: 0.0008 },
        ];

        planetConfigs.forEach((config, index) => {
            const planetGeometry = new THREE.SphereGeometry(config.radius, 32, 32);
            const planetMaterial = new THREE.MeshStandardMaterial({ color: config.color, roughness: 0.8, metalness: 0.1 });
            const planet = new THREE.Mesh(planetGeometry, planetMaterial);
            
            const orbitGroup = new THREE.Group();
            orbitGroup.add(planet);
            scene.add(orbitGroup);

            planet.position.x = config.orbitRadius;
            
            planets.push({
                mesh: planet,
                orbitGroup: orbitGroup,
                speed: config.speed,
                angle: Math.random() * Math.PI * 2
            });

            // Tambahkan cincin untuk Saturnus
            if (index === 5) {
                const ringGeometry = new THREE.RingGeometry(config.radius * 1.2, config.radius * 2, 64);
                const ringMaterial = new THREE.MeshBasicMaterial({ color: 0xaf9d8a, side: THREE.DoubleSide });
                const ring = new THREE.Mesh(ringGeometry, ringMaterial);
                ring.rotation.x = Math.PI / 2;
                planet.add(ring);
            }
        });

        camera.position.z = 20;

        // --- Roket ---
        const rockets = [];
        const createRocket = () => {
            const rocketGroup = new THREE.Group();
            const bodyGeometry = new THREE.CylinderGeometry(0.05, 0.1, 0.5, 32);
            const bodyMaterial = new THREE.MeshStandardMaterial({ color: 0xaaaaaa, metalness: 0.8, roughness: 0.5 });
            const body = new THREE.Mesh(bodyGeometry, bodyMaterial);
            rocketGroup.add(body);
            
            const coneGeometry = new THREE.ConeGeometry(0.1, 0.2, 32);
            const coneMaterial = new THREE.MeshStandardMaterial({ color: 0xff0000, metalness: 0.8, roughness: 0.5 });
            const cone = new THREE.Mesh(coneGeometry, coneMaterial);
            cone.position.y = 0.35;
            rocketGroup.add(cone);

            // Posisi awal acak di luar layar
            const startPos = new THREE.Vector3(
                (Math.random() - 0.5) * 50,
                (Math.random() - 0.5) * 50,
                -20
            );
            rocketGroup.position.copy(startPos);
            
            const endPos = new THREE.Vector3(
                (Math.random() - 0.5) * 50,
                (Math.random() - 0.5) * 50,
                20
            );

            // Arahkan roket ke titik akhir
            rocketGroup.lookAt(endPos);
            
            scene.add(rocketGroup);
            rockets.push({ mesh: rocketGroup, start: startPos, end: endPos, progress: 0 });
        };
        for (let i = 0; i < 3; i++) {
            createRocket();
        }

        // --- Meteor ---
        const meteors = [];
        const createMeteor = () => {
            const meteorGeometry = new THREE.DodecahedronGeometry(0.1 + Math.random() * 0.2);
            const meteorMaterial = new THREE.MeshStandardMaterial({ color: 0x888888, roughness: 0.9, metalness: 0.2 });
            const meteor = new THREE.Mesh(meteorGeometry, meteorMaterial);
            
            meteor.position.set(
                (Math.random() - 0.5) * 50,
                (Math.random() - 0.5) * 50,
                (Math.random() - 0.5) * 50
            );

            scene.add(meteor);
            meteors.push({ mesh: meteor, speed: 0.05 + Math.random() * 0.05 });
        };
        for (let i = 0; i < 50; i++) {
            createMeteor();
        }

        // --- Bintang Jatuh ---
        const shootingStars = [];
        const createShootingStar = () => {
            const shootingStarGeometry = new THREE.CylinderGeometry(0, 0.05, 1, 32);
            const shootingStarMaterial = new THREE.MeshBasicMaterial({ color: 0xffffff });
            const shootingStar = new THREE.Mesh(shootingStarGeometry, shootingStarMaterial);
            
            const startPos = new THREE.Vector3(
                (Math.random() - 0.5) * 50,
                15 + Math.random() * 10,
                (Math.random() - 0.5) * 50
            );
            shootingStar.position.copy(startPos);
            
            const endPos = new THREE.Vector3(
                (Math.random() - 0.5) * 50,
                -15 - Math.random() * 10,
                (Math.random() - 0.5) * 50
            );

            shootingStar.lookAt(endPos);
            shootingStar.scale.y = 0; // Mulai dari skala 0
            
            scene.add(shootingStar);
            shootingStars.push({ mesh: shootingStar, start: startPos, end: endPos, progress: 0, life: 0, maxLife: 1 });
        };
        // Ciptakan bintang jatuh setiap beberapa detik
        setInterval(createShootingStar, 5000);

        const animate = function () {
            requestAnimationFrame(animate);

            // Rotasi matahari
            sun.rotation.y += 0.001;

            // Perbarui posisi planet
            planets.forEach(planet => {
                planet.angle += planet.speed;
                planet.orbitGroup.rotation.y = planet.angle;
                planet.mesh.rotation.y += planet.speed * 2;
            });

            // Perbarui roket
            rockets.forEach(rocket => {
                rocket.progress += 0.005;
                if (rocket.progress > 1) {
                    rocket.progress = 0;
                    rocket.mesh.position.set(
                        (Math.random() - 0.5) * 50,
                        (Math.random() - 0.5) * 50,
                        -20
                    );
                    rocket.mesh.lookAt(new THREE.Vector3(
                        (Math.random() - 0.5) * 50,
                        (Math.random() - 0.5) * 50,
                        20
                    ));
                }
                rocket.mesh.position.lerpVectors(rocket.start, rocket.end, rocket.progress);
            });

            // Perbarui meteor
            meteors.forEach(meteor => {
                meteor.mesh.rotation.x += 0.01;
                meteor.mesh.rotation.y += 0.01;
                meteor.mesh.position.z += meteor.speed; // Bergerak ke arah kamera
                if (meteor.mesh.position.z > 30) {
                    meteor.mesh.position.z = -50; // Reset posisi
                }
            });

            // Perbarui bintang jatuh
            shootingStars.forEach(star => {
                if (star.life < star.maxLife) {
                    star.life += 0.01;
                    if (star.life < 0.5) {
                        star.mesh.scale.y = star.life * 2;
                    } else {
                        star.mesh.scale.y = (star.maxLife - star.life) * 2;
                    }
                    star.mesh.position.lerpVectors(star.start, star.end, star.life);
                } else {
                    // Hapus bintang jatuh yang sudah selesai
                    scene.remove(star.mesh);
                    const index = shootingStars.indexOf(star);
                    if (index > -1) {
                        shootingStars.splice(index, 1);
                    }
                }
            });

            renderer.render(scene, camera);
        };

        animate();

        window.addEventListener('resize', () => {
            camera.aspect = window.innerWidth / window.innerHeight;
            camera.updateProjectionMatrix();
            renderer.setSize(window.innerWidth, window.innerHeight);
        });

        const cssPlanets = document.querySelector('.planet');
        if (cssPlanets) {
            cssPlanets.style.display = 'none';
        }
    };
</script>
</body>
</html>