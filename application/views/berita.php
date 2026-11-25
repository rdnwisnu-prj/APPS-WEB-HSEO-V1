<header class="tc-about-header">
    <div class="container">
        <div class="content">
            <div class="title">
                <h2> Berita </h2>
            </div>
            <div class="links">
                <a href="<?= base_url()?>"> Beranda </a>
                <span class="icon"> <i class="la la-angle-right"></i> </span>
                <a href="<?= base_url()?>Berita"> Berita </a>
            </div>
        </div>
    </div>
</header>

<main>

    <section class="posts bg-f8f8f8 pb-80 pt-80">
        <div class="container">
            <div class="row">
                <div class="col-lg-9">
                    <div class="mb-30">
                        <div class="row text-uppercase fsz-14px mb-20">
                            <div class="col-lg-6">
                                <h5> Berita </h5>
                            </div>
                        </div>
                        <?php 
                        // Mulai looping berita
                        $first = ($current_page == 1); // Tampilkan berita pertama dengan tampilan pertama hanya pada halaman pertama
                        foreach ($berita as $item): 
                            if ($first): 
                                // Tampilkan berita pertama dengan tampilan pertama
                        ?>
                        <div class="tc-post-grid-default">
                            <div class="item">
                                <div class="img img-cover th-330">
                                    <img src="<?php echo base_url('uploads/img/berita/banner/' . $item['banner_berita']); ?>"
                                        alt="">
                                </div>
                                <div class="content pt-30 pb-30">
                                    <div class="date mb-20 fsz-14px">
                                        <?php 
                                        $tags = explode(',', $item['nama_tags']); 
                                        foreach ($tags as $tag): ?>
                                        <a href="#"
                                            class="tag py-2 px-4 border-1 border brd-gakeslab rounded-pill me-2">
                                            <?php echo trim($tag); ?>
                                        </a>
                                        <?php endforeach; ?>
                                    </div>
                                    <h2 class="title mb-20">
                                        <a href="<?php echo base_url('Berita/Detail/' . $item['id_berita']); ?>">
                                            <?php echo $item['judul_berita']; ?>
                                        </a>
                                    </h2>
                                    <div class="text color-666">
                                        <?php echo (strlen($item['konten_berita']) > 100) ? substr($item['konten_berita'], 0, 100) . '[...]' : $item['konten_berita']; ?>
                                    </div>
                                    <div class="meta-bot lh-1 mt-40">
                                        <ul class="d-flex">
                                            <li class="date me-5"><a href="#"><i class="la la-calendar me-2"></i>
                                                    <?php echo date('M d, Y', strtotime($item['tgl_pub_berita'])); ?></a>
                                            </li>
                                            <li class="author me-5"><a href="#"><i class="la la-user me-2"></i> by
                                                    <?php echo $item['nama']; ?></a></li>
                                            <li class="comment">
                                                <a href="#">
                                                    <i class="la la-comment me-2"></i>
                                                    <?= $item['total_comments']; ?> Comments
                                                </a>
                                            </li>

                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php 
                        $first = false; // Ubah flag setelah menampilkan berita pertama
                        else: 
                        // Tampilkan berita berikutnya dengan tampilan kedua
                        ?>
                        <div class="tc-post-list-style3">
                            <div class="items">
                                <div class="item pb-30 pt-30">
                                    <div class="row">
                                        <div class="col-lg-4">
                                            <div class="img img-cover th-250 radius-5 overflow-hidden">
                                                <img src="<?php echo base_url('uploads/img/berita/banner/' . $item['banner_berita']); ?>"
                                                    alt="">
                                            </div>
                                        </div>
                                        <div class="col-lg-8">
                                            <div class="content mt-4 mt-lg-0">
                                                <div class="date mb-20 fsz-14px">
                                                    <?php 
                                        $tags = explode(',', $item['nama_tags']); 
                                        foreach ($tags as $tag): ?>
                                                    <a href="#"
                                                        class="tag py-2 px-4 border-1 border brd-gakeslab rounded-pill me-2">
                                                        <?php echo trim($tag); ?>
                                                    </a>
                                                    <?php endforeach; ?>
                                                </div>
                                                <h4 class="title mb-20">
                                                    <a
                                                        href="<?php echo base_url('Berita/Detail/' . $item['id_berita']); ?>">
                                                        <?php echo $item['judul_berita']; ?>
                                                    </a>
                                                </h4>
                                                <div class="text color-666">
                                                    <?php echo (strlen($item['konten_berita']) > 100) ? substr($item['konten_berita'], 0, 100) . '[...]' : $item['konten_berita']; ?>
                                                </div>
                                                <div class="meta-bot fsz-12px color-999">
                                                    <ul class="d-flex">
                                                        <li class="date me-5"><a href="#"><i
                                                                    class="la la-calendar me-2"></i>
                                                                <?php echo date('M d, Y', strtotime($item['tgl_pub_berita'])); ?></a>
                                                        </li>
                                                        <li class="author me-5"><a href="#"><i
                                                                    class="la la-user me-2"></i> by
                                                                <?php echo $item['nama']; ?></a></li>
                                                        <li class="comment">
                                                            <a href="#">
                                                                <i class="la la-comment me-2"></i>
                                                                <?= $item['total_comments']; ?> Comments
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php 
                        endif; 
                        endforeach; 
                        ?>
                    </div>
                    <div class="pagination style-1 color-main justify-content-center mt-60">
                        <?php if ($current_page > 1): ?>
                        <a href="<?php echo base_url('Berita/index/' . ($current_page - 1)) . ($keyword ? '?q=' . urlencode($keyword) : ''); ?>"
                            class="page-link"><span>Prev</span></a>
                        <?php endif; ?>
                        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                        <a href="<?php echo base_url('Berita/index/' . $i) . ($keyword ? '?q=' . urlencode($keyword) : ''); ?>"
                            class="page-link <?php echo ($i == $current_page) ? 'active' : ''; ?>">
                            <span><?php echo $i; ?></span>
                        </a>
                        <?php endfor; ?>
                        <?php if ($current_page < $total_pages): ?>
                        <a href="<?php echo base_url('Berita/index/' . ($current_page + 1)) . ($keyword ? '?q=' . urlencode($keyword) : ''); ?>"
                            class="page-link"><span>Next</span></a>
                        <?php endif; ?>
                    </div>

                </div>

                <div class="col-lg-3">
                    <div class="p-30 radius-7 border bg-white mb-30">
                        <h6 class="fsz-14px text-uppercase mb-20"> Cari </h6>
                        <form action="<?php echo base_url('Berita/index'); ?>" method="get">
                            <div class="input-group">
                                <input type="text" name="q" class="form-control" placeholder="Cari berita..."
                                    value="<?php echo isset($keyword) ? $keyword : ''; ?>">
                                <button class="btn btn-outline-success" type="submit">Cari</button>
                            </div>
                        </form>
                    </div>

                    <div class="p-30 radius-7 border bg-white mb-30">
                        <p class="fsz-14px text-uppercase mb-20"> berita terakhir </p>

                        <?php foreach ($berita as $item): ?>
                        <a href="<?php echo base_url('Berita/Detail/' . $item['id_berita']); ?>" class="d-flex my-3">
                            <span class="icon-6 rounded-circle bg-dark me-3 flex-shrink-0 op-4 mt-10"></span>
                            <h6 class="fsz-16px">
                                <?= htmlspecialchars($item['judul_berita'], ENT_QUOTES, 'UTF-8') ?>
                            </h6>
                        </a>
                        <?php endforeach; ?>

                    </div>

                    <div class="tc-widget-tags-style10 p-30 bg-white radius-7 border mt-10 mb-30">
                        <h6 class="color-000 text-uppercase mb-20"> Tags </h6>
                        <div class="tags-content">
                            <?php foreach ($berita as $item): ?>
                            <a href="#"><?= htmlspecialchars($item['nama_tags'], ENT_QUOTES, 'UTF-8') ?></a>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="tc-widget-survey-style10 radius-7 border">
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
    </section>

</main>