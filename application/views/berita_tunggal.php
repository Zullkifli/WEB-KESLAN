<style>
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

    .col-md-8 ul li {    
        font-family: Times New Roman;
        margin-left: 50px;
        list-style: disc;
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
                        <li class="breadcrumb-item active" aria-current="page">Berita</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>
<!-- ##### Breadcrumb Area End ##### -->

<div class="container">
    <div class="row">
        <div class="col-md-8">
            <?php
            if(!empty($detailberita)){
                ?>
                <div style="color: grey"><?php echo format_indo($detailberita->tanggal_posting). ' WIB' ?></div>
                <h1><?php echo $detailberita->judul_berita ?></h1>
                <div class="mb-2">
                    <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo current_url() ?>" target="_blank" class="btn btnFaceBook"><i class="fa fa-facebook" aria-hidden="true"></i> </a>
                    <a href="https://www.twitter.com/intent/tweet?text=<?php echo current_url() ?>" target="_blank" class="btn btnTwitter"><i class="fa fa-twitter" aria-hidden="true"></i></a>
                     <a href="https://plus.google.com/share?url=<?php echo current_url() ?>" target="_blank" class="btn btnGooglePlus"><i class="fa fa-google-plus" aria-hidden="true"></i></a>
                </div>
                <img src="<?php echo base_url('img/bg-img/'.$detailberita->url_image) ?>" class="img-fluid" alt="Responsive image">
                <div class="pt-1" style="color: grey"><?php echo $detailberita->penulis.' - '.$detailberita->nama_satker ?></div>
                <div class="pt-1"><i class="fa fa-eye" aria-hidden="true" style="color: grey"></i> <?php echo  $detailberita->hits ?> </div>
                <hr>
                <?php echo $detailberita->isi_berita;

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
                        Berita Lain
                    </div>
                </div>
            </div>
            <div class="row mt-2">
                <?php
                foreach ($berita as $key => $value) {
                    ?>
                        <div class="col-md-6">
                            <a href="<?php echo base_url('read/'.$value['id_berita'].'/'.create_seo_title($value['judul_berita'])) ?>">
                                <img src="<?php echo base_url('img/bg-img/'.$value['url_image']) ?>" class="rounded img-fluid img-thumbnail" alt="Responsive image">
                                <h5><small><?php echo word_limiter($value['judul_berita'], 4) ?></small></h5>
                            </a>                            
                        </div>
                    <?php
                }
                ?>
            </div>
        </div>
    </div>
</div>


