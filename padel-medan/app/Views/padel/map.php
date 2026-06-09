<?= $this->extend('layout/template'); ?>

<?= $this->section('content'); ?>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet-routing-machine/3.2.12/leaflet-routing-machine.css" />

<style>
    .form-check-input:checked {
        background-color: #4F633D;
        border-color: #4F633D;
    }

    .form-range {
        accent-color: #4F633D;
    }

    .text-palet-dark {
        color: #4F633D !important;
    }

    .star-filter-group {
        display: flex;
        gap: 8px;
        padding: 5px 0;
    }

    .star-filter-group i {
        font-size: 1.6rem;
        color: #ddd;
        cursor: pointer;
        transition: all 0.2s;
    }

    .star-filter-group i.selected {
        color: #FFD700;
        transform: scale(1.1);
    }

    .pin-user {
        width: 16px;
        height: 16px;
        background: #4F633D;
        border-radius: 50%;
        border: 3px solid #FFF7E2;
        box-shadow: 0 0 0 3px #4F633D;
        animation: pulse-user 2s infinite;
    }

    @keyframes pulse-user {
        0% {
            box-shadow: 0 0 0 0 rgba(79, 99, 61, 0.6);
        }

        70% {
            box-shadow: 0 0 0 12px rgba(79, 99, 61, 0);
        }

        100% {
            box-shadow: 0 0 0 0 rgba(79, 99, 61, 0);
        }
    }

    .pin-pusat-klasik {
        width: 34px;
        height: 34px;
        background-color: #4F633D;
        border: 2px solid #FFF7E2;
        border-radius: 50% 50% 50% 0;
        transform: rotate(-45deg);
        position: relative;
        box-shadow: -2px 2px 4px rgba(0, 0, 0, 0.4);
        animation: pulse-pusat 2s infinite;
    }

    .pin-pusat-klasik::after {
        content: '';
        position: absolute;
        width: 12px;
        height: 12px;
        background-color: #FFF7E2;
        border-radius: 50%;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
    }

    @keyframes pulse-pusat {
        0% {
            box-shadow: 0 0 0 0 rgba(79, 99, 61, 0.6);
        }

        70% {
            box-shadow: 0 0 0 15px rgba(79, 99, 61, 0);
        }

        100% {
            box-shadow: 0 0 0 0 rgba(79, 99, 61, 0);
        }
    }

    .pin-padel {
        width: 38px;
        height: 38px;
        background-color: #4F633D;
        border: 2.5px solid #FFF7E2;
        border-radius: 50% 50% 50% 0;
        transform: rotate(-45deg);
        position: relative;
        box-shadow: -3px 3px 8px rgba(0, 0, 0, 0.35);
        transition: transform .15s ease;
    }

    .pin-padel:hover {
        transform: rotate(-45deg) scale(1.15);
    }

    .pin-padel-icon {
        transform: rotate(45deg);
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        height: 100%;
        font-size: 18px;
        line-height: 1;
    }

    #map {
        height: 75vh;
        width: 100%;
        border-radius: 8px;
        z-index: 1;
        border: 1px solid #dee2e6;
    }

    .leaflet-popup-content-wrapper {
        background-color: #FFF7E2 !important;
        border-radius: 12px !important;
        padding: 0 !important;
        overflow: hidden;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2) !important;
    }

    .leaflet-popup-content {
        margin: 0 !important;
        width: 250px !important;
    }

    .sembunyikan-marker {
        display: none !important;
        opacity: 0;
    }

    /* Loading lokasi */
    #loadingLokasiBadge {
        position: absolute;
        top: 90px;
        left: 50%;
        transform: translateX(-50%);
        z-index: 1100;
        background: #4F633D;
        color: #FFF7E2;
        padding: 6px 16px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 600;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
    }
</style>

<div class="container-fluid py-4">
    <div class="row">

        <!-- Sidebar Filters -->
        <div class="col-md-3 mb-4">
            <div class="card shadow-sm border-0 p-4" style="background-color:#ffffff;">
                <h5 class="fw-bold text-palet-dark mb-4"><i class="bi bi-sliders"></i> Master Filters</h5>

                <!-- Filter Kecamatan -->
                <div class="mb-4">
                    <h6 class="fw-bold mb-2 text-palet-dark">Kecamatan</h6>
                    <select class="form-select form-select-sm" id="filterKecamatan"
                        style="border-color:#dee2e6;border-radius:8px;font-size:13px;">
                        <option value="">Semua Kecamatan</option>
                    </select>
                </div>

                <!-- Filter Jarak — max 50 km, default 50 km -->
                <div class="mb-4">
                    <h6 class="fw-bold mb-2 text-palet-dark">Jarak Maksimal (km)</h6>
                    <input type="range" class="form-range" min="1" max="50" step="0.5" value="50" id="jarakRange">
                    <div class="d-flex justify-content-between text-muted small">
                        <span id="jarakLabel">50 km</span>
                    </div>
                </div>

                <!-- Filter Rating -->
                <div class="mb-4">
                    <h6 class="fw-bold mb-2 text-palet-dark">Minimal Rating</h6>
                    <div class="star-filter-group" id="starFilter">
                        <i class="bi bi-star-fill" data-star="1"></i>
                        <i class="bi bi-star-fill" data-star="2"></i>
                        <i class="bi bi-star-fill" data-star="3"></i>
                        <i class="bi bi-star-fill" data-star="4"></i>
                        <i class="bi bi-star-fill" data-star="5"></i>
                    </div>
                </div>

                <!-- Filter Harga -->
                <div class="mb-4">
                    <h6 class="fw-bold mb-2 text-palet-dark">Harga Maksimal</h6>
                    <input type="range" class="form-range" min="100000" max="300000" step="10000" value="300000" id="hargaRange">
                    <div class="d-flex justify-content-between text-muted small">
                        <span id="hargaLabel">Rp 300.000</span>
                    </div>
                </div>

                <!-- Filter Fasilitas -->
                <div class="mb-4">
                    <h6 class="fw-bold mb-3 text-palet-dark"><i class="bi bi-plus-circle"></i> Fasilitas Lainnya</h6>
                    <div class="form-check mb-2">
                        <input class="form-check-input filter-check" type="checkbox" id="fas_ac">
                        <label class="form-check-label" for="fas_ac">AC Indoor</label>
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input filter-check" type="checkbox" id="fas_wifi">
                        <label class="form-check-label" for="fas_wifi">WIFI</label>
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input filter-check" type="checkbox" id="fas_kantin">
                        <label class="form-check-label" for="fas_kantin">Kantin/Cafe</label>
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input filter-check" type="checkbox" id="fas_parkir">
                        <label class="form-check-label" for="fas_parkir">Parkir Luas</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input filter-check" type="checkbox" id="fas_musholla">
                        <label class="form-check-label" for="fas_musholla">Musholla</label>
                    </div>
                </div>

                <button class="btn btn-sm w-100 py-2 mb-2 fw-bold" id="btnLokasiSaya"
                    style="background-color:#4F633D;color:#FFF7E2;border-radius:8px;">
                    <i class="bi bi-geo-alt-fill"></i> Gunakan Lokasi Saya
                </button>
                <button class="btn btn-outline-secondary btn-sm w-100 py-2" id="resetFilters">
                    Reset Filter
                </button>
            </div>
        </div>

        <!-- Area Peta -->
        <div class="col-md-9" style="position:relative;">

            <!-- Search bar -->
            <div class="card shadow-sm border-0 mb-3" style="background-color:#ffffff;">
                <div class="card-body p-2 d-flex align-items-center justify-content-between">
                    <div class="input-group w-50">
                        <span class="input-group-text bg-white border-end-0">
                            <i class="bi bi-search text-muted"></i>
                        </span>
                        <input type="text" id="searchNama" class="form-control border-start-0 ps-0"
                            placeholder="Cari nama lapangan padel...">
                    </div>
                    <div class="d-flex align-items-center gap-3 pe-3">
                        <span style="font-size:14px;color:#6c757d;">
                            Ditemukan: <strong class="text-palet-dark" id="jumlahDitemukan">–</strong> lapangan
                        </span>
                    </div>
                </div>
            </div>

            <!-- Badge loading lokasi -->
            <div id="loadingLokasiBadge">
                <i class="bi bi-arrow-repeat"></i> Mendeteksi lokasi kamu...
            </div>

            <!-- Info rute -->
            <div id="infoRuteBox" class="d-none shadow-sm"
                style="position:absolute;top:90px;right:25px;z-index:1000;
                       background-color:#FFF7E2;border:2px solid #4F633D;
                       border-radius:8px;padding:12px 18px;min-width:200px;">
                <h6 class="fw-bold mb-2"
                    style="color:#4F633D;border-bottom:1px solid #4F633D;padding-bottom:5px;">
                    <i class="bi bi-geo-alt-fill"></i> Detail Rute
                </h6>
                <div style="font-size:14px;color:#555;line-height:1.8;">
                    <div>Jarak Tempuh:
                        <strong id="teksJarakRute" style="color:#4F633D;float:right;padding-left:15px;">0 km</strong>
                    </div>
                    <div>Estimasi Waktu:
                        <strong id="teksWaktuRute" style="color:#4F633D;float:right;padding-left:15px;">0 menit</strong>
                    </div>
                    <div id="teksKecamatanRute"
                        style="margin-top:8px;border-top:1px solid #c8d5b9;padding-top:6px;
                               font-size:12px;color:#4F633D;clear:both;">
                    </div>
                </div>
            </div>

            <div id="map"></div>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>

<?= $this->section('scripts'); ?>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet-routing-machine/3.2.12/leaflet-routing-machine.min.js"></script>

<script>
    // ── DATA DARI PHP ──────────────────────────────────────────────────────────────
    var pusat = <?= json_encode($pusat); ?>;
    var lapanganData = <?= json_encode($lapangan); ?>;

    // ── STATE ──────────────────────────────────────────────────────────────────────
    var currentRatingFilter = 0;
    var routingControl = null;
    var markerUser = null;
    var lokasisiap = false; // flag: jarak sudah dihitung dari user

    // Koordinat user — diisi setelah geolocation
    var userLat = null;
    var userLng = null;

    // Kecamatan dari /api/kecamatan
    var kecamatanData = [];
    var kecamatanLayerMap = {};
    var warnaCache = {};
    var warnaIdx = 0;
    var WARNA = [
        '#E63946', '#F4A261', '#2A9D8F', '#457B9D', '#9B5DE5',
        '#F15BB5', '#00BBF9', '#06D6A0', '#FFB703', '#FB5607',
        '#3A86FF', '#8338EC', '#FF006E', '#FFBE0B', '#43AA8B',
        '#577590', '#F3722C', '#90BE6D', '#277DA1', '#F94144', '#4F633D'
    ];

    function getWarna(nama) {
        if (!warnaCache[nama]) {
            warnaCache[nama] = WARNA[warnaIdx % WARNA.length];
            warnaIdx++;
        }
        return warnaCache[nama];
    }

    // ── INISIALISASI PETA ──────────────────────────────────────────────────────────
    var map = L.map('map').setView([pusat.lat, pusat.lng], 13);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);

    var iconUser = L.divIcon({
        className: 'bg-transparent border-0',
        html: '<div class="pin-user"></div>',
        iconSize: [16, 16],
        iconAnchor: [8, 8]
    });

    // ── LOAD KECAMATAN ─────────────────────────────────────────────────────────────
    var kecamatanLayerGroup = L.layerGroup().addTo(map);

    fetch('/api/kecamatan')
        .then(function(r) {
            return r.json();
        })
        .then(function(rows) {
            kecamatanData = rows.map(function(row) {
                var gj = (typeof row.geojson === 'string') ? JSON.parse(row.geojson) : row.geojson;
                return {
                    nama: row.nama,
                    geojson: gj
                };
            });

            // Isi dropdown
            var select = document.getElementById('filterKecamatan');
            kecamatanData.forEach(function(kec) {
                var opt = document.createElement('option');
                opt.value = kec.nama;
                opt.textContent = kec.nama;
                select.appendChild(opt);
            });

            // Tampilkan polygon tipis semua kecamatan
            kecamatanData.forEach(function(kec) {
                var warna = getWarna(kec.nama);
                var gj = kec.geojson.type !== 'Feature' ?
                    {
                        type: 'Feature',
                        geometry: kec.geojson,
                        properties: {}
                    } :
                    kec.geojson;

                var layer = L.geoJSON(gj, {
                    style: {
                        color: warna,
                        weight: 1.5,
                        fillColor: warna,
                        fillOpacity: 0.07,
                        dashArray: '4,3'
                    }
                });
                layer.bindPopup('<b style="color:' + warna + '">' + kec.nama + '</b>');
                layer.on('mouseover', function() {
                    this.setStyle({
                        fillOpacity: 0.22,
                        weight: 2.5
                    });
                });
                layer.on('mouseout', function() {
                    var aktif = document.getElementById('filterKecamatan').value;
                    if (aktif !== kec.nama) this.setStyle({
                        fillOpacity: 0.07,
                        weight: 1.5
                    });
                });
                layer.addTo(kecamatanLayerGroup);
                kecamatanLayerMap[kec.nama] = layer;
            });
        })
        .catch(function(e) {
            console.warn('Gagal load kecamatan:', e);
        });

    // ── HAVERSINE ──────────────────────────────────────────────────────────────────
    function hitungJarak(lat1, lng1, lat2, lng2) {
        if (!lat2 || !lng2) return 0;
        var R = 6371;
        var dLat = (lat2 - lat1) * Math.PI / 180;
        var dLng = (lng2 - lng1) * Math.PI / 180;
        var a = Math.sin(dLat / 2) * Math.sin(dLat / 2) +
            Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
            Math.sin(dLng / 2) * Math.sin(dLng / 2);
        return Math.round(6371 * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a)) * 100) / 100;
    }

    // ── GEOLOCATION ────────────────────────────────────────────────────────────────
    function pakaiLokasi(lat, lng) {
        userLat = lat;
        userLng = lng;

        // Hitung jarak semua lapangan dari posisi user
        lapanganData.forEach(function(lap) {
            lap.jarak_num = hitungJarak(userLat, userLng, lap.lat, lap.lng);
        });

        lokasisiap = true;
        document.getElementById('loadingLokasiBadge').style.display = 'none';
        updateFilters();
    }

    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(
            function(pos) {
                var lat = pos.coords.latitude;
                var lng = pos.coords.longitude;
                map.setView([lat, lng], 13);
                if (markerUser) map.removeLayer(markerUser);
                markerUser = L.marker([lat, lng], {
                        icon: iconUser
                    })
                    .addTo(map).bindPopup('<b>📍 Lokasi Kamu</b>').openPopup();
                pakaiLokasi(lat, lng);
            },
            function() {
                // Ditolak → pakai Polmed sebagai fallback, jarak 0 supaya semua lapangan lolos
                document.getElementById('loadingLokasiBadge').style.display = 'none';
                var iconPusat = L.divIcon({
                    className: 'bg-transparent border-0',
                    html: '<div class="pin-pusat-klasik"></div>',
                    iconSize: [34, 34],
                    iconAnchor: [17, 42]
                });
                L.marker([pusat.lat, pusat.lng], {
                        icon: iconPusat
                    })
                    .addTo(map).bindPopup('<b>' + pusat.nama + '</b>');

                userLat = pusat.lat;
                userLng = pusat.lng;
                lapanganData.forEach(function(lap) {
                    lap.jarak_num = hitungJarak(userLat, userLng, lap.lat, lap.lng);
                });
                lokasisiap = true;
                updateFilters();
            }
        );
    } else {
        // Browser tidak support geolocation
        document.getElementById('loadingLokasiBadge').style.display = 'none';
        userLat = pusat.lat;
        userLng = pusat.lng;
        lapanganData.forEach(function(lap) {
            lap.jarak_num = hitungJarak(userLat, userLng, lap.lat, lap.lng);
        });
        lokasisiap = true;
        updateFilters();
    }

    // ── BUTTON LOKASI SAYA ─────────────────────────────────────────────────────────
    document.getElementById('btnLokasiSaya').addEventListener('click', function() {
        var btn = this;
        btn.disabled = true;
        btn.innerHTML = '<i class="bi bi-arrow-repeat"></i> Mencari lokasi...';
        if (!navigator.geolocation) {
            alert('Browser kamu tidak mendukung GPS.');
            btn.disabled = false;
            btn.innerHTML = '<i class="bi bi-geo-alt-fill"></i> Gunakan Lokasi Saya';
            return;
        }
        navigator.geolocation.getCurrentPosition(
            function(pos) {
                var lat = pos.coords.latitude;
                var lng = pos.coords.longitude;
                map.setView([lat, lng], 14);
                if (markerUser) map.removeLayer(markerUser);
                markerUser = L.marker([lat, lng], {
                        icon: iconUser
                    })
                    .addTo(map).bindPopup('<b>📍 Lokasi Kamu</b>').openPopup();
                pakaiLokasi(lat, lng);
                btn.disabled = false;
                btn.innerHTML = '<i class="bi bi-geo-alt-fill"></i> Lokasi Diperbarui ✓';
                setTimeout(function() {
                    btn.innerHTML = '<i class="bi bi-geo-alt-fill"></i> Gunakan Lokasi Saya';
                }, 3000);
            },
            function() {
                alert('Izin lokasi ditolak. Aktifkan GPS di browser kamu.');
                btn.disabled = false;
                btn.innerHTML = '<i class="bi bi-geo-alt-fill"></i> Gunakan Lokasi Saya';
            }
        );
    });

    // ── RAY CASTING ────────────────────────────────────────────────────────────────
    function pointInPolygon(lat, lng, geojson) {
        var rings = [];
        if (geojson.type === 'Polygon') rings = [geojson.coordinates[0]];
        else if (geojson.type === 'MultiPolygon') geojson.coordinates.forEach(function(p) {
            rings.push(p[0]);
        });
        else if (geojson.type === 'Feature') return pointInPolygon(lat, lng, geojson.geometry);

        for (var r = 0; r < rings.length; r++) {
            var ring = rings[r],
                inside = false;
            for (var i = 0, j = ring.length - 1; i < ring.length; j = i++) {
                var xi = ring[i][0],
                    yi = ring[i][1],
                    xj = ring[j][0],
                    yj = ring[j][1];
                if (((yi > lat) !== (yj > lat)) && (lng < (xj - xi) * (lat - yi) / (yj - yi) + xi))
                    inside = !inside;
            }
            if (inside) return true;
        }
        return false;
    }

    // ── ROUTING ────────────────────────────────────────────────────────────────────
    function ambilSampel(coords, n) {
        if (coords.length <= n) return coords;
        var hasil = [],
            step = (coords.length - 1) / (n - 1);
        for (var i = 0; i < n; i++) hasil.push(coords[Math.round(i * step)]);
        return hasil;
    }

    function cariKecamatanDariRute(routeCoords) {
        if (!kecamatanData.length) return [];
        var sample = ambilSampel(routeCoords, 20);
        var seen = {},
            hasil = [];
        sample.forEach(function(c) {
            kecamatanData.forEach(function(kec) {
                if (seen[kec.nama]) return;
                if (pointInPolygon(c[0], c[1], kec.geojson)) {
                    seen[kec.nama] = true;
                    hasil.push(kec);
                }
            });
        });
        return hasil;
    }

    window.jalankanRute = function(lat, lng) {
        if (routingControl !== null) {
            map.removeControl(routingControl);
            routingControl = null;
        }
        document.getElementById('infoRuteBox').classList.add('d-none');
        document.getElementById('teksKecamatanRute').innerHTML = '';

        try {
            routingControl = L.Routing.control({
                waypoints: [
                    L.latLng(userLat, userLng),
                    L.latLng(parseFloat(lat), parseFloat(lng))
                ],
                lineOptions: {
                    styles: [{
                        color: '#007BFF',
                        weight: 6,
                        opacity: 0.9
                    }]
                },
                createMarker: function() {
                    return L.marker([0, 0], {
                        icon: L.divIcon({
                            className: 'sembunyikan-marker'
                        })
                    });
                },
                addWaypoints: false,
                draggableWaypoints: false,
                fitSelectedRoutes: true,
                show: false
            });

            routingControl.on('routesfound', function(e) {
                var route = e.routes[0];
                var distKm = (route.summary.totalDistance / 1000).toFixed(2);
                var totalMin = Math.round(route.summary.totalTime % 3600 / 60);
                var totalHr = Math.floor(route.summary.totalTime / 3600);
                var waktu = totalHr > 0 ? totalHr + ' jam ' + totalMin + ' mnt' : totalMin + ' mnt';

                document.getElementById('teksJarakRute').innerText = distKm + ' km';
                document.getElementById('teksWaktuRute').innerText = waktu;
                document.getElementById('infoRuteBox').classList.remove('d-none');

                var coords = route.coordinates.map(function(c) {
                    return [c.lat, c.lng];
                });
                var listKec = cariKecamatanDariRute(coords);

                if (listKec.length > 0) {
                    document.getElementById('teksKecamatanRute').innerHTML =
                        '<b>Kecamatan dilalui:</b><br>' +
                        listKec.map(function(k) {
                            return '<span style="display:inline-block;width:10px;height:10px;border-radius:50%;' +
                                'background:' + getWarna(k.nama) + ';margin-right:4px;vertical-align:middle;"></span>' +
                                k.nama;
                        }).join('<br>');
                } else {
                    document.getElementById('teksKecamatanRute').innerHTML =
                        '<i style="color:#999;">Kecamatan tidak terdeteksi</i>';
                }
            });

            routingControl.on('routingerror', function(e) {
                console.error('OSRM Error:', e);
            });
            routingControl.addTo(map);
            map.closePopup();
        } catch (err) {
            console.error('Sistem Rute Gagal:', err);
        }
    };

    // ── UPDATE FILTER & MARKER ─────────────────────────────────────────────────────
    var markersLayer = L.layerGroup().addTo(map);

    function updateFilters() {
        // Kalau lokasi belum siap, jangan tampilkan apa-apa dulu
        if (!lokasisiap) return;

        var valJarak = parseFloat(document.getElementById('jarakRange').value);
        var valHarga = parseInt(document.getElementById('hargaRange').value);
        var searchVal = document.getElementById('searchNama').value.toLowerCase();
        var fasAc = document.getElementById('fas_ac').checked;
        var fasWifi = document.getElementById('fas_wifi').checked;
        var fasKantin = document.getElementById('fas_kantin').checked;
        var fasParkir = document.getElementById('fas_parkir').checked;
        var fasMusholla = document.getElementById('fas_musholla').checked;
        var filterKec = document.getElementById('filterKecamatan').value;

        markersLayer.clearLayers();
        var count = 0;

        lapanganData.forEach(function(lap) {
            var lapRating = parseFloat(String(lap.rating).replace(',', '.'));
            var fasArr = lap.fasilitas.map(function(f) {
                return f.toLowerCase();
            });

            var passJarak = lap.jarak_num <= valJarak;
            var passHarga = lap.harga_num <= valHarga;
            var passRating = lapRating >= currentRatingFilter;
            var passSearch = lap.nama.toLowerCase().includes(searchVal);
            var passFas = (!fasAc || fasArr.includes('ac indoor')) &&
                (!fasWifi || fasArr.includes('wifi')) &&
                (!fasKantin || fasArr.includes('kantin/cafe')) &&
                (!fasParkir || fasArr.includes('parkir luas')) &&
                (!fasMusholla || fasArr.includes('musholla'));
            var passKec = !filterKec || (function() {
                var kec = kecamatanData.find(function(k) {
                    return k.nama === filterKec;
                });
                return kec ? pointInPolygon(lap.lat, lap.lng, kec.geojson) : true;
            })();

            if (!passJarak || !passHarga || !passRating || !passSearch || !passFas || !passKec) return;

            count++;
            var icon = L.divIcon({
                className: 'bg-transparent border-0',
                html: '<div class="pin-padel"><div class="pin-padel-icon">🏓</div></div>',
                iconSize: [38, 38],
                iconAnchor: [19, 46]
            });

            var popup = '<div style="width:250px;">' +
                '<div style="position:relative;">' +
                '<img src="' + lap.gambar + '" style="width:100%;height:130px;object-fit:cover;border-radius:8px 8px 0 0;">' +
                '<div style="position:absolute;bottom:-10px;right:15px;background:#4F633D;color:white;' +
                'padding:4px 10px;border-radius:20px;font-weight:bold;border:2px solid white;font-size:12px;">' +
                '⭐ ' + lap.rating + '</div></div>' +
                '<div style="padding:15px;background-color:#FFF7E2;">' +
                '<b style="font-size:15px;color:#4F633D;">' + lap.nama + '</b><br>' +
                '<small class="text-muted" style="font-size:12px;">' + lap.alamat + '</small>' +
                '<div class="p-2 my-3 text-center" style="background-color:white;border:1px solid #dee2e6;border-radius:8px;">' +
                '<strong style="color:#4F633D;font-size:14px;">' + lap.harga + '</strong></div>' +
                '<div class="d-grid gap-2">' +
                '<button type="button" onclick="window.jalankanRute(' + lap.lat + ', ' + lap.lng + ')" ' +
                'class="btn btn-sm shadow-sm" style="background-color:#8BA194;color:white;border-radius:6px;font-weight:600;">' +
                '<i class="bi bi-signpost-split"></i> Lihat Rute</button>' +
                '<a href="' + lap.link_pesan + '" class="btn btn-sm shadow-sm" ' +
                'style="background-color:#4F633D;color:white;border-radius:6px;font-weight:600;">Booking</a>' +
                '</div></div></div>';

            L.marker([lap.lat, lap.lng], {
                icon: icon
            }).bindPopup(popup).addTo(markersLayer);
        });

        document.getElementById('jumlahDitemukan').innerText = count;
    }

    // ── FILTER KECAMATAN DROPDOWN ──────────────────────────────────────────────────
    document.getElementById('filterKecamatan').addEventListener('change', function() {
        var nama = this.value;
        Object.keys(kecamatanLayerMap).forEach(function(n) {
            kecamatanLayerMap[n].setStyle({
                fillOpacity: 0.07,
                weight: 1.5
            });
        });
        if (nama && kecamatanLayerMap[nama]) {
            var warna = getWarna(nama);
            kecamatanLayerMap[nama].setStyle({
                fillOpacity: 0.30,
                weight: 3,
                color: warna,
                dashArray: ''
            });
            map.fitBounds(kecamatanLayerMap[nama].getBounds(), {
                padding: [40, 40]
            });
        } else {
            if (userLat) map.setView([userLat, userLng], 13);
        }
        updateFilters();
    });

    // ── EVENT LISTENERS ────────────────────────────────────────────────────────────
    document.getElementById('jarakRange').addEventListener('input', function() {
        document.getElementById('jarakLabel').innerText = this.value + ' km';
        updateFilters();
    });
    document.getElementById('hargaRange').addEventListener('input', function() {
        document.getElementById('hargaLabel').innerText = 'Rp ' + new Intl.NumberFormat('id-ID').format(this.value);
        updateFilters();
    });
    document.getElementById('searchNama').addEventListener('keyup', updateFilters);
    document.querySelectorAll('.filter-check').forEach(function(el) {
        el.addEventListener('change', updateFilters);
    });
    document.querySelectorAll('#starFilter i').forEach(function(star) {
        star.addEventListener('click', function() {
            currentRatingFilter = parseInt(this.getAttribute('data-star'));
            document.querySelectorAll('#starFilter i').forEach(function(s) {
                parseInt(s.getAttribute('data-star')) <= currentRatingFilter ?
                    s.classList.add('selected') : s.classList.remove('selected');
            });
            updateFilters();
        });
    });
    document.getElementById('resetFilters').addEventListener('click', function() {
        if (routingControl) {
            map.removeControl(routingControl);
            routingControl = null;
        }
        document.getElementById('infoRuteBox').classList.add('d-none');
        document.getElementById('teksKecamatanRute').innerHTML = '';
        document.getElementById('jarakRange').value = 50;
        document.getElementById('jarakLabel').innerText = '50 km';
        document.getElementById('hargaRange').value = 300000;
        document.getElementById('hargaLabel').innerText = 'Rp 300.000';
        document.getElementById('searchNama').value = '';
        currentRatingFilter = 0;
        document.querySelectorAll('#starFilter i').forEach(function(s) {
            s.classList.remove('selected');
        });
        document.querySelectorAll('.filter-check').forEach(function(el) {
            el.checked = false;
        });
        document.getElementById('filterKecamatan').value = '';
        Object.keys(kecamatanLayerMap).forEach(function(n) {
            kecamatanLayerMap[n].setStyle({
                fillOpacity: 0.07,
                weight: 1.5
            });
        });
        if (userLat) map.setView([userLat, userLng], 13);
        updateFilters();
    });

    // TIDAK ada updateFilters() di sini — geolocation callback yang akan trigger pertama kali
</script>
<?= $this->endSection(); ?>