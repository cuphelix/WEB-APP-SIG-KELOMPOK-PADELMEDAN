import 'dart:convert';
import 'dart:io';
import 'package:http/http.dart' as http;
import '../models/lapangan.dart';

class ApiService {
  static const String baseUrl = 'http://10.192.218.40:3000/api';

  static Future<List<Lapangan>> getLapangan({double? ratingMin, int? hargaMax}) async {
    try {
      String url = '$baseUrl/lapangan?';
      if (ratingMin != null && ratingMin > 0) url += 'rating_min=$ratingMin&';
      if (hargaMax != null && hargaMax < 500000) url += 'harga_max=$hargaMax';
      final response = await http.get(Uri.parse(url)).timeout(const Duration(seconds: 10));
      if (response.statusCode == 200) {
        final List data = jsonDecode(response.body);
        return data.map((e) => Lapangan.fromJson(e)).toList();
      } else {
        throw Exception('Server error: ${response.statusCode}');
      }
    } catch (e) {
      throw Exception('Gagal mengambil data: $e');
    }
  }

  // FIX: getLapanganById dikembalikan
  static Future<Lapangan?> getLapanganById(int id) async {
    try {
      final response = await http
          .get(Uri.parse('$baseUrl/lapangan/$id'))
          .timeout(const Duration(seconds: 10));
      if (response.statusCode == 200) {
        return Lapangan.fromJson(jsonDecode(response.body));
      }
      return null;
    } catch (e) {
      throw Exception('Gagal mengambil data: $e');
    }
  }

  static Future<bool> addLapangan(Map<String, String> fields, {File? fotoFile}) async {
    try {
      final request = http.MultipartRequest('POST', Uri.parse('$baseUrl/lapangan'));
      request.fields.addAll(fields);
      if (fotoFile != null) {
        request.files.add(await http.MultipartFile.fromPath('foto', fotoFile.path));
      }
      final streamed = await request.send().timeout(const Duration(seconds: 30));
      final response = await http.Response.fromStream(streamed);
      if (response.statusCode == 200 || response.statusCode == 201) return true;
      final body = jsonDecode(response.body);
      throw Exception(body['error'] ?? 'Gagal menyimpan');
    } catch (e) {
      throw Exception('$e');
    }
  }

  static Future<bool> updateLapangan(int id, Map<String, String> fields, {File? fotoFile}) async {
    try {
      final request = http.MultipartRequest('PUT', Uri.parse('$baseUrl/lapangan/$id'));
      request.fields.addAll(fields);
      if (fotoFile != null) {
        request.files.add(await http.MultipartFile.fromPath('foto', fotoFile.path));
      }
      final streamed = await request.send().timeout(const Duration(seconds: 30));
      final response = await http.Response.fromStream(streamed);
      if (response.statusCode == 200) return true;
      final body = jsonDecode(response.body);
      throw Exception(body['error'] ?? 'Gagal mengupdate');
    } catch (e) {
      throw Exception('$e');
    }
  }

  static Future<bool> deleteLapangan(int id) async {
    try {
      final response = await http
          .delete(Uri.parse('$baseUrl/lapangan/$id'))
          .timeout(const Duration(seconds: 10));
      if (response.statusCode == 200) return true;
      final body = jsonDecode(response.body);
      throw Exception(body['error'] ?? 'Gagal menghapus');
    } catch (e) {
      throw Exception('$e');
    }
  }
}