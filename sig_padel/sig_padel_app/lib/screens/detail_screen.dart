import 'package:flutter/material.dart';
import '../models/lapangan.dart';
import '../services/api_service.dart';
import 'edit_lapangan_screen.dart';

class DetailScreen extends StatefulWidget {
  final Lapangan lapangan;
  const DetailScreen({super.key, required this.lapangan});

  @override
  State<DetailScreen> createState() => _DetailScreenState();
}

class _DetailScreenState extends State<DetailScreen> {
  late Lapangan _lapangan;

  @override
  void initState() {
    super.initState();
    _lapangan = widget.lapangan;
  }

  Future<void> _confirmDelete() async {
    final confirm = await showDialog<bool>(
      context: context,
      builder: (_) => AlertDialog(
        backgroundColor: const Color(0xFF161B22),
        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(16)),
        title: const Text('Hapus Lapangan?',
          style: TextStyle(color: Colors.white, fontWeight: FontWeight.w700)),
        content: Text(
          'Data "${_lapangan.nama}" akan dihapus permanen dan tidak bisa dikembalikan.',
          style: TextStyle(color: Colors.white.withOpacity(0.7), height: 1.5),
        ),
        actions: [
          TextButton(
            onPressed: () => Navigator.pop(context, false),
            child: const Text('Batal', style: TextStyle(color: Colors.white54)),
          ),
          ElevatedButton(
            onPressed: () => Navigator.pop(context, true),
            style: ElevatedButton.styleFrom(
              backgroundColor: Colors.redAccent,
              foregroundColor: Colors.white,
              shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(10)),
            ),
            child: const Text('Hapus', style: TextStyle(fontWeight: FontWeight.w700)),
          ),
        ],
      ),
    );

    if (confirm != true) return;

    try {
      final success = await ApiService.deleteLapangan(_lapangan.id);
      if (!mounted) return;
      if (success) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(
          content: const Row(children: [
            Icon(Icons.check_circle, color: Colors.white, size: 18),
            SizedBox(width: 8),
            Text('Lapangan berhasil dihapus'),
          ]),
          backgroundColor: const Color(0xFF00C896),
          behavior: SnackBarBehavior.floating,
          shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(10)),
        ));
        // Kembali ke home dan refresh
        Navigator.pop(context, 'deleted');
      }
    } catch (e) {
      if (!mounted) return;
      ScaffoldMessenger.of(context).showSnackBar(SnackBar(
        content: Text('Gagal menghapus: $e'),
        backgroundColor: Colors.redAccent,
        behavior: SnackBarBehavior.floating,
        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(10)),
      ));
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: const Color(0xFF0D1117),
      body: CustomScrollView(
        slivers: [
          _buildSliverAppBar(context),
          SliverToBoxAdapter(
            child: Padding(
              padding: const EdgeInsets.all(20),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  _buildHeader(),
                  const SizedBox(height: 20),
                  _buildInfoCards(),
                  const SizedBox(height: 20),
                  _buildMapCoordCard(),
                  const SizedBox(height: 24),
                  _buildActionButtons(),
                  const SizedBox(height: 40),
                ],
              ),
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildSliverAppBar(BuildContext context) {
    return SliverAppBar(
      expandedHeight: 280,
      pinned: true,
      backgroundColor: const Color(0xFF0D1117),
      leading: GestureDetector(
        onTap: () => Navigator.pop(context),
        child: Container(
          margin: const EdgeInsets.all(8),
          decoration: BoxDecoration(color: Colors.black54, borderRadius: BorderRadius.circular(10)),
          child: const Icon(Icons.arrow_back_ios_new, color: Colors.white, size: 18),
        ),
      ),
      actions: [
        // Tombol Edit di AppBar
        GestureDetector(
          onTap: () async {
            final result = await Navigator.push(context,
              MaterialPageRoute(builder: (_) => EditLapanganScreen(lapangan: _lapangan)));
            if (result == true) {
              // Reload data lapangan setelah edit
              final updated = await ApiService.getLapanganById(_lapangan.id);
              if (updated != null && mounted) {
                setState(() => _lapangan = updated);
              }
            }
          },
          child: Container(
            margin: const EdgeInsets.all(8),
            padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 6),
            decoration: BoxDecoration(
              color: const Color(0xFF00C896).withOpacity(0.2),
              borderRadius: BorderRadius.circular(10),
              border: Border.all(color: const Color(0xFF00C896).withOpacity(0.5)),
            ),
            child: const Row(
              mainAxisSize: MainAxisSize.min,
              children: [
                Icon(Icons.edit_rounded, color: Color(0xFF00C896), size: 15),
                SizedBox(width: 4),
                Text('Edit', style: TextStyle(color: Color(0xFF00C896), fontSize: 13, fontWeight: FontWeight.w600)),
              ],
            ),
          ),
        ),
        const SizedBox(width: 4),
      ],
      flexibleSpace: FlexibleSpaceBar(
        background: Stack(
          fit: StackFit.expand,
          children: [
            _lapangan.fotoUrl.isNotEmpty
                ? Image.network(_lapangan.fotoUrl, fit: BoxFit.cover,
                    errorBuilder: (_, __, ___) => _placeholderBg())
                : _placeholderBg(),
            const DecoratedBox(
              decoration: BoxDecoration(
                gradient: LinearGradient(
                  begin: Alignment.topCenter, end: Alignment.bottomCenter,
                  colors: [Colors.transparent, Color(0xFF0D1117)],
                  stops: [0.5, 1.0],
                ),
              ),
            ),
          ],
        ),
      ),
    );
  }

  Widget _placeholderBg() {
    return Container(
      color: const Color(0xFF1C2333),
      child: Center(
        child: Icon(Icons.sports_tennis, size: 80, color: const Color(0xFF00C896).withOpacity(0.2)),
      ),
    );
  }

  Widget _buildHeader() {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Text(_lapangan.nama,
          style: const TextStyle(color: Colors.white, fontSize: 24, fontWeight: FontWeight.w900, height: 1.2)),
        const SizedBox(height: 10),
        Row(children: [
          ...List.generate(5, (i) {
            final full = i < _lapangan.rating.floor();
            final half = !full && i < _lapangan.rating && _lapangan.rating % 1 >= 0.5;
            return Icon(
              full ? Icons.star_rounded : half ? Icons.star_half_rounded : Icons.star_outline_rounded,
              color: const Color(0xFFFFC107), size: 20,
            );
          }),
          const SizedBox(width: 8),
          Text(_lapangan.rating.toStringAsFixed(1),
            style: const TextStyle(color: Color(0xFFFFC107), fontSize: 16, fontWeight: FontWeight.w700)),
          Text(' / 5.0', style: TextStyle(color: Colors.white.withOpacity(0.4), fontSize: 14)),
        ]),
        const SizedBox(height: 12),
        Container(
          padding: const EdgeInsets.all(12),
          decoration: BoxDecoration(color: const Color(0xFF161B22), borderRadius: BorderRadius.circular(12),
            border: Border.all(color: Colors.white.withOpacity(0.06))),
          child: Row(children: [
            Container(
              padding: const EdgeInsets.all(8),
              decoration: BoxDecoration(
                color: const Color(0xFF00C896).withOpacity(0.15), borderRadius: BorderRadius.circular(8)),
              child: const Icon(Icons.location_on, color: Color(0xFF00C896), size: 18),
            ),
            const SizedBox(width: 12),
            Expanded(child: Text(_lapangan.alamat,
              style: TextStyle(color: Colors.white.withOpacity(0.8), fontSize: 13, height: 1.5))),
          ]),
        ),
      ],
    );
  }

  Widget _buildInfoCards() {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        const Text('Informasi Lapangan',
          style: TextStyle(color: Colors.white, fontSize: 16, fontWeight: FontWeight.w700)),
        const SizedBox(height: 12),
        Row(children: [
          Expanded(child: _infoCard(Icons.access_time_rounded, 'Jam Buka', _lapangan.jamBuka, const Color(0xFF00C896))),
          const SizedBox(width: 10),
          Expanded(child: _infoCard(Icons.access_time_filled_rounded, 'Jam Tutup', _lapangan.jamTutup, const Color(0xFF6C63FF))),
        ]),
        const SizedBox(height: 10),
        _priceCard(),
      ],
    );
  }

  Widget _infoCard(IconData icon, String label, String value, Color color) {
    return Container(
      padding: const EdgeInsets.all(14),
      decoration: BoxDecoration(color: const Color(0xFF161B22), borderRadius: BorderRadius.circular(14),
        border: Border.all(color: Colors.white.withOpacity(0.06))),
      child: Column(crossAxisAlignment: CrossAxisAlignment.start, children: [
        Container(padding: const EdgeInsets.all(7),
          decoration: BoxDecoration(color: color.withOpacity(0.15), borderRadius: BorderRadius.circular(8)),
          child: Icon(icon, color: color, size: 18)),
        const SizedBox(height: 10),
        Text(label, style: TextStyle(color: Colors.white.withOpacity(0.4), fontSize: 11)),
        const SizedBox(height: 2),
        Text(value, style: const TextStyle(color: Colors.white, fontSize: 16, fontWeight: FontWeight.w700)),
      ]),
    );
  }

  Widget _priceCard() {
    return Container(
      padding: const EdgeInsets.all(16),
      decoration: BoxDecoration(
        gradient: LinearGradient(colors: [
          const Color(0xFF00C896).withOpacity(0.15),
          const Color(0xFF0D7A5F).withOpacity(0.1),
        ]),
        borderRadius: BorderRadius.circular(14),
        border: Border.all(color: const Color(0xFF00C896).withOpacity(0.3)),
      ),
      child: Row(children: [
        Container(padding: const EdgeInsets.all(10),
          decoration: BoxDecoration(
            color: const Color(0xFF00C896).withOpacity(0.2), borderRadius: BorderRadius.circular(10)),
          child: const Icon(Icons.payments_rounded, color: Color(0xFF00C896), size: 22)),
        const SizedBox(width: 14),
        Column(crossAxisAlignment: CrossAxisAlignment.start, children: [
          Text('Kisaran Harga Sewa', style: TextStyle(color: Colors.white.withOpacity(0.5), fontSize: 12)),
          const SizedBox(height: 2),
          Text(_lapangan.hargaFormatted,
            style: const TextStyle(color: Color(0xFF00C896), fontSize: 17, fontWeight: FontWeight.w800)),
          Text('per jam', style: TextStyle(color: Colors.white.withOpacity(0.3), fontSize: 11)),
        ]),
      ]),
    );
  }

  Widget _buildMapCoordCard() {
    return Container(
      padding: const EdgeInsets.all(16),
      decoration: BoxDecoration(color: const Color(0xFF161B22), borderRadius: BorderRadius.circular(14),
        border: Border.all(color: Colors.white.withOpacity(0.06))),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Row(children: [
            const Icon(Icons.map_outlined, color: Color(0xFF00C896), size: 18),
            const SizedBox(width: 8),
            const Text('Koordinat Lokasi',
              style: TextStyle(color: Colors.white, fontSize: 14, fontWeight: FontWeight.w600)),
          ]),
          const SizedBox(height: 12),
          Row(children: [
            Expanded(child: _coordItem('Latitude', _lapangan.latitude.toStringAsFixed(6))),
            const SizedBox(width: 10),
            Expanded(child: _coordItem('Longitude', _lapangan.longitude.toStringAsFixed(6))),
          ]),
        ],
      ),
    );
  }

  Widget _coordItem(String label, String value) {
    return Container(
      padding: const EdgeInsets.all(10),
      decoration: BoxDecoration(
        color: Colors.white.withOpacity(0.04), borderRadius: BorderRadius.circular(10)),
      child: Column(crossAxisAlignment: CrossAxisAlignment.start, children: [
        Text(label, style: TextStyle(color: Colors.white.withOpacity(0.4), fontSize: 11)),
        const SizedBox(height: 2),
        Text(value, style: const TextStyle(
          color: Colors.white, fontSize: 13, fontWeight: FontWeight.w600, fontFamily: 'monospace')),
      ]),
    );
  }

  // Tombol Edit & Delete di bawah
  Widget _buildActionButtons() {
    return Row(children: [
      Expanded(
        child: OutlinedButton.icon(
          onPressed: () async {
            final result = await Navigator.push(context,
              MaterialPageRoute(builder: (_) => EditLapanganScreen(lapangan: _lapangan)));
            if (result == true) {
              final updated = await ApiService.getLapanganById(_lapangan.id);
              if (updated != null && mounted) setState(() => _lapangan = updated);
            }
          },
          icon: const Icon(Icons.edit_rounded, size: 18),
          label: const Text('Edit', style: TextStyle(fontWeight: FontWeight.w600)),
          style: OutlinedButton.styleFrom(
            foregroundColor: const Color(0xFF00C896),
            side: const BorderSide(color: Color(0xFF00C896), width: 1.5),
            padding: const EdgeInsets.symmetric(vertical: 14),
            shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
          ),
        ),
      ),
      const SizedBox(width: 12),
      Expanded(
        child: ElevatedButton.icon(
          onPressed: _confirmDelete,
          icon: const Icon(Icons.delete_rounded, size: 18),
          label: const Text('Hapus', style: TextStyle(fontWeight: FontWeight.w600)),
          style: ElevatedButton.styleFrom(
            backgroundColor: Colors.redAccent,
            foregroundColor: Colors.white,
            padding: const EdgeInsets.symmetric(vertical: 14),
            shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
            elevation: 0,
          ),
        ),
      ),
    ]);
  }
}