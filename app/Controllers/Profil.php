<?php

namespace App\Controllers;

class Profil extends BaseController
{
    public function index(): string
    {
        $mahasiswa = $this->identitas() + [
            'angkatan' => '2025',
            'fokus'    => 'AI',
            'jenjang'  => 'S1',
            'tentang'  => 'Saya adalah mahasiswa Teknik Informatika dari Institut Widya Pratama angkatan 2025 yang berfokus pada studi AI S1.',
            'alamat'   => 'Jl. Kopral KKO Harun, Desa Klidang Wetan RT 03/RW 02, Kec.Batang, Kab.Batang',
            'instagram' => [
                'label' => '@ryzfjr',
                'url'   => 'https://www.instagram.com/ryzfjr?bqrl=dnAyd2NvaTZvcjN3',
            ],
            'instagram_kampus' => [
                'label' => '@iwima.official',
                'url'   => 'https://www.instagram.com/iwima.official?hvrq=MTdrNGZtaXh3enE3MA==',
            ],
        ];

        return $this->render('profil/index', [
            'title'     => 'Profil Mahasiswa',
            'menu'      => 'profil',
            'mahasiswa' => $mahasiswa,
        ]);
    }
}
