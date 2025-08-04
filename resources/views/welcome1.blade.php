<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portofolio [Nama Lengkap Anda]</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <style>
        /* Custom CSS untuk font yang lebih modern dan efek tambahan */
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&family=Montserrat:wght@400;600;700&display=swap');
        
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f0fdf4; /* light green 50 */
            color: #166534; /* green 900 */
        }

        h1, h2, h3 {
            font-family: 'Montserrat', sans-serif;
        }

        /* Custom gradient untuk background hero section (Hijau Keren) */
        .hero-gradient {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%); /* Hijau Emerald ke Hijau Hutan */
        }
        
        /* Efek hover pada tombol */
        .btn-primary:hover {
            transform: translateY(-3px); /* Sedikit naik */
            box-shadow: 0 10px 20px rgba(0,0,0,0.2); /* Bayangan lebih jelas */
        }

        .btn-secondary:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }

        /* Animasi kustom untuk background blobs */
        @keyframes pulse-slow {
            0%, 100% { transform: scale(1); opacity: 0.1; }
            50% { transform: scale(1.05); opacity: 0.15; }
        }
        .animate-pulse-slow {
            animation: pulse-slow 6s infinite ease-in-out;
        }
    </style>
</head>
<body class="bg-gray-100 text-gray-900 overflow-x-hidden">

    <header class="fixed top-0 left-0 w-full p-6 z-50 bg-white shadow-md">
        <nav class="container mx-auto flex justify-between items-center">
            <div class="text-2xl font-bold text-emerald-600">
                <a href="#home" class="hover:text-emerald-800 transition duration-300">Portofolio Saya</a>
            </div>
            <ul class="flex space-x-6">
                <li><a href="#home" class="text-gray-700 hover:text-emerald-600 font-semibold transition duration-300">Dashboard</a></li>
                <li><a href="#about" class="text-gray-700 hover:text-emerald-600 font-semibold transition duration-300">Tentang</a></li>
                <li><a href="#skills" class="text-gray-700 hover:text-emerald-600 font-semibold transition duration-300">Keahlian</a></li>
                <li><a href="#projects" class="text-gray-700 hover:text-emerald-600 font-semibold transition duration-300">Proyek</a></li>
                <li><a href="#contact" class="text-gray-700 hover:text-emerald-600 font-semibold transition duration-300">Kontak</a></li>
            </ul>
        </nav>
    </header>

    <section id="home" class="relative h-screen flex items-center justify-center overflow-hidden hero-gradient text-white pt-20">
        
        <div class="absolute w-80 h-80 bg-white opacity-10 rounded-full blur-3xl -top-20 -left-20 animate-pulse-slow"></div>
        <div class="absolute w-96 h-96 bg-emerald-300 opacity-10 rounded-full blur-3xl -bottom-20 -right-20 animate-pulse-slow" style="animation-delay: 0.5s;"></div>

        <div class="container mx-auto px-6 md:px-4 text-center z-10">
            
            <div class="mb-6" data-aos="fade-down" data-aos-duration="800">
                <img src="https://tse3.mm.bing.net/th/id/OIP.dSqbuDmQmEVrVALi8U20CwHaHa?r=0&pid=ImgDet&w=191&h=191&c=7&o=7&rm=3" alt="Foto Profil Anda" 
                     class="w-32 h-32 md:w-40 md:h-40 rounded-full mx-auto object-cover border-4 border-white shadow-lg">
            </div>

            <h1 class="text-4xl md:text-6xl lg:text-7xl font-extrabold mb-4 leading-tight drop-shadow-lg"
                data-aos="fade-up"
                data-aos-duration="1000"
                data-aos-once="true">
                Hi, Everyone <span class="text-yellow-300">I'm Muhammad Parhan Padilah</span>!
            </h1>

            <p class="text-lg md:text-2xl mb-8 max-w-3xl mx-auto opacity-90"
               data-aos="fade-up"
               data-aos-delay="300"
               data-aos-duration="1000"
               data-aos-once="true">
               Seorang Pengembang Web Full-stack dengan passion menciptakan pengalaman digital yang intuitif dan fungsional. Saya fokus pada solusi yang elegan dan performa tinggi.
            </p>

            <div class="flex flex-col sm:flex-row justify-center gap-4 mb-8"
                 data-aos="fade-up"
                 data-aos-delay="600"
                 data-aos-duration="1000"
                 data-aos-once="true">
                <a href="#projects" class="btn-primary bg-white text-emerald-700 hover:bg-gray-100 font-bold py-3 px-8 rounded-full transition duration-300 ease-in-out shadow-lg flex items-center justify-center">
                    <i class="fas fa-eye mr-2"></i> Lihat Proyek Saya
                </a>
                <a href="#contact" class="btn-secondary border-2 border-white text-white hover:bg-white hover:text-emerald-700 font-bold py-3 px-8 rounded-full transition duration-300 ease-in-out shadow-lg flex items-center justify-center">
                    <i class="fas fa-envelope mr-2"></i> Hubungi Saya
                </a>
            </div>

            <div class="flex justify-center space-x-6 text-2xl mt-4"
                 data-aos="fade-up"
                 data-aos-delay="900"
                 data-aos-duration="1000"
                 data-aos-once="true">
                <a href="https://github.com/Parhan" target="_blank" class="text-white hover:text-gray-200 transition duration-300">
                    <i class="fab fa-github"></i>
                </a>
                <a href="https://linkedin.com/in/agus-setiawan" target="_blank" class="text-white hover:text-gray-200 transition duration-300">
                    <i class="fab fa-linkedin"></i>
                </a>
                <a href="https://twitter.com/agus_dev" target="_blank" class="text-white hover:text-gray-200 transition duration-300">
                    <i class="fab fa-twitter"></i>
                </a>
            </div>
        </div>
    </section>

    ---

    <section id="about" class="py-16 md:py-24 bg-white">
        <div class="container mx-auto px-6 md:px-4">
            <h2 class="text-4xl md:text-5xl font-bold text-center mb-12 text-emerald-600"
                data-aos="fade-up">
                Tentang Saya
            </h2>
            <div class="flex flex-col md:flex-row items-center md:space-x-12">
                <div class="md:w-1/3 mb-8 md:mb-0" data-aos="fade-right" data-aos-delay="200">
                    <img src="https://tse3.mm.bing.net/th/id/OIP.dSqbuDmQmEVrVALi8U20CwHaHa?r=0&pid=ImgDet&w=191&h=191&c=7&o=7&rm=3" alt="Agus Setiawan" 
                         class="rounded-lg shadow-xl w-full h-auto object-cover border-4 border-emerald-200">
                </div>
                <div class="md:w-2/3 text-lg leading-relaxed" data-aos="fade-left" data-aos-delay="400">
                    <p class="mb-4">
                        Nama saya Muhammad Parhan Padilah, seorang profesional di bidang pengembangan web dengan pengalaman lebih dari 5 tahun. Saya memulai perjalanan saya di dunia coding karena kecintaan pada logika dan estetika desain. Saya memiliki keahlian dalam mengembangkan aplikasi web yang **responsif, skalabel, dan ramah pengguna**.
                    </p>
                    <p class="mb-4">
                        Saya percaya bahwa setiap baris kode yang ditulis harus memiliki tujuan dan memberikan nilai. Saya selalu antusias untuk mempelajari teknologi baru dan menerapkannya dalam proyek-proyek yang menantang. Selain ngoding, saya juga suka memecahkan teka-teki, bermain musik, dan hiking.
                    </p>
                    <p>
                        Filosofi saya adalah menggabungkan fungsionalitas yang kuat dengan pengalaman pengguna yang menyenangkan. Mari berkolaborasi untuk mewujudkan ide-ide digital Anda!
                    </p>
                </div>
            </div>
        </div>
    </section>

    ---

    <section id="skills" class="py-16 md:py-24 bg-gray-50">
        <div class="container mx-auto px-6 md:px-4">
            <h2 class="text-4xl md:text-5xl font-bold text-center mb-12 text-emerald-600"
                data-aos="fade-up">
                Keahlian Saya
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                
                <div class="bg-white p-8 rounded-lg shadow-lg hover:shadow-xl transition-shadow duration-300 flex flex-col items-center text-center"
                     data-aos="zoom-in" data-aos-delay="100">
                    <i class="fas fa-desktop text-5xl text-blue-500 mb-4"></i>
                    <h3 class="text-2xl font-semibold mb-4 text-gray-800">Front-end Development</h3>
                    <ul class="list-disc list-inside text-gray-700 text-lg">
                        <li>HTML5, CSS3, JavaScript (ES6+)</li>
                        <li>React.js, Vue.js</li>
                        <li>Tailwind CSS, Bootstrap</li>
                        <li>Responsive Design, PWA</li>
                    </ul>
                </div>

                <div class="bg-white p-8 rounded-lg shadow-lg hover:shadow-xl transition-shadow duration-300 flex flex-col items-center text-center"
                     data-aos="zoom-in" data-aos-delay="200">
                    <i class="fas fa-server text-5xl text-green-600 mb-4"></i>
                    <h3 class="text-2xl font-semibold mb-4 text-gray-800">Back-end Development</h3>
                    <ul class="list-disc list-inside text-gray-700 text-lg">
                        <li>Node.js (Express.js)</li>
                        <li>Python (Django, Flask)</li>
                        <li>PHP (Laravel)</li>
                        <li>RESTful APIs</li>
                    </ul>
                </div>

                <div class="bg-white p-8 rounded-lg shadow-lg hover:shadow-xl transition-shadow duration-300 flex flex-col items-center text-center"
                     data-aos="zoom-in" data-aos-delay="300">
                    <i class="fas fa-database text-5xl text-orange-500 mb-4"></i>
                    <h3 class="text-2xl font-semibold mb-4 text-gray-800">Database & Tools</h3>
                    <ul class="list-disc list-inside text-gray-700 text-lg">
                        <li>MongoDB, PostgreSQL, MySQL</li>
                        <li>Git, GitHub, GitLab</li>
                        <li>Docker, Nginx</li>
                        <li>VS Code, Postman</li>
                    </ul>
                </div>

                <div class="bg-white p-8 rounded-lg shadow-lg hover:shadow-xl transition-shadow duration-300 flex flex-col items-center text-center"
                     data-aos="zoom-in" data-aos-delay="400">
                    <i class="fas fa-paint-brush text-5xl text-pink-500 mb-4"></i>
                    <h3 class="text-2xl font-semibold mb-4 text-gray-800">UI/UX & Lainnya</h3>
                    <ul class="list-disc list-inside text-gray-700 text-lg">
                        <li>Figma, Sketch</li>
                        <li>Wireframing, Prototyping</li>
                        <li>Agile/Scrum</li>
                        <li>Problem Solving</li>
                    </ul>
                </div>

            </div>
        </div>
    </section>

    ---

    <section id="projects" class="py-16 md:py-24 bg-white">
        <div class="container mx-auto px-6 md:px-4">
            <h2 class="text-4xl md:text-5xl font-bold text-center mb-12 text-emerald-600"
                data-aos="fade-up">
                Proyek-Proyek Pilihan
            </h2>
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                
                <div class="bg-white border border-gray-200 rounded-lg shadow-md hover:shadow-xl transition-shadow duration-300 overflow-hidden" 
                     data-aos="fade-up" data-aos-delay="100">
                    <img src="https://tse2.mm.bing.net/th/id/OIP.EOFtelF2YdpyNmBPCO89kgHaHY?r=0&pid=ImgDet&w=191&h=191&c=7&o=7&rm=3" alt="Aplikasi E-commerce Modern" class="w-full h-48 object-cover">
                    <div class="p-6">
                        <h3 class="text-xl font-semibold mb-2 text-gray-800">Aplikasi E-commerce Modern</h3>
                        <p class="text-gray-600 mb-4 text-justify">
                            Platform belanja online lengkap dengan fitur keranjang, pembayaran terintegrasi, dan dasbor admin. Menggunakan arsitektur microservices untuk skalabilitas tinggi.
                        </p>
                        <div class="flex flex-wrap gap-2 mb-4">
                            <span class="bg-blue-100 text-blue-800 px-3 py-1 text-sm rounded-full">ReactJS</span>
                            <span class="bg-green-100 text-green-800 px-3 py-1 text-sm rounded-full">Node.js</span>
                            <span class="bg-yellow-100 text-yellow-800 px-3 py-1 text-sm rounded-full">MongoDB</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <a href="#" target="_blank" class="text-emerald-600 hover:text-emerald-800 font-semibold flex items-center">
                                <i class="fas fa-external-link-alt mr-2"></i> Demo Live
                            </a>
                            <a href="#" target="_blank" class="text-gray-600 hover:text-gray-900 flex items-center">
                                <i class="fab fa-github mr-2"></i> GitHub
                            </a>
                        </div>
                    </div>
                </div>

                <div class="bg-white border border-gray-200 rounded-lg shadow-md hover:shadow-xl transition-shadow duration-300 overflow-hidden" 
                     data-aos="fade-up" data-aos-delay="200">
                    <img src="https://tse2.mm.bing.net/th/id/OIP.CnpV8lrX4qmxf4bvyxUxNwHaK_?r=0&pid=ImgDet&w=191&h=284&c=7&o=7&rm=3" alt="Sistem Manajemen Klinik" class="w-full h-48 object-cover">
                    <div class="p-6">
                        <h3 class="text-xl font-semibold mb-2 text-gray-800">Sistem Manajemen Klinik</h3>
                        <p class="text-gray-600 mb-4 text-justify">
                            Sistem berbasis web untuk manajemen pasien, jadwal dokter, rekam medis, dan inventaris obat di klinik. Meningkatkan efisiensi administrasi.
                        </p>
                        <div class="flex flex-wrap gap-2 mb-4">
                            <span class="bg-indigo-100 text-indigo-800 px-3 py-1 text-sm rounded-full">Python</span>
                            <span class="bg-red-100 text-red-800 px-3 py-1 text-sm rounded-full">Django</span>
                            <span class="bg-gray-100 text-gray-800 px-3 py-1 text-sm rounded-full">PostgreSQL</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <a href="#" target="_blank" class="text-emerald-600 hover:text-emerald-800 font-semibold flex items-center">
                                <i class="fas fa-external-link-alt mr-2"></i> Demo Live
                            </a>
                            <a href="#" target="_blank" class="text-gray-600 hover:text-gray-900 flex items-center">
                                <i class="fab fa-github mr-2"></i> GitHub
                            </a>
                        </div>
                    </div>
                </div>

                <div class="bg-white border border-gray-200 rounded-lg shadow-md hover:shadow-xl transition-shadow duration-300 overflow-hidden" 
                     data-aos="fade-up" data-aos-delay="300">
                    <img src="https://blogger.googleusercontent.com/img/b/R29vZ2xl/AVvXsEgPpOvorLdavoySprHJuWerGX4WpdmijflXOr6DE2ydebj8iuoOLjma284EDm7oF2R1y6teks3XHVUcncwtdc7ZXTtQATtS1sMeZxfBVDrUjJT0cmZWp4rgxgOyqBtNS0JZrPoQRY1RBo4/s1871/media-android-ppt-cover-2.jpg" alt="Aplikasi Mobile Edukasi" class="w-full h-48 object-cover">
                    <div class="p-6">
                        <h3 class="text-xl font-semibold mb-2 text-gray-800">Aplikasi Mobile Edukasi</h3>
                        <p class="text-gray-600 mb-4 text-justify">
                            Aplikasi mobile untuk pembelajaran interaktif dengan kuis, video, dan pelacakan kemajuan pengguna. Desain UX yang berfokus pada pengalaman belajar.
                        </p>
                        <div class="flex flex-wrap gap-2 mb-4">
                            <span class="bg-pink-100 text-pink-800 px-3 py-1 text-sm rounded-full">Flutter</span>
                            <span class="bg-emerald-100 text-emerald-800 px-3 py-1 text-sm rounded-full">Dart</span>
                            <span class="bg-teal-100 text-teal-800 px-3 py-1 text-sm rounded-full">Firebase</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <a href="#" target="_blank" class="text-emerald-600 hover:text-emerald-800 font-semibold flex items-center">
                                <i class="fas fa-external-link-alt mr-2"></i> Demo Live
                            </a>
                            <a href="#" target="_blank" class="text-gray-600 hover:text-gray-900 flex items-center">
                                <i class="fab fa-github mr-2"></i> GitHub
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    ---

    <section id="contact" class="py-16 md:py-24 bg-gray-50">
        <div class="container mx-auto px-6 md:px-4">
            <h2 class="text-4xl md:text-5xl font-bold text-center mb-12 text-emerald-600"
                data-aos="fade-up">
                Hubungi Saya
            </h2>
            <div class="max-w-3xl mx-auto bg-white p-8 rounded-lg shadow-lg" data-aos="fade-up" data-aos-delay="200">
                <p class="text-lg text-gray-700 mb-8 text-center">
                    Tertarik untuk berkolaborasi dalam proyek menarik, atau hanya ingin menyapa? Jangan ragu untuk menghubungi saya melalui formulir di bawah ini atau melalui media sosial.
                </p>
                
                <form action="#" method="POST" class="space-y-6">
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                        <input type="text" id="name" name="name" required
                               class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-emerald-500 focus:border-emerald-500 sm:text-sm">
                    </div>
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email Anda</label>
                        <input type="email" id="email" name="email" required
                               class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-emerald-500 focus:border-emerald-500 sm:text-sm">
                    </div>
                    <div>
                        <label for="message" class="block text-sm font-medium text-gray-700 mb-1">Pesan Anda</label>
                        <textarea id="message" name="message" rows="5" required
                                  class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-emerald-500 focus:border-emerald-500 sm:text-sm"></textarea>
                    </div>
                    <div class="text-center">
                        <button type="submit" class="bg-emerald-600 text-white font-bold py-3 px-8 rounded-full hover:bg-emerald-700 transition duration-300 ease-in-out shadow-md hover:shadow-lg flex items-center justify-center mx-auto">
                            <i class="fas fa-paper-plane mr-2"></i> Kirim Pesan
                        </button>
                    </div>
                </form>

                <div class="mt-12 text-center text-gray-700">
                    <p class="mb-4 text-lg">Atau hubungi saya langsung:</p>
                    <ul class="space-y-3">
                        <li class="flex items-center justify-center text-lg">
                            <i class="fas fa-envelope mr-3 text-emerald-600"></i>
                            <a href="mailto:hanzzbzg@gmail.com" class="hover:text-emerald-700 transition duration-300">hanzzbzg@gmail.com</a>
                        </li>
                        <li class="flex items-center justify-center text-lg">
                            <i class="fab fa-linkedin mr-3 text-emerald-600"></i>
                            <a href="https://linkedin.com/in/ParhanGanz" target="_blank" class="hover:text-emerald-700 transition duration-300">LinkedIn/ParhanGanz</a>
                        </li>
                        <li class="flex items-center justify-center text-lg">
                            <i class="fab fa-github mr-3 text-emerald-600"></i>
                            <a href="https://github.com/ParhanGanz" target="_blank" class="hover:text-emerald-700 transition duration-300">GitHub/ParhanGanz</a>
                        </li>
                        <li class="flex items-center justify-center text-lg">
                            <i class="fas fa-phone mr-3 text-emerald-600"></i>
                            <span>0821-2030-4566</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    ---

    <footer class="bg-gray-800 text-white py-8 text-center">
        <div class="container mx-auto px-4">
            <p>&copy; <span id="current-year"></span> [Nama Lengkap Anda]. Hak Cipta Dilindungi.</p>
            <div class="flex justify-center space-x-4 mt-4 text-xl">
                <a href="https://github.com/agus-setiawan" target="_blank" class="hover:text-emerald-400 transition duration-300">
                    <i class="fab fa-github"></i>
                </a>
                <a href="https://linkedin.com/in/agus-setiawan" target="_blank" class="hover:text-emerald-400 transition duration-300">
                    <i class="fab fa-linkedin"></i>
                </a>
                <a href="https://twitter.com/agus_dev" target="_blank" class="hover:text-emerald-400 transition duration-300">
                    <i class="fab fa-twitter"></i>
                </a>
            </div>
        </div>
    </footer>


    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            offset: 80, // Offset (in px) from the original trigger point (disesuaikan karena ada fixed header)
            delay: 0, // Values from 0 to 3000, with step 50ms
            duration: 1000, // Values from 0 to 3000, with step 50ms
            easing: 'ease-in-out', // Easing options for the animation
            once: true, // Whether animation should happen only once - while scrolling down
            mirror: false, // Whether elements should animate out while scrolling past them
            anchorPlacement: 'top-bottom', // Defines which position of the element should trigger the animation
        });

        // Auto update copyright year
        document.getElementById('current-year').textContent = new Date().getFullYear();
    </script>

</body> 
</html>