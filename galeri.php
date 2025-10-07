<?php include 'header.php'; ?>

<?php
$galeris = [
    "image/1.JPG",
    "image/2.JPG",
    "image/3.JPG",
    "image/4.JPG",
    "image/5.JPG",
    "image/6.JPG",
    "image/7.JPG",
    "image/8.JPG",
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
    </div>
</div>





<?php include 'footer.php'; ?>