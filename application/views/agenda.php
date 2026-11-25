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
            </div>
        </div>
    </div>
</header>

<main>

    <section class="tc-team-team pt-70 pb-70 bg-f8f8f8">
        <div class="container">
            <div class="tc-products-filter">
                <div class="row justify-content-between align-items-center">
                    <div class="col-lg-6 col-md-4 col-sm-12">
                        <h3>Agenda</h3>
                    </div>
                    <div class="col-lg-6 col-md-12 col-sm-12 mt-3 mt-lg-0">
                        <div class="row justify-content-between">
                            <div class="d-flex justify-content-end col-md-12 col-sm-12 col-12">
                                <form id="search-form" method="get">
                                    <div class="input-group">
                                        <input type="text" name="keyword" class="form-control"
                                            placeholder="Cari Agenda..">
                                        <button class="btn btn-outline-success" type="submit"
                                            id="button-addon2">Cari</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row" id="agenda-container">
                </div>

                <div class="pagination style-1 color-main justify-content-center mt-60" id="pagination-agenda">
                </div>
            </div>
    </section>

</main>