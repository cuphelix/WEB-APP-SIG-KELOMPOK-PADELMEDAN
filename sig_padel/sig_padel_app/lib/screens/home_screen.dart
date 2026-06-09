import 'package:flutter/material.dart';
import '../models/lapangan.dart';
import '../services/api_service.dart';
import '../widgets/lapangan_card.dart';
import 'detail_screen.dart';
import 'add_lapangan_screen.dart';

class HomeScreen extends StatefulWidget {
  const HomeScreen({super.key});

  @override
  State<HomeScreen> createState() => _HomeScreenState();
}

class _HomeScreenState extends State<HomeScreen> with TickerProviderStateMixin {
  List<Lapangan> _lapanganList = [];
  bool _isLoading = true;
  String? _errorMsg;

  // Filter state
  double _ratingMin = 0;
  int _hargaMax = 500000;
  bool _showFilter = false;

  late AnimationController _fadeController;
  late Animation<double> _fadeAnimation;

  @override
  void initState() {
    super.initState();
    _fadeController = AnimationController(
      vsync: this,
      duration: const Duration(milliseconds: 600),
    );
    _fadeAnimation = CurvedAnimation(
      parent: _fadeController,
      curve: Curves.easeOut,
    );
    _loadData();
  }

  @override
  void dispose() {
    _fadeController.dispose();
    super.dispose();
  }

  Future<void> _loadData() async {
    setState(() {
      _isLoading = true;
      _errorMsg = null;
    });

    try {
      final data = await ApiService.getLapangan(
        ratingMin: _ratingMin > 0 ? _ratingMin : null,
        hargaMax: _hargaMax < 500000 ? _hargaMax : null,
      );
      setState(() {
        _lapanganList = data;
        _isLoading = false;
      });
      _fadeController.forward(from: 0);
    } catch (e) {
      setState(() {
        _errorMsg = e.toString();
        _isLoading = false;
      });
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: const Color(0xFF0D1117),
      body: CustomScrollView(
        slivers: [
          _buildAppBar(),
          if (_showFilter) _buildFilterPanel(),
          _buildContent(),
        ],
      ),
      floatingActionButton: _buildFAB(),
    );
  }

  Widget _buildAppBar() {
    return SliverAppBar(
      expandedHeight: 180,
      pinned: true,
      backgroundColor: const Color(0xFF0D1117),
      flexibleSpace: FlexibleSpaceBar(
        background: Container(
          decoration: const BoxDecoration(
            gradient: LinearGradient(
              begin: Alignment.topLeft,
              end: Alignment.bottomRight,
              colors: [Color(0xFF00C896), Color(0xFF0D7A5F), Color(0xFF0D1117)],
              stops: [0.0, 0.5, 1.0],
            ),
          ),
          child: SafeArea(
            child: Padding(
              padding: const EdgeInsets.fromLTRB(20, 16, 20, 0),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Row(
                    children: [
                      Container(
                        padding: const EdgeInsets.all(8),
                        decoration: BoxDecoration(
                          color: Colors.white.withOpacity(0.15),
                          borderRadius: BorderRadius.circular(12),
                        ),
                        child: const Icon(
                          Icons.sports_tennis,
                          color: Colors.white,
                          size: 22,
                        ),
                      ),
                      const SizedBox(width: 10),
                      const Text(
                        'PadelMedan',
                        style: TextStyle(
                          color: Colors.white,
                          fontSize: 20,
                          fontWeight: FontWeight.w800,
                          letterSpacing: 0.5,
                        ),
                      ),
                    ],
                  ),
                  const SizedBox(height: 12),
                  const Text(
                    'Temukan Lapangan\nPadel Terbaik',
                    style: TextStyle(
                      color: Colors.white,
                      fontSize: 26,
                      fontWeight: FontWeight.w900,
                      height: 1.2,
                    ),
                  ),
                  const SizedBox(height: 4),
                  Text(
                    'di sekitar Kota Medan',
                    style: TextStyle(
                      color: Colors.white.withOpacity(0.75),
                      fontSize: 14,
                    ),
                  ),
                ],
              ),
            ),
          ),
        ),
      ),
      actions: [
        IconButton(
          onPressed: () => setState(() => _showFilter = !_showFilter),
          icon: AnimatedSwitcher(
            duration: const Duration(milliseconds: 200),
            child: Icon(
              _showFilter ? Icons.filter_list_off : Icons.tune,
              key: ValueKey(_showFilter),
              color: _showFilter ? const Color(0xFF00C896) : Colors.white,
            ),
          ),
          tooltip: 'Filter',
        ),
        IconButton(
          onPressed: _loadData,
          icon: const Icon(Icons.refresh, color: Colors.white),
          tooltip: 'Refresh',
        ),
        const SizedBox(width: 4),
      ],
    );
  }

  Widget _buildFilterPanel() {
    return SliverToBoxAdapter(
      child: AnimatedContainer(
        duration: const Duration(milliseconds: 300),
        curve: Curves.easeInOut,
        margin: const EdgeInsets.fromLTRB(16, 8, 16, 0),
        decoration: BoxDecoration(
          color: const Color(0xFF161B22),
          borderRadius: BorderRadius.circular(16),
          border: Border.all(color: const Color(0xFF00C896).withOpacity(0.3)),
        ),
        child: Padding(
          padding: const EdgeInsets.all(16),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Row(
                children: [
                  const Icon(Icons.tune, color: Color(0xFF00C896), size: 18),
                  const SizedBox(width: 8),
                  const Text(
                    'Filter Lapangan',
                    style: TextStyle(
                      color: Colors.white,
                      fontWeight: FontWeight.w700,
                      fontSize: 15,
                    ),
                  ),
                  const Spacer(),
                  TextButton(
                    onPressed: () {
                      setState(() {
                        _ratingMin = 0;
                        _hargaMax = 500000;
                      });
                      _loadData();
                    },
                    child: const Text(
                      'Reset',
                      style: TextStyle(color: Color(0xFF00C896), fontSize: 13),
                    ),
                  ),
                ],
              ),
              const SizedBox(height: 12),

              // Rating Filter
              Row(
                children: [
                  const Icon(Icons.star, color: Color(0xFFFFC107), size: 16),
                  const SizedBox(width: 6),
                  Text(
                    'Rating Minimum: ${_ratingMin == 0 ? "Semua" : _ratingMin.toStringAsFixed(1)}',
                    style: const TextStyle(color: Colors.white70, fontSize: 13),
                  ),
                ],
              ),
              SliderTheme(
                data: SliderTheme.of(context).copyWith(
                  activeTrackColor: const Color(0xFF00C896),
                  inactiveTrackColor: Colors.white12,
                  thumbColor: const Color(0xFF00C896),
                  overlayColor: const Color(0xFF00C896).withOpacity(0.2),
                ),
                child: Slider(
                  value: _ratingMin,
                  min: 0,
                  max: 5,
                  divisions: 10,
                  onChanged: (v) => setState(() => _ratingMin = v),
                  onChangeEnd: (_) => _loadData(),
                ),
              ),

              const SizedBox(height: 4),

              // Harga Filter
              Row(
                children: [
                  const Icon(
                    Icons.payments,
                    color: Color(0xFF00C896),
                    size: 16,
                  ),
                  const SizedBox(width: 6),
                  Text(
                    'Harga Maks: ${_hargaMax >= 500000 ? "Semua" : "Rp ${_formatRibu(_hargaMax)}"}',
                    style: const TextStyle(color: Colors.white70, fontSize: 13),
                  ),
                ],
              ),
              SliderTheme(
                data: SliderTheme.of(context).copyWith(
                  activeTrackColor: const Color(0xFF00C896),
                  inactiveTrackColor: Colors.white12,
                  thumbColor: const Color(0xFF00C896),
                  overlayColor: const Color(0xFF00C896).withOpacity(0.2),
                ),
                child: Slider(
                  value: _hargaMax.toDouble(),
                  min: 50000,
                  max: 500000,
                  divisions: 9,
                  onChanged: (v) => setState(() => _hargaMax = v.toInt()),
                  onChangeEnd: (_) => _loadData(),
                ),
              ),
            ],
          ),
        ),
      ),
    );
  }

  Widget _buildContent() {
    if (_isLoading) {
      return SliverFillRemaining(
        child: Center(
          child: Column(
            mainAxisAlignment: MainAxisAlignment.center,
            children: [
              const CircularProgressIndicator(
                color: Color(0xFF00C896),
                strokeWidth: 2.5,
              ),
              const SizedBox(height: 16),
              Text(
                'Memuat data lapangan...',
                style: TextStyle(
                  color: Colors.white.withOpacity(0.5),
                  fontSize: 14,
                ),
              ),
            ],
          ),
        ),
      );
    }

    if (_errorMsg != null) {
      return SliverFillRemaining(
        child: Center(
          child: Padding(
            padding: const EdgeInsets.all(32),
            child: Column(
              mainAxisAlignment: MainAxisAlignment.center,
              children: [
                Container(
                  padding: const EdgeInsets.all(20),
                  decoration: BoxDecoration(
                    color: Colors.red.withOpacity(0.1),
                    shape: BoxShape.circle,
                  ),
                  child: const Icon(
                    Icons.wifi_off_rounded,
                    color: Colors.redAccent,
                    size: 48,
                  ),
                ),
                const SizedBox(height: 16),
                const Text(
                  'Koneksi Gagal',
                  style: TextStyle(
                    color: Colors.white,
                    fontSize: 18,
                    fontWeight: FontWeight.w700,
                  ),
                ),
                const SizedBox(height: 8),
                Text(
                  'Pastikan server berjalan dan\nkoneksi internet tersedia.',
                  textAlign: TextAlign.center,
                  style: TextStyle(
                    color: Colors.white.withOpacity(0.5),
                    fontSize: 13,
                    height: 1.5,
                  ),
                ),
                const SizedBox(height: 24),
                ElevatedButton.icon(
                  onPressed: _loadData,
                  icon: const Icon(Icons.refresh, size: 18),
                  label: const Text('Coba Lagi'),
                  style: ElevatedButton.styleFrom(
                    backgroundColor: const Color(0xFF00C896),
                    foregroundColor: Colors.white,
                    padding: const EdgeInsets.symmetric(
                      horizontal: 24,
                      vertical: 12,
                    ),
                    shape: RoundedRectangleBorder(
                      borderRadius: BorderRadius.circular(12),
                    ),
                  ),
                ),
              ],
            ),
          ),
        ),
      );
    }

    if (_lapanganList.isEmpty) {
      return SliverFillRemaining(
        child: Center(
          child: Column(
            mainAxisAlignment: MainAxisAlignment.center,
            children: [
              Icon(
                Icons.search_off,
                size: 64,
                color: Colors.white.withOpacity(0.2),
              ),
              const SizedBox(height: 16),
              Text(
                'Tidak ada lapangan\nyang sesuai filter',
                textAlign: TextAlign.center,
                style: TextStyle(
                  color: Colors.white.withOpacity(0.4),
                  fontSize: 15,
                ),
              ),
            ],
          ),
        ),
      );
    }

    return SliverPadding(
      padding: const EdgeInsets.fromLTRB(16, 12, 16, 100),
      sliver: SliverList(
        delegate: SliverChildBuilderDelegate((context, index) {
          if (index == 0) {
            return Padding(
              padding: const EdgeInsets.only(bottom: 12),
              child: Text(
                '${_lapanganList.length} lapangan ditemukan',
                style: TextStyle(
                  color: Colors.white.withOpacity(0.5),
                  fontSize: 13,
                ),
              ),
            );
          }

          final lapangan = _lapanganList[index - 1];
          return FadeTransition(
            opacity: _fadeAnimation,
            child: Padding(
              padding: const EdgeInsets.only(bottom: 12),
              // SESUDAH
child: LapanganCard(
  lapangan: lapangan,
  onTap: () async {
    final result = await Navigator.push(
      context,
      MaterialPageRoute(
        builder: (_) => DetailScreen(lapangan: lapangan),
      ),
    );
    if (result == 'deleted') _loadData();
  },
),
            ),
          );
        }, childCount: _lapanganList.length + 1),
      ),
    );
  }

  Widget _buildFAB() {
    return FloatingActionButton.extended(
      onPressed: () async {
        final result = await Navigator.push(
          context,
          MaterialPageRoute(builder: (_) => const AddLapanganScreen()),
        );
        if (result == true) _loadData();
      },
      backgroundColor: const Color(0xFF00C896),
      foregroundColor: Colors.white,
      icon: const Icon(Icons.add_location_alt),
      label: const Text(
        'Tambah Lapangan',
        style: TextStyle(fontWeight: FontWeight.w600),
      ),
    );
  }

  String _formatRibu(int value) {
    if (value >= 1000) {
      return '${(value / 1000).toStringAsFixed(0)}rb';
    }
    return value.toString();
  }
}
