<?php

namespace App\Controllers;

use App\Models\BarangModel;

class Barang extends BaseController
{
    protected $barangModel;

    public function __construct()
    {
        $this->barangModel = new BarangModel();
    }

    // Halaman daftar barang untuk semua pengunjung
    public function index()
    {
        $keyword = $this->request->getGet('keyword');
        $jenis = $this->request->getGet('jenis');

        $builder = $this->barangModel;

        if (!empty($keyword)) {
            $builder = $builder
                ->groupStart()
                ->like('nama_barang', $keyword)
                ->orLike('lokasi', $keyword)
                ->orLike('deskripsi', $keyword)
                ->groupEnd();
        }

        if (!empty($jenis)) {
            $builder = $builder->where('jenis', $jenis);
        }

        $data = [
            'judul' => 'Daftar Barang',
            'barang' => $builder->orderBy('created_at', 'DESC')->findAll(),
            'keyword' => $keyword,
            'jenis' => $jenis
        ];

        echo view('layout/header', $data);
        echo view('layout/sidebar', $data);
        echo view('barang/index', $data);
        echo view('layout/footer');
    }

    // Detail barang
    public function detail($id)
    {
        $barang = $this->barangModel->find($id);

        if (!$barang) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound(
                'Data barang tidak ditemukan.'
            );
        }

        $data = [
            'judul' => 'Detail Barang',
            'barang' => $barang
        ];

        echo view('layout/header', $data);
        echo view('layout/sidebar', $data);
        echo view('barang/detail', $data);
        echo view('layout/footer');
    }

    // Form tambah barang
    public function tambah()
    {
        $data = [
            'judul' => 'Tambah Barang'
        ];

        echo view('layout/header', $data);
        echo view('layout/sidebar', $data);
        echo view('barang/tambah', $data);
        echo view('layout/footer');
    }

    // Simpan barang baru
    public function simpan()
    {
        $rules = [
            'nama_barang' => 'required|min_length[3]|max_length[150]',
            'jenis'       => 'required|in_list[Hilang,Ditemukan]',
            'lokasi'      => 'required|max_length[255]',
            'tanggal'     => 'required|valid_date[Y-m-d]',
            'deskripsi'   => 'permit_empty',
            'status'      => 'required|in_list[Belum Dikembalikan,Sudah Dikembalikan]',
            'foto'        => 'permit_empty|is_image[foto]|max_size[foto,2048]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $foto = $this->uploadFoto();

        if ($foto === false) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Foto gagal diunggah.');
        }

        $adminId = session()->get('admin_id');

        if (!$adminId) {
            return redirect()->to('/login')
                ->with('error', 'Silakan login sebagai admin terlebih dahulu.');
        }

        $this->barangModel->insert([
            'admin_id'    => $adminId,
            'nama_barang' => $this->request->getPost('nama_barang'),
            'jenis'       => $this->request->getPost('jenis'),
            'lokasi'      => $this->request->getPost('lokasi'),
            'tanggal'     => $this->request->getPost('tanggal'),
            'deskripsi'   => $this->request->getPost('deskripsi'),
            'foto'        => $foto,
            'status'      => $this->request->getPost('status')
        ]);

        return redirect()->to('/barang')
            ->with('success', 'Data barang berhasil ditambahkan.');
    }

    // Form edit barang
    public function edit($id)
    {
        $barang = $this->barangModel->find($id);

        if (!$barang) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound(
                'Data barang tidak ditemukan.'
            );
        }

        $data = [
            'judul' => 'Edit Barang',
            'barang' => $barang
        ];

        echo view('layout/header', $data);
        echo view('layout/sidebar', $data);
        echo view('barang/edit', $data);
        echo view('layout/footer');
    }

    // Update data barang
    public function update($id)
    {
        $barang = $this->barangModel->find($id);

        if (!$barang) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound(
                'Data barang tidak ditemukan.'
            );
        }

        $rules = [
            'nama_barang' => 'required|min_length[3]|max_length[150]',
            'jenis'       => 'required|in_list[Hilang,Ditemukan]',
            'lokasi'      => 'required|max_length[255]',
            'tanggal'     => 'required|valid_date[Y-m-d]',
            'deskripsi'   => 'permit_empty',
            'status'      => 'required|in_list[Belum Dikembalikan,Sudah Dikembalikan]',
            'foto'        => 'permit_empty|is_image[foto]|max_size[foto,2048]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $foto = $barang['foto'];

        $file = $this->request->getFile('foto');

        if ($file && $file->isValid() && !$file->hasMoved()) {
            $fotoBaru = $this->uploadFoto();

            if ($fotoBaru === false) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Foto baru gagal diunggah.');
            }

            // Hapus foto lama setelah foto baru berhasil diunggah
            $this->hapusFileFoto($barang['foto']);
            $foto = $fotoBaru;
        }

        $this->barangModel->update($id, [
            'nama_barang' => $this->request->getPost('nama_barang'),
            'jenis'       => $this->request->getPost('jenis'),
            'lokasi'      => $this->request->getPost('lokasi'),
            'tanggal'     => $this->request->getPost('tanggal'),
            'deskripsi'   => $this->request->getPost('deskripsi'),
            'foto'        => $foto,
            'status'      => $this->request->getPost('status')
        ]);

        return redirect()->to('/barang')
            ->with('success', 'Data barang berhasil diperbarui.');
    }

    // Hapus barang
    public function hapus($id)
    {
        $barang = $this->barangModel->find($id);

        if (!$barang) {
            return redirect()->to('/barang')
                ->with('error', 'Data barang tidak ditemukan.');
        }

        $this->hapusFileFoto($barang['foto']);
        $this->barangModel->delete($id);

        return redirect()->to('/barang')
            ->with('success', 'Data barang berhasil dihapus.');
    }

    // Upload foto
    private function uploadFoto()
    {
        $file = $this->request->getFile('foto');

        if (!$file || !$file->isValid() || $file->hasMoved()) {
            return null;
        }

        $folder = FCPATH . 'uploads/barang/';

        if (!is_dir($folder)) {
            mkdir($folder, 0775, true);
        }

        $namaFoto = $file->getRandomName();

        if (!$file->move($folder, $namaFoto)) {
            return false;
        }

        return $namaFoto;
    }

    // Hapus file foto
    private function hapusFileFoto($namaFoto)
    {
        if (empty($namaFoto)) {
            return;
        }

        $path = FCPATH . 'uploads/barang/' . $namaFoto;

        if (is_file($path)) {
            unlink($path);
        }
    }
}
