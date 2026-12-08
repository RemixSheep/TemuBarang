<?php

namespace App\Controllers;

use App\Models\BarangModel;

class Dashboard extends BaseController
{
    protected $barangModel;

    public function __construct()
    {
        $this->barangModel = new BarangModel();
    }

    public function index()
    {
        $db = \Config\Database::connect();

        $totalBarang = $db->table('barang')->countAllResults();

        $totalHilang = $db->table('barang')
            ->where('jenis', 'Hilang')
            ->countAllResults();

        $totalDitemukan = $db->table('barang')
            ->where('jenis', 'Ditemukan')
            ->countAllResults();

        $belumDikembalikan = $db->table('barang')
            ->where('status', 'Belum Dikembalikan')
            ->countAllResults();

        $sudahDikembalikan = $db->table('barang')
            ->where('status', 'Sudah Dikembalikan')
            ->countAllResults();

        $data = [
            'judul' => 'Dashboard Admin',
            'totalBarang' => $totalBarang,
            'totalHilang' => $totalHilang,
            'totalDitemukan' => $totalDitemukan,
            'belumDikembalikan' => $belumDikembalikan,
            'sudahDikembalikan' => $sudahDikembalikan,
            'barangTerbaru' => $this->barangModel
                ->orderBy('created_at', 'DESC')
                ->findAll(5)
        ];

        echo view('layout/header', $data);
        echo view('layout/sidebar', $data);
        echo view('dashboard/index', $data);
        echo view('layout/footer');
    }
}
