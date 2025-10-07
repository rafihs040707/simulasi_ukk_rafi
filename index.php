<?php include 'header.php'; ?>

<div class="container-fluid">

    <div class="row">
        <div class="col-lg-12">
            <h2 class="text-center my-3">Berita</h2>
            <div class="row">
                <div class="col-lg-6">
                    <div class="card">
                        <div class="card-header">
                            <img src="image/b1.png" class="img-fluid">
                        </div>
                        <div class="card-body">
                            <h5 class="float-end">Kamis, 2 Jan 2025</h5>
                            <h4 class="text-center mt-5">SMKN 4 Tasikmalaya Terapkan Aturan Ketat Terhadap Kendaraan Bermotor</h4>
                            <a href="https://radartasik.id/2025/01/02/smkn-4-tasikmalaya-terapkan-aturan-ketat-terhadap-kendaraan-bermotor/" class="btn btn-primary link-dark text-white shadow mt-2" target="_blank">Baca Selengkapnya</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="card">
                        <div class="card-header">
                            <img src="image/b2.png" class="img-fluid">
                        </div>
                        <div class="card-body">
                            <h5 class="float-end">Senin, 7 Okt 2024</h5>
                            <h4 class="text-center mt-5">Tujuh Siswa SMKN 4 Tasikmalaya Raih Beasiswa dari Yayasan Astra Honda Motor</h4>
                            <a href="https://radartasik.id/2024/10/07/tujuh-siswa-smkn-4-tasikmalaya-raih-beasiswa-dari-yayasan-astra-honda-motor/" class="btn btn-primary link-dark text-white shadow mt-2" target="_blank">Baca Selengkapnya</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php
    $galeris = [
        "image/1.JPG",
        "image/2.JPG",
        "image/3.JPG",
        "image/4.JPG",
    ];
    ?>
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <h2 class="text-center my-3">Galeri</h2>
                <div class="row">
                    <?php foreach ($galeris as $galeri) : ?>
                        <div class="col-lg-3 my-3">
                            <img src="<?= $galeri ?>" class="img-fluid img-shadow">
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="text-center">
                <a href="galeri.php" class="btn btn-primary link-dark text-white shadow mt-3">Intip Lainnya</a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <h2 class="text-center my-3">Statistik</h2>
            <div class="row justify-content-evenly">
                <div class="col-lg-3">
                    <div class="card text-center my-auto bg-primary text-white">
                        <h3>Peserta Didik</h3>
                        <h4>1500</h4>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="card text-center my-auto bg-primary text-white">
                        <h3>Guru</h3>
                        <h4>100</h4>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="card text-center my-auto bg-primary text-white">
                        <h3>Rombel</h3>
                        <h4>45</h4>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="card text-center my-auto bg-primary text-white">
                        <h3>Program Keahlian</h3>
                        <h4>5</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php
    $pks = [
        [
            "nama" => "PPLG",
            "image" => "image/pplg.png",
            "deskripsi" => "Pengembangan Perangkat Lunak dan Gim",
        ],
        [
            "nama" => "TJKT",
            "image" => "image/tkj.png",
            "deskripsi" => "Teknik Jaringan Komputer dan Telekomunikasi",
        ],
        [
            "nama" => "TBSM",
            "image" => "image/tbsm.png",
            "deskripsi" => "Teknik Bisnis Sepeda Motor",
        ],
        [
            "nama" => "DKV",
            "image" => "image/dkv.png",
            "deskripsi" => "Desain Komunikasi Visual",
        ],
        [
            "nama" => "TOI",
            "image" => "image/toi.png",
            "deskripsi" => "Teknik Otomasi Industri",
        ],
    ];
    ?>

    <div class="row">
        <div class="col-lg-12">
            <h2 class="text-center my-3">Program Keahlian</h2>
            <div class="row justify-content-evenly">
                <?php foreach ($pks as $pk) : ?>
                    <div class="col-lg-4 my-4">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="text-center"><?= $pk["nama"] ?></h3>
                            </div>
                            <div class="card-body text-center">
                                <img src="<?= $pk["image"] ?>" class="img-fluid img-shadow">
                            </div>
                            <div class="card-footer">
                                <h4 class="text-center"><?= $pk["deskripsi"] ?></h4>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>



</div>



<?php include 'footer.php'; ?>