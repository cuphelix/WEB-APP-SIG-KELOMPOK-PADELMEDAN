import 'dart:io';
import 'package:flutter/material.dart';
import 'package:flutter/services.dart';
import 'package:geolocator/geolocator.dart';
import 'package:image_picker/image_picker.dart';
import '../services/api_service.dart';
import 'dart:convert';

class AddLapanganScreen extends StatefulWidget {
  const AddLapanganScreen({super.key});

  @override
  State<AddLapanganScreen> createState() => _AddLapanganScreenState();
}

class _AddLapanganScreenState extends State<AddLapanganScreen> {
  final _formKey = GlobalKey<FormState>();
  final _namaController = TextEditingController();
  final _alamatController = TextEditingController();
  final _latController = TextEditingController();
  final _lngController = TextEditingController();
  final _hargaMinController = TextEditingController();
  final _hargaMaxController = TextEditingController();

  double _rating = 3.0;
  TimeOfDay _jamBuka = const TimeOfDay(hour: 7, minute: 0);
  TimeOfDay _jamTutup = const TimeOfDay(hour: 22, minute: 0);

  bool _isLoading = false;
  bool _isLoadingGps = false;
  File? _fotoFile;

  // ─── Fasilitas ──────────────────────────────────────────────────────────────
  final List<String> _fasilitasOptions = [
    'AC Indoor',
    'WIFI',
    'Kantin/Cafe',
    'Parkir Luas',
    'Musholla',
  ];
  final Set<String> _selectedFasilitas = {};

  @override
  void dispose() {
    _namaController.dispose();
    _alamatController.dispose();
    _latController.dispose();
    _lngController.dispose();
    _hargaMinController.dispose();
    _hargaMaxController.dispose();
    super.dispose();
  }

  // ─── Ambil GPS ─────────────────────────────────────────────────────────────
  Future<void> _getCurrentLocation() async {
    setState(() => _isLoadingGps = true);
    try {
      bool serviceEnabled = await Geolocator.isLocationServiceEnabled();
      if (!serviceEnabled) {
        _showSnack('GPS tidak aktif, nyalakan GPS terlebih dahulu',
            isError: true);
        return;
      }

      LocationPermission permission = await Geolocator.checkPermission();
      if (permission == LocationPermission.denied) {
        permission = await Geolocator.requestPermission();
        if (permission == LocationPermission.denied) {
          _showSnack('Izin lokasi ditolak', isError: true);
          return;
        }
      }
      if (permission == LocationPermission.deniedForever) {
        _showSnack('Izin lokasi ditolak permanen, buka Settings',
            isError: true);
        return;
      }

      final pos = await Geolocator.getCurrentPosition(
        desiredAccuracy: LocationAccuracy.high,
      );

      setState(() {
        _latController.text = pos.latitude.toStringAsFixed(7);
        _lngController.text = pos.longitude.toStringAsFixed(7);
      });

      _showSnack('Koordinat berhasil didapat!');
    } catch (e) {
      _showSnack('Gagal mendapat lokasi: $e', isError: true);
    } finally {
      setState(() => _isLoadingGps = false);
    }
  }

  // ─── Pilih Foto ─────────────────────────────────────────────────────────────
  Future<void> _pickFoto(ImageSource source) async {
    try {
      final picker = ImagePicker();
      final picked = await picker.pickImage(
        source: source,
        imageQuality: 80,
        maxWidth: 1280,
      );
      if (picked != null) {
        setState(() => _fotoFile = File(picked.path));
      }
    } catch (e) {
      _showSnack('Gagal memilih foto: $e', isError: true);
    }
  }

  void _showFotoOptions() {
    showModalBottomSheet(
      context: context,
      backgroundColor: const Color(0xFF161B22),
      shape: const RoundedRectangleBorder(
        borderRadius: BorderRadius.vertical(top: Radius.circular(20)),
      ),
      builder: (_) => SafeArea(
        child: Padding(
          padding: const EdgeInsets.all(20),
          child: Column(
            mainAxisSize: MainAxisSize.min,
            children: [
              Container(
                width: 40,
                height: 4,
                decoration: BoxDecoration(
                  color: Colors.white24,
                  borderRadius: BorderRadius.circular(2),
                ),
              ),
              const SizedBox(height: 20),
              const Text(
                'Pilih Foto Lapangan',
                style: TextStyle(
                  color: Colors.white,
                  fontSize: 16,
                  fontWeight: FontWeight.w700,
                ),
              ),
              const SizedBox(height: 20),
              Row(
                children: [
                  Expanded(
                    child: _photoOption(
                      icon: Icons.camera_alt_rounded,
                      label: 'Kamera',
                      onTap: () {
                        Navigator.pop(context);
                        _pickFoto(ImageSource.camera);
                      },
                    ),
                  ),
                  const SizedBox(width: 12),
                  Expanded(
                    child: _photoOption(
                      icon: Icons.photo_library_rounded,
                      label: 'Galeri',
                      onTap: () {
                        Navigator.pop(context);
                        _pickFoto(ImageSource.gallery);
                      },
                    ),
                  ),
                ],
              ),
              const SizedBox(height: 8),
            ],
          ),
        ),
      ),
    );
  }

  Widget _photoOption({
    required IconData icon,
    required String label,
    required VoidCallback onTap,
  }) {
    return GestureDetector(
      onTap: onTap,
      child: Container(
        padding: const EdgeInsets.symmetric(vertical: 20),
        decoration: BoxDecoration(
          color: const Color(0xFF00C896).withOpacity(0.1),
          borderRadius: BorderRadius.circular(14),
          border: Border.all(color: const Color(0xFF00C896).withOpacity(0.3)),
        ),
        child: Column(
          children: [
            Icon(icon, color: const Color(0xFF00C896), size: 32),
            const SizedBox(height: 8),
            Text(label,
                style: const TextStyle(color: Colors.white70, fontSize: 13)),
          ],
        ),
      ),
    );
  }

  String _formatTime(TimeOfDay t) {
    return '${t.hour.toString().padLeft(2, '0')}:${t.minute.toString().padLeft(2, '0')}';
  }

  Future<void> _pickTime(bool isBuka) async {
    final picked = await showTimePicker(
      context: context,
      initialTime: isBuka ? _jamBuka : _jamTutup,
      builder: (context, child) => Theme(
        data: ThemeData.dark().copyWith(
          colorScheme: const ColorScheme.dark(
            primary: Color(0xFF00C896),
            surface: Color(0xFF161B22),
          ),
        ),
        child: child!,
      ),
    );
    if (picked != null) {
      setState(() => isBuka ? _jamBuka = picked : _jamTutup = picked);
    }
  }

  // ─── Fasilitas Icon Helper ──────────────────────────────────────────────────
  IconData _fasilitasIcon(String fasilitas) {
    switch (fasilitas) {
      case 'AC Indoor':
        return Icons.ac_unit;
      case 'WIFI':
        return Icons.wifi;
      case 'Kantin/Cafe':
        return Icons.restaurant;
      case 'Parkir Luas':
        return Icons.local_parking;
      case 'Musholla':
        return Icons.mosque;
      default:
        return Icons.check;
    }
  }

  Future<void> _submit() async {
    if (!_formKey.currentState!.validate()) return;
    setState(() => _isLoading = true);
    print('Selected fasilitas: $_selectedFasilitas');
    print('Fasilitas encoded: ${jsonEncode(_selectedFasilitas.toList())}');
    try {
      final fields = {
        'nama': _namaController.text.trim(),
        'alamat': _alamatController.text.trim(),
        'latitude': _latController.text.trim(),
        'longitude': _lngController.text.trim(),
        'rating': _rating.toStringAsFixed(1),
        'harga_min': _hargaMinController.text.trim(),
        'harga_max': _hargaMaxController.text.trim(),
        'jam_buka': _formatTime(_jamBuka),
        'jam_tutup': _formatTime(_jamTutup),
        'fasilitas': jsonEncode(_selectedFasilitas.toList()),
      };

      final success = await ApiService.addLapangan(fields, fotoFile: _fotoFile);

      if (!mounted) return;
      if (success) {
        _showSnack('Lapangan berhasil ditambahkan!');
        await Future.delayed(const Duration(milliseconds: 800));
        if (mounted) Navigator.pop(context, true);
      }
    } catch (e) {
      _showSnack('$e', isError: true);
    } finally {
      if (mounted) setState(() => _isLoading = false);
    }
  }

  void _showSnack(String msg, {bool isError = false}) {
    if (!mounted) return;
    ScaffoldMessenger.of(context).showSnackBar(
      SnackBar(
        content: Row(children: [
          Icon(
            isError ? Icons.error_outline : Icons.check_circle,
            color: Colors.white,
            size: 18,
          ),
          const SizedBox(width: 8),
          Expanded(child: Text(msg, style: const TextStyle(fontSize: 13))),
        ]),
        backgroundColor: isError ? Colors.redAccent : const Color(0xFF00C896),
        behavior: SnackBarBehavior.floating,
        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(10)),
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: const Color(0xFF0D1117),
      appBar: AppBar(
        backgroundColor: const Color(0xFF0D1117),
        surfaceTintColor: Colors.transparent,
        leading: GestureDetector(
          onTap: () => Navigator.pop(context),
          child: Container(
            margin: const EdgeInsets.all(8),
            decoration: BoxDecoration(
              color: Colors.white.withOpacity(0.05),
              borderRadius: BorderRadius.circular(10),
            ),
            child: const Icon(Icons.arrow_back_ios_new,
                color: Colors.white, size: 18),
          ),
        ),
        title: const Text(
          'Tambah Lapangan',
          style: TextStyle(
              color: Colors.white, fontWeight: FontWeight.w700, fontSize: 18),
        ),
      ),
      body: Form(
        key: _formKey,
        child: ListView(
          padding: const EdgeInsets.all(20),
          children: [
            // ── FOTO ────────────────────────────────────────────────────────
            _sectionLabel('Foto Lapangan'),
            const SizedBox(height: 10),
            GestureDetector(
              onTap: _showFotoOptions,
              child: Container(
                height: 180,
                decoration: BoxDecoration(
                  color: const Color(0xFF161B22),
                  borderRadius: BorderRadius.circular(14),
                  border: Border.all(
                    color: _fotoFile != null
                        ? const Color(0xFF00C896).withOpacity(0.5)
                        : Colors.white.withOpacity(0.08),
                    width: _fotoFile != null ? 1.5 : 1,
                  ),
                ),
                child: _fotoFile != null
                    ? ClipRRect(
                        borderRadius: BorderRadius.circular(13),
                        child: Stack(
                          fit: StackFit.expand,
                          children: [
                            Image.file(_fotoFile!, fit: BoxFit.cover),
                            Positioned(
                              top: 8,
                              right: 8,
                              child: GestureDetector(
                                onTap: () => setState(() => _fotoFile = null),
                                child: Container(
                                  padding: const EdgeInsets.all(6),
                                  decoration: BoxDecoration(
                                    color: Colors.black87,
                                    borderRadius: BorderRadius.circular(8),
                                  ),
                                  child: const Icon(Icons.close,
                                      color: Colors.white, size: 16),
                                ),
                              ),
                            ),
                            Positioned(
                              bottom: 8,
                              right: 8,
                              child: GestureDetector(
                                onTap: _showFotoOptions,
                                child: Container(
                                  padding: const EdgeInsets.symmetric(
                                      horizontal: 10, vertical: 6),
                                  decoration: BoxDecoration(
                                    color: Colors.black87,
                                    borderRadius: BorderRadius.circular(8),
                                  ),
                                  child: const Row(
                                    mainAxisSize: MainAxisSize.min,
                                    children: [
                                      Icon(Icons.edit,
                                          color: Colors.white, size: 13),
                                      SizedBox(width: 4),
                                      Text('Ganti',
                                          style: TextStyle(
                                              color: Colors.white,
                                              fontSize: 12)),
                                    ],
                                  ),
                                ),
                              ),
                            ),
                          ],
                        ),
                      )
                    : Column(
                        mainAxisAlignment: MainAxisAlignment.center,
                        children: [
                          Container(
                            padding: const EdgeInsets.all(14),
                            decoration: BoxDecoration(
                              color: const Color(0xFF00C896).withOpacity(0.1),
                              shape: BoxShape.circle,
                            ),
                            child: const Icon(Icons.add_a_photo_rounded,
                                color: Color(0xFF00C896), size: 30),
                          ),
                          const SizedBox(height: 10),
                          const Text('Tap untuk tambah foto',
                              style: TextStyle(
                                  color: Colors.white54, fontSize: 13)),
                          const SizedBox(height: 4),
                          Text('Kamera atau Galeri',
                              style: TextStyle(
                                  color: Colors.white.withOpacity(0.25),
                                  fontSize: 11)),
                        ],
                      ),
              ),
            ),

            const SizedBox(height: 20),

            // ── INFO DASAR ──────────────────────────────────────────────────
            _sectionLabel('Informasi Dasar'),
            const SizedBox(height: 10),
            _buildField(
              controller: _namaController,
              label: 'Nama Lapangan',
              icon: Icons.sports_tennis,
              hint: 'Contoh: Smash Padel Center',
              validator: (v) =>
                  v == null || v.trim().isEmpty ? 'Wajib diisi' : null,
            ),
            const SizedBox(height: 12),
            _buildField(
              controller: _alamatController,
              label: 'Alamat Lengkap',
              icon: Icons.location_on,
              hint: 'Jl. ..., Kelurahan, Medan',
              maxLines: 2,
              validator: (v) =>
                  v == null || v.trim().isEmpty ? 'Wajib diisi' : null,
            ),

            const SizedBox(height: 20),

            // ── KOORDINAT GPS ────────────────────────────────────────────────
            _sectionLabel('Koordinat GPS'),
            const SizedBox(height: 10),

            SizedBox(
              width: double.infinity,
              child: OutlinedButton.icon(
                onPressed: _isLoadingGps ? null : _getCurrentLocation,
                icon: _isLoadingGps
                    ? const SizedBox(
                        width: 16,
                        height: 16,
                        child: CircularProgressIndicator(
                          color: Color(0xFF00C896),
                          strokeWidth: 2,
                        ),
                      )
                    : const Icon(Icons.my_location, size: 18),
                label: Text(_isLoadingGps
                    ? 'Mendapatkan lokasi...'
                    : 'Ambil Lokasi Sekarang (GPS)'),
                style: OutlinedButton.styleFrom(
                  foregroundColor: const Color(0xFF00C896),
                  side: const BorderSide(color: Color(0xFF00C896), width: 1.5),
                  padding: const EdgeInsets.symmetric(vertical: 14),
                  shape: RoundedRectangleBorder(
                      borderRadius: BorderRadius.circular(12)),
                ),
              ),
            ),

            const SizedBox(height: 10),
            Row(
              children: [
                Expanded(
                  child: _buildField(
                    controller: _latController,
                    label: 'Latitude',
                    icon: Icons.south_america,
                    hint: '3.5952...',
                    keyboardType: const TextInputType.numberWithOptions(
                        decimal: true, signed: true),
                    inputFormatters: [
                      FilteringTextInputFormatter.allow(RegExp(r'[-0-9.]'))
                    ],
                    validator: (v) {
                      if (v == null || v.isEmpty) return 'Wajib';
                      if (double.tryParse(v) == null) return 'Tidak valid';
                      return null;
                    },
                  ),
                ),
                const SizedBox(width: 12),
                Expanded(
                  child: _buildField(
                    controller: _lngController,
                    label: 'Longitude',
                    icon: Icons.threesixty,
                    hint: '98.6722...',
                    keyboardType: const TextInputType.numberWithOptions(
                        decimal: true, signed: true),
                    inputFormatters: [
                      FilteringTextInputFormatter.allow(RegExp(r'[-0-9.]'))
                    ],
                    validator: (v) {
                      if (v == null || v.isEmpty) return 'Wajib';
                      if (double.tryParse(v) == null) return 'Tidak valid';
                      return null;
                    },
                  ),
                ),
              ],
            ),

            Container(
              margin: const EdgeInsets.only(top: 8),
              padding: const EdgeInsets.all(10),
              decoration: BoxDecoration(
                color: const Color(0xFF00C896).withOpacity(0.07),
                borderRadius: BorderRadius.circular(10),
                border:
                    Border.all(color: const Color(0xFF00C896).withOpacity(0.2)),
              ),
              child: Row(
                children: [
                  const Icon(Icons.lightbulb_outline,
                      color: Color(0xFF00C896), size: 14),
                  const SizedBox(width: 8),
                  Expanded(
                    child: Text(
                      'Klik tombol GPS di atas untuk isi otomatis, atau isi manual dari Google Maps',
                      style: TextStyle(
                          color: Colors.white.withOpacity(0.5),
                          fontSize: 11,
                          height: 1.4),
                    ),
                  ),
                ],
              ),
            ),

            const SizedBox(height: 20),

            // ── JAM OPERASIONAL ──────────────────────────────────────────────
            _sectionLabel('Jam Operasional'),
            const SizedBox(height: 10),
            Row(
              children: [
                Expanded(child: _buildTimePicker('Jam Buka', _jamBuka, true)),
                const SizedBox(width: 12),
                Expanded(
                    child: _buildTimePicker('Jam Tutup', _jamTutup, false)),
              ],
            ),

            const SizedBox(height: 20),

            // ── HARGA ────────────────────────────────────────────────────────
            _sectionLabel('Harga Sewa (per jam)'),
            const SizedBox(height: 10),
            Row(
              children: [
                Expanded(
                  child: _buildField(
                    controller: _hargaMinController,
                    label: 'Harga Min',
                    icon: Icons.payments,
                    hint: '80000',
                    prefix: 'Rp ',
                    keyboardType: TextInputType.number,
                    inputFormatters: [FilteringTextInputFormatter.digitsOnly],
                    validator: (v) {
                      if (v == null || v.isEmpty) return 'Wajib';
                      if (int.tryParse(v) == null) return 'Tidak valid';
                      return null;
                    },
                  ),
                ),
                const SizedBox(width: 12),
                Expanded(
                  child: _buildField(
                    controller: _hargaMaxController,
                    label: 'Harga Maks',
                    icon: Icons.payments,
                    hint: '150000',
                    prefix: 'Rp ',
                    keyboardType: TextInputType.number,
                    inputFormatters: [FilteringTextInputFormatter.digitsOnly],
                    validator: (v) {
                      if (v == null || v.isEmpty) return 'Wajib';
                      if (int.tryParse(v) == null) return 'Tidak valid';
                      return null;
                    },
                  ),
                ),
              ],
            ),

            const SizedBox(height: 20),

            // ── RATING ──────────────────────────────────────────────────────
            _sectionLabel('Rating Lapangan'),
            const SizedBox(height: 10),
            Container(
              padding: const EdgeInsets.all(16),
              decoration: BoxDecoration(
                color: const Color(0xFF161B22),
                borderRadius: BorderRadius.circular(14),
                border: Border.all(color: Colors.white.withOpacity(0.06)),
              ),
              child: Column(
                children: [
                  Row(
                    mainAxisAlignment: MainAxisAlignment.center,
                    children: List.generate(
                        5,
                        (i) => GestureDetector(
                              onTap: () =>
                                  setState(() => _rating = (i + 1).toDouble()),
                              child: Padding(
                                padding:
                                    const EdgeInsets.symmetric(horizontal: 4),
                                child: Icon(
                                  i < _rating
                                      ? Icons.star_rounded
                                      : Icons.star_outline_rounded,
                                  color: i < _rating
                                      ? const Color(0xFFFFC107)
                                      : Colors.white24,
                                  size: 38,
                                ),
                              ),
                            )),
                  ),
                  const SizedBox(height: 6),
                  Text(
                    _rating.toStringAsFixed(1),
                    style: const TextStyle(
                      color: Color(0xFFFFC107),
                      fontSize: 20,
                      fontWeight: FontWeight.w800,
                    ),
                  ),
                  SliderTheme(
                    data: SliderTheme.of(context).copyWith(
                      activeTrackColor: const Color(0xFFFFC107),
                      inactiveTrackColor: Colors.white12,
                      thumbColor: const Color(0xFFFFC107),
                      overlayColor: const Color(0xFFFFC107).withOpacity(0.2),
                    ),
                    child: Slider(
                      value: _rating,
                      min: 1.0,
                      max: 5.0,
                      divisions: 8,
                      onChanged: (v) => setState(() => _rating = v),
                    ),
                  ),
                ],
              ),
            ),

            const SizedBox(height: 20),

            // ── FASILITAS ────────────────────────────────────────────────────
            _sectionLabel('Fasilitas'),
            const SizedBox(height: 10),
            Container(
              padding: const EdgeInsets.all(16),
              decoration: BoxDecoration(
                color: const Color(0xFF161B22),
                borderRadius: BorderRadius.circular(14),
                border: Border.all(color: Colors.white.withOpacity(0.06)),
              ),
              child: Wrap(
                spacing: 10,
                runSpacing: 10,
                children: _fasilitasOptions.map((item) {
                  final selected = _selectedFasilitas.contains(item);
                  return GestureDetector(
                    onTap: () => setState(() => selected
                        ? _selectedFasilitas.remove(item)
                        : _selectedFasilitas.add(item)),
                    child: AnimatedContainer(
                      duration: const Duration(milliseconds: 200),
                      padding: const EdgeInsets.symmetric(
                          horizontal: 14, vertical: 10),
                      decoration: BoxDecoration(
                        color: selected
                            ? const Color(0xFF00C896).withOpacity(0.15)
                            : Colors.white.withOpacity(0.04),
                        borderRadius: BorderRadius.circular(10),
                        border: Border.all(
                          color: selected
                              ? const Color(0xFF00C896).withOpacity(0.7)
                              : Colors.white.withOpacity(0.1),
                          width: selected ? 1.5 : 1,
                        ),
                      ),
                      child: Row(
                        mainAxisSize: MainAxisSize.min,
                        children: [
                          Icon(
                            _fasilitasIcon(item),
                            color: selected
                                ? const Color(0xFF00C896)
                                : Colors.white38,
                            size: 16,
                          ),
                          const SizedBox(width: 6),
                          Text(
                            item,
                            style: TextStyle(
                              color: selected
                                  ? const Color(0xFF00C896)
                                  : Colors.white54,
                              fontSize: 13,
                              fontWeight: selected
                                  ? FontWeight.w600
                                  : FontWeight.w400,
                            ),
                          ),
                          if (selected) ...[
                            const SizedBox(width: 6),
                            const Icon(Icons.check_circle,
                                color: Color(0xFF00C896), size: 14),
                          ],
                        ],
                      ),
                    ),
                  );
                }).toList(),
              ),
            ),

            const SizedBox(height: 32),

            // ── TOMBOL SIMPAN ────────────────────────────────────────────────
            SizedBox(
              width: double.infinity,
              height: 52,
              child: ElevatedButton(
                onPressed: _isLoading ? null : _submit,
                style: ElevatedButton.styleFrom(
                  backgroundColor: const Color(0xFF00C896),
                  foregroundColor: Colors.white,
                  disabledBackgroundColor:
                      const Color(0xFF00C896).withOpacity(0.4),
                  shape: RoundedRectangleBorder(
                      borderRadius: BorderRadius.circular(14)),
                  elevation: 0,
                ),
                child: _isLoading
                    ? const SizedBox(
                        width: 22,
                        height: 22,
                        child: CircularProgressIndicator(
                            color: Colors.white, strokeWidth: 2.5),
                      )
                    : const Row(
                        mainAxisAlignment: MainAxisAlignment.center,
                        children: [
                          Icon(Icons.add_location_alt, size: 20),
                          SizedBox(width: 8),
                          Text('Simpan Lapangan',
                              style: TextStyle(
                                  fontSize: 16, fontWeight: FontWeight.w700)),
                        ],
                      ),
              ),
            ),
            const SizedBox(height: 30),
          ],
        ),
      ),
    );
  }

  Widget _sectionLabel(String text) {
    return Row(
      children: [
        Container(
          width: 3,
          height: 16,
          decoration: BoxDecoration(
            color: const Color(0xFF00C896),
            borderRadius: BorderRadius.circular(2),
          ),
        ),
        const SizedBox(width: 8),
        Text(
          text,
          style: const TextStyle(
            color: Colors.white,
            fontSize: 14,
            fontWeight: FontWeight.w700,
            letterSpacing: 0.3,
          ),
        ),
      ],
    );
  }

  Widget _buildField({
    required TextEditingController controller,
    required String label,
    required IconData icon,
    String? hint,
    String? prefix,
    int maxLines = 1,
    TextInputType? keyboardType,
    List<TextInputFormatter>? inputFormatters,
    String? Function(String?)? validator,
  }) {
    return TextFormField(
      controller: controller,
      style: const TextStyle(color: Colors.white, fontSize: 14),
      maxLines: maxLines,
      keyboardType: keyboardType,
      inputFormatters: inputFormatters,
      validator: validator,
      decoration: InputDecoration(
        labelText: label,
        hintText: hint,
        prefixText: prefix,
        prefixStyle:
            TextStyle(color: Colors.white.withOpacity(0.5), fontSize: 14),
        labelStyle:
            TextStyle(color: Colors.white.withOpacity(0.5), fontSize: 13),
        hintStyle:
            TextStyle(color: Colors.white.withOpacity(0.25), fontSize: 13),
        prefixIcon: Icon(icon, color: const Color(0xFF00C896), size: 18),
        filled: true,
        fillColor: const Color(0xFF161B22),
        border: OutlineInputBorder(
          borderRadius: BorderRadius.circular(12),
          borderSide: BorderSide(color: Colors.white.withOpacity(0.06)),
        ),
        enabledBorder: OutlineInputBorder(
          borderRadius: BorderRadius.circular(12),
          borderSide: BorderSide(color: Colors.white.withOpacity(0.06)),
        ),
        focusedBorder: OutlineInputBorder(
          borderRadius: BorderRadius.circular(12),
          borderSide: const BorderSide(color: Color(0xFF00C896), width: 1.5),
        ),
        errorBorder: OutlineInputBorder(
          borderRadius: BorderRadius.circular(12),
          borderSide: const BorderSide(color: Colors.redAccent),
        ),
        focusedErrorBorder: OutlineInputBorder(
          borderRadius: BorderRadius.circular(12),
          borderSide: const BorderSide(color: Colors.redAccent, width: 1.5),
        ),
        errorStyle: const TextStyle(color: Colors.redAccent, fontSize: 11),
        contentPadding:
            const EdgeInsets.symmetric(horizontal: 14, vertical: 14),
      ),
    );
  }

  Widget _buildTimePicker(String label, TimeOfDay time, bool isBuka) {
    return GestureDetector(
      onTap: () => _pickTime(isBuka),
      child: Container(
        padding: const EdgeInsets.symmetric(horizontal: 14, vertical: 14),
        decoration: BoxDecoration(
          color: const Color(0xFF161B22),
          borderRadius: BorderRadius.circular(12),
          border: Border.all(color: Colors.white.withOpacity(0.06)),
        ),
        child: Row(
          children: [
            Icon(
              isBuka ? Icons.wb_sunny : Icons.nights_stay,
              color: const Color(0xFF00C896),
              size: 18,
            ),
            const SizedBox(width: 10),
            Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(label,
                    style: TextStyle(
                        color: Colors.white.withOpacity(0.4), fontSize: 11)),
                Text(_formatTime(time),
                    style: const TextStyle(
                        color: Colors.white,
                        fontSize: 15,
                        fontWeight: FontWeight.w700)),
              ],
            ),
          ],
        ),
      ),
    );
  }
}