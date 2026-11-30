    <!-- Sidebar -->
    <aside class="main-sidebar sidebar-dark-primary elevation-4">
        <a href="<?= base_url('dashboard') ?>" class="brand-link">
            <img src="<?= base_url('assets/img/AdminLTELogo.png') ?>" alt="Logo" class="brand-image img-circle elevation-3" style="opacity:.8">
            <span class="brand-text font-weight-light">CI4 Project</span>
        </a>

        <div class="sidebar">
            <div class="user-panel mt-3 pb-3 mb-3 d-flex">
                <div class="image">
                    <img src="<?= base_url($foto) ?>" class="img-circle elevation-2" alt="Foto <?= esc($user['nama']) ?>" style="object-fit:cover;">
                </div>
                <div class="info">
                    <a href="<?= base_url('profil') ?>" class="d-block"><?= esc($user['nama']) ?></a>
                </div>
            </div>

            <nav class="mt-2">
                <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                    <li class="nav-header">MENU UTAMA</li>
                    <li class="nav-item">
                        <a href="<?= base_url('dashboard') ?>" class="nav-link <?= ($menu ?? '') === 'dashboard' ? 'active' : '' ?>">
                            <i class="nav-icon fas fa-tachometer-alt"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?= base_url('profil') ?>" class="nav-link <?= ($menu ?? '') === 'profil' ? 'active' : '' ?>">
                            <i class="nav-icon fas fa-user-graduate"></i>
                            <p>Profil Mahasiswa</p>
                        </a>
                    </li>
                    <li class="nav-header">KAMPUS</li>
                    <li class="nav-item">
                        <a href="https://www.instagram.com/iwima.official?hvrq=MTdrNGZtaXh3enE3MA==" target="_blank" rel="noopener" class="nav-link">
                            <i class="nav-icon fab fa-instagram"></i>
                            <p>Instagram Kampus</p>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </aside>
