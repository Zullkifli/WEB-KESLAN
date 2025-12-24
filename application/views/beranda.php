<link rel='stylesheet' href='https://cdn.jsdelivr.net/jquery.slick/1.6.0/slick.css'>
<style>
    .no-gutters {
        margin-right: 0 !important;
        margin-left: 0 !important;
        padding-left: 0 !important;
    }

    .banner .owl-dots {
        position: absolute;
        top: 93%;
        left: 25%;
        right: 25%;
    }

    .banner .owl-dot span {
        margin-left: 0px !important;
        background-color: chocolate !important;
    }

    .banner .owl-dot.active span {
        width: 30px !important;
        background-color: cadetblue !important;
    }

    .banner .owl-dot:hover span {
        background-color: cadetblue !important;
    }

    .banner .owl-prev {
        position: absolute;
        top: 45%;
        font-size: 1.5rem !important;
        left: 10px;
        background-color: cadetblue !important;
        border-radius: 15px !important;
    }

    .banner .owl-next {
        position: absolute;
        top: 45%;
        font-size: 1.5rem !important;
        right: 10px;
        background-color: cadetblue !important;
        border-radius: 15px !important;
    }

    .transform-on-hover:hover {
        transform: translateY(-10px) scale(1.02);
        transition: 0.4s ease;
        box-shadow: 0px 10px 10px rgba(0, 0, 0, 0.15) !important;
    }

    .transform-on-hover-upt:hover {
        transform: translateY(-5px) scale(1.02);
        transition: 0.4s ease;
    }

    #upt .owl-prev {
        width: 20px;
        height: 60px;
        position: absolute;
        top: 40%;
        margin-left: -25px;
        display: block !important;
        border: 0px solid black;
        background-color: white;
        color: black;
    }

    #upt .owl-next {
        width: 20px;
        height: 60px;
        position: absolute;
        top: 40%;
        right: -30px;
        display: block !important;
        border: 0px solid black;
        background-color: white;
        color: black;
    }

    #upt .owl-prev i,
    #upt .owl-next i {
        transform: scale(2);
        color: #8c8c8cff;
    }

    @media only screen and (min-width: 600px) {
        #sectionBerita {
            background-image: url("https://keslan.kemkes.go.id/img/background gading.jpg");
            background-repeat: repeat;
            background-size: 100%;
            background-position: center center;
            background-color: f2fffb;
        }
    }

    /* For mobile phones: */
    @media only screen and (max-width: 768px) {
        .section-serta-merta {
            margin-top: 20px;
        }
    }

    .buttonBerita {
        /* border: 2px solid #22c55e;
	    border-radius: 8px;
        padding-top: 10px;
        padding-bottom: 10px;
        padding-left: 20px;
        padding-right: 20px;
        color:#22c55e;
        top: 80%;
        left: 20%; */
        color: #2CBFA4;
    }

    .buttonBerita:hover {
        /* background: #22c55e;
        color: white; */
    }

    .buttonBeritaLainnya,
    .buttonArtikelLainnya {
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

    .buttonArtikel {
        color: #2CBFA4;
    }

    @media only screen and (min-width: 600px) {
        #sectionArtikel {
            background-image: url("https://keslan.kemkes.go.id/img/bg-img/artikelgading2.JPG");
            background-repeat: repeat;
            background-size: 100%;
            background-position: center center;
            background-color: f2fffb;
        }
    }

    .buttonArtikel:hover {
        color: #22c55e;
    }

    .buttonFoto {
        color: #2CBFA4;
    }

    .buttonFoto:hover {
        color: #D1D342;
    }

    .divArticleImageEven {
        -webkit-transition: all 1s ease;
        /* Safari and Chrome */
        -moz-transition: all 1s ease;
        /* Firefox */
        -o-transition: all 1s ease;
        /* IE 9 */
        -ms-transition: all 1s ease;
        /* Opera */
        transition: all 1s ease;
        -webkit-transform: rotate(-5deg);
        -moz-transform: rotate(-5deg);
        -ms-transform: rotate(-5deg);
        -o-transform: rotate(-5deg);
    }

    .divArticleImageEven:hover {
        transform: rotate(0deg);
        transition: all 0.6s ease-in-out 0s;
    }

    .divArticleImageOdd {
        -webkit-transition: all 1s ease;
        /* Safari and Chrome */
        -moz-transition: all 1s ease;
        /* Firefox */
        -o-transition: all 1s ease;
        /* IE 9 */
        -ms-transition: all 1s ease;
        /* Opera */
        transition: all 1s ease;
        -webkit-transform: rotate(5deg);
        -moz-transform: rotate(5deg);
        -ms-transform: rotate(5deg);
        -o-transform: rotate(5deg);
    }

    .divArticleImageOdd:hover {
        transform: rotate(0deg);
        transition: all 0.6s ease-in-out 0s;
    }

    .videoPromosi {
        object-fit: initial;
        width: 100%;
        height: 550px;
    }
</style>

<!-- 3D Carousel -->
<style>
    @keyframes heartbeat {
        0% {
            transform: scale(0);
        }

        25% {
            transform: scale(1.2);
        }

        50% {
            transform: scale(1);
        }

        75% {
            transform: scale(1.2);
        }

        100% {
            transform: scale(1);
        }
    }

    .slider-container {
        position: relative;
        top: 0%;
        width: 100%;
        height: 500px;
        margin: 0px 0 0 0px;
        overflow: hidden;
    }

    @media all and (min-width:960px) and (max-width: 1024px) {

        /* put your css styles in here */
        .slider-container {
            height: 350px !important;
        }
    }

    @media all and (min-width:801px) and (max-width: 959px) {
        .slider-container {
            height: 300px !important;
        }
    }

    @media all and (min-width:769px) and (max-width: 800px) {
        .slider-container {
            height: 250px !important;
        }
    }

    @media all and (min-width:569px) and (max-width: 768px) {
        .slider-container {
            height: 200px !important;
        }
    }

    @media all and (min-width:481px) and (max-width: 568px) {
        .slider-container {
            height: 150px !important;
        }
    }

    @media all and (min-width:321px) and (max-width: 480px) {

        /* put your css styles in here */
        .slider-container {
            height: 100px !important;
        }
    }

    @media all and (min-width:0px) and (max-width: 320px) {

        /* put your css styles in here */
        .slider-container {
            height: 50px !important;
        }
    }

    .slider-container .slider-content {
        position: relative;
        left: 50%;
        top: 40%;
        width: 70%;
        height: 60%;
        transform: translate(-50%, -55%);
    }

    .slider-container .slider-content .slider-single {
        position: absolute;
        z-index: 0;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        transition: z-index 0ms 250ms;
    }

    .slider-container .slider-content .slider-single .slider-single-image {
        position: relative;
        left: 0;
        top: 0;
        width: 100%;
        max-width: 100%;
        height: auto;
        box-shadow: 0px 10px 40px rgba(0, 0, 0, 0.2);
        transition: 500ms cubic-bezier(0.17, 0.67, 0.55, 1.43);
        transform: scale(0);
        opacity: 0;
    }

    .slider-container .slider-content .slider-single.preactivede .slider-single-image {
        transform: translateX(-50%) scale(0);
    }

    .slider-container .slider-content .slider-single.preactive {
        z-index: 1
    }

    .slider-container .slider-content .slider-single.preactive .slider-single-image {
        opacity: .3;
        transform: translateX(-25%) scale(0.8);
    }

    .slider-container .slider-content .slider-single.proactive {
        z-index: 1;
    }

    .slider-container .slider-content .slider-single.proactive .slider-single-image {
        opacity: .3;
        transform: translateX(25%) scale(0.8);
    }

    .slider-container .slider-content .slider-single.proactivede .slider-single-image {
        transform: translateX(50%) scale(0);
    }

    .slider-container .slider-content .slider-single.active {
        z-index: 2;
    }

    .slider-container .slider-content .slider-single.active .slider-single-image {
        opacity: 1;
        transform: translateX(0%) scale(1);
    }

    .slider-container .slider-left {
        position: absolute;
        z-index: 3;
        display: block;
        right: 85%;
        top: 55%;
        color: #ffffff;
        font-size: 2rem !important;
        transform: translateY(-50%);
        padding: 20px 15px;
        margin-right: -2px;
    }

    .slider-container .slider-right {
        position: absolute;
        z-index: 3;
        display: block;
        left: 85%;
        top: 55%;
        color: #ffffff;
        font-size: 2rem !important;
        transform: translateY(-50%);
        padding: 20px 15px;
        margin-left: -2px;
    }
</style>

<!-- New App View -->
<style>
    .card-app {
        display: block;
        border: 1px white;
        border-radius: 12px;
        position: relative;
        min-width: 0;
        min-height: 118px;
        max-height: 118px;
        word-wrap: break-word;
        background-color: white;
        background-clip: border-box;
        border-radius: 8px;
        box-shadow: 0px 0px 5px 5px rgba(0, 0, 0, 0.10) !important;

    }

    .card-app:hover {
        border-radius: 8px;
        box-shadow: 0px 0px 10px 10px rgba(0, 0, 0, 0.10) !important;
    }

    .card-app a {
        color: #666666;
    }

    .card-app a:hover,
    .card-app a:focus {
        color: #2CBFA4;

    }

    .artikel-small {
        display: flex;
    }

    .artikel-small .artikel-small-img {
        flex: 0 0 118px;
        max-width: 118px;
    }

    .image-box {
        position: relative;
        height: 0;
        overflow: hidden;
        padding-bottom: 100%;
    }

    .image-box img {
        position: absolute;
        left: 0;
        top: 0;
        object-fit: cover;
        width: 100%;
        height: 100%;
    }

    .artikel-small .artikel-small-content {
        padding: 15px;
        width: 100%;
    }

    .text-17 {
        font-size: 16px;
    }

    .text-12 {
        font-size: 12px;
        line-height: 1.5;
    }

    .artikel-small .more {
        flex: 0 0 35px;
        max-width: 35px;
        align-self: center;
    }

    /* test hover */
    .news-link {
        text-decoration: none;
        color: #2CBFA4;
        transition: color 0.3s ease;
        /* Efek transisi warna selama 0.3 detik */
    }

    .latest-link {
        text-decoration: none;
        color: #D1D342;
        transition: color 0.3s ease;
        /* Efek transisi warna selama 0.3 detik */
    }

    .news-link:hover {
        color: #1A8F7D;
        /* Warna yang diinginkan saat kursor diarahkan ke berita */
    }

    .latest-link:hover {
        color: #B3B324;
        /* Warna yang diinginkan saat kursor diarahkan ke terbaru */
    }
</style>

<section id="sectionBanner">
    <div class="slider-container">
        <div class="slider-content">
            <?php foreach ($infografis as $key => $value) { ?>
                <div class="slider-single">
                    <img class="slider-single-image w-100" src="<?php echo base_url('img/bg-img/') . $value['url_infografis'] ?>" />
                </div>
            <?php } ?>
        </div>

        <a class="slider-left" href="javascript:void(0);"><i class="fa fa-chevron-left"></i></a>
        <a class="slider-right" href="javascript:void(0);"><i class="fa fa-chevron-right"></i></a>
    </div>
</section>

<section id="sectionInformation" class="mt-4">
    <div class="container">

        <!-- <div class="row">
        <div class="col-md-12">
            <div class="embed-responsive embed-responsive-16by9">
            <iframe 
                class="embed-responsive-item"
                src="https://www.youtube.com/embed/LJ8yd0uRvwY?autoplay=1&loop=1&playlist=LJ8yd0uRvwY"
                title="YouTube video player"
                frameborder="0"
                allow="autoplay; encrypted-media; clipboard-write; gyroscope; picture-in-picture; web-share"
                allowfullscreen>
            </iframe>
            </div>
        </div>
        </div> -->


<br>


        <div class="row">
            <div class="col-md-12 text-center">
                <h2>
                    <span style="color: #2CBFA4">INFORMASI</span>
                    <span style="color: #D1D342">TERPILIH</span>
                </h2>
                <hr>
            </div>
        </div>

        <div class="row">
            <?php foreach ($apps as $key => $value) { ?>
                <div class="col-md-6 col-sm-12 mb-3">
                    <div class="card-app">
                        <div class="artikel-small">
                            <div class="artikel-small-img">
                                <div class="image-box">
                                    <img src="<?php echo base_url('img/bg-img/') . $value['url_image']; ?>" class="img-responsive" alt="Responsive image">
                                </div>
                            </div>
                            <div class="artikel-small-content">
                                <h4 class="text-17"><?php echo word_limiter($value['nama_singkat_app'], 7) ?></h4>
                                <?php if ($value['narasi_singkat'] != null) : ?>
                                    <p class="text-justify text-12"><?php echo word_limiter(strip_tags($value['narasi_singkat']), 35) ?></p>
                                <?php endif; ?>
                            </div>
                            <div class="more">
                                <a href="<?php echo $value['url_app'] ?>" class="link">
                                    <i class="fa fa-chevron-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>

    </div>
</section>

<!-- <section id="sectionVideoPromosi" class="mt-5">
    <div class="container">
        <div class="row">
            <div class="col-md-12 text-center">
                <h2>
                    <span style="color: #2CBFA4">VIDEO</span>
                    <span style="color: #D1D342">PROMOSI</span>
                </h2>
                <hr>
            </div>
            <div class="col-md-12">
                <video id="videoPromosi" class="videoPromosi"  loop="true" autoplay="autoplay" controls muted>
                    <source src="/videos/registrasiKlinik.mp4" type="video/mp4">
                </video>
            </div>
        </div>
    </div>
</section> -->

<section id="sectionBerita" class="mt-5">
    <div class="container">
        <div class="row">
            <div class="col-md-12 text-center">
                <h2>
                    <a href="<?php echo base_url('berita'); ?>" class="news-link">
                        <span>BERITA</span>
                    </a>
                    <a href="<?php echo base_url('berita'); ?>" class="latest-link">
                        <span>TERBARU</span>
                    </a>
                </h2>
                <hr>
            </div>
            <?php
            foreach ($berita as $key => $value) {
            ?>
                <div class="col-md-4 mb-3 mt-4">
                    <img src="<?php echo base_url('img/bg-img/') . $value['url_image']; ?>" alt="Responsive image">
                    <!-- <h4><?php echo word_limiter($value['judul_berita'], 7) ?></h4> -->
                    <h4><?php echo word_limiter(htmlspecialchars($value['judul_berita'], ENT_QUOTES, 'UTF-8'),7) ?></h4>
                    <p><?php echo word_limiter(strip_tags($value['isi_berita']), 10) ?></p>
                    <a class="buttonBerita" href="read/<?php echo $value['id_berita']; ?>/<?php echo create_seo_title($value['judul_berita']) ?>">Selengkapnya <i class="fa fa-arrow-right"></i></a></a>
                </div>
            <?php
            }
            ?>
        </div>
        <div class="row">
            <div class="col-md-12 text-center">
                <a href="berita/index/6" class="buttonBeritaLainnya"><i class="fa fa-newspaper-o" aria-hidden="true"></i> Berita Lainnya</a>
            </div>
        </div>
    </div>
</section>

<section id="sectionArtikel" class="mt-5">
    <div class="container">
        <div class="row">
            <div class="col-md-12 text-center">
                <h2>
                    <a href="<?php echo base_url('artikel'); ?>" class="news-link">
                        <span>ARTIKEL</span>
                    </a>
                    <a href="<?php echo base_url('artikel'); ?>" class="latest-link">
                        <span>TERBARU</span>
                    </a>
                </h2>
                <hr>
            </div>
            <div class="col-md-12 mt-3">
                <?php
                $even = true;
                foreach ($artikel as $key => $value) {
                    if ($even) {
                ?>
                        <div class="row mb-md-5 mb-sm-3 mb-3">
                            <div class="col-12 col-md-6 offset-md-1 mb-md-0 mb-1 divArticleImageEven">
                                <a href="view_artikel/<?php echo $value['id_artikel']; ?>/<?php echo create_seo_title($value['judul_artikel']) ?>">
                                    <img src="<?php echo base_url('img/bg-img/') . $value['url_image']; ?>" class="rounded img-fluid img-thumbnail" alt="Responsive image">
                                </a>
                            </div>
                            <div class="col-12 col-md-4 text-center align-self-center">
                                <h4 style="color: black"><?php echo word_limiter($value['judul_artikel'], 7) ?></h4>
                                <div style="color: grey"><?php echo $value['penulis'] . ' - ' . $value['nama_satker'] ?></div>
                                <a class="buttonArtikel" href="view_artikel/<?php echo $value['id_artikel']; ?>/<?php echo create_seo_title($value['judul_artikel']) ?>">Selengkapnya <i class="fa fa-arrow-right"></i></a>
                            </div>
                        </div>
                    <?php
                    } else {
                    ?>
                        <div class="row mb-md-5 mb-sm-3 mb-3">
                            <div class="col-12 col-md-4 offset-md-1 text-center align-self-center">
                                <h4 style="color: black"><?php echo word_limiter($value['judul_artikel'], 7) ?></h4>
                                <div style="color: grey"><?php echo $value['penulis'] . ' - ' . $value['nama_satker'] ?></div>
                                <a class="buttonArtikel" href="view_artikel/<?php echo $value['id_artikel']; ?>/<?php echo create_seo_title($value['judul_artikel']) ?>">Selengkapnya <i class="fa fa-arrow-right"></i></a>
                            </div>
                            <div class="col-12 col-md-6 order-first order-md-2 mb-md-0 mb-1 divArticleImageOdd">
                                <a href="view_artikel/<?php echo $value['id_artikel']; ?>/<?php echo create_seo_title($value['judul_artikel']) ?>">
                                    <img src="<?php echo base_url('img/bg-img/') . $value['url_image']; ?>" class="rounded img-fluid img-thumbnail" alt="Responsive image">
                                </a>
                            </div>
                        </div>
                <?php
                    }
                    $even = !$even;
                }
                ?>
                <div class="row">
                    <div class="col-md-12 text-center">
                        <a href="artikel/index/4" class="buttonArtikelLainnya"><i class="fa fa-newspaper-o" aria-hidden="true"></i> Artikel Lainnya</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="sectionFoto" class="mt-5">
    <div class="container">
        <div class="row">
            <div class="col-md-12 text-center">
                <h2>
                    <span style="color: #2CBFA4">GALERI</span>
                    <span style="color: #D1D342">TERBARU</span>
                </h2>
                <hr>
            </div>
            <!-- <?php foreach ($foto as $key => $value) { ?>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <img src="<?php echo base_url('img/bg-img/') . $value['url_image'][0]; ?>" class="rounded img-fluid img-thumbnail" alt="Responsive image">
                    </div>
                    <div class="col-md-6">
                        <h5><?php echo word_limiter($value['nama_foto'], 7) ?></h5>
                        <small style="color: grey">
                            <i class="fa fa-camera-retro" aria-hidden="true"></i>
                            <?php
                            echo count($value['url_image']) . " Foto - " . format_indo_no_day_no_time($value['tanggal_posting']);
                            ?>
                        </small><br>
                        <a class="buttonFoto" href="view_foto/<?php echo $value['id_foto']; ?>/<?php echo create_seo_title($value['nama_foto']) ?>">Lihat <i class="fa fa-arrow-right"></i></a>
                    </div>
                </div>
            <?php } ?> -->
        </div>

        <div class="row mb-3">
    <div class="col-md-6">
        <a href="<?php echo base_url('foto'); ?>" style="color: #2CBFA4; font-size: 1.25rem; font-weight: bold; text-decoration: none;">
                Foto
            </a>
            <?php if (!empty($foto) && !empty($foto[0]['url_image'])): ?>
                <a class="buttonFoto" href="view_foto/<?php echo $foto[0]['id_foto']; ?>/<?php echo create_seo_title($foto[0]['nama_foto']) ?>">
                    <img src="<?php echo base_url('img/bg-img/') . $foto[0]['url_image'][0]; ?>" 
                        class="rounded" width="100%" style="height: 270px;" alt="Responsive image">
                </a>
            <?php else: ?>
                <img src="<?php echo base_url('img/imgbelumupload.jpg'); ?>" 
                    class="rounded" width="100%" style="height: 270px;" alt="Belum mengupload foto">
            <?php endif; ?>
    </div>

    <div class="col-md-6">
        <a href="<?php echo base_url('video'); ?>" style="color: #2CBFA4; font-size: 1.25rem; font-weight: bold; text-decoration: none;">
            Video
        </a>

        <?php
        $url = $video[0]['url_video'];
        parse_str(parse_url($url, PHP_URL_QUERY), $my_array_of_vars);
        $urlVideo = "https://www.youtube.com/embed/" . $my_array_of_vars['v'];
        ?>
        <iframe class="rounded" width="100%" height="270" src="<?= $urlVideo ?>" title="<?= $video[0]['nama_video'] ?>" frameborder="0" allow="accelerometer; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
    </div>
</div>

<div class="row">
    <div class="col-md-6 d-flex flex-column">
        <div class="owl-carousel owl-theme" id="photos">
            <?php for ($i = 1; $i < count($foto); $i++) : ?>
                <div>
                    <img src="<?php echo base_url('img/bg-img/') . (!empty($foto[$i]['url_image'][0]) ? $foto[$i]['url_image'][0] : 'default.jpg'); ?>" 
                    class="rounded img-fluid img-thumbnail" alt="Responsive image">
                    <h6><?php echo word_limiter($foto[$i]['nama_foto'], 7) ?></h6>
                    <small style="color: gray;"><?= format_indo_no_day_no_time($foto[$i]['tanggal_posting']); ?></small>
                    <a class="buttonFoto" href="view_foto/<?php echo $foto[$i]['id_foto']; ?>/<?php echo create_seo_title($foto[$i]['nama_foto']) ?>">Lihat <i class="fa fa-arrow-right"></i></a>
                </div>
            <?php endfor; ?>
        </div>
    </div>

    <div class="col-md-6 d-flex flex-column">
        <div class="owl-carousel owl-theme" id="video">
            <?php for ($i = 1; $i < count($video); $i++) : ?>
                <div>
                    <img src="<?php echo base_url('img/bg-img/') . $video[$i]['url_image']; ?>" class="rounded img-fluid img-thumbnail" alt="Responsive image">
                    <h6><?php echo word_limiter($video[$i]['nama_video'], 7) ?></h6>
                    <small style="color: gray;"><?= format_indo_no_day_no_time($video[$i]['tanggal_posting']); ?></small>
                    <a class="buttonFoto" href="view_video/<?php echo $video[$i]['id_video']; ?>/<?php echo create_seo_title($video[$i]['nama_video']) ?>">Lihat <i class="fa fa-arrow-right"></i></a>
                </div>
            <?php endfor; ?>
        </div>
    </div>
</div>

<div class="row mt-4 mb-5">
    <div class="col-12">
        <div class="card p-4" style="background-color: #2CBFA4; border: none; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
            <div class="card-body text-center p-0">
                
                <p class="mb-4" style="
                    font-size: 1.05rem; 
                    max-width: 900px; 
                    margin: 0 auto; 
                    line-height: 1.6; 
                    font-weight: 400; 
                    color: white;
                ">
                    Direktorat Jenderal Kesehatan Lanjutan berkomitmen mendokumentasikan setiap langkah inovasi dan pengabdian. Berbagai kegiatan, capaian, dan momen penting dalam transformasi kesehatan dapat Anda saksikan. Untuk mendapatkan informasi visual yang lebih lengkap, kunjungi galeri kami.
                </p>

                <div class="row">
                    <div class="col-md-6 d-flex flex-column">  
                        <a href="<?php echo base_url('foto'); ?>" 
                        class="btn btn-light btn-md px-4 py-2 me-sm-4 mb-2 mb-sm-0" 
                        style="
                            color: #2CBFA4; 
                            font-weight: bold; 
                            border-radius: 6px; 
                            border: none;
                            font-size: 1rem; 
                        ">
                            Foto Lainnya
                        </a>
                    </div>  
                    <div class="col-md-6 d-flex flex-column">  
                        <a href="<?php echo base_url('video'); ?>" 
                        class="btn btn-light btn-md px-4 py-2" 
                        style="
                            color: #2CBFA4; 
                            font-weight: bold; 
                            border-radius: 6px; 
                            border: none;
                            font-size: 1rem; 
                        ">
                            Video Lainnya 
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</section>

<div id="sectionUpt" class="mt-5" style="background-color: white;">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="owl-carousel owl-theme" id="upt">
                    <?php foreach ($upt as $key => $value) { ?>
                        <a href="<?= $value->web ?>" target="_blank">
                            <img class="rounded img-fluid transform-on-hover-upt" src="<?= $value->logo ?>" alt="<?= $value->nama_satker ?>">
                        </a>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- modal untuk flyer -->
<!-- <div class="modal fade" id="modalInfo" tabindex="-1" aria-labelledby="modalInfoLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
         <div class="modal-header">
            <button class="close" data-dismiss="modal">X</button>
        </div>
        <div class="modal-content">
            <img src="<?php //echo base_url('img/sharing.jpg') ?>" alt="Informasi">
        </div>
    </div>
</div> -->

<!-- modal untuk form -->
<!-- <div class="modal fade" id="modalInfo" tabindex="-1" aria-labelledby="modalInfoLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalInfoLabel">Form Pendaftaran Faskes</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
            <img src="<?php //echo base_url('img/simgos offline.jpg')?>" alt="Informasi">
                <p>Berikut form pendaftaran Faskes untuk Pendampingan Implementasi SIMGOS (Offline/Luring) di BBLK Cilandak.</p>
                <p>Form pendaftaran akan ditutup hari Minggu jam 16.00 WIB.</p>
                <p>Formulir pendaftaran juga akan dihapus dari Web Yankes setelah waktu penutupan.</p>
            </div>
            <div class="modal-footer">
                <p><a button type="button" class="btn btn-primary" href="https://link.kemkes.go.id/daftarPendampinganSIMGOSoffline">Isi Formulir pendaftaran</a>.</p>
            </div>
        </div>
    </div>
</div> -->

<!-- modal untuk flyer -->
<!-- <div class="modal fade" id="modalInfo" tabindex="-1" aria-labelledby="modalInfoLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
         <div class="modal-header">
            <button class="close" data-dismiss="modal">X</button>
        </div>
        <div class="modal-content">
            <img src="<?php //echo base_url('img/sharring session.jpg') 
                        ?>" alt="Informasi">
        </div>
    </div>
</div> -->

<script src='https://cdn.jsdelivr.net/jquery.slick/1.6.0/slick.min.js'></script>
<script>
    $(window).on('load', function() {
        $('#modalInfo').modal('show');
    });

    $(document).ready(function() {
        $("#upt").owlCarousel({
            margin: 10,
            dots: false,
            autoplay: true,
            autoplayTimeout: 5000,
            responsiveClass: true,
            loop: true,
            responsive: {
                0: {
                    items: 1,
                    nav: false,
                    dots: false
                },
                600: {
                    items: 3,
                    nav: false,
                    dots: false
                },
                1000: {
                    items: 7,
                    nav: true,
                    navText: ["<i class='fa fa-chevron-left'></i>", "<i class='fa fa-chevron-right'></i>"],
                    dots: false,
                }
            }
        })

        $("#video").owlCarousel({
            margin: 10,
            dots: false,
            autoplay: true,
            autoplayTimeout: 10000,
            responsiveClass: true,
            loop: true,
            responsive: {
                0: {
                    items: 1,
                    nav: false,
                    dots: false
                },
                600: {
                    items: 1,
                    nav: false,
                    dots: false
                },
                1000: {
                    items: 2,
                    nav: false,
                    navText: ["<i class='fa fa-chevron-left'></i>", "<i class='fa fa-chevron-right'></i>"],
                    dots: false,
                }
            }
        })

        $("#photos").owlCarousel({
            margin: 10,
            dots: false,
            autoplay: true,
            autoplayTimeout: 8000,
            responsiveClass: true,
            loop: true,
            responsive: {
                0: {
                    items: 1,
                    nav: false,
                    dots: false
                },
                600: {
                    items: 1,
                    nav: false,
                    dots: false
                },
                1000: {
                    items: 2,
                    nav: false,
                    navText: ["<i class='fa fa-chevron-left'></i>", "<i class='fa fa-chevron-right'></i>"],
                    dots: false
                }
            }
        })

        // $("#photos>.owl-nav.disabled").removeClass("disabled");

        $('.slick-carousel').slick({
            arrows: false,
            vertical: true,
            verticalSwiping: true,
            slidesToShow: 3,
            slidesToScroll: 1,
            autoplay: true,
            autoplaySpeed: 4000,
            infinite: true,
            cssEase: 'linear',
            touchMove: true,
            swipeToSlide: true,
            swipe: true
        })
    })
</script>

<!-- 3D Carousel -->
<script>
    $(document).on('ready', function() {
        var slide = $('.slider-single');
        var slideTotal = slide.length - 1;
        var slideCurrent = -1;

        function slideInitial() {
            slide.addClass('proactivede');
            setTimeout(function() {
                slideRight();
            }, 1000);
        }

        function slideRight() {
            if (slideCurrent < slideTotal) {
                slideCurrent++;
            } else {
                slideCurrent = 0;
            }

            if (slideCurrent > 0) {
                var preactiveSlide = slide.eq(slideCurrent - 1);
            } else {
                var preactiveSlide = slide.eq(slideTotal);
            }

            var activeSlide = slide.eq(slideCurrent);

            if (slideCurrent < slideTotal) {
                var proactiveSlide = slide.eq(slideCurrent + 1);
            } else {
                var proactiveSlide = slide.eq(0);
            }

            slide.each(function() {
                var thisSlide = $(this);
                if (thisSlide.hasClass('preactivede')) {
                    thisSlide.removeClass('preactivede preactive active proactive').addClass('proactivede');
                }

                if (thisSlide.hasClass('preactive')) {
                    thisSlide.removeClass('preactive active proactive proactivede').addClass('preactivede');
                }
            });

            preactiveSlide.removeClass('preactivede active proactive proactivede').addClass('preactive');
            activeSlide.removeClass('preactivede preactive proactive proactivede').addClass('active');
            proactiveSlide.removeClass('preactivede preactive active proactivede').addClass('proactive');
        }

        function slideLeft() {
            if (slideCurrent > 0) {
                slideCurrent--;
            } else {
                slideCurrent = slideTotal;
            }

            if (slideCurrent < slideTotal) {
                var proactiveSlide = slide.eq(slideCurrent + 1);
            } else {
                var proactiveSlide = slide.eq(0);
            }

            var activeSlide = slide.eq(slideCurrent);
            if (slideCurrent > 0) {
                var preactiveSlide = slide.eq(slideCurrent - 1);
            } else {
                var preactiveSlide = slide.eq(slideTotal);
            }

            slide.each(function() {
                var thisSlide = $(this);
                if (thisSlide.hasClass('proactivede')) {
                    thisSlide.removeClass('preactive active proactive proactivede').addClass('preactivede');
                }

                if (thisSlide.hasClass('proactive')) {
                    thisSlide.removeClass('preactivede preactive active proactive').addClass('proactivede');
                }
            });

            preactiveSlide.removeClass('preactivede active proactive proactivede').addClass('preactive');
            activeSlide.removeClass('preactivede preactive proactive proactivede').addClass('active');
            proactiveSlide.removeClass('preactivede preactive active proactivede').addClass('proactive');
        }

        var left = $('.slider-left');
        var right = $('.slider-right');

        left.on('click', function() {
            slideLeft();
        });

        right.on('click', function() {
            slideRight();
        });

        slideInitial();

        setInterval(function() {
            slideRight();
        }, 7500)
    });
</script>