<header class="tc-about-header">
    <div class="container">
        <div class="content">
            <div class="title">
                <h2>Detail Galeri</h2>
            </div>
            <div class="links">
                <a href="<?= base_url()?>">Beranda</a>
                <span class="icon"> <i class="la la-angle-right"></i> </span>
                <a href="<?= base_url()?>Galeri">Galeri</a>
                <span class="icon"> <i class="la la-angle-right"></i> </span>
                <a href="<?= base_url()?>About">Detail Galeri</a>
            </div>
        </div>
    </div>
</header>

<main>
    <section class="footer-style4 pt-70 bg-f8f8f8">
        <div class="container">
            <h3 class="color-000 text-uppercase fw-bold"><?php echo $galeri['nama_galeri']?></h3>
            <p class="text-muted mb-30"><?php echo format_indo(date($galeri['tgl_galeri'])); ?></p>
            <div class="content pt-30 pb-80 text-center">
                <div class="insta-imgs">
                    <div class="row gx-2">
                        <?php foreach ($foto_galeri as $foto): ?>
                        <div class="col-lg-4 col-md-4 mb-10">
                            <a href="<?php echo base_url('uploads/img/galeri/foto/' . $foto['foto']); ?>"
                                class="img img-cover" data-fancybox="insta">
                                <img src="<?php echo base_url('uploads/img/galeri/foto/' . $foto['foto']); ?>" alt="">
                                <span class="icon">
                                    <i class="la la-image"></i>
                                </span>
                            </a>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

</main>