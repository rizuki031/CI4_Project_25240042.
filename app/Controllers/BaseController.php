<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

/**
 * BaseController provides a convenient place for loading components
 * and performing functions that are needed by all your controllers.
 *
 * Extend this class in any new controllers:
 * ```
 *     class Home extends BaseController
 * ```
 *
 * For security, be sure to declare any new methods as protected or private.
 */
abstract class BaseController extends Controller
{
    /**
     * Be sure to declare properties for any property fetch you initialized.
     * The creation of dynamic property is deprecated in PHP 8.2.
     */

    // protected $session;

    /**
     * @param CLIRequest|IncomingRequest $request
     *
     * @return void
     */
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        // Load here all helpers you want to be available in your controllers that extend BaseController.
        // Caution: Do not put the this below the parent::initController() call below.
        // $this->helpers = ['form', 'url'];

        // Caution: Do not edit this line.
        parent::initController($request, $response, $logger);

        // Preload any models, libraries, etc, here.
        // $this->session = service('session');
    }

    /**
     * Data identitas pemilik proyek, dipakai bersama oleh topbar, sidebar, dan halaman.
     */
    protected function identitas(): array
    {
        return [
            'nama'  => 'Rizqi Fajar Nugroho',
            'nim'   => '25.240.0042',
            'prodi' => 'Teknik Informatika',
            'kampus' => 'Institut Widya Pratama',
        ];
    }

    /**
     * Cari foto profil. Taruh file foto dengan nama foto-profil.jpg / .jpeg / .png / .webp
     * di folder public/assets/img/. Jika belum ada, dipakai gambar placeholder.
     */
    protected function fotoProfil(): string
    {
        foreach (['jpg', 'jpeg', 'png', 'webp'] as $ext) {
            if (is_file(FCPATH . 'assets/img/foto-profil.' . $ext)) {
                return 'assets/img/foto-profil.' . $ext;
            }
        }

        return 'assets/img/foto-profil-placeholder.png';
    }

    /**
     * Menampilkan halaman yang mewarisi layout/main.php dengan data umum layout.
     */
    protected function render(string $view, array $data = []): string
    {
        $data = array_merge([
            'title' => 'Dashboard',
            'menu'  => 'dashboard',
            'user'  => $this->identitas(),
            'foto'  => $this->fotoProfil(),
        ], $data);

        return view($view, $data);
    }
}
