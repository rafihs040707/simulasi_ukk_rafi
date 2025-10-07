<?php include 'header.php'; ?>

<?php
$ekskuls = [
    [
        "nama" => "English Club",
        "image" => "image/e1.png"
    ],
    [
        "nama" => "IT Club",
        "image" => "image/e2.png"
    ],
    [
        "nama" => "Paskibra",
        "image" => "image/e3.png"
    ],
    [
        "nama" => "Perisai Diri",
        "image" => "image/e4.jpg"
    ],
];
?>

<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <h2 class="text-center my-3">Ekstrakurikuler</h2>
            <div class="row">
                <?php foreach ($ekskuls as $ekskul) : ?>
                    <div class="col-lg-3">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="text-center"><?= $ekskul["nama"] ?></h3>
                            </div>
                            <div class="card-body text-center">
                                <img src="<?= $ekskul["image"] ?>" class="img-fluid h-75 w-75 img-shadow">
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>






<?php include 'footer.php'; ?>