<style type="text/css">
    .isiVideo {
        text-align: justify;
        text-justify: inter-word;
    }
    .judulVideoLain {
        -moz-border-radius: 6px;
        -webkit-border-radius: 6px;
        background-color: #f0f7fb;
        background-image: url('<?php echo base_url("img/bg-img/Media-Play-26.png") ?>');
        background-position: 9px 5px;
        background-repeat: no-repeat;
        border: solid 1px #3498db;
        border-radius: 6px;
        line-height: 18px;
        overflow: hidden;
        padding-top: 5px;
        padding-left: 45px;
        padding-bottom: 5px;
        margin-bottom: 10px;*/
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
                        <li class="breadcrumb-item active" aria-current="page">Video</li>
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
            if(!empty($detailvideo)) {
                ?>
                <div style="color: grey"><?php echo format_indo($detailvideo->tanggal_posting). ' WIB' ?></div>
                <h1><?php echo $detailvideo->nama_video ?></h1>
                <div class="mb-2">
                    <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo current_url() ?>" target="_blank" class="btn btnFaceBook"><i class="fa fa-facebook" aria-hidden="true"></i> </a>
                    <a href="https://www.twitter.com/intent/tweet?text=<?php echo current_url() ?>" target="_blank" class="btn btnTwitter"><i class="fa fa-twitter" aria-hidden="true"></i></a>
                     <a href="https://plus.google.com/share?url=<?php echo current_url() ?>" target="_blank" class="btn btnGooglePlus"><i class="fa fa-google-plus" aria-hidden="true"></i></a>
                </div>
                <iframe src="<?php echo $detailvideo->url_video ?>" title="<?= $detailvideo->nama_video ?>" style="top:0px;left:0;bottom:0;right:0;width:100%;height:70vh;" frameBorder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                <div style="color: grey"><i class="fa fa-eye"></i> <?php echo (intval($detailvideo->hits)).' kali'; ?></div>    
                <hr>
                <?php echo $detailvideo->isi_video;
            } else {
                ?>
                <div><strong><i>Link is broken</i></strong></div>
                <?php
            }
            ?>
        </div>
        <div class="col-md-4">
            <div class="judulVideoLain">
                <h5 style="margin-bottom: 0">Video Lain</h5>
            </div>
            <div class="row">
                <?php
                foreach ($video as $key => $value) {
                    ?>
                        <div class="col-md-6">
                            <a href="<?php echo base_url('view_video/'.$value['id_video'].'/'.create_seo_title($value['nama_video'])) ?>">
                                <img src="<?php echo base_url('img/bg-img/'.$value['url_image']) ?>" class="rounded img-fluid img-thumbnail" alt="Responsive image">
                                <h5><small><?php echo word_limiter($value['nama_video'], 4) ?></small></h5>
                            </a>                            
                        </div>
                    <?php
                }
                ?>
            </div>
        </div>
    </div>
    
</div>




