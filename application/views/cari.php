
<div class="news-breadcrumb py-3">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo base_url('') ?>"><i class="fa fa-home" aria-hidden="true"></i> Beranda</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Cari</li>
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
                if(!empty($informasi)) {
                    foreach ($informasi as $key => $value) {
                        ?>
                        <div class="col-md-12 mb-3">
                            <div class="row">
                                <div class="col-md-4">
                                    <img src="<?php echo base_url('img/bg-img/').$value['url_image']; ?>" class="rounded img-fluid img-thumbnail" alt="Responsive image">
                                </div>
                                <div class="col-md-8">
                                    <?php
                                    if ($value['jenis_informasi'] == "1") {
                                        ?>
                                        <h5><?php echo word_limiter($value['judul_informasi'], 30) ?></h5>
                                        <small style="color: grey">Berita - <?php $date=date_create($value['tanggal_posting']); echo date_format($date,'d M Y');  ?></small><br>
                                        <p><?php echo word_limiter(strip_tags($value['isi_informasi']), 20) ?></p>
                                        <a class="buttonInformasi" href="<?php echo base_url('read/').$value['id_informasi']; ?>/<?php echo create_seo_title($value['judul_informasi'])?>">Lihat <i class="fa fa-arrow-right"></i></a>
                                        <?php
                                    } else if ($value['jenis_informasi'] == "2") {
                                        ?>
                                        <h4><?php echo word_limiter($value['judul_informasi'], 7) ?></h4>
                                        <small style="color: grey">Unduhan - <?php $date=date_create($value['tanggal_posting']); echo date_format($date,'d M Y');  ?></small><br>
                                        <p><?php echo word_limiter(strip_tags($value['isi_informasi']), 20) ?></p>
                                        <a class="buttonInformasi" href="<?php echo base_url('view_unduhan/').$value['id_informasi']; ?>/<?php echo create_seo_title($value['judul_informasi'])?>">Lihat <i class="fa fa-arrow-right"></i></a>
                                        <?php
                                    } else if ($value['jenis_informasi'] == "3") {
                                        ?>
                                        <h4><?php echo word_limiter($value['judul_informasi'], 7) ?></h4>
                                        <small style="color: grey">Video - <?php $date=date_create($value['tanggal_posting']); echo date_format($date,'d M Y');  ?></small><br>
                                        <p><?php echo word_limiter(strip_tags($value['isi_informasi']), 20) ?></p>
                                        <a class="buttonInformasi" href="<?php echo base_url('view_video/').$value['id_informasi']; ?>/<?php echo create_seo_title($value['judul_informasi'])?>">Lihat <i class="fa fa-arrow-right"></i></a>
                                        <?php
                                    } else if ($value['jenis_informasi'] == "4") {
                                        ?>
                                        <h4><?php echo word_limiter($value['judul_informasi'], 7) ?></h4>
                                        <small style="color: grey">Foto - <?php $date=date_create($value['tanggal_posting']); echo date_format($date,'d M Y');  ?></small><br>
                                        <p><?php echo word_limiter(strip_tags($value['isi_informasi']), 20) ?></p>
                                        <a class="buttonInformasi" href="<?php echo base_url('view_foto/').$value['id_informasi']; ?>/<?php echo create_seo_title($value['judul_informasi'])?>">Lihat <i class="fa fa-arrow-right"></i></a>
                                        <?php
                                    } else if ($value['jenis_informasi'] == "5") {
                                        ?>
                                        <h4><?php echo word_limiter($value['judul_informasi'], 7) ?></h4>
                                        <small style="color: grey">Artikel - <?php $date=date_create($value['tanggal_posting']); echo date_format($date,'d M Y');  ?></small><br>
                                        <p><?php echo word_limiter(strip_tags($value['isi_informasi']), 20) ?></p>
                                        <a class="buttonInformasi" href="<?php echo base_url('view_artikel/').$value['id_informasi']; ?>/<?php echo create_seo_title($value['judul_informasi'])?>">Lihat <i class="fa fa-arrow-right"></i></a>
                                        <?php
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>
                        <?php
                    }
                } else {
                    ?>
                    <div style="height: 50vh">
                        <strong><i>Tidak ada data ditemukan</i></strong>
                    </div>
                    <?php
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