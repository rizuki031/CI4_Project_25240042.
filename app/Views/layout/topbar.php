    <!-- Navbar -->
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-widget="pushmenu" href="#" role="button" aria-label="Buka atau tutup menu"><i class="fas fa-bars"></i></a>
            </li>
            <li class="nav-item d-none d-sm-inline-block">
                <a href="<?= base_url('dashboard') ?>" class="nav-link">Dashboard</a>
            </li>
            <li class="nav-item d-none d-sm-inline-block">
                <a href="<?= base_url('profil') ?>" class="nav-link">Profil</a>
            </li>
        </ul>

        <ul class="navbar-nav ml-auto">
            <li class="nav-item dropdown user-menu">
                <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">
                    <img src="<?= base_url($foto) ?>" class="user-image img-circle elevation-1" alt="Foto <?= esc($user['nama']) ?>" style="object-fit:cover;">
                    <span class="d-none d-md-inline"><?= esc($user['nama']) ?></span>
                </a>
                <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                    <li class="user-header bg-primary">
                        <img src="<?= base_url($foto) ?>" class="img-circle elevation-2" alt="Foto <?= esc($user['nama']) ?>" style="object-fit:cover;">
                        <p>
                            <?= esc($user['nama']) ?>
                            <small>NIM <?= esc($user['nim']) ?></small>
                        </p>
                    </li>
                    <li class="user-footer">
                        <a href="<?= base_url('profil') ?>" class="btn btn-default btn-flat">Profil</a>
                        <a href="<?= base_url('dashboard') ?>" class="btn btn-default btn-flat float-right">Dashboard</a>
                    </li>
                </ul>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-widget="fullscreen" href="#" role="button" aria-label="Layar penuh"><i class="fas fa-expand-arrows-alt"></i></a>
            </li>
        </ul>
    </nav>
