<style>
    .foto .owl-dots {
        position: absolute;
        top: 90%;
        left: 25%;
        right: 25%;
    }
    .foto .owl-dot span{
        margin-left: 0px !important;
        background-color: chocolate !important;
    }

    .foto .owl-dot.active span {
        width: 30px !important;
        background-color: cadetblue !important;
    }

    .foto .owl-dot:hover span{
        background-color: cadetblue !important;
    }

    .foto .owl-prev {
        position: absolute;
        top: 45%;
        font-size: 1.5rem !important;
        left: 10px;
        background-color: cadetblue !important;
        border-radius: 15px !important;
    }

    .foto .owl-next {
        position: absolute;
        top: 45%;
        font-size: 1.5rem !important;
        right: 10px;
        background-color: cadetblue !important;
        border-radius: 15px !important;
    }


    .boxJudul {
        -moz-border-radius: 6px;
         -webkit-border-radius: 6px;
         background-color: #f0f7fb;
         background-image: url(<?php echo base_url('img/bg-img/news.png') ?>);
         background-position: 9px 5px;
         background-repeat: no-repeat;
         border: solid 1px #3498db;
         border-radius: 6px;
         line-height: 18px;
         overflow: hidden;
         padding: 10px 40px;
    }
    .col-md-8 ol li {    
        font-family: Times New Roman;
        margin-left: 50px;
        list-style: decimal;
        color: grey;
    }
    .btnFaceBook {
        width: 40px;
        background-color: #3b5998;
        color: white;
    }
    .btnFaceBook:active, .btnFaceBook:focus {
        box-shadow: none;
        color: white;
    }
    .btnFaceBook:hover {
        background-color: #3b5998;
        color: black;
    }
    .btnTwitter {
        width: 40px;
        background-color: #1DA1F2;
        color: white;
    }
    .btnTwitter:active, .btnTwitter:focus {
        box-shadow: none;
        color: white;
    }
    .btnTwitter:hover {
        background-color: #3b5998;
        color: black;
    }
    .btnGooglePlus {
        width: 40px;
        background-color: #db4a39;
        color: white;
    }
    .btnGooglePlus:active, .btnGooglePlus:focus {
        box-shadow: none;
        color: white;
    }
    .btnGooglePlus:hover {
        background-color: #3b5998;
        color: black;
    }
</style>

<!-- ##### Breadcrumb Area End ##### -->
<div class="news-breadcrumb py-3">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo base_url('') ?>"><i class="fa fa-home" aria-hidden="true"></i> Beranda</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Foto</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

<div class="container">
    <div class="row">
        <div class="col-md-8">
            <?php
            if(!empty($detailfoto)) {
                ?>
                <div style="color: grey"><?php echo format_indo($detailfoto['tanggal_posting']). ' WIB' ?></div>
                <h1><?php echo $detailfoto['nama_foto'] ?></h1>
                <div class="mb-2">
                    <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo current_url() ?>" target="_blank" class="btn btnFaceBook"><i class="fa fa-facebook" aria-hidden="true"></i> </a>
                    <a href="https://www.twitter.com/intent/tweet?text=<?php echo current_url() ?>" target="_blank" class="btn btnTwitter"><i class="fa fa-twitter" aria-hidden="true"></i></a>
                    <a href="https://plus.google.com/share?url=<?php echo current_url() ?>" target="_blank" class="btn btnGooglePlus"><i class="fa fa-google-plus" aria-hidden="true"></i></a>
                </div>

                <div class="foto owl-carousel owl-theme">
                    <?php
                    foreach ($detailfoto['url_image'] as $key => $value) {
                        ?>
                        <img class="rounded img-fluid img-thumbnail" src="<?php echo base_url('img/bg-img/').$value ?>">
                        <?php
                    }
                    ?>
                </div>
                <div class="pt-1"><i class="fa fa-eye" aria-hidden="true" style="color: grey"></i> <?php echo $detailfoto['hits']; ?> </div>
                <hr>
                <?php echo $detailfoto['isi_foto'];
            } else {
                ?>
                <div><strong><i>Link is broken</i></strong></div>
                <?php
            }
            ?>
        </div>
        <div class="col-md-4">
            <div class="row">
                <div class="col-md-12">
                    <div class="boxJudul text-secondary">
                        Foto Lain
                    </div>
                </div>
            </div>
            <div class="row mt-2">
                <?php
                

                foreach ($foto as $key => $value) {
                    if(count($value['url_image']) > 0) {
                    ?>
                        <div class="col-md-6">
                            <a href="<?php echo base_url('view_foto/'.$value['id_foto'].'/'.create_seo_title($value['nama_foto'])) ?>">
                                <img src="<?php echo base_url('img/bg-img/'.$value['url_image'][0]) ?>" class="rounded img-fluid img-thumbnail" alt="Responsive image">
                                <h5><small><?php echo word_limiter($value['nama_foto'], 4) ?></small></h5>
                            </a>                            
                        </div>
                    <?php
                    }
                }
                ?>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function(){
        $(".foto").owlCarousel({
            margin: 10,
            dots:false,
            autoplay: true,
            autoplayTimeout: 5000,
            responsiveClass:true,
            loop: true,
            responsive: {
                0: {
                    items: 1,
                    nav: false,
                    dots: false
                },
                600: {
                    items: 1,
                    nav: true,
                    navText: ["<i class='fa fa-arrow-left'></i>", "<i class='fa fa-arrow-right'></i>"],
                    dots: true
                },
                1000: {
                    items: 1,
                    nav: true,
                    navText: ["<i class='fa fa-arrow-left'></i>", "<i class='fa fa-arrow-right'></i>"],
                    dots: true,
                }
            }
        })
    })
</script>
