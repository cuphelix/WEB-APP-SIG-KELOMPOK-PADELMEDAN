class Lapangan {
  final int id;
  final String nama;
  final String alamat;
  final double latitude;
  final double longitude;
  final double rating;
  final int hargaMin;
  final int hargaMax;
  final String jamBuka;
  final String jamTutup;
  final String fotoUrl;
  final List<String> fasilitas;

  Lapangan({
    required this.id,
    required this.nama,
    required this.alamat,
    required this.latitude,
    required this.longitude,
    required this.rating,
    required this.hargaMin,
    required this.hargaMax,
    required this.jamBuka,
    required this.jamTutup,
    required this.fotoUrl,
    required this.fasilitas,
  });

  factory Lapangan.fromJson(Map<String, dynamic> json) {
    List<String> parseFasilitas(dynamic raw) {
      if (raw == null) return [];
      if (raw is List) return raw.map((e) => e.toString()).toList();
      if (raw is String) {
        if (raw == '{}' || raw.isEmpty) return [];
        return raw
            .replaceAll('{', '')
            .replaceAll('}', '')
            .split(',')
            .map((e) => e.trim().replaceAll('"', ''))
            .where((e) => e.isNotEmpty)
            .toList();
      }
      return [];
    }

    return Lapangan(
      id: json['id'] is int ? json['id'] : int.parse(json['id'].toString()),
      nama: json['nama'] ?? '',
      alamat: json['alamat'] ?? '',
      latitude: double.parse(json['latitude'].toString()),
      longitude: double.parse(json['longitude'].toString()),
      rating: double.parse((json['rating'] ?? '0').toString()),
      hargaMin: json['harga_min'] is int
          ? json['harga_min']
          : int.parse((json['harga_min'] ?? '0').toString()),
      hargaMax: json['harga_max'] is int
          ? json['harga_max']
          : int.parse((json['harga_max'] ?? '0').toString()),
      jamBuka: json['jam_buka'] ?? '',
      jamTutup: json['jam_tutup'] ?? '',
      fotoUrl: _buildFotoUrl(
          json['foto_url']), // Ini memanggil static method di dalam class
      fasilitas: parseFasilitas(json['fasilitas']),
    );
  }

  String get hargaFormatted {
    final min = _formatRupiah(hargaMin);
    final max = _formatRupiah(hargaMax);
    return 'Rp $min - Rp $max';
  }

  String _formatRupiah(int value) {
    return value.toString().replaceAllMapped(
          RegExp(r'(\d{1,3})(?=(\d{3})+(?!\d))'),
          (m) => '${m[1]}.',
        );
  }

  // === KODE YANG DIPINDAHKAN KE DALAM CLASS ===
  static const String _baseUrl = 'http://10.192.218.40:3000';

  static String _buildFotoUrl(dynamic raw) {
    if (raw == null || raw.toString().isEmpty) return '';
    final s = raw.toString();
    if (s.startsWith('http')) return s;
    return '$_baseUrl$s';
  }
} // Tanda kurung kurawal penutup class sekarang di sini
