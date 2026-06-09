<?= $this->extend('layout/template'); ?>

<?= $this->section('content'); ?>
<style>
    .dev-card {
        background: #ffffff;
        border-radius: 20px;
        transition: all 0.3s ease;
        border: 2px solid transparent;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
    }

    .dev-card:hover {
        transform: translateY(-10px);
        border-color: #8BA194;
        box-shadow: 0 15px 30px rgba(79, 99, 61, 0.1) !important;
    }

    .profile-icon {
        width: 80px;
        height: 80px;
        background-color: #8BA194;
        border-radius: 50%;
        color: white;
        font-size: 2.2rem;
    }

    .profile-photo {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid #8BA194;
    }

    .dev-name {
        font-size: 1.1rem;
        min-height: 3.5rem;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #4F633D;
        margin-bottom: 5px;
    }

    .card-photo {
        width: 100%;
        height: 250px;
        object-fit: cover;
        border-radius: 18px 18px 0 0;
    }

    .dev-role {
        font-size: 0.9rem;
        font-weight: 600;
        color: #8BA194;
        /* Warna sekunder agar kontras dengan nama */
        margin-bottom: 15px;
    }
</style>

<div class="container mt-5 text-center">
    <div class="mb-5">
        <h2 class="fw-bold text-palet-dark display-6 text-uppercase">Meet Our Team</h2>
        <p class="text-muted">
            Mahasiswa Semester 6 - Teknologi Rekayasa Perangkat Lunak<br>
            Jurusan Teknik Komputer dan Informatika
        </p>
        <div style="width: 60px; height: 4px; background: #8BA194; margin: 10px auto;"></div>
    </div>

    <div class="row g-4 justify-content-center">
        <?php foreach ($team as $t) : ?>
            <div class="col-md-4 col-lg-4">
                <div class="dev-card shadow-sm p-4 h-100">
                    <?php if (!empty($t['foto'])) : ?>
                        <img src="<?= base_url($t['foto']); ?>"
                            alt="<?= $t['nama']; ?>"
                            class="card-photo">
                    <?php else : ?>
                        <div class="profile-icon mb-3 d-flex align-items-center justify-content-center shadow-sm">
                            <i class="bi bi-person-fill"></i>
                        </div>
                    <?php endif; ?>
                    <!-- Nama Developer -->
                    <h6 class="fw-bold dev-name px-2 m-0"><?= $t['nama']; ?></h6>
                    <!-- Role Developer -->
                    <div class="dev-role text-uppercase small"><?= $t['role']; ?></div>
                    <!-- NIM Developer -->
                    <div class="badge rounded-pill px-3 py-2" style="background-color: #FFF7E2; color: #4F633D; border: 1px solid #8BA194;">
                        <?= $t['nim']; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<?= $this->endSection(); ?>