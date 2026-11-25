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
                                <h5> Artikel </h5>
                            </div>
                        </div>
                        <div class="tc-post-list-style3">
                            <div class="items" id="artikel-container">
                                <?php if (empty($artikel)) : ?>
                                <p class="text-center">Artikel tidak ditemukan.</p>
                                <?php endif; ?>
                            </div>
                            <div class="pagination style-1 color-main justify-content-center mt-60"
                                id="pagination-container">
                                <!-- Pagination akan di-generate oleh JavaScript -->
                            </div>
                        </div>

                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="p-30 radius-7 border bg-white mb-30">
                        <h6 class="fsz-14px text-uppercase mb-20"> Cari </h6>
                        <form action="<?php echo base_url('Artikel'); ?>" method="get">
                            <div class="input-group">
                                <input type="text" name="keyword" class="form-control" placeholder="Cari artikel..."
                                    value="<?php echo $this->input->get('keyword'); ?>">
                                <button class="btn btn-outline-success" type="submit" id="button-addon2"> Cari </button>
                            </div>
                        </form>
                    </div>


                    <div class="p-30 radius-7 border bg-white mb-30">
                        <p class="fsz-14px text-uppercase mb-20"> berita terakhir </p>

                        <?php foreach (array_slice($artikel, 0, 5) as $item): ?>
                        <a href="<?php echo base_url('Artikel/Detail/' . $item['id_artikel']); ?>" class="d-flex my-3">
                            <span class="icon-6 rounded-circle bg-dark me-3 flex-shrink-0 op-4 mt-10"></span>
                            <h6 class="fsz-16px">
                                <?= $item['judul_artikel'] ?>
                            </h6>
                        </a>
                        <?php endforeach; ?>
                    </div>

                    <div class="tc-widget-tags-style10 p-30 bg-white radius-7 border mt-10 mb-30">
                        <h6 class="color-000 text-uppercase mb-20"> Kategori </h6>
                        <div class="tags-content">
                            <?php foreach ($artikel as $item): ?>
                            <a href="#"><?= $item['nama_kategori'] ?></a>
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