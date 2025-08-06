<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Posyandu</title>

    <!-- Styles -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet" />
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const text = "Di Website Posyandu";
            const typingText = document.getElementById("typing-text");
            let index = 0;

            function typeWriter() {
                if (index < text.length) {
                    typingText.innerHTML += `<strong>${text.charAt(index)}</strong>`;
                    index++;
                    setTimeout(typeWriter, 60);
                }
            }

            typeWriter();
        });
    </script>

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f9f9f9;
        }

        header {
            background: linear-gradient(135deg, #4ba3f1, #007bff);
            color: white;
            padding: 100px 0;
            position: relative;
            overflow: hidden;
        }

        header::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 100px;
            background: #fff;
            clip-path: polygon(0 0, 100% 100%, 0 100%);
        }

        .hero-text {
            position: relative;
            z-index: 1;
        }

        .hero-img {
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {
            0% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-20px);
            }

            100% {
                transform: translateY(0);
            }
        }

        .btn-primary {
            background-color: #ffffff;
            color: #007bff;
            font-weight: 600;
            border: none;
        }

        .btn-primary:hover {
            background-color: #e8e8e8;
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="#">Posyandu</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link active" href="/">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="#about">Profil</a></li>
                    <li class="nav-item"><a class="nav-link" href="#testimoni">Testimoni</a></li>
                    <li class="nav-item"><a class="nav-link" href="#gallery">Galeri</a></li>
                    <li class="nav-item"><a class="nav-link" href="#contact">kontak</a></li>
                    <li class="nav-item"><a class="nav-link" href="#data">Data</a></li>
                    <li class="nav-item"><a class="nav-link" href="#faq">FAQ</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <header class="text-center"
        style="background: linear-gradient(135deg, #4ba3f1, #007bff); color: white; padding: 100px 0; position: relative; overflow: hidden;">
        <div class="container">
            <div class="row align-items-center">
                <!-- Teks -->
                <div class="col-md-6 text-start hero-text" data-aos="fade-right">
                    <h1 class="display-4 fw-bold">Selamat Datang</h1>
                    <p class="lead"><strong><span id="typing-text"></span></strong></p>
                    <a href="/login" class="btn btn-primary mt-3 fw-semibold">Login</a>
                    <a href="/register" class="btn btn-dark mt-3 fw-semibold ms-2">Register</a>
                </div>
                <!-- Gambar -->
                <div class="col-md-6 text-center" data-aos="fade-left">
                    <img src="assets/img/baby.png" alt="Hero Image" class="img-fluid hero-img"
                        style="max-width: 350px; animation: float 3s ease-in-out infinite;">
                </div>
            </div>
        </div>
        <!-- Wave putih bawah -->
        <div
            style="position: absolute; bottom: 0; left: 0; width: 100%; height: 80px; background: white; clip-path: polygon(0 0, 100% 100%, 0 100%); z-index: 1;">
        </div>
    </header>

    <!-- Profil Section -->
    <section id="about" class="py-5">
        <div class="container">
            <div class="row">
                <div class="col text-center mb-4" data-aos="fade-up">
                    <h2 class="fw-bold text-primary">Profil Posyandu</h2>
                    <p>
                        Posyandu berdiri pada tahun 1986, ditandai dengan pencanangan secara massal oleh Presiden
                        Soeharto di Yogyakarta.
                        Meskipun demikian, konsep dasarnya sudah mulai dirintis sejak tahun 1975 melalui program
                        Pembangunan Kesehatan Masyarakat Desa (PKMD) oleh Departemen Kesehatan.
                    </p>

                </div>
            </div>
            <div class="row align-items-center">
                <div class="col-md-6" data-aos="fade-right">
                    <h4 class="text-primary">Visi</h4>
                    <p>Menjadi perantara untuk pelayanan kesehatan keluarga yang optimal di lingkungan Masyarakat</p>
                    <h4 class="text-primary">Misi</h4>
                    <ul>
                        <li>Penimbangan bayi rutin</li>
                        <li>Kerjasama dengan Puskesmas</li>
                        <li>Program dukungan pemerintah</li>
                        <li>Pemberdayaan kader Posyandu</li>
                    </ul>
                </div>
                <div class="col-md-6" data-aos="fade-left">
                    <img src="assets/img/gallery/struktur.jpg" alt="Struktur" class="img-fluid rounded shadow">
                </div>
            </div>
        </div>
    </section>

    <!-- Testimoni Section -->
    <section id="testimoni" class="py-5 bg-light">
        <div class="container">
            <div class="row">
                <div class="col text-center mb-4" data-aos="fade-up">
                    <h2 class="fw-bold text-primary">Testimoni Warga</h2>
                    <p>Berikut adalah kesan dan pesan warga tentang pelayanan Posyandu.</p>
                </div>
            </div>
            <div class="row justify-content-center" data-aos="fade-up" data-aos-delay="100">
                <!-- Testimoni 1 -->
                <div class="col-md-4 mb-4">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-body">
                            <p class="card-text">“Pelayanan di Posyandu sangat ramah dan membantu saya memahami
                                pertumbuhan anak saya.”</p>
                            <h6 class="card-title fw-bold mt-3 mb-0">Ibu Rina</h6>
                            <small class="text-muted">Warga RW 13</small>
                        </div>
                    </div>
                </div>
                <!-- Testimoni 2 -->
                <div class="col-md-4 mb-4">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-body">
                            <p class="card-text">“Setiap bulan saya selalu datang, karena petugasnya sangat perhatian
                                dan profesional.”</p>
                            <h6 class="card-title fw-bold mt-3 mb-0">Pak Joko</h6>
                            <small class="text-muted">Warga RW 11</small>
                        </div>
                    </div>
                </div>
                <!-- Testimoni 3 -->
                <div class="col-md-4 mb-4">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-body">
                            <p class="card-text">“Tempatnya bersih, antrinya tertib, dan anak-anak senang bermain
                                sambil menunggu.”</p>
                            <h6 class="card-title fw-bold mt-3 mb-0">Ibu Dinda</h6>
                            <small class="text-muted">Warga RW 10</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Gallery Section -->
    <section id="gallery" class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-4">
                <h2 class="fw-bold text-primary">Galeri</h2>
                <p>DOKUMENTASI KEGIATAN POSYANDU</p>
            </div>

            <div class="row g-4">

                {{-- Gambar Statis Asli --}}
                @foreach (range(1, 6) as $i)
                    <div class="col-sm-6 col-md-4" data-aos="zoom-in" data-aos-delay="{{ 100 * $i }}">
                        <div class="card shadow-sm border-0">
                            <img src="{{ asset("assets/img/gallery/gambar_$i.jpg") }}" class="card-img-top"
                                alt="gambar_{{ $i }}">
                        </div>
                    </div>
                @endforeach

            </div>
        </div>
    </section>


    </div>
    </div>
    </section>

    </section>
    <!-- Data Balita & Kader -->
    <section id="data" class="py-5">
        <div class="container">
            <div class="row text-center mb-4" data-aos="fade-up">
                <h2 class="fw-bold text-primary">Data Balita & Kader</h2>
                <p>Statistik terkini Posyandu </p>
            </div>
            <div class="row g-4">
                <!-- Balita -->
                <div class="col-md-6" data-aos="zoom-in">
                    <div class="bg-white shadow rounded p-4 h-100">
                        <h4 class="text-secondary text-center">Jumlah Balita</h4>
                        <div class="d-flex justify-content-around mt-3">
                            <div>
                                <i class="bi bi-gender-male text-primary fs-1"></i>
                                <h5 class="mt-2">Laki-laki</h5>
                                <p class="fw-bold fs-4 text-primary">20</p>
                            </div>
                            <div>
                                <i class="bi bi-gender-female text-danger fs-1"></i>
                                <h5 class="mt-2">Perempuan</h5>
                                <p class="fw-bold fs-4 text-danger">18</p>
                            </div>
                        </div>
                        <p class="text-center mt-3">Total: <strong>38</strong> balita</p>
                    </div>
                </div>
                <!-- Kader -->
                <div class="col-md-6" data-aos="zoom-in" data-aos-delay="200">
                    <div class="bg-white shadow rounded p-4 h-100 text-center">
                        <h4 class="text-secondary">Jumlah Kader</h4>
                        <p class="display-6 fw-bold text-primary mt-3">10</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section id="faq" class="py-5 bg-light">
        <div class="container">
            <div class="row text-center mb-4" data-aos="fade-up">
                <h2 class="fw-bold text-primary">Pertanyaan Umum</h2>
                <p>Beberapa pertanyaan yang sering diajukan</p>
            </div>

            <div class="accordion" id="faqAccordion">
                <div class="accordion-item" data-aos="fade-up">
                    <h2 class="accordion-header" id="faq1">
                        <button class="accordion-button" type="button" data-bs-toggle="collapse"
                            data-bs-target="#collapse1">
                            Apa saja layanan di Posyandu ?
                        </button>
                    </h2>
                    <div id="collapse1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            Penimbangan balita, imunisasi, konsultasi gizi, pelayanan ibu hamil, dan penyuluhan
                            kesehatan.
                        </div>
                    </div>
                </div>

                <div class="accordion-item" data-aos="fade-up" data-aos-delay="100">
                    <h2 class="accordion-header" id="faq2">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#collapse2">
                            Kapan jadwal buka Posyandu?
                        </button>
                    </h2>
                    <div id="collapse2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            Setiap tanggal 5 setiap bulan, mulai pukul 08.00 hingga selesai.
                        </div>
                    </div>
                </div>

                <div class="accordion-item" data-aos="fade-up" data-aos-delay="200">
                    <h2 class="accordion-header" id="faq3">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#collapse3">
                            Apakah biaya pelayanan dikenakan biaya?
                        </button>
                    </h2>
                    <div id="collapse3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            Seluruh layanan Posyandu tidak dipungut biaya alias GRATIS.
                        </div>
                    </div>
                </div>

                <div class="accordion-item" data-aos="fade-up" data-aos-delay="300">
                    <h2 class="accordion-header" id="faq4">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#collapse4">
                            Bagaimana cara mendaftar sebagai kader Posyandu?
                        </button>
                    </h2>
                    <div id="collapse4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            Bisa langsung datang ke Posyandu saat jadwal pelayanan dan menghubungi koordinator kader.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="py-5 bg-light">
        <div class="container">
            <div class="row">
                <div class="col text-center mb-4" data-aos="fade-up">
                    <h2 class="fw-bold text-primary">Kontak Kami</h2>
                    <p>Hubungi kami untuk informasi lebih lanjut atau pertanyaan mengenai Posyandu Seruni 3.</p>
                </div>
            </div>
            <div class="row g-4">
                <!-- Informasi Kontak -->
                <div class="col-md-6" data-aos="fade-right">
                    <div class="bg-white p-4 shadow rounded">
                        <h5 class="fw-bold text-primary mb-3">Informasi</h5>
                        <p><strong>Alamat:</strong><br>Perum. Ungaran Baru RT 004/RW 013, Ds. Leyangan, Kec. Ungaran
                            Timur, Kab. Semarang</p>
                        <p><strong>Email:</strong><br>posyanduseruni3@gmail.com</p>
                        <p><strong>Telepon:</strong><br>0899-5523-964</p>
                    </div>
                </div>

                <!-- Google Maps -->
                <div class="col-md-6" data-aos="fade-left">
                    <div class="ratio ratio-4x3 shadow rounded">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2021844.316128255!2d115.13828490502551!3d-8.211335232699403!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dcb910001a32c13%3A0x942ec2c1de8df629!2sPosyandu%20Dusun%20Seminar!5e0!3m2!1sid!2sid!4v1751447125044!5m2!1sid!2sid"
                            width="400" height="300" style="border:0;" allowfullscreen="" loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"></iframe>
                        style="border:0;" allowfullscreen="" loading="lazy">
                        </iframe>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-primary text-white text-center py-3">
        <p class="mb-0">&copy; 2025 Posyandu. All rights reserved.</p>
    </footer>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
    <script>
        AOS.init();
    </script>
</body>

</html>
