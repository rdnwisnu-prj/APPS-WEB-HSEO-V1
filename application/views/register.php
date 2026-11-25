<header class="tc-about-header">
    <div class="container">
        <div class="content">
            <div class="title">
                <h2> Daftar </h2>
            </div>
            <div class="links">
                <a href="<?= base_url()?>"> Beranda </a>
                <span class="icon"> <i class="la la-angle-right"></i> </span>
                <a href="<?= base_url()?>About"> Daftar </a>
            </div>
        </div>
    </div>
</header>

<main>

    <section class="posts bg-f8f8f8 pb-80 pt-80">
        <div class="container">
            <div class="row">
                <div class="col-lg-9">
                    <div class="p-30 radius-7 border bg-white mb-30">
                        <h5 class="text-uppercase mb-20"> Daftar Anggota Baru</h5>
                        <h6 class="mb-20 text-gakeslab"> Silahkan isi data dibawah ini</h6>
                        <div class="fsz-14px">
                            <form action="" method="post">
                                <div class="mb-3 row">
                                    <label for="nama_anggota" class="col-sm-3 col-form-label">Nama Lengkap
                                    </label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control" id="nama_anggota" name="nama_anggota"
                                            placeholder="Nama Lengkap">
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label for="password_anggota" class="col-sm-3 col-form-label">Passowrd
                                    </label>
                                    <div class="col-sm-9">
                                        <input type="password" class="form-control" id="password_anggota"
                                            name="password_anggota" placeholder="Passowrd">
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label for="nama_perusahaan" class="col-sm-3 col-form-label">Nama Perusahaan</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control" id="nama_perusahaan"
                                            name="nama_perusahaan" placeholder="Nama Perusahaan">
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label for="wilayah_perusahaan" class="col-sm-3 col-form-label">Wilayah
                                        Perusahaan</label>
                                    <div class="col-sm-9">
                                        <select class="form-select" id="wilayah_perusahaan" name="wilayah_perusahaan">
                                            <option value="selected">Pilih Wilayah</option>
                                            <?php foreach ($wilayah as $wil): ?>
                                            <option value="<?= $wil['id']; ?>"><?= $wil['kota_kab']; ?></option>
                                            <?php endforeach; ?>
                                        </select>

                                    </div>
                                </div>

                                <div class="mb-3 row">
                                    <label for="alamat_perusahaan" class="col-sm-3 col-form-label">Alamat
                                        Perusahaan</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control" id="alamat_perusahaan"
                                            name="alamat_perusahaan" placeholder="Alamat Perusahaan">
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label for="telp_perusahaan" class="col-sm-3 col-form-label">Telepon
                                        Perusahaan</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control" id="telp_perusahaan"
                                            name="telp_perusahaan" placeholder="Telepon Perusahaan">
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label for="website_perusahaan" class="col-sm-3 col-form-label">Website
                                        Perusahaan</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control" id="website_perusahaan"
                                            name="website_perusahaan" placeholder="Website Perusahaan">
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label for="email_perusahaan" class="col-sm-3 col-form-label">Email
                                        Perusahaan</label>
                                    <div class="col-sm-9">
                                        <input type="email" class="form-control" id="email_perusahaan"
                                            name="email_perusahaan" placeholder="Email Perusahaan">
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label for="nama_perusahaan" class="col-sm-3 col-form-label">Industri
                                        Perusahaan</label>
                                    <div class="col-sm-9">
                                        <select class="form-select" id="wilayah_perusahaan" name="wilayah_perusahaan">
                                            <option value="selected">Pilih Industri</option>
                                            <option value="Distributor">Distributor</option>
                                            <option value="Eksportir">Eksportir</option>
                                            <option value="Importir">Importir</option>
                                            <option value="Agen">Agen Tunggal</option>
                                            <option value="Manufaktur">Manufaktur</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="mb-3 row">
                                    <label for="logo_anggota" class="col-sm-3 col-form-label">Logo
                                        Perusahaan</label>
                                    <div class="col-sm-9">
                                        <input type="file" class="form-control-sm" id="email_perusahaan"
                                            name="email_perusahaan" placeholder="Email Perusahaan">
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label for="logo_anggota" class="col-sm-3 col-form-label"></label>
                                    <div class="col-sm-9 justify-content-end">
                                        <button type="submit" class="btn bg-gakeslab text-white">Daftar</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

</main>