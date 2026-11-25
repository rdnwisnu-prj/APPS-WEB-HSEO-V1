<header class="tc-about-header">
    <div class="container">
        <div class="content">
            <div class="title">
                <h2> Pengurus </h2>
            </div>
            <div class="links">
                <a href="<?= base_url()?>"> Beranda </a>
                <span class="icon"> <i class="la la-angle-right"></i> </span>
                <a href="<?= base_url()?>About"> Pengurus </a>
            </div>
        </div>
    </div>
</header>

<main>

    <section class="tc-team-team pt-70 pb-70 bg-f8f8f8">
        <div class="container">
            <div class="tc-products-filter">
                <div class="row justify-content-between align-items-center">
                    <div class="col-lg-4">
                        <h3>Pengurus</h3>
                    </div>
                    <div class="col-lg-6 text-lg-end mt-3 mt-lg-0">
                        <select class="form-select select-jabatan" aria-label="Default select example">
                            <option value="">Pilih Jabatan</option>
                            <?php foreach ($jabatan as $jb): ?>
                            <option value="<?= $jb['id_jabatan']; ?>"><?= $jb['nama_jabatan']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="row" id="pengurus-container">
                </div>

                <div class="pagination style-1 color-main justify-content-center mt-60" id="pagination-pengurus">
                </div>
            </div>
    </section>

</main>