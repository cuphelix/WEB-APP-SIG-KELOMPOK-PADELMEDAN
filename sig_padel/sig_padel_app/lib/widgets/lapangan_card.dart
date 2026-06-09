import 'package:flutter/material.dart';
import '../models/lapangan.dart';

class LapanganCard extends StatelessWidget {
  final Lapangan lapangan;
  final VoidCallback onTap;

  const LapanganCard({super.key, required this.lapangan, required this.onTap});

  @override
  Widget build(BuildContext context) {
    return GestureDetector(
      onTap: onTap,
      child: Container(
        decoration: BoxDecoration(
          color: const Color(0xFF161B22),
          borderRadius: BorderRadius.circular(16),
          border: Border.all(color: Colors.white.withOpacity(0.06)),
          boxShadow: [
            BoxShadow(
              color: Colors.black.withOpacity(0.3),
              blurRadius: 12,
              offset: const Offset(0, 4),
            ),
          ],
        ),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            // Foto
            ClipRRect(
              borderRadius: const BorderRadius.vertical(
                top: Radius.circular(16),
              ),
              child: _buildImage(),
            ),

            // Info
            Padding(
              padding: const EdgeInsets.all(14),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  // Nama + Rating
                  Row(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Expanded(
                        child: Text(
                          lapangan.nama,
                          style: const TextStyle(
                            color: Colors.white,
                            fontSize: 16,
                            fontWeight: FontWeight.w700,
                          ),
                          maxLines: 2,
                          overflow: TextOverflow.ellipsis,
                        ),
                      ),
                      const SizedBox(width: 8),
                      _buildRatingBadge(),
                    ],
                  ),

                  const SizedBox(height: 8),

                  // Alamat
                  Row(
                    children: [
                      Icon(
                        Icons.location_on,
                        size: 13,
                        color: Colors.white.withOpacity(0.4),
                      ),
                      const SizedBox(width: 4),
                      Expanded(
                        child: Text(
                          lapangan.alamat,
                          style: TextStyle(
                            color: Colors.white.withOpacity(0.5),
                            fontSize: 12,
                            height: 1.4,
                          ),
                          maxLines: 2,
                          overflow: TextOverflow.ellipsis,
                        ),
                      ),
                    ],
                  ),

                  const SizedBox(height: 10),
                  const Divider(color: Colors.white10, height: 1),
                  const SizedBox(height: 10),

                  // Jam & Harga
                  Row(
                    children: [
                      _buildChip(
                        Icons.access_time,
                        '${lapangan.jamBuka} - ${lapangan.jamTutup}',
                      ),
                      const SizedBox(width: 8),
                      Expanded(
                        child: _buildChip(
                          Icons.payments_outlined,
                          lapangan.hargaFormatted,
                          isExpanded: true,
                        ),
                      ),
                    ],
                  ),
                ],
              ),
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildImage() {
    if (lapangan.fotoUrl.isNotEmpty) {
      return Image.network(
        lapangan.fotoUrl,
        height: 170,
        width: double.infinity,
        fit: BoxFit.cover,
        errorBuilder: (_, __, ___) => _placeholderImage(),
        loadingBuilder: (_, child, progress) {
          if (progress == null) return child;
          return _shimmerPlaceholder();
        },
      );
    }
    return _placeholderImage();
  }

  Widget _placeholderImage() {
    return Container(
      height: 170,
      width: double.infinity,
      color: const Color(0xFF1C2333),
      child: Column(
        mainAxisAlignment: MainAxisAlignment.center,
        children: [
          Icon(
            Icons.sports_tennis,
            size: 48,
            color: const Color(0xFF00C896).withOpacity(0.3),
          ),
          const SizedBox(height: 8),
          Text(
            'Foto tidak tersedia',
            style: TextStyle(
              color: Colors.white.withOpacity(0.2),
              fontSize: 12,
            ),
          ),
        ],
      ),
    );
  }

  Widget _shimmerPlaceholder() {
    return Container(
      height: 170,
      width: double.infinity,
      color: const Color(0xFF1C2333),
      child: const Center(
        child: CircularProgressIndicator(
          color: Color(0xFF00C896),
          strokeWidth: 2,
        ),
      ),
    );
  }

  Widget _buildRatingBadge() {
    Color badgeColor;
    if (lapangan.rating >= 4.5) {
      badgeColor = const Color(0xFF00C896);
    } else if (lapangan.rating >= 3.5) {
      badgeColor = const Color(0xFFFFC107);
    } else {
      badgeColor = Colors.redAccent;
    }

    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 4),
      decoration: BoxDecoration(
        color: badgeColor.withOpacity(0.15),
        borderRadius: BorderRadius.circular(8),
        border: Border.all(color: badgeColor.withOpacity(0.4)),
      ),
      child: Row(
        mainAxisSize: MainAxisSize.min,
        children: [
          Icon(Icons.star_rounded, color: badgeColor, size: 13),
          const SizedBox(width: 3),
          Text(
            lapangan.rating.toStringAsFixed(1),
            style: TextStyle(
              color: badgeColor,
              fontSize: 12,
              fontWeight: FontWeight.w700,
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildChip(IconData icon, String text, {bool isExpanded = false}) {
    Widget content = Row(
      mainAxisSize: isExpanded ? MainAxisSize.max : MainAxisSize.min,
      children: [
        Icon(icon, size: 12, color: const Color(0xFF00C896)),
        const SizedBox(width: 4),
        isExpanded
            ? Expanded(
                child: Text(
                  text,
                  style: const TextStyle(color: Colors.white60, fontSize: 11),
                  overflow: TextOverflow.ellipsis,
                ),
              )
            : Text(
                text,
                style: const TextStyle(color: Colors.white60, fontSize: 11),
              ),
      ],
    );

    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 5),
      decoration: BoxDecoration(
        color: Colors.white.withOpacity(0.05),
        borderRadius: BorderRadius.circular(8),
      ),
      child: content,
    );
  }
}
