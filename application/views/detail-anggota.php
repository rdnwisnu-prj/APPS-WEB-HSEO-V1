<header class="tc-about-header">
    <div class="container">
        <div class="content">
            <div class="title">
                <h2> Detail Member </h2>
            </div>
            <div class="links">
                <a href="<?= base_url()?>">Beranda</a>
                <span class="icon"> <i class="la la-angle-right"></i> </span>
                <a href="<?= base_url()?>Anggota">Anggota</a>
                <span class="icon"> <i class="la la-angle-right"></i> </span>
                <a href="#">Detail Anggota</a>
            </div>
        </div>
    </div>
</header>

<main class="product-page">
    <section class="product pt-70 pb-70 bg-f8f8f8">
        <div class="container">
            <div class="content">
                <div class="row gx-5">
                    <div class="col-lg-3 col-md-3 col-sm-12 col-xs-12 mb-30">
                        <div class="product-card">
                            <div class="img">
                                <img src="<?php echo base_url(); ?>uploads/img/member/logo/<?php echo $member['logo_perusahaan']?>"
                                    alt="">
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-9 col-md-9 col-sm-12 col-xs-12">
                        <div class="product-info">
                            <h6 class="category">Profil Perushaan</h6>
                            <h5 class="title text-gakeslab"><?php echo $member['nama_perusahaan'];?></h5>
                            <div class="more-info pt-20 mt-1 brd-gray">
                                <dl class="row">

                                    <dt class="col-sm-3">
                                        <h6>Alamat Perusahaan</h6>
                                    </dt>
                                    <dd class="col-sm-9">
                                        <p> <?php echo $member['alamat_perusahaan'];?></p>
                                    </dd>

                                    <dt class="col-sm-3">
                                        <h6>Wilayah</h6>
                                    </dt>
                                    <dd class="col-sm-9">
                                        <p><?php echo $member['nama_kota'];?></p>
                                    </dd>

                                    <dt class="col-sm-3">
                                        <h6>No Tlp Perusahaan</h6>
                                    </dt>
                                    <dd class="col-sm-9">
                                        <p><?php echo $member['tlp_perusahaan'];?></p>
                                    </dd>

                                    <dt class="col-sm-3">
                                        <h6>Email</h6>
                                    </dt>
                                    <dd class="col-sm-9">
                                        <p><?php echo $member['email_perusahaan'];?></p>
                                    </dd>

                                    <dt class="col-sm-3">
                                        <h6>Kategori Peursahaan</h6>
                                    </dt>
                                    <dd class="col-sm-9">
                                        <p><?php echo $member['kategori_perusahaan'];?></p>
                                    </dd>

                                </dl>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="tc-products-content pt-60 pb-60">
        <div class="container">
            <div class="tc-products-filter">
                <h5>Produk <?php echo $member['nama_perusahaan'];?></h5>
            </div>
            <div class="tc-products">
                <div class="row">
                    <?php foreach ($produk as $pro): ?>
                    <div class="col-lg-4 mb-30">
                        <div class="product-card">
                            <div class="img">
                                <img src="<?= base_url('uploads/img/member/produk/' . $pro['foto_produk']); ?>"
                                    alt="tutor image 1" class="product-image <?= !$isUserLoggedIn ? 'blur' : ''; ?>" />
                                <div class="btns">
                                    <a href="<?= base_url()?>Produk/Details/<?= $pro['id_produk']; ?> " class="butn">
                                        <span> <i class="la la-eye me-2"></i>Lihat Detail</span>
                                    </a>
                                </div>
                            </div>
                            <div class="info pt-30">
                                <a href="" class="title"><?= $pro['nama_produk']; ?></a>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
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