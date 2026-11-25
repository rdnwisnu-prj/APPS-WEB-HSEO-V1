<header class="tc-about-header">
    <div class="container">
        <div class="content">
            <div class="title">
                <h2> Produk </h2>
            </div>
            <div class="links">
                <a href="<?= base_url()?>"> Beranda </a>
                <span class="icon"> <i class="la la-angle-right"></i> </span>
                <a href="<?= base_url()?>Produk">Produk</a>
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
                        <h3>Produk</h3>
                    </div>
                    <div class="col-lg-6 col-md-8 col-sm-12 mt-3 mt-lg-0">
                        <div class="row justify-content-between">
                            <div class="d-flex justify-content-end col-md-6 col-sm-12 col-12">
                                <form id="produk-search-form" action="<?= base_url('Produk') ?>" method="get">
                                    <div class="input-group">
                                        <input type="text" name="search_keyword" class="form-control"
                                            value="<?= isset($_GET['search_keyword']) ? $_GET['search_keyword'] : '' ?>"
                                            aria-label="Recipient's username" aria-describedby="button-addon2"
                                            placeholder="Cari Produk..">
                                        <button class="btn btn-outline-success" type="submit" id="button-addon2">
                                            Cari</button>
                                    </div>
                                </form>

                            </div>
                            <div class="d-flex justify-content-end col-md-6 col-sm-12 col-12">
                                <select class="form-select" id="category-filter">
                                    <option value="">Pilih Kategori Produk</option>
                                    <?php foreach ($kategori as $kat): ?>
                                    <option value="<?= $kat['id']; ?>"
                                        <?= isset($_GET['category']) && $_GET['category'] == $kat['id'] ? 'selected' : '' ?>>
                                        <?= $kat['kategori']; ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            <div class="tc-products">
                <div class="row" id="produk-container">
                </div>

                <div class="pagination style-1 color-main justify-content-center mt-60" id="pagination-produk">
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