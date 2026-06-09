<?php

namespace App\Models;

use CodeIgniter\Model;

class LapanganModel extends Model
{
    protected $table      = 'lapangan_padel';
    protected $primaryKey = 'id';

    public function getAll(): array
    {
        $rows = $this->findAll();

        $result = [];
        foreach ($rows as $row) {
            $lat = (float)($row['latitude']  ?? 0);
            $lng = (float)($row['longitude'] ?? 0);

            $fasilitas = $row['fasilitas'] ?? '{}';
            if (is_string($fasilitas)) {
                $trimmed = trim($fasilitas, '{}');
                if ($trimmed === '') {
                    $fasilitas = [];
                } else {
                    $fasilitas = array_values(array_filter(
                        array_map(function ($item) {
                            return trim(str_replace('"', '', $item));
                        }, explode(',', $trimmed))
                    ));
                }
            }

            $result[] = [
                'id'        => $row['id'],
                'nama'      => $row['nama']      ?? '',
                'alamat'    => $row['alamat']    ?? '',
                'lat'       => $lat,
                'lng'       => $lng,
                'rating'    => number_format((float)($row['rating'] ?? 0), 1, ',', '.'),
                'harga_min' => (int)($row['harga_min'] ?? 0),
                'harga_max' => (int)($row['harga_max'] ?? 0),
                'jam_buka'  => $row['jam_buka']  ?? '',
                'jam_tutup' => $row['jam_tutup'] ?? '',
                'gambar'    => !empty($row['foto_url'])
                    ? $this->buildFotoUrl($row['foto_url'])
                    : 'https://placehold.co/400x200/8BA194/FFF7E2?text=No+Image',
                'harga'     => 'Rp ' . number_format((int)($row['harga_min'] ?? 0), 0, ',', '.')
                    . ' – Rp ' . number_format((int)($row['harga_max'] ?? 0), 0, ',', '.') . '/jam',
                'harga_num' => (int)($row['harga_min'] ?? 0),

                // FIX: jangan hitung dari Polmed, biarkan JS hitung dari posisi user
                // 999 = belum dihitung, JS akan update setelah geolocation selesai
                'jarak_num' => 999,

                'fasilitas'  => $fasilitas,
                'parkir'     => $row['parkir']    ?? '0',
                'link_pesan' => $row['link_pesan'] ?? '#',
            ];
        }

        return $result;
    }

    private function buildFotoUrl(string $url): string
    {
        if (empty($url)) return '';
        if (str_starts_with($url, 'http')) return $url;
        return 'http://10.192.218.40:3000' . $url;
    }

    private function hitungJarak(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        if ($lat2 == 0 && $lng2 == 0) return 0;
        $R    = 6371;
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);
        $a    = sin($dLat / 2) * sin($dLat / 2)
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2))
            * sin($dLng / 2) * sin($dLng / 2);
        return round($R * 2 * atan2(sqrt($a), sqrt(1 - $a)), 2);
    }
}
