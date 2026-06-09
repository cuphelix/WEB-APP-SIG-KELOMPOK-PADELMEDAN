<?php

namespace App\Controllers;

use App\Models\LapanganModel;

class PadelController extends BaseController
{
    protected LapanganModel $model;

    public function __construct()
    {
        $this->model = new LapanganModel();
    }

    // GET / → halaman home
    public function index()
    {
        $data = [
            'title' => 'Home - Padel Medan',
        ];
        return view('padel/home', $data);
    }

    // GET /list → halaman daftar lapangan (cards)
    public function list()
    {
        $lapangan = $this->model->getAll();

        $data = [
            'title'    => 'List - Padel Medan',
            'lapangan' => $lapangan,
        ];
        return view('padel/list', $data);
    }

    // GET /maps → halaman peta
    public function maps()
    {
        $lapangan = $this->model->getAll();

        $data = [
            'title'    => 'Maps - Padel Medan',
            'lapangan' => $lapangan,
            // Titik pusat peta (Polmed)
            'pusat'    => [
                'lat'  => 3.563002797130456,
                'lng'  => 98.65555508633534,
                'nama' => 'Politeknik Negeri Medan',
            ],
        ];
        return view('padel/map', $data);
    }

    // GET /api/kecamatan → return semua kecamatan sebagai JSON
    public function kecamatan()
    {
        $db = \Config\Database::connect();
        $rows = $db->query('SELECT nama, geojson FROM kecamatan ORDER BY id')->getResultArray();
        return $this->response->setJSON($rows);
    }

    // GET /about → halaman about
    public function about()
    {
        $data = [
            'title' => 'About Us - Developer',
            'team' => [
                [
                    'nama'  => 'Richard M.M Pardede',
                    'role'  => 'Backend Developer',
                    'nim'   => '2305181051',
                    'foto'  => 'img/richard.jpeg'
                ],
                [
                    'nama'  => 'Daniel Antoni Tinambunan',
                    'role'  => 'Frontend Developer',
                    'nim'   => '2305181055',
                    'foto'  => 'img/daniel.jpeg'
                ],
                [
                    'nama'  => 'Esyodi Yusuf A.S.D',
                    'role'  => 'Mobile Developer',
                    'nim'   => '2305181091',
                    'foto'  => 'img/esyodi.jpeg'
                ],
                [
                    'nama'  => 'Vico Zefanya Hutauruk',
                    'role'  => 'Database Engineer',
                    'nim'   => '2305181075',
                    'foto'  => 'img/vico.jpeg'
                ],
                [
                    'nama'  => 'Rena Dhita Mangunsong',
                    'role'  => 'DevOps Engineer',
                    'nim'   => '2305181019',
                    'foto'  => 'img/rena.jpeg'
                ],
                [
                    'nama'  => 'Brema Perwiranta Sembiring',
                    'role'  => 'UI/UX Designer',
                    'nim'   => '2305181039',
                    'foto'  => 'img/brema.jpeg'
                ],

            ],
        ];
        return view('padel/about', $data);
    }
    public function apiLapangan()
    {
        $lapangan = $this->model->getAll();
        return $this->response->setJSON($lapangan);
    }
}
