<!-- ====== start footer ====== -->
<footer class="footer-style2 pb-70 pt-70">
    <div class="container">
        <div class="content">
            <div class="row justify-content-between">
                <div class="col-lg-6">
                    <div class="info text-left">
                        <h6 class="foot-tilte mb-40">Tentang Gakeslab Jawa Barat</h6>
                        <div class="gakeslab-logo mb-20">
                            <div class="foot-logo me-3">
                                <img src="<?php echo base_url(); ?>uploads/img/<?php echo $konfig['logo']; ?>" alt=""
                                    style="max-width: 60px;">
                            </div>
                            <div class="foot-subtitle">
                                <span><?php echo $konfig['nama_web']; ?></span>
                                <p><?php echo $konfig['tag_web']; ?></p>
                            </div>
                        </div>
                        <div class="foot-desc">
                            <?php echo $konfig['deskripsi_web']; ?>
                        </div>
                    </div>
                </div>

                <div class="col-lg-2 mt-5 mt-lg-0">
                    <div class="link-group">
                        <h6 class="foot-tilte mb-40">Menu</h6>
                        <ul class="contact-info">
                            <li>
                                <a href="<?php echo base_url()?>About" class="f-link">Tentang Gakeslab Jabar</a>
                            </li>
                            <li>
                                <a href="<?php echo base_url()?>Member" class="f-link">Anggota</a>
                            </li>
                            <li>
                                <a href="<?php echo base_url()?>Agenda" class="f-link">Agenda</a>
                            </li>
                            <li>
                                <a href="<?php echo base_url()?>Galeri" class="f-link">Galeri</a>
                            </li>
                            <li>
                                <a href="<?php echo base_url()?>Auth/Register" class="f-link">Pendaftaran Anggota</a>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-4 mt-5 mt-lg-0">
                    <div class="info">
                        <h6 class="foot-tilte mb-40">Hubungi Kami</h6>
                        <ul class="contact-info m-0">
                            <li>
                                <i class="la la-map-marker me-2"></i>
                                <span><?php echo $konfig['alamat_web']; ?></span>
                            </li>
                            <li>
                                <i class="la la-phone me-2"></i>
                                <span><?php echo $konfig['phone_web']; ?></span>
                            </li>
                            <li>
                                <i class="la la-envelope me-2"></i>
                                <span><?php echo $konfig['email_web']; ?></span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>

<section class="add-footer bg-blue1">
    <div class="foot p-4">
        <div class="container">
            <div class="d-flex justify-content-between">
                <div class="content align-self-center fsz-14px text-white">
                    © Copyrights 2024 | <a href="https://www.jagoansistem.com/" target="_blank"><span
                            class="text-white me-2"> By
                            Jagoansistem</span></a>
                </div>
                <div class="content">
                    <div class="social-links">
                        <a href="#">
                            <i class="la la-twitter"></i>
                        </a>
                        <a href="#">
                            <i class="la la-facebook-f"></i>
                        </a>
                        <a href="<?php echo $konfig['instagram']; ?>" target="_blank">
                            <i class="la la-instagram"></i>
                        </a>
                        <a href="#">
                            <i class="la la-youtube"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script src="<?php echo base_url(); ?>vendor/newz/assets/js/lib/jquery-3.0.0.min.js"></script>
<script src="<?php echo base_url(); ?>vendor/newz/assets/js/lib/jquery-migrate-3.0.0.min.js"></script>
<script src="<?php echo base_url(); ?>vendor/newz/assets/js/lib/bootstrap.bundle.min.js"></script>
<script src="<?php echo base_url(); ?>vendor/newz/assets/js/lib/wow.min.js"></script>
<script src="<?php echo base_url(); ?>vendor/newz/assets/js/lib/jquery.fancybox.js"></script>
<script src="<?php echo base_url(); ?>vendor/newz/assets/js/lib/lity.js"></script>
<script src="<?php echo base_url(); ?>vendor/newz/assets/js/lib/swiper.min.js"></script>
<script src="<?php echo base_url(); ?>vendor/newz/assets/js/lib/jquery.waypoints.min.js"></script>
<script src="<?php echo base_url(); ?>vendor/newz/assets/js/lib/jquery.counterup.js"></script>
<script src="<?php echo base_url(); ?>vendor/newz/assets/js/lib/back-to-top.js"></script>
<script src="<?php echo base_url(); ?>vendor/newz/assets/js/lib/parallaxie.js"></script>
<script src="<?php echo base_url(); ?>vendor/vuexy/assets/vendor/libs/bootstrap-select/bootstrap-select.js"></script>
<script src="<?php echo base_url(); ?>vendor/vuexy/assets/vendor/libs/select2/select2.js"></script>
<!-- SweetALert -->
<script src="<?php echo base_url(); ?>assets/libs/sweetalert2/sweetalert2.min.js"></script>
<script src="<?php echo base_url(); ?>vendor/newz/assets/js/main.js"></script>
<script src="<?php echo base_url(); ?>assets/js/custom.js"></script>
<script src="<?php echo base_url(); ?>assets/js/proses.js"></script>
<script src="<?php echo base_url(); ?>assets/js/kontak.js"></script>

<script type="text/javascript">
var base_url = '<?= base_url(); ?>';
</script>

<script type="text/javascript">
<?php if (isset($pengurus)) { ?>
window.pengurusData = <?php echo json_encode($pengurus); ?>;
<?php } ?>
window.baseUrl = "<?php echo base_url(); ?>";
</script>

<script type="text/javascript">
<?php if (isset($member)) { ?>
window.memberData = <?php echo json_encode($member); ?>;
<?php } ?>
window.baseUrl = "<?php echo base_url(); ?>";
</script>

<!-- Untuk halaman Produk -->
<script type="text/javascript">
// Variabel global yang umum digunakan
window.baseUrl = "<?php echo base_url(); ?>";
window.isUserLoggedIn = <?php echo isset($isUserLoggedIn) ? json_encode($isUserLoggedIn) : 'false'; ?>;

// Inisialisasi produkData hanya untuk halaman Produk
<?php if ($this->uri->segment(1) === 'Produk') { ?>
window.produkData = <?php echo isset($produk) ? json_encode($produk) : '[]'; ?>;
<?php } ?>
</script>

<?php if ($this->uri->segment(1) === 'Produk') { ?>
<script src="<?php echo base_url(); ?>assets/js/produk.js"></script>
<?php } ?>


<script type="text/javascript">
<?php if (isset($artikel)) { ?>
window.artikelData = <?php echo json_encode($artikel); ?>;
<?php } else { ?>
window.artikelData = [];
<?php } ?>
window.baseUrl = "<?php echo base_url(); ?>";
</script>


<script type="text/javascript">
<?php if (isset($agenda)) { ?>
window.agendaData = <?php echo json_encode($agenda); ?>;
<?php } ?>
window.base_url = "<?php echo base_url(); ?>";
</script>

<script type="text/javascript">
<?php if (isset($galeri)) { ?>
window.galeriData = <?php echo json_encode($galeri); ?>;
<?php } ?>
window.baseUrl = "<?php echo base_url(); ?>";
</script>


<!-- Untuk Halaman Home -->
<script type="text/javascript">
const isUserLoggedIn = <?= json_encode($isUserLoggedIn); ?>;
const baseUrl = '<?= base_url(); ?>';
</script>


<script src="<?php echo base_url(); ?>assets/js/berita.js"></script>
<script src="<?php echo base_url(); ?>assets/js/anggota.js"></script>
<script src="<?php echo base_url(); ?>assets/js/pengurus.js"></script>
<script src="<?php echo base_url(); ?>assets/js/artikel.js"></script>
<script src="<?php echo base_url(); ?>assets/js/agenda.js"></script>
<script src="<?php echo base_url(); ?>assets/js/galeri.js"></script>
<script src="<?php echo base_url(); ?>assets/js/ImageBlur.min.js"></script>
<script src="<?php echo base_url(); ?>assets/js/home.js"></script>

<script type="text/javascript">
document.querySelectorAll('.toggle-reply-form').forEach(button => {
    button.addEventListener('click', function() {
        const formId = this.dataset.id;
        const form = document.getElementById(`reply-form-${formId}`);
        form.classList.toggle('d-none');
    });
});
</script>


</body>

</html>