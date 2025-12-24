<style>
    .buttonArtikel {
        border: 2px solid #2CBFA4;
        border-radius: 5px;
        padding-top: 5px;
        padding-bottom: 5px;
        padding-left: 10px;
        padding-right: 10px;

        top: 80%;
        left: 20%;
        background: #2CBFA4;
        color: white;
    }

    .buttonArtikel:hover {
        /* background: #2CBFA4;
        color: white; */
    }
</style>

<div class="news-breadcrumb py-3">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo base_url('') ?>"><i class="fa fa-home" aria-hidden="true"></i> Beranda</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Artikel</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

<section>
    <div class="container mb-3">
        <div class="row">
            <div class="col-md-12">
                <?php
                if (!empty($artikel)) {
                    foreach ($artikel as $key => $value) {
                ?>
                        <div class="col-md-12 mb-3">
                            <div class="row">
                                <div class="col-md-4">
                                    <img src="<?php echo base_url('img/bg-img/') . $value['url_image']; ?>" class="rounded img-fluid img-thumbnail" alt="Responsive image">
                                </div>
                                <div class="col-md-8">
                                    <!-- <h5><?php echo word_limiter($value['judul_artikel'], 20) ?></h5> -->
                                    <h5><?php echo word_limiter(htmlspecialchars($value['judul_artikel'], ENT_QUOTES, 'UTF-8'),20) ?></h5>
                                    <small style="color: grey"><?php $date = date_create($value['tanggal_posting']);
                                        echo date_format($date, 'd M Y');  ?></small><br>
                                    <p><?php echo word_limiter(strip_tags($value['isi_artikel']), 20) ?></p>
                                    <a class="buttonArtikel" href="<?php echo base_url('/view_artikel/') . $value['id_artikel']; ?>/<?php echo create_seo_title($value['judul_artikel']) ?>">Selengkapnya <i class="fa fa-arrow-right"></i></a>
                                </div>
                            </div>
                        </div>
                <?php
                    }
                }
                ?>
                <div class="row">
                    <div class="col">
                        <?php echo $pagination; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>