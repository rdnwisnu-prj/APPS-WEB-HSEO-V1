<header class="tc-about-header">
    <div class="container">
        <div class="content">
            <div class="title">
                <h2> Anggota </h2>
            </div>
            <div class="links">
                <a href="<?= base_url()?>"> Beranda </a>
                <span class="icon"> <i class="la la-angle-right"></i> </span>
                <a href="<?= base_url()?>Anggota"> Anggota </a>
            </div>
        </div>
    </div>
</header>

<main>

    <section class="tc-products-content pt-60 pb-60 bg-f8f8f8">
        <div class="container">
            <div class="tc-products-filter">
                <div class="row justify-content-between align-items-center">
                    <div class="col-lg-6 col-md-4 col-sm-12">
                        <h3>Anggota</h3>
                    </div>
                    <div class="col-lg-6 col-md-8 col-sm-12 mt-3 mt-lg-0">
                        <form action="" method="get">
                            <div class="input-group">
                                <input type="text" name="keyword" id="search-keyword" class="form-control"
                                    placeholder="Cari Anggota..">
                                <button class="btn btn-outline-success" type="submit" id="button-addon2"> Cari </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="row" id="member-container">
            </div>

            <div class="pagination style-1 color-main justify-content-center mt-60" id="pagination-member">
            </div>
        </div>
    </section>
    <!-- ====== end products content ====== -->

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