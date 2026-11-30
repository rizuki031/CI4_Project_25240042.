<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Halaman awal dan Dashboard (URL tanpa index.php)
$routes->get('/', 'Dashboard::index');
$routes->get('dashboard', 'Dashboard::index');

// Halaman Profil Mahasiswa
$routes->get('profil', 'Profil::index');
