<?= $this->extend('layout/template'); ?>

<?= $this->section('content'); ?>
<style>
    /* ── Hero Bar ─────────────────────────────────────────────── */
    .list-hero {
        background: linear-gradient(135deg, #4F633D 0%, #2c3a24 100%);
        padding: 56px 0 40px;
        border-radius: 0 0 40px 40px;
        margin-bottom: 48px;
    }

    /* ── Search & Filter Bar ──────────────────────────────────── */
    .filter-bar {
        background: #fff;
        border-radius: 14px;
        padding: 18px 20px;
        box-shadow: 0 2px 16px rgba(79, 99, 61, .10);
        margin-bottom: 32px;
    }

    .filter-bar .form-control,
    .filter-bar .form-select {
        border-color: #d4dcc8;
        background-color: #fafaf7;
        color: #4F633D;
    }

    .filter-bar .form-control:focus,
    .filter-bar .form-select:focus {
        border-color: #4F633D;
        box-shadow: 0 0 0 3px rgba(79, 99, 61, .15);
    }

    .btn-filter-reset {
        background: #f0ede3;
        color: #4F633D;
        border: 1px solid #d4dcc8;
        font-weight: 600;
    }

    .btn-filter-reset:hover {
        background: #e2ddd0;
        color: #4F633D;
    }

    /* ── Card ─────────────────────────────────────────────────── */
    .lapangan-card {
        background: #fff;
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 2px 16px rgba(79, 99, 61, .09);
        transition: transform .22s ease, box-shadow .22s ease;
        height: 100%;
        border: 1.5px solid #e8ede2;
    }

    .lapangan-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 32px rgba(79, 99, 61, .18);
    }

    .card-img-wrap {
        position: relative;
        height: 200px;
        overflow: hidden;
    }

    .card-img-wrap img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform .4s ease;
    }

    .lapangan-card:hover .card-img-wrap img {
        transform: scale(1.06);
    }

    .badge-rating {
        position: absolute;
        top: 12px;
        right: 12px;
        background: #4F633D;
        color: #FFF7E2;
        border-radius: 20px;
        padding: 5px 12px;
        font-weight: 700;
        font-size: 13px;
        border: 2px solid #fff;
        box-shadow: 0 2px 8px rgba(0, 0, 0, .2);
    }

    .badge-number {
        position: absolute;
        top: 12px;
        left: 12px;
        background: rgba(255, 247, 226, .92);
        color: #4F633D;
        border-radius: 20px;
        padding: 3px 10px;
        font-weight: 700;
        font-size: 12px;
        border: 1.5px solid #8BA194;
    }

    .card-body-custom {
        padding: 18px 18px 14px;
    }

    .card-title-lap {
        font-size: 16px;
        font-weight: 800;
        color: #2c3a24;
        margin-bottom: 4px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .card-alamat {
        font-size: 12.5px;
        color: #6c757d;
        margin-bottom: 12px;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .info-row {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 12.5px;
        color: #4F633D;
        margin-bottom: 6px;
    }

    .info-row i {
        font-size: 14px;
        color: #8BA194;
        flex-shrink: 0;
    }

    .harga-box {
        background: #f4f8f0;
        border: 1px solid #d4dcc8;
        border-radius: 10px;
        padding: 8px 12px;
        text-align: center;
        margin: 12px 0;
    }

    .harga-box span {
        font-weight: 800;
        font-size: 14px;
        color: #4F633D;
    }

    .fas-chip {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        background: #eef3ea;
        color: #4F633D;
        border-radius: 20px;
        padding: 3px 10px;
        font-size: 11px;
        font-weight: 600;
        border: 1px solid #d4dcc8;
        white-space: nowrap;
    }

    .fas-chip i {
        font-size: 11px;
    }

    .fas-wrap {
        display: flex;
        flex-wrap: wrap;
        gap: 5px;
        margin-bottom: 14px;
        min-height: 28px;
    }

    .btn-maps-link {
        background: #8BA194;
        color: #fff;
        border: none;
        border-radius: 8px;
        font-weight: 700;
        font-size: 13px;
        padding: 7px 0;
        width: 100%;
        transition: background .2s;
        text-decoration: none;
        display: block;
        text-align: center;
    }

    .btn-maps-link:hover {
        background: #4F633D;
        color: #FFF7E2;
    }

    .btn-booking-link {
        background: #4F633D;
        color: #FFF7E2;
        border: none;
        border-radius: 8px;
        font-weight: 700;
        font-size: 13px;
        padding: 7px 0;
        width: 100%;
        transition: background .2s;
        text-decoration: none;
        display: block;
        text-align: center;
    }

    .btn-booking-link:hover {
        background: #2c3a24;
        color: #FFF7E2;
    }

    /* ── Empty State ──────────────────────────────────────────── */
    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: #8BA194;
    }

    .empty-state i {
        font-size: 64px;
        margin-bottom: 16px;
        display: block;
    }

    /* ── Counter ──────────────────────────────────────────────── */
    .result-counter {
        font-size: 14px;
        color: #6c757d;
        margin-bottom: 20px;
    }

    .result-counter strong {
        color: #4F633D;
    }

    /* ── Responsive ───────────────────────────────────────────── */
    @media (max-width: 576px) {
        .list-hero {
            padding: 40px 0 28px;
            border-radius: 0 0 24px 24px;
        }

        .card-img-wrap {
            height: 160px;
        }
    }
</style>

<!-- ── Hero Bar ──────────────────────────────────────────────────── -->
<div class="list-hero">
    <div class="container text-center text-white">
        <h1 class="fw-900 mb-2" style="font-size:2.4rem; font-weight:900; color:#FFF7E2;">
            Daftar Lapangan Padel
        </h1>
        <p style="color:#8BA194; font-size:15px; margin:0;">
            Temukan lapangan padel terbaik di Medan lengkap dengan fasilitas, harga, dan jam operasional.
        </p>
    </div>
</div>

<div class="container pb-5">

    <!-- ── Filter Bar ─────────────────────────────────────────────── -->
    <div class="filter-bar">
        <div class="row g-2 align-items-end">
            <!-- Search -->
            <div class="col-12 col-md-4">
                <label class="form-label fw-600 small mb-1" style="color:#4F633D;">🔍 Cari Lapangan</label>
                <input type="text" id="searchInput" class="form-control" placeholder="Nama lapangan...">
            </div>
            <!-- Sort -->
            <div class="col-6 col-md-3">
                <label class="form-label fw-600 small mb-1" style="color:#4F633D;">⬆️ Urutkan</label>
                <select id="sortSelect" class="form-select">
                    <option value="default">Default</option>
                    <option value="rating_desc">Rating Tertinggi</option>
                    <option value="harga_asc">Harga Terendah</option>
                    <option value="harga_desc">Harga Tertinggi</option>
                    <option value="nama_az">Nama A–Z</option>
                </select>
            </div>
            <!-- Harga Max -->
            <div class="col-6 col-md-3">
                <label class="form-label fw-600 small mb-1" style="color:#4F633D;">💰 Harga Maks</label>
                <select id="hargaFilter" class="form-select">
                    <option value="0">Semua Harga</option>
                    <option value="100000">≤ Rp 100.000</option>
                    <option value="150000">≤ Rp 150.000</option>
                    <option value="200000">≤ Rp 200.000</option>
                    <option value="300000">≤ Rp 300.000</option>
                </select>
            </div>
            <!-- Reset -->
            <div class="col-12 col-md-2">
                <button id="btnReset" class="btn btn-filter-reset w-100">
                    <i class="bi bi-arrow-counterclockwise"></i> Reset
                </button>
            </div>
        </div>
        <!-- Fasilitas chips -->
        <div class="mt-3 d-flex flex-wrap gap-2 align-items-center">
            <span class="fw-600 small" style="color:#4F633D;">Fasilitas:</span>
            <button class="fas-chip fas-btn active" data-fas="AC Indoor"><i class="bi bi-snow2"></i> AC Indoor</button>
            <button class="fas-chip fas-btn active" data-fas="WIFI"><i class="bi bi-wifi"></i> WIFI</button>
            <button class="fas-chip fas-btn active" data-fas="Kantin/Cafe"><i class="bi bi-cup-hot"></i> Kantin/Cafe</button>
            <button class="fas-chip fas-btn active" data-fas="Parkir Luas"><i class="bi bi-p-square"></i> Parkir Luas</button>
            <button class="fas-chip fas-btn active" data-fas="Musholla"><i class="bi bi-moon-stars"></i> Musholla</button>
        </div>
    </div>

    <!-- ── Counter ────────────────────────────────────────────────── -->
    <p class="result-counter">
        Menampilkan <strong id="counterNum">0</strong> dari <strong><?= count($lapangan) ?></strong> lapangan
    </p>

    <!-- ── Grid Cards ─────────────────────────────────────────────── -->
    <div class="row g-4" id="cardsGrid"></div>

    <!-- ── Empty State ────────────────────────────────────────────── -->
    <div id="emptyState" class="empty-state d-none">
        <i class="bi bi-search"></i>
        <h5 class="fw-700">Lapangan tidak ditemukan</h5>
        <p class="text-muted">Coba ubah kata kunci atau filter yang digunakan.</p>
    </div>

</div>

<style>
    .fas-btn {
        cursor: pointer;
        border: 1.5px solid #d4dcc8;
        background: #eef3ea;
        color: #4F633D;
        transition: all .18s;
    }

    .fas-btn:not(.active) {
        background: #f0ede3;
        color: #aaa;
        border-color: #e0dbd0;
        text-decoration: line-through;
        opacity: .65;
    }

    .fas-btn.active {
        background: #4F633D;
        color: #FFF7E2;
        border-color: #4F633D;
        text-decoration: none;
        opacity: 1;
    }
</style>

<script>
    // ── Data dari PHP ──────────────────────────────────────────────────────────
    var allData = <?= json_encode($lapangan); ?>;

    // ── Fasilitas icon map ────────────────────────────────────────────────────
    var fasIcon = {
        'AC Indoor': 'bi-snow2',
        'WIFI': 'bi-wifi',
        'Kantin/Cafe': 'bi-cup-hot',
        'Parkir Luas': 'bi-p-square',
        'Musholla': 'bi-moon-stars',
    };

    // ── Format Rupiah ─────────────────────────────────────────────────────────
    function formatRp(n) {
        return 'Rp ' + parseInt(n).toLocaleString('id-ID');
    }

    // ── Render Cards ──────────────────────────────────────────────────────────
    function renderCards(data) {
        var grid = document.getElementById('cardsGrid');
        var empty = document.getElementById('emptyState');
        var counter = document.getElementById('counterNum');

        grid.innerHTML = '';
        counter.innerText = data.length;

        if (data.length === 0) {
            empty.classList.remove('d-none');
            return;
        }
        empty.classList.add('d-none');

        data.forEach(function(lap, idx) {
            // Fasilitas chips
            var fasArr = Array.isArray(lap.fasilitas) ? lap.fasilitas : [];
            var fasHtml = '';
            if (fasArr.length > 0) {
                fasArr.forEach(function(f) {
                    var ic = fasIcon[f] || 'bi-check-circle';
                    fasHtml += '<span class="fas-chip"><i class="bi ' + ic + '"></i>' + f + '</span>';
                });
            } else {
                fasHtml = '<span style="font-size:12px;color:#aaa;">— Tidak ada fasilitas tercatat</span>';
            }

            // Jam operasional
            var jam = (lap.jam_buka && lap.jam_tutup) ?
                lap.jam_buka + ' – ' + lap.jam_tutup :
                '—';

            // Gambar
            var gambar = lap.gambar && lap.gambar !== '' ?
                lap.gambar :
                'https://placehold.co/400x200/8BA194/FFF7E2?text=No+Image';

            var col = document.createElement('div');
            col.className = 'col-12 col-sm-6 col-lg-4';
            col.innerHTML = `
            <div class="lapangan-card">
                <div class="card-img-wrap">
                    <img src="${gambar}" alt="${lap.nama}"
                         onerror="this.src='https://placehold.co/400x200/8BA194/FFF7E2?text=No+Image'">
                    <div class="badge-number">#${idx + 1}</div>
                    <div class="badge-rating">⭐ ${lap.rating}</div>
                </div>
                <div class="card-body-custom">
                    <div class="card-title-lap">${lap.nama}</div>
                    <div class="card-alamat"><i class="bi bi-geo-alt-fill" style="color:#8BA194;"></i> ${lap.alamat}</div>

                    <div class="info-row">
                        <i class="bi bi-clock"></i>
                        <span>${jam}</span>
                    </div>

                    <div class="harga-box">
                        <span>${formatRp(lap.harga_min)} – ${formatRp(lap.harga_max)}<small style="font-weight:500;color:#6c757d;">/jam</small></span>
                    </div>

                    <div class="fas-wrap">${fasHtml}</div>

                    <div class="d-flex gap-2">
                        <a href="/maps" class="btn-maps-link">
                            <i class="bi bi-map"></i> Lihat Peta
                        </a>
                        <a href="${lap.link_pesan || '#'}" target="_blank" class="btn-booking-link">
                            <i class="bi bi-calendar-check"></i> Booking
                        </a>
                    </div>
                </div>
            </div>`;
            grid.appendChild(col);
        });
    }

    // ── Filter & Sort Logic ───────────────────────────────────────────────────
    function getActiveFas() {
        var active = [];
        document.querySelectorAll('.fas-btn.active').forEach(function(b) {
            active.push(b.getAttribute('data-fas'));
        });
        return active;
    }

    function applyFilters() {
        var search = document.getElementById('searchInput').value.toLowerCase().trim();
        var sortVal = document.getElementById('sortSelect').value;
        var hargaMax = parseInt(document.getElementById('hargaFilter').value) || 0;
        var activeFas = getActiveFas();

        var filtered = allData.filter(function(lap) {
            // Search
            if (search && !lap.nama.toLowerCase().includes(search) &&
                !lap.alamat.toLowerCase().includes(search)) return false;

            // Harga
            if (hargaMax > 0 && lap.harga_min > hargaMax) return false;

            // Fasilitas — hanya tampilkan yang punya SEMUA fasilitas yang di-toggle aktif
            // (kosongkan filter = tampilkan semua)
            // Jika ada chip yang di-nonaktifkan, berarti user TIDAK mau fasilitas itu → tidak filter
            // Logika: chip aktif = "saya mau yang punya ini", tapi defaultnya semua aktif = tampilkan semua
            // → ubah: jika TIDAK ADA chip aktif, tampilkan semua. Jika ada, tampilkan yang punya minimal 1
            // Kita pakai logika: chip yang dinonaktifkan = exclude lapangan yang HANYA punya fasilitas tsb
            // Sederhana: filter hanya berlaku kalau ada chip yg di-nonaktifkan (kurang dari 5 aktif)
            if (activeFas.length < 5 && activeFas.length > 0) {
                var fasArr = Array.isArray(lap.fasilitas) ? lap.fasilitas : [];
                // Jika semua fasilitas lap ada di activeFas (atau lap tdk punya fasilitas), lolos
                // Filter: lap harus tidak punya fasilitas yang sedang "dinonaktifkan"
                var inactiveFas = ['AC Indoor', 'WIFI', 'Kantin/Cafe', 'Parkir Luas', 'Musholla']
                    .filter(function(f) {
                        return activeFas.indexOf(f) === -1;
                    });
                for (var i = 0; i < inactiveFas.length; i++) {
                    if (fasArr.indexOf(inactiveFas[i]) !== -1) return false;
                }
            }

            return true;
        });

        // Sort
        filtered.sort(function(a, b) {
            if (sortVal === 'rating_desc') return parseFloat(b.rating) - parseFloat(a.rating);
            if (sortVal === 'harga_asc') return a.harga_min - b.harga_min;
            if (sortVal === 'harga_desc') return b.harga_min - a.harga_min;
            if (sortVal === 'nama_az') return a.nama.localeCompare(b.nama);
            return 0;
        });

        renderCards(filtered);
    }

    // ── Event Listeners ───────────────────────────────────────────────────────
    document.getElementById('searchInput').addEventListener('input', applyFilters);
    document.getElementById('sortSelect').addEventListener('change', applyFilters);
    document.getElementById('hargaFilter').addEventListener('change', applyFilters);

    document.querySelectorAll('.fas-btn').forEach(function(btn) {
        btn.addEventListener('click', function() {
            this.classList.toggle('active');
            applyFilters();
        });
    });

    document.getElementById('btnReset').addEventListener('click', function() {
        document.getElementById('searchInput').value = '';
        document.getElementById('sortSelect').value = 'default';
        document.getElementById('hargaFilter').value = '0';
        document.querySelectorAll('.fas-btn').forEach(function(b) {
            b.classList.add('active');
        });
        applyFilters();
    });

    // ── Init ──────────────────────────────────────────────────────────────────
    applyFilters();
</script>

<?= $this->endSection(); ?>