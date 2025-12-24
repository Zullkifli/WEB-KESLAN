<style>
    .boxJudul {
        font-family: 'Playfair Display', serif;
        font-size: 25px;
        color: grey;
    }
    span{
        display:inline-block;
        border-bottom: 2px solid grey;
        padding-top: 1px;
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
                        <li class="breadcrumb-item active" aria-current="page">Unduhan</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>
<!-- ##### Breadcrumb Area End ##### -->

<div class="container">
    <div class="row">
        <div class="col-md-8 mb-3">
            <?php
            if(!empty($detailunduhan)) {
                ?>
                <div style="color: grey"><?php echo format_indo($detailunduhan->tanggal_posting). ' WIB' ?></div>
                <h1><?php echo $detailunduhan->nama_unduhan ?></h1>
                <div class="mb-2">
                    <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo current_url() ?>" target="_blank" class="btn btnFaceBook"><i class="fa fa-facebook" aria-hidden="true"></i> </a>
                    <a href="https://www.twitter.com/intent/tweet?text=<?php echo current_url() ?>" target="_blank" class="btn btnTwitter"><i class="fa fa-twitter" aria-hidden="true"></i></a>
                     <a href="https://plus.google.com/share?url=<?php echo current_url() ?>" target="_blank" class="btn btnGooglePlus"><i class="fa fa-google-plus" aria-hidden="true"></i></a>
                </div>
                <img src="<?php echo base_url('img/bg-img/'.$detailunduhan->url_image) ?>" alt="">
                <div style="color: grey" class="mt-3"><i class="fa fa-download"></i> <?php echo (intval($detailunduhan->unduh)).' kali'; ?></div>
                <hr>
                <?php echo $detailunduhan->isi_unduhan ?>
                <a class="btn btn-success" href="<?php echo base_url ('unduh/'.$detailunduhan->url_unduhan.'/'.$detailunduhan->id_unduhan) ?>" role="button"><i class="fa fa-download"> Unduh</i></a>
                <?php
            } else {
                ?>
                <div><strong><i>Link is broken</i></strong></div>
                <?php
            }
            ?>
        </div>
        <div class="col-md-4 mb-2">
            <div class="row">
                <div class="col-md-12">
                    <div class="boxJudul mb-2">
                        <span>Unduhan Lain</span>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <?php
                    $no=1;
                    foreach ($unduhan as $key => $value) {
                        ?>
                        <div class="d-flex pb-1">
                            <div class="mr-2">
                                <a href="<?php echo base_url('view_unduhan/'.$value['id_unduhan'].'/'.create_seo_title($value['nama_unduhan'])) ?>" style="color: grey;font-size: 20px"><?php echo '#'.$no ?></a>   
                            </div>
                            <div> 
                                <a href="<?php echo base_url('view_unduhan/'.$value['id_unduhan'].'/'.create_seo_title($value['nama_unduhan'])) ?>" style="font-size: 20px;"> <?php echo word_limiter($value['nama_unduhan'], 5) ?></a>
                            </div>
                        </div>
                        <?php
                        $no+=1;
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>