<?= $this->extend('layout/template'); ?>

<?= $this->section('content'); ?>
<style>
    /* Hero Section dengan Background Pattern */
    .hero-section {
        position: relative;
        padding: 100px 0;
        background: linear-gradient(135deg, #4F633D 0%, #2c3a24 100%);
        color: #FFF7E2;
        overflow: hidden;
        border-radius: 0 0 50px 50px;
        margin-bottom: 60px;
    }

    .hero-section::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-image: url('https://www.transparenttextures.com/patterns/carbon-fibre.png');
        opacity: 0.1;
        z-index: 1;
    }

    .hero-content {
        position: relative;
        z-index: 2;
    }

    .hero-title {
        font-size: 4.5rem;
        font-weight: 900;
        text-transform: uppercase;
        line-height: 0.9;
        letter-spacing: -2px;
        margin-bottom: 20px;
    }

    .hero-title span {
        color: #8BA194;
        display: block;
    }

    .btn-action {
        background-color: #FFF7E2;
        color: #4F633D;
        font-weight: 800;
        padding: 15px 40px;
        border-radius: 50px;
        text-transform: uppercase;
        transition: all 0.3s;
        border: none;
        text-decoration: none;
        display: inline-block;
    }

    .btn-action:hover {
        transform: scale(1.05);
        background-color: #8BA194;
        color: #FFF7E2;
    }

    .btn-outline-sporty {
        color: #FFF7E2;
        font-weight: 800;
        padding: 15px 40px;
        border-radius: 50px;
        text-transform: uppercase;
        border: 2px solid #FFF7E2;
        transition: all 0.3s;
        text-decoration: none;
        display: inline-block;
    }

    .btn-outline-sporty:hover {
        background-color: #FFF7E2;
        color: #4F633D;
        transform: scale(1.05);
    }

    .img-sporty {
        border-radius: 30px;
        border: 10px solid rgba(139, 161, 148, 0.3);
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        /* Memastikan gambar tampil proporsional */
        width: 100%;
        max-height: 600px;
        object-fit: cover;
    }

    .sport-card {
        background: rgba(255, 247, 226, 0.9);
        border-radius: 24px;
        padding: 40px;
        border: 2px solid #8BA194;
        transition: transform 0.3s;
        height: 100%;
    }

    .sport-card:hover {
        transform: translateY(-10px);
    }

    .icon-box {
        width: 70px;
        height: 70px;
        background: #4F633D;
        color: #FFF7E2;
        border-radius: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        margin-bottom: 25px;
    }

    .section-badge {
        display: inline-block;
        padding: 8px 20px;
        background: #8BA194;
        color: #FFF7E2;
        border-radius: 50px;
        font-weight: 700;
        font-size: 14px;
        text-transform: uppercase;
        margin-bottom: 15px;
    }
</style>

<!-- Hero Area -->
<section class="hero-section shadow">
    <div class="container hero-content">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <div class="section-badge">Next-Gen Padel Mapping</div>
                <h1 class="hero-title">DOMINATE<br><span>THE COURT.</span></h1>
                <p class="lead mb-5" style="opacity: 0.8; max-width: 500px;">
                    Sistem Informasi Geografis tercanggih untuk para pecinta Padel di Medan. Temukan, Filter, dan Pesan lapangan favoritmu dalam hitungan detik.
                </p>
                <div class="d-flex gap-3" style="position: relative; z-index: 100;">
                    <a href="<?= base_url('maps'); ?>" class="btn btn-action shadow-lg">Eksplor Peta</a>
                    <a href="<?= base_url('about'); ?>" class="btn btn-outline-sporty">About Us</a>
                </div>
            </div>
            <div class="col-lg-5 d-none d-lg-block">
                <!-- MENGGUNAKAN GAMBAR YANG BARU -->
                <img src="<?= base_url('img/input_file_0.png'); ?>" class="img-sporty img-fluid" alt="Padel Racket and Ball">
            </div>
        </div>
    </div>
</section>

<!-- Content Area -->
<div class="container mb-5" id="tentang">
    <div class="text-center mb-5">
        <h2 class="fw-bold text-palet-dark display-6 text-uppercase">Teknologi & Olahraga</h2>
        <div style="width: 80px; height: 5px; background: #8BA194; margin: 15px auto;"></div>
    </div>

    <div class="row g-4">
        <div class="col-md-6">
            <div class="sport-card shadow-sm">
                <div class="icon-box shadow">
                    <i class="bi bi-trophy-fill"></i>
                </div>
                <h3 class="fw-bold text-palet-dark">The Padel Evolution</h3>
                <p class="text-muted lead" style="font-size: 1rem;">
                    Bukan sekadar tenis, bukan sekadar squash. <b>Padel</b> adalah fenomena olahraga dunia yang memadukan aksi cepat, strategi ganda, dan interaksi sosial yang tinggi.
                </p>
                <ul class="list-unstyled mt-3">
                    <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Mudah dipelajari pemula</li>
                    <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Olahraga sosial paling populer</li>
                    <li><i class="bi bi-check-circle-fill text-success me-2"></i> Strategi tinggi & Aksi cepat</li>
                </ul>
            </div>
        </div>

        <div class="col-md-6">
            <div class="sport-card shadow-sm">
                <div class="icon-box shadow" style="background: #8BA194;">
                    <i class="bi bi-geo-alt-fill"></i>
                </div>
                <h3 class="fw-bold text-palet-dark">Smart Mapping System</h3>
                <p class="text-muted lead" style="font-size: 1rem;">
                    Melalui <b>Sistem Informasi Geografis (SIG)</b>, kami mentransformasi data mentah lokasi menjadi visualisasi cerdas untuk mencari lapangan terdekat di Medan.
                </p>
                <ul class="list-unstyled mt-3">
                    <li class="mb-2"><i class="bi bi-lightning-fill text-warning me-2"></i> Pencarian berbasis Radius</li>
                    <li class="mb-2"><i class="bi bi-star-fill text-warning me-2"></i> Filter Rating & Fasilitas</li>
                    <li><i class="bi bi-currency-dollar text-warning me-2"></i> Perbandingan Harga Real-time</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Stats Section -->
<div class="container mb-5 mt-5 pt-5 border-top">
    <div class="row text-center g-4">
        <div class="col-md-4">
            <h2 class="fw-bold display-5 text-palet-dark">9+</h2>
            <p class="text-uppercase fw-bold text-muted small">Lapangan Terverifikasi</p>
        </div>
        <div class="col-md-4">
            <h2 class="fw-bold display-5 text-palet-dark">6</h2>
            <p class="text-uppercase fw-bold text-muted small">Developer TRPL</p>
        </div>
        <div class="col-md-4">
            <h2 class="fw-bold display-5 text-palet-dark">24/7</h2>
            <p class="text-uppercase fw-bold text-muted small">Sistem Pemetaan</p>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>