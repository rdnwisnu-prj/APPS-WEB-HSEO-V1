<header class="tc-about-header">
    <div class="container">
        <div class="content">
            <div class="title">
                <h2>Agenda</h2>
            </div>
            <div class="links">
                <a href="<?= base_url()?>">Beranda</a>
                <span class="icon"> <i class="la la-angle-right"></i> </span>
                <a href="<?= base_url()?>Agenda">Agenda</a>
                <span class="icon"> <i class="la la-angle-right"></i> </span>
                <a href="<?= base_url()?>Agenda/Detail">Agenda Detail</a>
            </div>
        </div>
    </div>
</header>

<main>

    <section class="tc-team-team pt-70 pb-70 bg-f8f8f8">
        <div class="container">
            <div class="tc-products-filter">
                <div class="row">
                    <div class="col-lg-6">
                        <h3 class="mb-5"><?php echo $agenda['nama_agenda']; ?></h3>
                        <div class="row mb-2">
                            <div class="col-lg-6 col-md-6">
                                <h6><i class="la la-calendar-check me-2"></i>Tanggal Registrasi</h6>
                            </div>
                            <div class="col-lg-6 col-md-6">
                                <h6><?php echo format_indo(date($agenda['tgl_agenda'])); ?></h6>
                            </div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-lg-6 col-md-6">
                                <h6><i class="la la-calendar me-2"></i>Tanggal & Waktu Agenda</h6>
                            </div>
                            <div class="col-lg-6 col-md-6">
                                <h6><?php echo format_indo(date($agenda['waktu_agenda'])); ?></h6>
                            </div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-lg-6 col-md-6">
                                <h6><i class="la la-map-marker me-2"></i>Tempat</h6>
                            </div>
                            <div class="col-lg-6 col-md-6">
                                <h6><?php echo $agenda['lokasi_agenda']; ?></h6>
                            </div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-lg-6 col-md-6">
                                <h6><i class="la la-phone me-2"></i>Contact Person</h6>
                            </div>
                            <div class="col-lg-6 col-md-6">
                                <h6><?php echo $agenda['kontak_agenda']; ?></h6>
                            </div>
                        </div>

                        <?php if ($agenda['is_active'] == 1): ?>
                        <?php if (!$is_registered): ?>
                        <div class="mt-5 mb-5">
                            <button type="button" class="btn btn-success" data-bs-toggle="modal"
                                data-bs-target="#register">
                                Daftar Agenda
                            </button>
                        </div>
                        <?php else: ?>
                        <div class="text-success pt-30">
                            <i class="lar la-check-circle"></i> Anda sudah mendaftar agenda ini
                        </div>
                        <?php endif; ?>
                        <?php endif; ?>

                        <div class="card mt-50">
                            <a href="<?php echo base_url('Agenda/Detail/' . $agenda['id_agenda']); ?>">
                                <div class="card-header">Deskripsi</div>
                                <div class="card-body">
                                    <h6 class="text-muted">
                                        <?php 
                                        // Deteksi dan konversi URL menjadi hyperlink
                                        echo preg_replace(
                                            '/(https?:\/\/[^\s]+)/',
                                            '<a href="$1" target="_blank">$1</a>',
                                            htmlspecialchars($agenda['desc_agenda'])
                                        );
                                        ?>
                                    </h6>
                                </div>
                            </a>
                        </div>

                    </div>
                    <div class="col-lg-6">
                        <img src="<?php echo base_url('uploads/img/agenda/banner/' . $agenda['banner_agenda']); ?>"
                            alt="">
                    </div>
                </div>
            </div>
        </div>
    </section>


</main>

<div class="modal fade" id="register" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body">
                <div class="text-center">
                    <h6 class="mt-3 mb-3">Daftar Disini!</h6>
                    <?php if ($is_logged_in && $is_member): ?>
                    <!-- Tambahkan di view detail-agenda -->
                    <input type="hidden" id="agenda_id" value="<?= $agenda['id_agenda']; ?>">

                    <button type="button"
                        class="btn bg-gakeslab text-white py-1 px-3 fsz-14px text-uppercase me-2 btn-register-member">Daftar
                        Agenda</button>
                    <?php else: ?>
                    <button type="button"
                        class="btn bg-gakeslab text-white py-1 px-3 fsz-14px text-uppercase me-2 btn-register-guest">Daftar
                        Agenda</button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>