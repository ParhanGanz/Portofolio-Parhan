<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Portofolio Parhan</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- AOS Animasi -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <!-- Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(to bottom, #f8f9fa, #e9ecef);
            color: #343a40;
            padding-top: 60px;
        }

        .profile-section {
            background-color: #fff;
            border-radius: 20px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);
            padding: 50px 30px;
            max-width: 800px;
            margin: auto;
        }

        .profile-img {
            border: 5px solid #0d6efd;
            padding: 5px;
            background: #fff;
            width: 160px;
            height: 160px;
            object-fit: cover;
            box-shadow: 0 0 20px rgba(0, 123, 255, 0.3);
            transition: transform 0.3s ease-in-out;
        }

        .profile-img:hover {
            transform: scale(1.05);
        }

        h1 {
            font-weight: 700;
            color: #1a1a2e;
        }

        h1 strong {
            color: #0d6efd;
        }

        .badge-info {
            background-color: #0d6efd;
            color: #fff;
            font-size: 0.9rem;
        }

        .contact-icon {
            margin-right: 8px;
            color: #0d6efd;
        }

        .section-footer {
            text-align: center;
            font-size: 0.9rem;
            margin-top: 60px;
            color: #6c757d;
        }

        @media (max-width: 768px) {
            .profile-section {
                padding: 30px 20px;
            }

            h1 {
                font-size: 1.9rem;
            }

            .profile-img {
                width: 120px;
                height: 120px;
            }
        }
    </style>
</head>
<body>

<div class="container text-center">
    @if ($informasi)
        <div class="profile-section" data-aos="zoom-in" data-aos-duration="1000">
            <img src="{{ asset('storage/' . $informasi->foto) }}" class="rounded-circle profile-img mb-3" alt="Foto Profil">
            <h1 class="mt-3" data-aos="fade-up">Hi, I'm <strong>{{ $informasi->nama_lengkap }}</strong></h1>
            <p class="text-muted fst-italic" data-aos="fade-up" data-aos-delay="100">{{ $informasi->status }}</p>

            <hr class="my-4">

            <div class="text-start mt-4" data-aos="fade-up" data-aos-delay="200">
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

<div class="section-footer mt-5">
    &copy; {{ date('Y') }} Parhan's Portofolio. Dibuat dengan Laravel ❤️
</div>

<!-- Script -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init();
</script>
</body>
</html>