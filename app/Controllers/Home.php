<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index()
{
    $biodataModel = new BiodataModel();
    $pendidikanModel = new PendidikanModel();
    $pengalamanModel = new PengalamanModel();

    $data = [
        'biodata' => $biodataModel->first(),
        'pendidikan' => $pendidikanModel->findAll(),  // ⬅ penting
        'pengalaman' => $pengalamanModel->findAll()   // ⬅ untuk pengalaman
    ];

    return view('home_view', $data);
}

}
