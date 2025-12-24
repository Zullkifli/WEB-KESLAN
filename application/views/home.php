<style>
  hr {
    border-top: 3px solid grey;
  }

  .boxJudulApp {
    -moz-border-radius: 6px;
    -webkit-border-radius: 6px;
    background-color: #f0f7fb;
    background-image: url(<?php echo base_url('img/bg-img/apps.png') ?>);
    background-position: 9px 5px;
    background-repeat: no-repeat;
    border: solid 1px #3498db;
    border-radius: 6px;
    line-height: 18px;
    div overflow: hidden;
    padding: 10px 40px;
  }

  .boxJudulKalender {
    -moz-border-radius: 6px;
    -webkit-border-radius: 6px;
    background-color: #f0f7fb;
    background-image: url(<?php echo base_url('img/bg-img/calendar-26.png') ?>);
    background-position: 9px 5px;
    background-repeat: no-repeat;
    border: solid 1px #3498db;
    border-radius: 6px;
    line-height: 18px;
    overflow: hidden;
    padding: 10px 40px;
  }

  .boxJudulUnduhan {
    -moz-border-radius: 6px;
    -webkit-border-radius: 6px;
    background-color: #f0f7fb;
    background-image: url(<?php echo base_url('img/bg-img/download.png') ?>);
    background-position: 9px 5px;
    background-repeat: no-repeat;
    border: solid 1px #3498db;
    border-radius: 6px;
    line-height: 18px;
    overflow: hidden;
    padding: 10px 40px;
  }

  .boxIsi {
    -moz-border-radius: 6px;
    -webkit-border-radius: 6px;
    background-color: #f0f7fb;
    background-position: 9px 5px;
    background-repeat: no-repeat;
    /* border: solid 1px #f0f7fb;
      border-radius: 6px; */
    padding-top: 5px;
    padding-bottom: 5px;
    min-height: 180px;
  }

  .iconApp {
    /* transition: all 0.3s ease-in-out 0s; */
  }

  .btnYoutube {
    width: 40px;
    background-color: #db4a39;
    color: white;
  }

  .btnInstagram {
    width: 40px;
    background-color: #C13584;
    color: white;
  }

  .btnFacebook {
    width: 40px;
    background-color: #4267B2;
    color: white;
  }

  .btnInfoKamar {
    width: 150px;
    background-color: #4267B2;
    color: white;
  }

  .iconApp:hover {
    transform: rotate(180deg);
    transition: all 0.3s ease-in-out 0s;
  }

  .gallery-block .heading {
    margin-bottom: 50px;
    text-align: center;
  }

  .gallery-block .heading h2 {
    font-weight: bold;
    font-size: 1.4rem;
    text-transform: uppercase;
  }

  .gallery-block.cards-gallery h6 {
    font-size: 17px;
    font-weight: bold;
  }

  .gallery-block.cards-gallery .card {
    transition: 0.4s ease;
  }

  .gallery-block.cards-gallery .card img {
    box-shadow: 0px 2px 10px rgba(0, 0, 0, 0.15);
  }

  .gallery-block.cards-gallery .card-body {
    text-align: center;
  }

  .gallery-block.cards-gallery .card-body p {
    font-size: 15px;
  }

  .gallery-block.cards-gallery a {
    color: #212529;
  }

  .gallery-block.cards-gallery a:hover {
    text-decoration: none;
  }

  .gallery-block.cards-gallery .card {
    margin-bottom: 30px;
    box-shadow: 0px 2px 10px rgba(0, 0, 0, 0.15);
  }

  @media (min-width: 576px) {

    .gallery-block .transform-on-hover:hover {
      transform: translateY(-10px) scale(1.02);
      box-shadow: 0px 10px 10px rgba(0, 0, 0, 0.15) !important;
    }
  }

  h2 {
    font-size: 60px;
    color: white;
  }

  h2 span {
    font-size: 17px;
    color: white;
    line-height: 16px;
    display: inline-block;
    position: relative;
    bottom: 5px;
    -webkit-transform: rotate(-90deg);
    -moz-transform: rotate(-90deg);
    -ms-transform: rotate(-90deg);
    -o-transform: rotate(-90deg);
    filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);
    -ms-filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);
  }

  .videoSection {
    background-image: url("<?php echo base_url('img/bg-img/gambarlatar.jpg') ?>");
    background-repeat: no-repeat;
    background-size: 100% 100%;
  }

  .divImageEven {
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

  .divImageEven:hover {
    transform: rotate(0deg);
    transition: all 0.6s ease-in-out 0s;
  }

  .divImageOdd {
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

  .divImageOdd:hover {
    transform: rotate(0deg);
    transition: all 0.6s ease-in-out 0s;
  }

  .imgGaleriFoto {
    -webkit-transition: all 1s ease;
    /* Safari and Chrome */
    -moz-transition: all 1s ease;
    /* Firefox */
    -o-transition: all 1s ease;
    /* IE 9 */
    -ms-transition: all 1s ease;
    /* Opera */
    transition: all 1s ease;
  }

  .imgGaleriFoto:hover {
    -webkit-transform: scale(1.08);
    transform: scale(1.08);
    transition: all 0.6s ease-in-out 0s;
  }

  .boxJudul {
    font-family: 'Playfair Display', serif;
    font-size: 25px;
  }

  span {
    display: inline-block;
    padding-top: 1px;
  }

  .divJudulEs1 h1 {
    font-size: 30px;
    font-family: 'Grenze Gotisch', cursive;
    margin: 0px;
    padding: 0px;
  }

  .divJudulEs1 h2 {
    color: black;
    font-size: 20px;
    margin: 0px;
    padding: 0px;
  }

  .ahref {
    position: relative;
    padding-bottom: 5px;
  }

  .ahref:before {
    content: "";
    position: absolute;
    width: 100%;
    height: 3px;
    bottom: 0;
    left: 0;
    background: #D1D342;
    visibility: hidden;
    border-radius: 5px;
    transform: scaleX(0);
    transition: .25s linear;
  }

  .ahref:hover:before,
  .ahref:focus:before {
    visibility: visible;
    transform: scaleX(1);
  }

  .ahrefbuttonartikel {
    color: #2CBFA4;
  }

  .ahrefbuttonartikel:hover {
    color: #D1D342;
  }

  .ahrefbutton {
    border: 1px solid #D1D342;
    padding-top: 10px;
    padding-bottom: 10px;
    padding-left: 20px;
    padding-right: 20px;
    border-radius: 15px;
    color: #2CBFA4;
  }

  .ahrefbutton:hover {
    background: #2CBFA4;
    color: white;
  }

  .ahrefbuttonvideo {
    border: 1px solid #D1D342;
    padding-top: 10px;
    padding-bottom: 10px;
    padding-left: 20px;
    padding-right: 20px;
    border-radius: 15px;
    color: white;
  }

  .btn-success {
    background: #D1D342 !important;
  }

  .infoGrafis .owl-dots {
    position: absolute;
    top: 83%;
    left: 25%;
    right: 25%;
  }

  .infoGrafis .owl-dot span {
    margin-left: 0px !important;
    background-color: chocolate !important;
  }

  .infoGrafis .owl-dot.active span {
    width: 30px !important;
    background-color: cadetblue !important;
  }

  .infoGrafis .owl-dot:hover span {
    background-color: cadetblue !important;
  }

  .infoGrafis .owl-prev {
    position: absolute;
    top: 37%;
    font-size: 1.5rem !important;
    left: 0;
    background-color: cadetblue !important;
    /* width: 30px;
      height: 30px; */
    border-radius: 15px !important;
  }

  .infoGrafis .owl-next {
    position: absolute;
    top: 37%;
    font-size: 1.5rem !important;
    right: 0;
    background-color: cadetblue !important;
    /* width: 30px;
      height: 30px; */
    border-radius: 15px !important;
  }
</style>

<section class="pt-0 pt-md-3">
  <div class="container">
    <div class="row">
      <div class="col-md-12">
        <div class="infoGrafis owl-carousel owl-theme" style="padding: 0 12px 0 12px">
          <?php
          foreach ($infografis as $key => $value) {
          ?>
            <img class="rounded img-fluid img-thumbnail" src="<?php echo base_url('img/bg-img/') . $value['url_infografis'] ?>" style="height: 190px!important">
          <?php
          }
          ?>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="pt-3 pb-1">
  <div class="container mt-3">
    <div class="row h-100">
      <div class="col-md-12">
        <div class="card" style="background-color: #F4F9FA">
          <div class="container pt-2 pb-2">
            <div class="row">
              <div class="col-md-4">
                <div class="container">
                  <div class="row align-self-center">
                    <div class="col-12">
                      <h3>Car Informasi ...</h3>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-md-8">
                <div class="container">
                  <div class="row">
                    <?php
                    foreach ($apps as $key => $value) {
                    ?>
                      <div class="col-3 col-md-2 text-center">
                        <a href="<?php echo $value['url_app'] ?>">
                          <img src="img/bg-img/<?php echo $value['url_image']; ?>" height="100" style="border:1px solid #2CBFA4;background-color:#F1F3F0" alt="Responsive image">
                          <!-- <h6 style="font-size:12px;padding-top:5px"><?php echo $value['nama_singkat_app'] ?></h6> -->
                        </a>
                      </div>
                    <?php
                    }
                    ?>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="pt-3 pb-1">
  <div class="container mt-3">
    <div class="row">
      <div class="col-md-12">
        <h3>
          <span>
            Berita Utama
            <hr style="border: 1px solid #2CBFA4;margin-top: 0;margin-bottom: 0">
            <hr style="border: 1px solid #D1D342;margin-top: 2px;margin-bottom: 0;">
          </span>
        </h3>
      </div>
      <?php
      foreach ($berita as $key => $value) {
      ?>
        <div class="col-md-4 mb-3">
          <img src="img/bg-img/<?php echo $value['url_image']; ?>" class="rounded img-fluid img-thumbnail" alt="Responsive image">
          <h4><?php echo word_limiter($value['judul_berita'], 7) ?></h4>
          <p><?php echo word_limiter(strip_tags($value['isi_berita']), 7) ?></p>
          <a class="ahrefbutton" href="read/<?php echo $value['id_berita']; ?>/<?php echo create_seo_title($value['judul_berita']) ?>">Baca Selengkapnya <i class="fa fa-arrow-right"></i></a>
        </div>
      <?php
      }
      ?>
    </div>
  </div>
</section>

<section class="artikelSection pt-3 pb-1">
  <div class="container mt-3">
    <div class="row">
      <div class="col-sm-12 mb-3">
        <span>
          <h3 style="color: black" class="judulGaleriArtikel"><span style="border-bottom: 2px solid white">Artikel Kesehatan</span></h3>
          <hr style="border: 1px solid #2CBFA4;margin-top: 0;margin-bottom: 0">
          <hr style="border: 1px solid #D1D342;margin-top: 2px;margin-bottom: 0;">
        </span>
      </div>
    </div>

    <?php
    $even = true;
    //print_r($artikel);
    foreach ($artikel as $key => $value) {
      if ($even) {
    ?>
        <div class="row mb-md-5 mb-sm-3 mb-3">
          <div class="col-12 col-md-6 offset-md-1 mb-md-0 mb-1 divImageEven">
            <a href="view_artikel/<?php echo $value['id_artikel']; ?>/<?php echo create_seo_title($value['judul_artikel']) ?>">
              <img src="img/bg-img/<?php echo $value['url_image']; ?>" class="rounded img-fluid img-thumbnail" alt="Responsive image">
            </a>
          </div>
          <div class="col-12 col-md-4 text-center align-self-center">
            <h4 style="color: black"><?php echo word_limiter($value['judul_artikel'], 7) ?></h4>
            <div style="color: grey"><?php echo $value['penulis'] . ' - ' . $value['nama_satker'] ?></div>
            <!-- <a class="btn btn-info" role="button" href="view_artikel/<?php echo $value['id_artikel']; ?>/<?php echo create_seo_title($value['judul_artikel']) ?>">Watch <i class="fa fa-play"></i></a> -->

            <a class="ahrefbuttonartikel" href="view_artikel/<?php echo $value['id_artikel']; ?>/<?php echo create_seo_title($value['judul_artikel']) ?>">Baca Selengkapnya <i class="fa fa-arrow-right"></i></a>
          </div>
        </div>
      <?php
      } else {
      ?>
        <div class="row mb-md-5 mb-sm-3 mb-3">
          <div class="col-12 col-md-4 offset-md-1 text-center align-self-center">
            <h4 style="color: black"><?php echo word_limiter($value['judul_artikel'], 7) ?></h4>
            <div style="color: grey"><?php echo $value['penulis'] . ' - ' . $value['nama_satker'] ?></div>
            <!-- <a class="btn btn-info" role="button" href="view_artikel/<?php echo $value['id_artikel']; ?>/<?php echo create_seo_title($value['judul_artikel']) ?>">Watch <i class="fa fa-play"></i></a> -->
            <a class="ahrefbuttonartikel" href="view_artikel/<?php echo $value['id_artikel']; ?>/<?php echo create_seo_title($value['judul_artikel']) ?>">Baca Selengkapnya <i class="fa fa-arrow-right"></i></a>
          </div>
          <div class="col-12 col-md-6 order-first order-md-2 mb-md-0 mb-1 divImageOdd">
            <a href="view_artikel/<?php echo $value['id_artikel']; ?>/<?php echo create_seo_title($value['judul_artikel']) ?>">
              <img src="img/bg-img/<?php echo $value['url_image']; ?>" class="rounded img-fluid img-thumbnail" alt="Responsive image">
            </a>
          </div>
        </div>
    <?php
      }
      $even = !$even;
    }
    ?>
  </div>
</section>

<!-- <section class="gallery-block cards-gallery pt-3 pb-1">
  <div class="container mt-3">
    <div class="row">
      <div class="col-sm-12 mb-3">
        <h3 class="judulGaleriFoto">
          <span>
            Galeri Foto
            <hr style="border: 1px solid #2CBFA4;margin-top: 0;margin-bottom: 0">
            <hr style="border: 1px solid #D1D342;margin-top: 2px;margin-bottom: 0;">
          </span>
        </h3>
        
      </div>
      <div class="col-md-12">
        <div class="row">
          <?php
          foreach ($foto as $key => $value) {
            if (count($value['url_image']) > 0) {
          ?>
              <div class="col-md-3 mb-sm-3 mb-3">
                  <div class="card h-100 border-0 transform-on-hover rounded">
                    <a class="lightbox" href="view_foto/<?php echo $value['id_foto']; ?>/<?php echo create_seo_title($value['nama_foto']) ?>">
                      <img src="img/bg-img/<?php echo $value['url_image'][0]; ?>" alt="Card Image" class="card-img-top" style="border-radius: 0">
                    </a>
                      <div class="card-body">
                          <h5><a href="view_foto/<?php echo $value['id_foto']; ?>/<?php echo create_seo_title($value['nama_foto']) ?>"><?php echo word_limiter($value['nama_foto'], 5) ?></a></h5>
                      </div>
                      <div class="card-footer" style="background: white">
                        <i class="fa fa-camera-retro" aria-hidden="true"></i>
                        <?php
                        echo count($value['url_image']) . " Foto - " . format_indo_no_day_no_time($value['tanggal_posting']);
                        ?>
                      </div>
                  </div>
              </div>
              <?php
            }
          }
              ?>
        </div>
      </div>
    </div>
  </div>
</section> -->

<section class="pt-0 pt-md-3">
  <div class="container">
    <div class="row">
      <div class="col-sm-12 text-center mb-2">
        <h5>FOTO</h5>
        <hr style="border: 1px solid #2CBFA4;margin-top: 0;margin-bottom: 0">
        <hr class="mb-2" style="border: 1px solid #D1D342;margin-top: 2px;margin-bottom: 0;">
      </div>
      <div class="col-md-12">
        <div class="divInfoBanner owl-carousel owl-theme">
          <?php
          foreach ($foto as $key => $value) {
          ?>
            <a href="view_foto/<?php echo $value['id_foto']; ?>/<?php echo create_seo_title($value['nama_foto']) ?>">
              <div class="card">
                <img class="rounded img-fluid img-thumbnail" src="img/bg-img/<?php echo $value['url_image'][0]; ?>">
              </div>
              <div class="card-footer" style="background: white">
                <i class="fa fa-camera-retro" aria-hidden="true"></i>
                <?php
                echo count($value['url_image']) . " Foto - " . format_indo_no_day_no_time($value['tanggal_posting']);
                ?>
              </div>
            </a>
          <?php
          }
          ?>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- <section class="pt-3 pb-3">
  <div class="container mt-3">
    <div class="row">
      <div class="col-md-12">
        <h3 >
          <span>
            Unduhan
            <hr style="border: 1px solid #2CBFA4;margin-top: 0;margin-bottom: 0">
            <hr style="border: 1px solid #D1D342;margin-top: 2px;margin-bottom: 0;">
          </span>
        </h3>
      </div>
      <div class="col-sm-6">
        <img src="img/bg-img/gambarlatar_unduhan.jpeg">
      </div>
      <div class="col-sm-6">
        <?php
        $no = 1;
        $even = true;
        foreach ($unduhan as $key => $value) {
        ?>
            <div style="border: 1px solid <?php if ($even == true) {
                                            echo '#2CBFA4';
                                            $even = !$even;
                                          } else {
                                            echo '#D1D342';
                                            $even = true;
                                          } ?>; padding-top: 20px; padding-left: 20px; margin-top: 15px; border-radius: 5px; width: 100%">
              <div class="d-flex pb-1">
                <div class="mr-2">
                    <a href="<?php echo base_url('view_unduhan/' . $value['id_unduhan'] . '/' . create_seo_title($value['nama_unduhan'])) ?>" style="color: grey"><?php echo '#' . $no ?></a>   
                </div>
                <div> 
                    <a href="<?php echo base_url('view_unduhan/' . $value['id_unduhan'] . '/' . create_seo_title($value['nama_unduhan'])) ?>" style="color: grey">
                      <strong>
                        <?php echo word_limiter($value['nama_unduhan'], 7) ?>
                      </strong>
                      <br>
                      <?php echo word_limiter($value['isi_unduhan'], 6) ?>
                    </a>
                </div>
              </div>
            </div>
            <?php
            $no += 1;
          }
            ?>
      </div>
    </div>
  </div>
</section> -->

<!-- <section class="pt-3 pb-1">
    <div class="container mt-3">
        <div class="row">
            <div class="col-md-3 mb-2 h-100">
                <div class="boxJudul boxJudulKalender_ text-secondary mb-1">
                    <span>
                      Kalender Kesehatan
                      <hr style="border: 1px solid #2CBFA4;margin-top: 0;margin-bottom: 0">
                      <hr style="border: 1px solid #D1D342;margin-top: 2px;margin-bottom: 0;">
                    </span>
                </div>
                <div class="boxIsi_ text-secondary pt-2 pb-2">
                    <div class="container">
                        <?php
                        foreach ($kalender as $key => $value) {
                        ?>
                            <div class="row">
                                <div class="col-11 col-md-11 mb-1">
                                    <strong><?php echo $value['title'] ?></strong>
                                    <br>
                                    <i class="fa fa-calendar"> <small><?php $date = date_create($value['start']);
                                                                      echo date_format($date, 'M d yy'); ?></small></i>
                                </div>
                            </div>
                            <?php
                          }
                            ?>
                    </div>
                </div>
            </div>
            <div class="col-md-9 mb-2 h-100">
              <a href="https://itjen.kemkes.go.id/wbs/" target="_blank"><img src="img/bg-img/whistle.jpg" class="rounded img-fluid" alt="Responsive image"></a>
            </div>
        </div>
    </div>
</section> -->


<script>
  $(document).ready(function() {
    $(".infoGrafis").owlCarousel({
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
          items: 2,
          nav: false,
          dots: false
        },
        1000: {
          items: 3,
          nav: true,
          navText: ["<i class='fa fa-arrow-left'></i>", "<i class='fa fa-arrow-right'></i>"],
          dots: true,
        }
      }
    })
  })
</script>