const express = require('express');
const { Pool } = require('pg');
const cors = require('cors');
const multer = require('multer');
const path = require('path');
const fs = require('fs');
require('dotenv').config();

const app = express();
app.use(cors());
app.use(express.json());

const uploadsDir = path.join(__dirname, 'uploads');
if (!fs.existsSync(uploadsDir)) fs.mkdirSync(uploadsDir);
app.use('/uploads', express.static(uploadsDir));

const storage = multer.diskStorage({
  destination: (req, file, cb) => cb(null, uploadsDir),
  filename: (req, file, cb) => {
    const unique = Date.now() + '-' + Math.round(Math.random() * 1e9);
    cb(null, unique + path.extname(file.originalname));
  },
});
const upload = multer({
  storage,
  limits: { fileSize: 5 * 1024 * 1024 },
  fileFilter: (req, file, cb) => {
    const allowed = /jpeg|jpg|png|webp/;
    const ok = allowed.test(path.extname(file.originalname).toLowerCase());
    ok ? cb(null, true) : cb(new Error('Hanya file gambar yang diizinkan'));
  },
});

const pool = new Pool({
  user: 'postgres',
  host: 'localhost',
  database: 'sig_padel',
  password: '12345678910', // <-- ganti password kamu
  port: 5432,
});

const SERVER_URL = process.env.SERVER_URL || 'http://10.192.218.40:3000';

// Helper: parse fasilitas dari body (dikirim sebagai JSON string dari Flutter)
function parseFasilitas(raw) {
  if (!raw) return [];
  try {
    const parsed = JSON.parse(raw);
    return Array.isArray(parsed) ? parsed : [];
  } catch (e) {
    console.log('parse error:', e.message); 
    return [];
  }
}

// GET semua lapangan
app.get('/api/lapangan', async (req, res) => {
  try {
    const { rating_min, harga_max } = req.query;
    let query = 'SELECT * FROM lapangan_padel WHERE 1=1';
    const params = [];
    if (rating_min) { params.push(parseFloat(rating_min)); query += ` AND rating >= $${params.length}`; }
    if (harga_max) { params.push(parseInt(harga_max)); query += ` AND harga_min <= $${params.length}`; }
    query += ' ORDER BY rating DESC';
    const result = await pool.query(query, params);
    res.json(result.rows);
  } catch (err) {
    console.error('GET error:', err);
    res.status(500).json({ error: err.message });
  }
});

// GET by ID
app.get('/api/lapangan/:id', async (req, res) => {
  try {
    const result = await pool.query('SELECT * FROM lapangan_padel WHERE id = $1', [req.params.id]);
    if (result.rows.length === 0) return res.status(404).json({ error: 'Tidak ditemukan' });
    res.json(result.rows[0]);
  } catch (err) {
    res.status(500).json({ error: err.message });
  }
});

// POST tambah lapangan
app.post('/api/lapangan', upload.single('foto'), async (req, res) => {
  try {
    console.log('BODY RECEIVED:', req.body); // tambah ini
    console.log('FASILITAS RAW:', req.body.fasilitas); // tambah ini
    const { nama, alamat, latitude, longitude, rating, harga_min, harga_max, jam_buka, jam_tutup, fasilitas } = req.body;
    if (!nama || !alamat || !latitude || !longitude) {
      return res.status(400).json({ error: 'Field nama, alamat, latitude, longitude wajib diisi' });
    }
    const foto_url = req.file ? `/uploads/${req.file.filename}` : null;
    const fasilitasArr = parseFasilitas(fasilitas);

    const result = await pool.query(
      `INSERT INTO lapangan_padel (nama, alamat, latitude, longitude, rating, harga_min, harga_max, jam_buka, jam_tutup, foto_url, fasilitas)
       VALUES ($1,$2,$3,$4,$5,$6,$7,$8,$9,$10,$11) RETURNING *`,
      [nama, alamat, parseFloat(latitude), parseFloat(longitude),
       parseFloat(rating)||0, parseInt(harga_min)||0, parseInt(harga_max)||0,
       jam_buka||'', jam_tutup||'', foto_url, fasilitasArr]
    );
    res.status(201).json(result.rows[0]);
  } catch (err) {
    console.error('POST error:', err);
    res.status(500).json({ error: err.message });
  }
});

// PUT update lapangan
app.put('/api/lapangan/:id', upload.single('foto'), async (req, res) => {
  try {
    const { id } = req.params;
    const { nama, alamat, latitude, longitude, rating, harga_min, harga_max, jam_buka, jam_tutup, fasilitas } = req.body;

    const existing = await pool.query('SELECT foto_url FROM lapangan_padel WHERE id = $1', [id]);
    if (existing.rows.length === 0) return res.status(404).json({ error: 'Tidak ditemukan' });

    let foto_url = existing.rows[0].foto_url;
    if (req.file) {
      const oldUrl = existing.rows[0].foto_url;
      if (oldUrl) {
        const oldFilename = oldUrl.split('/uploads/')[1];
        if (oldFilename) {
          const oldPath = path.join(uploadsDir, oldFilename);
          if (fs.existsSync(oldPath)) fs.unlinkSync(oldPath);
        }
      }
      const foto_url = req.file ? `/uploads/${req.file.filename}` : null;
    }

    const fasilitasArr = parseFasilitas(fasilitas);

    const result = await pool.query(
      `UPDATE lapangan_padel SET
        nama=$1, alamat=$2, latitude=$3, longitude=$4,
        rating=$5, harga_min=$6, harga_max=$7,
        jam_buka=$8, jam_tutup=$9, foto_url=$10, fasilitas=$11
       WHERE id=$12 RETURNING *`,
      [nama, alamat, parseFloat(latitude), parseFloat(longitude),
       parseFloat(rating)||0, parseInt(harga_min)||0, parseInt(harga_max)||0,
       jam_buka||'', jam_tutup||'', foto_url, fasilitasArr, id]
    );
    res.json(result.rows[0]);
  } catch (err) {
    console.error('PUT error:', err);
    res.status(500).json({ error: err.message });
  }
});

// DELETE lapangan
app.delete('/api/lapangan/:id', async (req, res) => {
  try {
    const { id } = req.params;
    const existing = await pool.query('SELECT foto_url FROM lapangan_padel WHERE id = $1', [id]);
    if (existing.rows.length > 0 && existing.rows[0].foto_url) {
      const oldFilename = existing.rows[0].foto_url.split('/uploads/')[1];
      if (oldFilename) {
        const oldPath = path.join(uploadsDir, oldFilename);
        if (fs.existsSync(oldPath)) fs.unlinkSync(oldPath);
      }
    }
    await pool.query('DELETE FROM lapangan_padel WHERE id = $1', [id]);
    res.json({ message: 'Berhasil dihapus' });
  } catch (err) {
    console.error('DELETE error:', err);
    res.status(500).json({ error: err.message });
  }
});

const PORT = process.env.PORT || 3000;
app.listen(PORT, () => {
  console.log(`✅ API berjalan di port ${PORT}`);
  console.log(`🌐 Server URL: ${SERVER_URL}`);
});