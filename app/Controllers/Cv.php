<?php

namespace App\Controllers;

class Cv extends BaseController
{
    protected $db;

    public function __construct()
    {
        // Koneksi ke database
        $this->db = \Config\Database::connect();
    }

    // Fungsi untuk mengambil data utama (biodata)
    // Data ini akan digunakan di semua halaman (misal untuk nama di header)
    private function getCommonData()
    {
        // Mengambil 1 baris data dari tabel 'biodata'
        // Kita asumsikan hanya ada 1 baris biodata
        $data['biodata'] = $this->db->table('biodata')->get()->getRow();
        return $data;
    }

    // Halaman Utama (Home / CV)
    public function index()
    {
        // Panggil data umum
        $data = $this->getCommonData();
        
        // Tampilkan view 'home_view.php' dan kirim data $data ke dalamnya
        return view('home_view', $data);
    }

    // Halaman Riwayat Pendidikan
    public function pendidikan()
    {
        // Panggil data umum
        $data = $this->getCommonData();
        
        // Ambil SEMUA data dari tabel 'pendidikan'
        $data['pendidikan'] = $this->db->table('pendidikan')->get()->getResult();
        
        // Tampilkan view 'pendidikan_view.php'
        return view('pendidikan_view', $data);
    }

    // Halaman Riwayat Pengalaman
    public function pengalaman()
    {
        // Panggil data umum
        $data = $this->getCommonData();
        
        // Ambil SEMUA data dari tabel 'pengalaman'
        $data['pengalaman'] = $this->db->table('pengalaman')->get()->getResult();

        // Tampilkan view 'pengalaman_view.php'
        return view('pengalaman_view', $data);
    }

    // Halaman Keahlian
    public function keahlian()
    {
        // Panggil data umum
        $data = $this->getCommonData();
        
        // Ambil SEMUA data dari tabel 'keahlian'
        $data['keahlian'] = $this->db->table('keahlian')->get()->getResult();

        // Tampilkan view 'keahlian_view.php'
        return view('keahlian_view', $data);
    }

    // Halaman Portofolio
    public function portofolio()
    {
        // Panggil data umum
        $data = $this->getCommonData();
        
        // Ambil SEMUA data dari tabel 'portofolio'
        $data['portofolio'] = $this->db->table('portofolio')->get()->getResult();
        
        // Tampilkan view 'portofolio_view.php'
        return view('portofolio_view', $data);
    }
}