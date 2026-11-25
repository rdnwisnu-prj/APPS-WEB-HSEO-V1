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
                <span class="icon"> <i class="la la-angle-right"></i> </span>
                <a href="<?= base_url()?>Berita/Detail"> Detail Berita </a>
            </div>
        </div>
    </div>
</header>

<?php if ($this->session->flashdata('success')): ?>
<div class="flash-data" data-flashdata="<?= $this->session->flashdata('success'); ?>"></div>
<?php endif; ?>

<?php if ($this->session->flashdata('error')): ?>
<div class="flash-failed" data-flashdata="<?= $this->session->flashdata('error'); ?>"></div>
<?php endif; ?>


<main>
    <section class="tc-main-post-style1 bg-f8f8f8 pb-60">
        <div class="container">
            <div class="tc-main-post-title pt-40 pb-40">
                <div class="row">
                    <div class="col-lg-8">
                        <p class="text-uppercase mb-15">Berita</p>
                        <h2 class="title"><?php echo $berita['judul_berita'];?></h2>
                    </div>
                </div>
            </div>
            <div class="meta-nav pt-30 pb-30 border-top border-1 brd-gray">
                <div class="author-side color-666 fsz-13px text-lg-end">
                    <div class="author me-40 d-flex d-lg-inline-flex align-items-center">
                        <span>By</span>
                        <a href="#" class="ms-1"><?php echo $berita['nama'];?></a>
                    </div>
                    <span class="me-40">
                        <a href="#"><i class="la la-calendar me-1"></i>
                            <?php echo date('M d, Y', strtotime($berita['tgl_pub_berita'])); ?></a>
                    </span>
                    <span class="">
                        <a href="#"><i class="la la-comment me-1"></i> 0 Comments</a>
                    </span>
                </div>
            </div>
            <div class="tc-main-post-img img-cover mb-50">
                <img src="<?php echo base_url('uploads/img/berita/banner/' . $berita['photo_berita']); ?>" alt="">
            </div>
            <div class="tc-main-post-content color-000">
                <p class="info-text mt-40">
                    <?php echo $berita['konten_berita'];?>
                </p>
            </div>

            <div class="btm-share-post mt-50">
                <div class="row items">
                    <div class="col-lg-6">
                        <div class="btm-tags mb-4 mb-lg-0">
                            <a href="#"><?php echo $berita['nama_tags'];?></a>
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

    <section class="tc-next-prev-post bg-f8f8f8">
        <div class="container">
            <div class="tc-next-prev-post-slider">
                <div class="swiper-container">
                    <div class="swiper-wrapper">
                        <?php if (!empty($previous_berita)): ?>
                        <div class="swiper-slide">
                            <a href="<?php echo base_url('berita/detail/' . $previous_berita['id_berita']); ?>"
                                class="item">
                                <p class="color-666 fsz-12px text-uppercase">Sebelumnya</p>
                                <h6 class="title"><?php echo $previous_berita['judul_berita']; ?></h6>
                            </a>
                        </div>
                        <?php endif; ?>

                        <?php if (!empty($next_berita)): ?>
                        <div class="swiper-slide">
                            <a href="<?php echo base_url('berita/detail/' . $next_berita['id_berita']); ?>"
                                class="item">
                                <p class="color-666 fsz-12px text-uppercase">Selanjutnya</p>
                                <h6 class="title"><?php echo $next_berita['judul_berita']; ?></h6>
                            </a>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="swiper-button-next"></div>
                <div class="swiper-button-prev"></div>
            </div>
        </div>
    </section>

    <section class="tc-single-post-comments bg-f8f8f8">
        <div class="container">
            <div class="comments-content pt-50 pb-50 border-1 border-top border-dark">
                <div class="content">
                    <div class="comments-filter">
                        <div class="row align-items-center">
                            <div class="col-4">
                                <p class="text-uppercase"><?= $total_comments; ?> comments</p>
                            </div>
                        </div>
                    </div>

                    <!-- Bagian Komentar -->
                    <?php if ($komentar): ?>
                    <div class="comments-cards">
                        <?php foreach ($comments as $comment): ?>
                        <div class="comment-replay-cont pb-40 pt-40 border-bottom border-1 brd-gray">
                            <div class="d-flex comment-cont">
                                <div class="icon-60 rounded-circle img-cover overflow-hidden me-3 flex-shrink-0">
                                    <img src="<?= base_url('uploads/img/member/logo/' . $comment['logo_perusahaan']); ?>"
                                        alt="">
                                </div>
                                <div class="inf w-100">
                                    <div class="title d-flex justify-content-between">
                                        <h6 class="fw-bold fsz-14px"><?= $comment['nama_member']; ?></h6>
                                        <span class="time fsz-12px text-uppercase color-999">
                                            <?= time_ago($comment['tgl_komentar']); ?>
                                        </span>
                                    </div>
                                    <div class="text color-000 fsz-12px mt-10">
                                        <?= htmlspecialchars($comment['berita_komentar']); ?>
                                    </div>

                                    <!-- Tombol Balasan -->
                                    <?php if ($isUserLoggedIn): ?>
                                    <a href="javascript:void(0)"
                                        class="butn border border-1 mt-20 py-2 px-3 toggle-reply-form"
                                        data-id="<?= $comment['id_komentar']; ?>">
                                        <span class="fsz-11px">Balas Komentar</span>
                                    </a>
                                    <!-- Form Balasan -->
                                    <form class="comment-reply-form mt-20 d-none"
                                        id="reply-form-<?= $comment['id_komentar']; ?>"
                                        action="<?= base_url('Berita/submitReply'); ?>" method="post">
                                        <input type="hidden" name="komentar_id" value="<?= $comment['id_komentar']; ?>">
                                        <input type="hidden" name="redirect_url" value="<?= current_url(); ?>">
                                        <textarea class="form-control rounded-0 fsz-12px p-3" name="replay_komentar"
                                            rows="3" placeholder="Tulis balasan anda"></textarea>
                                        <button type="submit" class="btn bg-main text-white rounded-0 mt-10">
                                            <span class="fsz-11px">Submit</span>
                                        </button>
                                    </form>
                                    <?php endif; ?>

                                </div>
                            </div>
                            <div class="comment-replies ps-5 mt-20 ms-4">
                                <?php foreach ($replies as $reply): ?>
                                <?php if ($reply['komentar_id'] == $comment['id_komentar']): ?>
                                <div class="d-flex reply-cont pb-20">
                                    <div class="icon-40 rounded-circle img-cover overflow-hidden me-3 flex-shrink-0">
                                        <img src="<?= $reply['admin_id'] 
                ? base_url('vendor/newz/assets/img/logo.png') 
                : base_url('uploads/img/member/logo/' . $reply['logo_perusahaan']); ?>" alt="">
                                    </div>
                                    <div class="inf w-100">
                                        <div class="title d-flex justify-content-between">
                                            <h6 class="fw-bold fsz-14px"><?= $reply['admin_id'] 
                    ? htmlspecialchars($reply['admin_nama']) 
                    : htmlspecialchars($reply['nama_member']); ?></h6>
                                            <span class="time fsz-12px text-uppercase color-999">
                                                <?= time_ago($reply['tgl_replay']); ?>
                                            </span>
                                        </div>
                                        <div class="text color-000 fsz-12px mt-10">
                                            <?= htmlspecialchars($reply['replay_komentar']); ?>
                                        </div>
                                    </div>
                                </div>
                                <?php endif; ?>
                                <?php endforeach; ?>
                            </div>

                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php else: ?>
                    <p class="text-muted">Komentar tidak diaktifkan untuk berita ini.</p>
                    <?php endif; ?>

                    <!-- Form Komentar Baru -->
                    <form class="comment-form d-block pt-30" id="comment"
                        action="<?= base_url('Berita/submitComment'); ?>" method="post">
                        <p class="text-uppercase mb-30">Tinggalkan Komentar</p>
                        <input type="hidden" name="berita_id" value="<?= $berita['id_berita']; ?>">
                        <input type="hidden" name="redirect_url" value="<?= current_url(); ?>">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="form-group mb-30">
                                    <textarea class="form-control rounded-0 fsz-12px p-3" name="berita_komentar"
                                        rows="6" placeholder="Tulis Komentar anda"></textarea>
                                </div>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn bg-main text-white rounded-0 mt-40"
                                    id="btn-submit-comment">
                                    <span class="fsz-11px">Kirim Komentar</span>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>



</main>