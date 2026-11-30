<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-12">
        <div class="callout callout-info">
            <h5>Selamat datang, <?= esc($user['nama']) ?>!</h5>
            <p class="mb-0">Ini adalah dashboard proyek CodeIgniter 4 yang memakai template AdminLTE. Hari ini <strong><?= esc($tanggal) ?></strong>, pukul <strong id="jam">--:--:--</strong> WIB.</p>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12 col-sm-6 col-md-3">
        <div class="info-box">
            <span class="info-box-icon bg-info elevation-1"><i class="fas fa-id-card"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">NIM</span>
                <span class="info-box-number"><?= esc($user['nim']) ?></span>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-md-3">
        <div class="info-box mb-3">
            <span class="info-box-icon bg-danger elevation-1"><i class="fas fa-fire"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">CodeIgniter</span>
                <span class="info-box-number"><?= esc($ciVersion) ?></span>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-md-3">
        <div class="info-box mb-3">
            <span class="info-box-icon bg-success elevation-1"><i class="fab fa-php"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">PHP</span>
                <span class="info-box-number"><?= esc($phpVersion) ?></span>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-md-3">
        <div class="info-box mb-3">
            <span class="info-box-icon bg-warning elevation-1"><i class="fas fa-book"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Modul Dipelajari</span>
                <span class="info-box-number"><?= count($modul) ?></span>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-list-ul mr-1"></i> Modul Pemrograman Berbasis Web 2</h3>
            </div>
            <div class="card-body table-responsive p-0">
                <table class="table table-hover text-nowrap">
                    <thead>
                        <tr>
                            <th style="width:110px">Pertemuan</th>
                            <th>Judul</th>
                            <th>Topik</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($modul as $m) : ?>
                            <tr>
                                <td><span class="badge badge-primary">Ke-<?= esc($m['pertemuan']) ?></span></td>
                                <td><?= esc($m['judul']) ?></td>
                                <td><?= esc($m['topik']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card card-primary card-outline">
            <div class="card-body box-profile text-center">
                <img class="profile-user-img img-fluid img-circle" src="<?= base_url($foto) ?>" alt="Foto <?= esc($user['nama']) ?>" style="width:100px;height:100px;object-fit:cover;">
                <h3 class="profile-username"><?= esc($user['nama']) ?></h3>
                <p class="text-muted mb-1"><?= esc($user['prodi']) ?></p>
                <p class="text-muted"><?= esc($user['kampus']) ?></p>
                <a href="<?= base_url('profil') ?>" class="btn btn-primary btn-block"><b>Lihat Profil</b></a>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    // Jam digital sederhana pada callout dashboard
    (function () {
        var el = document.getElementById('jam');
        function tick() {
            var d = new Date();
            var p = function (n) { return String(n).padStart(2, '0'); };
            el.textContent = p(d.getHours()) + ':' + p(d.getMinutes()) + ':' + p(d.getSeconds());
        }
        tick();
        setInterval(tick, 1000);
    })();
</script>
<?= $this->endSection() ?>
