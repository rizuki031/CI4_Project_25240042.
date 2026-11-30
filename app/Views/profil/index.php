<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <!-- Kartu foto, nama, dan NIM -->
    <div class="col-md-4">
        <div class="card card-primary card-outline">
            <div class="card-body box-profile text-center">
                <img class="img-fluid img-circle elevation-2 mb-3" src="<?= base_url($foto) ?>" alt="Foto <?= esc($mahasiswa['nama']) ?>" style="width:180px;height:180px;object-fit:cover;">
                <h3 class="profile-username"><?= esc($mahasiswa['nama']) ?></h3>
                <p class="text-muted"><?= esc($mahasiswa['prodi']) ?> &middot; <?= esc($mahasiswa['kampus']) ?></p>

                <ul class="list-group list-group-unbordered mb-3 text-left">
                    <li class="list-group-item">
                        <b>Nama</b> <span class="float-right"><?= esc($mahasiswa['nama']) ?></span>
                    </li>
                    <li class="list-group-item">
                        <b>NIM</b> <span class="float-right"><?= esc($mahasiswa['nim']) ?></span>
                    </li>
                    <li class="list-group-item">
                        <b>Angkatan</b> <span class="float-right"><?= esc($mahasiswa['angkatan']) ?></span>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <!-- Tentang saya -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-user mr-1"></i> Tentang Saya</h3>
            </div>
            <div class="card-body">
                <p class="mb-0"><?= esc($mahasiswa['tentang']) ?></p>
            </div>
        </div>

        <!-- Alamat dan hubungi saya -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-map-marker-alt mr-1"></i> Alamat &amp; Hubungi Saya</h3>
            </div>
            <div class="card-body">
                 <strong><i class="fas fa-map-marker-alt mr-1"></i> Alamat</strong>
                <p class="text-muted"><?= esc($mahasiswa['alamat']) ?></p>
                <hr>
                <strong><i class="fab fa-instagram mr-1"></i> Instagram</strong>
                <p class="text-muted mb-0">
                    <a href="<?= esc($mahasiswa['instagram']['url'], 'html') ?>" target="_blank" rel="noopener"><?= esc($mahasiswa['instagram']['label']) ?></a>
                </p>
            </div>
        </div>

        <!-- Sosial media kampus -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-university mr-1"></i> Sosial Media Kampus</h3>
            </div>
            <div class="card-body">
                <strong><i class="fab fa-instagram mr-1"></i> Instagram <?= esc($mahasiswa['kampus']) ?></strong>
                <p class="text-muted mb-0">
                    <a href="<?= esc($mahasiswa['instagram_kampus']['url'], 'html') ?>" target="_blank" rel="noopener"><?= esc($mahasiswa['instagram_kampus']['label']) ?></a>
                </p>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
