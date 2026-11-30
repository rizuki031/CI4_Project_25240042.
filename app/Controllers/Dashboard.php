<?php

namespace App\Controllers;

use CodeIgniter\CodeIgniter;

class Dashboard extends BaseController
{
    public function index(): string
    {
        $bulan = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        $hari  = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        $now   = new \DateTime('now', new \DateTimeZone(config('App')->appTimezone));
        $tanggal = $hari[(int) $now->format('w')] . ', ' . $now->format('j') . ' ' . $bulan[(int) $now->format('n')] . ' ' . $now->format('Y');

        // Daftar modul Pemrograman Berbasis Web 2 yang menjadi dasar proyek ini
        $modul = [
            ['pertemuan' => 1, 'judul' => 'Mengenal PHP',                       'topik' => 'Sintaks dasar, variabel, tipe data, operator'],
            ['pertemuan' => 2, 'judul' => 'PHP dan MySQL (CRUD)',               'topik' => 'Create, Read, Update, Delete dengan pola MVC'],
            ['pertemuan' => 4, 'judul' => 'Keamanan PHP',                       'topik' => 'SQL Injection, XSS, prepared statement, htmlspecialchars'],
            ['pertemuan' => 5, 'judul' => 'Application Programming Interface',  'topik' => 'API, endpoint, request-respons, JSON'],
            ['pertemuan' => 6, 'judul' => 'Framework CodeIgniter',              'topik' => 'Instalasi CodeIgniter 4, controller, view, routing'],
        ];

        return $this->render('dashboard/index', [
            'title'     => 'Dashboard',
            'menu'      => 'dashboard',
            'tanggal'   => $tanggal,
            'ciVersion' => CodeIgniter::CI_VERSION,
            'phpVersion' => PHP_VERSION,
            'modul'     => $modul,
        ]);
    }
}
