<header class="tc-about-header">
    <div class="container">
        <div class="content">
            <div class="title">
                <h2> Artikel </h2>
            </div>
            <div class="links">
                <a href="<?= base_url()?>"> Beranda </a>
                <span class="icon"> <i class="la la-angle-right"></i> </span>
                <a href="<?= base_url()?>Artikel"> Artikel </a>
                <span class="icon"> <i class="la la-angle-right"></i> </span>
                <a href="<?= base_url()?>Artikel/Detail"> Detail Artikel </a>
            </div>
        </div>
    </div>
</header>

<main>
    <section class="tc-main-post-style1 bg-f8f8f8 pb-60">
        <div class="container">
            <div class="tc-main-post-title pt-40 pb-40">
                <div class="row">
                    <div class="col-lg-8">
                        <p class="text-uppercase mb-15"><?php echo $artikel['nama_kategori'];?></p>
                        <h2 class="title"><?php echo $artikel['judul_artikel'];?></h2>
                    </div>
                </div>
            </div>
            <div class="meta-nav pt-30 pb-30 border-top border-1 brd-gray">
                <div class="author-side color-666 fsz-13px text-lg-end">
                    <div class="author me-40 d-flex d-lg-inline-flex align-items-center">
                        <span>By</span>
                        <a href="#" class="ms-1"><?php echo $artikel['nama'];?></a>
                    </div>
                    <span class="me-40">
                        <a href="#"><i class="la la-calendar me-1"></i> Dec 14, 2022</a>
                    </span>
                </div>
            </div>
            <div class="tc-main-post-img img-cover mb-50">
                <img src="<?php echo base_url('uploads/img/artikel/banner/' . $artikel['banner_artikel']); ?>" alt="">
            </div>
            <div class="tc-main-post-content color-000">
                <div class="info-text mt-30">
                    <?php echo $artikel['konten_artikel'];?>
                </div>
            </div>

            <div class="btm-share-post mt-50">
                <div class="row items">
                    <div class="col-lg-6">
                        <div class="author me-40 d-flex d-lg-inline-flex align-items-center">
                            <p class="text-capitalize me-20 mb-2 mb-lg-0"> <?php echo $artikel['nama'];?></p>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="btm-sharing d-lg-flex align-items-lg-center justify-content-lg-end">
                            <p class="text-capitalize me-20 mb-2 mb-lg-0">Share</p>
                            <div class="share-icons">
                                <a href="#"> <i class="la la-twitter"></i> </a>
                                <a href="#"> <i class="la la-facebook-f"></i> </a>
                                <a href="#"> <i class="la la-instagram"></i> </a>
                                <a href="#"> <i class="la la-youtube"></i> </a>
                                <a href="#"> <i class="la la-spotify"></i> </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="banner5 pt-70 pb-70 bg-gray1">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <?php if (!empty($iklan_besar)): ?>
                    <?php foreach ($iklan_besar as $iklan): ?>
                    <a href="<?php echo $iklan->link_ads; ?>" class="img" target="_blank">
                        <img src="<?php echo base_url('uploads/img/iklan/' . $iklan->img_ads); ?>" alt="">
                    </a>
                    <?php endforeach; ?>
                    <?php else: ?>
                    <p>Tidak ada iklan yang tersedia.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

</main>