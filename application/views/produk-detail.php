<header class="tc-about-header">
    <div class="container">
        <div class="content">
            <div class="title">
                <h2> Detail Produk </h2>
            </div>
            <div class="links">
                <a href="<?= base_url()?>">Beranda</a>
                <span class="icon"> <i class="la la-angle-right"></i> </span>
                <a href="<?= base_url()?>Produk">Produk</a>
                <span class="icon"> <i class="la la-angle-right"></i> </span>
                <a href="#">Detail Produk</a>
            </div>
        </div>
    </div>
</header>

<main class="product-page">
    <section class="product pt-70 pb-70 bg-f8f8f8">
        <div class="container">
            <div class="content">
                <?php if (!empty($produk)): ?>
                <div class="row gx-5">
                    <div class="col-lg-6">
                        <div class="product-card">
                            <div class="img">
                                <img src="<?php echo base_url('uploads/img/member/produk/' . $produk['foto_produk']); ?>"
                                    alt="<?php echo $produk['nama_produk']; ?>">
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="product-info">
                            <h6 class="category">Profil Perusahaan</h6>
                            <h5 class="title text-gakeslab"><?php echo $produk['nama_perusahaan']; ?></h5>
                            <div class="more-info pt-20 mt-1 brd-gray">
                                <dl class="row">
                                    <dt class="col-sm-3">
                                        <h6>Alamat Perusahaan</h6>
                                    </dt>
                                    <dd class="col-sm-9">
                                        <p><?php echo $produk['alamat_perusahaan']; ?></p>
                                    </dd>

                                    <dt class="col-sm-3">
                                        <h6>Website</h6>
                                    </dt>
                                    <dd class="col-sm-9">
                                        <p><?php echo $produk['nama_web_perusahaan']; ?></p>
                                    </dd>

                                    <dt class="col-sm-3">
                                        <h6>Email</h6>
                                    </dt>
                                    <dd class="col-sm-9">
                                        <p><?php echo $produk['email_perusahaan']; ?></p>
                                    </dd>
                                </dl>
                            </div>

                            <div id="product-detail"
                                class="product-detail more-info pt-20 mt-1 border-1 border-top brd-gray">
                                <h6 class="category">Produk <?php echo $produk['nama_perusahaan']; ?></h6>
                                <h5 class="title" id="product-name"><?php echo $produk['nama_produk']; ?></h5>
                                <div class="info-text" id="product-desc"><?php echo $produk['desc_produk']; ?></div>
                                <div class="more-info pt-20 mt-1 mb-3 brd-gray">
                                    <dl class="row">
                                        <dt class="col-sm-3">
                                            <h6>Tipe</h6>
                                        </dt>
                                        <dd class="col-sm-9">
                                            <p id="product-type"><?php echo $produk['tipe_produk']; ?></p>
                                        </dd>
                                        <dt class="col-sm-3">
                                            <h6>Kategori</h6>
                                        </dt>
                                        <dd class="col-sm-9">
                                            <p id="product-category"><?php echo $produk['kategori']; ?></p>
                                        </dd>
                                    </dl>
                                </div>
                                <a href="https://api.whatsapp.com/send?phone=<?php echo $produk['tlp_perusahaan']; ?>"
                                    class="btn bg-gakeslab rounded-pill" blank">
                                    <span>Hubungi Perusahaan</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php else: ?>
                <p>Produk tidak ditemukan untuk member ini.</p>
                <?php endif; ?>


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