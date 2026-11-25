<header class="tc-about-header">
    <div class="container">
        <div class="content">
            <div class="title">
                <h2>Saran dan Masukan</h2>
            </div>
            <div class="links">
                <a href="<?= base_url()?>Home">Beranda</a>
                <span class="icon"> <i class="la la-angle-right"></i> </span>
                <a href="<?= base_url()?>Saran">Saran dan Masukan</a>
            </div>
        </div>
    </div>
</header>

<?php if ($this->session->flashdata('success')): ?>
<div class="flash-data" data-flashdata="<?= $this->session->flashdata('success'); ?>"></div>
<?php endif; ?>

<main>
    <section class="tc-contact-form pt-80 pb-80 bg-f8f8f8">
        <div class="container">
            <div class="gx-5">
                <div class="contact-form-card">
                    <h4 class="fsz-24px text-capitalize mb-10">Berikan Saran kepada Kami</h4>
                    <p class="fsz-13px mb-30">Jika anda memiliki saran & masukan, jangan ragu untuk
                        menghubungi
                        kami</p>
                    <form action="" method="post">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="form-group mb-15">
                                    <textarea rows="6" name="pesan_saran" class="form-control"
                                        placeholder="Pesan"></textarea>
                                    <small class="form-text text-danger"><?= form_error('pesan_saran') ?></small>
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="btn bg-gakeslab text-white rounded-0 mt-30">
                            <span class="fsz-11px">Send Message</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

</main>