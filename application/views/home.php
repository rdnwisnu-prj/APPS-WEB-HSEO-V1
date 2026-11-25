    <!-- ====== start header ====== -->
    <header class="tc-header-style2 pt-70 pb-70 parallaxie">
        <div class="container">
            <div class="content">
                <div class="gx-5">
                    <div class="border-1">
                        <div class="tc-header-slider2">
                            <div class="swiper-container">
                                <div class="swiper-wrapper">
                                    <div class="swiper-slide">
                                        <div class="slider-content">
                                            <h3 class="title"><a href="#">Selamat Datang di
                                                    Website <br> <?php echo $konfig['nama_web']; ?></a></h3>
                                            <div class="text">
                                                <?php echo $konfig['deskripsi_web']; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- arrows -->
                            <div class="swiper-button-next"></div>
                            <div class="swiper-button-prev"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <?php if ($this->session->flashdata('flash')): ?>
    <div class="flash-login" data-flashdata="<?= $this->session->flashdata('flash'); ?>"></div>
    <?php endif; ?>


    <main>
        <section class="banner4 pt-30 pb-30">
            <div class="container">
                <div class="nav-search-style2">
                    <div class="row justify-content-center align-items-center gx-lg-5">
                        <div class="col-lg-4">
                            <div class="info">
                                <h5> Anda mencari produk yang anda inginkan ? <br> Cari disini .. </h5>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <form class="form" id="home-search-form" action="<?= base_url('Produk') ?>" method="get">
                                <span class="color-777 fst-italic text-capitalize mb-2 fsz-13px">Masukan kata
                                    kunci</span>
                                <div class="form-group">
                                    <span class="icon">
                                        <i class="la la-search"></i>
                                    </span>
                                    <input type="text" class="form-control" placeholder="Cari Produk ... "
                                        name="search_keyword" id="search-keyword-home">
                                    <button type="submit">search</button>
                                </div>
                            </form>

                        </div>
                    </div>
                </div>
            </div>
        </section>


        <section class="tc-posts-tabs-style2 pt-70 pb-70 bg-f8f8f8">
            <div class="container">
                <div class="row">
                    <div class="col-lg-9">
                        <div class="tc-technology-style1">
                            <h5 class="wid-title-style2"> Berita Terbaru </h5>

                            <div class="tc-post-overlay-default">
                                <div class="img th-600 img-cover">
                                    <img src="<?= base_url('uploads/img/berita/photo/' . $latest_news['photo_berita']); ?>"
                                        alt="">
                                    <div class="tags">
                                        <a href="#"><?= $latest_news['nama_tags']; ?></a>
                                    </div>
                                </div>
                                <div class="content ps-40 pe-40 pb-40">
                                    <h2 class="title mb-30">
                                        <a
                                            href="<?php echo base_url('Berita/Detail/' . $latest_news['id_berita']); ?>"><?= $latest_news['judul_berita']; ?></a>
                                    </h2>
                                    <div class="meta-bot lh-1">
                                        <ul class="d-flex">
                                            <li class="date me-5">
                                                <a href="#"><i class="la la-calendar me-2"></i>
                                                    <?= date('M d, Y', strtotime($latest_news['tgl_pub_berita'])); ?></a>
                                            </li>
                                            <li class="author me-5">
                                                <a href="#"><i class="la la-user me-2"></i> by
                                                    <?= $latest_news['nama']; ?></a>
                                            </li>
                                            <li class="comment">
                                                <a href="#"><i class="la la-comment me-2"></i>
                                                    <?= $latest_news['total_comments']; ?> Comments
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <div class="tc-post-list-style2">
                                <div class="items">
                                    <?php foreach ($older_news as $news) : ?>
                                    <div class="item pt-30 pb-30 mt-30 border-1 border-bottom brd-gray">
                                        <div class="row">
                                            <div class="col-lg-4">
                                                <div class="img th-200 img-cover">
                                                    <img src="<?= base_url('uploads/img/berita/photo/' . $news['photo_berita']); ?>"
                                                        alt="">
                                                </div>
                                            </div>
                                            <div class="col-lg-8">
                                                <div class="content">
                                                    <div class="news-cat color-999 fsz-13px text-uppercase mb-3">
                                                        <a href="#"><?= $news['nama_tags']; ?></a>
                                                    </div>
                                                    <h3 class="title ltspc--1">
                                                        <a
                                                            href="<?php echo base_url('Berita/Detail/' . $news['id_berita']); ?>"><?= $news['judul_berita']; ?></a>
                                                    </h3>
                                                    <div class="meta-bot lh-1 mt-80">
                                                        <ul class="d-flex">
                                                            <li class="date me-5">
                                                                <a href="#"><i class="la la-calendar me-2"></i>
                                                                    <?= date('M d, Y', strtotime($news['tgl_pub_berita'])); ?></a>
                                                            </li>
                                                            <li class="author me-5">
                                                                <a href="#"><i class="la la-user me-2"></i> by
                                                                    <?= $news['nama']; ?></a>
                                                            </li>
                                                            <li class="comment">
                                                                <a href="#"><i class="la la-comment me-2"></i>
                                                                    <?= $news['total_comments']; ?>
                                                                    Comments</a>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <?php endforeach; ?>
                                    <a href="<?= base_url()?>Berita" class="fsz-13px text-capitalize color-666 mt-20">
                                        <span>Lihat Semua Berita</span>
                                        <i class="las la-angle-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-3">
                        <div class="tc-widget-recent-style2">
                            <h5 class="wid-title-style2"> Agenda Terbaru </h5>
                            <div class="main-card mb-30">
                                <div class="img th-300 img-cover">
                                    <img src="<?= base_url('uploads/img/agenda/banner/' . $latest_agenda['banner_agenda']); ?>"
                                        alt="">
                                    <div class="tags mb-15">
                                        <a href="#"
                                            class="bg-orange text-white py-1 px-3 rounded-pill fsz-10px text-uppercase me-2">Agenda
                                        </a>
                                    </div>
                                </div>
                                <div class="content">
                                    <h4 class="title">
                                        <a
                                            href="<?php echo base_url('Agenda/Detail/' . $latest_agenda['id_agenda']); ?>"><?php echo $latest_agenda['nama_agenda']; // Sesuaikan dengan field 'judul' ?></a>
                                    </h4>
                                    <div class="meta-bot">
                                        <ul class="d-flex">
                                            <li class="date me-4">
                                                <a href="#"><i class="la la-calendar me-1"></i>
                                                    <?php echo date('M d, Y', strtotime($latest_agenda['tgl_agenda'])); // Format tanggal ?>
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="tc-widget-popular-list">
                                <?php foreach ($latest_agendas as $agenda) : ?>
                                <a href="<?php echo base_url('Agenda/Detail/' . $agenda['id_agenda']); ?>" class="item">
                                    <div class="img img-cover th-50">
                                        <img src="<?= base_url('uploads/img/agenda/banner/' . $agenda['banner_agenda']); ?>"
                                            alt="">
                                    </div>
                                    <div class="info">
                                        <h6 class="title fw-bold">
                                            <?php echo substr($agenda['nama_agenda'], 0, 25); ?><?php echo (strlen($agenda['nama_agenda']) > 25) ? '...' : ''; ?>
                                        </h6>

                                    </div>
                                </a>
                                <?php endforeach; ?>
                            </div>

                            <!-- widget tags -->
                            <div class="tc-widget-tags-style2">
                                <h5 class="wid-title-style2"> Hot Tags Today </h5>
                                <div class="tags-content">
                                    <?php foreach ($tags as $tag): ?>
                                    <a href="#"><?= $tag['nama_tags']; ?></a>
                                    <?php endforeach; ?>

                                </div>
                            </div>

                            <!-- widget-adbox -->
                            <div class="tc-widget-adbox-style1 mb-30">
                                <?php if (!empty($iklan_kecil)): ?>
                                <?php foreach ($iklan_kecil as $iklan): ?>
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
                </div>
            </div>
            </div>
        </section>
        <!-- ====== end posts tabs ====== -->




        <!-- ====== start trending posts ====== -->
        <section class="tc-trends-news-style2 pt-70 pb-70">
            <div class="container">
                <div class="content">
                    <div class="section-title-style2 mb-30">
                        <h3>Artikel Terbaru</h3>
                    </div>
                    <div class="tc-trends-news-slider2">
                        <div class="swiper-container">
                            <div class="swiper-wrapper">
                                <?php foreach ($artikel as $art): ?>
                                <div class="swiper-slide">
                                    <div class="card-item">
                                        <div class="img img-cover">
                                            <img src="<?= base_url('uploads/img/artikel/photo/' . $art['photo_artikel']); ?>"
                                                alt="">
                                        </div>
                                        <div class="info">
                                            <div class="tags mt-20">
                                                <a href=""
                                                    class="bg-primary text-white py-1 px-3 rounded-pill fsz-12px text-uppercase me-2">Berita</a>
                                            </div>
                                            <h4 class="title mt-20">
                                                <a href="<?php echo base_url('Artikel/Detail/' . $art['id_artikel']) ?>"
                                                    class="hover-underline">
                                                    <?= $art['judul_artikel']; ?>
                                                </a>
                                            </h4>
                                            <div class="meta-bot lh-1 text-capitalize color-666 fsz-13px mt-30">
                                                <ul class="d-flex">
                                                    <li class="date me-4">
                                                        <a href="#"><i class="la la-calendar me-1"></i>
                                                            <?= format_indo(date($art['tgl_pub_artikel'])); ?></a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <!-- pagination -->
                        <div class="swiper-pagination"></div>
                    </div>
                </div>
            </div>
        </section>
        <!-- ====== end trending posts ====== -->


        <!-- ====== start banner5 ====== -->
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
        <!-- ====== end banner5 ====== -->
    </main>
    <!--End-Contents-->