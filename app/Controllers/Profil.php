<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Profil extends BaseController
{
    public function index()
{
    $data = [
        'title' => 'Profil Mahasiswa',
        'mhs'   => [
            'nama'   => 'Nera Nur Afni Mainita',
            'nim'    => '25.230.0013',
            'prodi'  => 'Sistem Informasi',
            'kampus' => 'Institut Widya Pratama',
            'email'  => 'neranurafni.mainita@gmail.com',
        ],
    ];
    return view('profil', $data);
}
}
