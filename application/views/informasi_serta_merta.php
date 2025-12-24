<style>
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

    .ahrefbutton {
        border: 1px solid #D1D342;
        padding-top: 10px;
        padding-bottom: 10px;
        padding-left: 20px;
        padding-right: 20px;
        border-radius: 15px;
        color:#2CBFA4;
    }

    .ahrefbutton:hover {
        background: #2CBFA4;
        color: white;
    }

    .transform-on-hover:hover {
         /* transform: translateY(-5px) scale(1.02); */
         /* transition: 0.4s ease; */
         border-radius: 12px;
         box-shadow: 0px 0px 10px 10px rgba(0, 0, 0, 0.18) !important; 
    }

    .transform-on-hover-upt:hover {
         transform: translateY(-5px) scale(1.02);
         transition: 0.4s ease;
         /* border-radius: 12px; */
         /* box-shadow: 0px 0px 10px 10px rgba(0, 0, 0, 0.18) !important;  */
    }

    .buttonDetailLembaga {
        border: 2px solid #2CBFA4;
	    border-radius: 5px;
        padding-top: 3px;
        padding-bottom: 3px;
        padding-left: 5px;
        padding-right: 5px;
        top: 80%;
        left: 20%;
        background: #2CBFA4;
        color: white;
        float: right;
    }
</style>
<div class="news-breadcrumb py-3">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo base_url('') ?>"><i class="fa fa-home" aria-hidden="true"></i> Beranda</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Informasi Serta Merta</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>
<section>
    <div class="container mb-3">
        <div class="row">
            <div class="col-md-6">
                <div style="text-align: center;">
                    <img src="http://keslan.kemkes.go.id/img/sertamerta1.png" class="img-responsive" width="350" height="350" style="max-width: 100%; max-height: 100%;"/>
                </div>
            </div>
            <div class="col-md-6">
                <p>
                    <b>Informasi serta merta </b>adalah informasi yang berkaitan dengan hajat hidup orang banyak dan ketertiban umum dan wajib diumumkan secara serta merta tanpa penundaan.
                </p>
                <a class="ahrefbutton" href="https://ppid.kemkes.go.id/informasi-publik/informasi-serta-merta/">Click Disini <i class="fa fa-arrow-right"></i></a>
            </div>
        </div>
        <div class="text-center blog-post-heading"> 
            <h2><p>Informasi Publik yang Wajib Diumumkan Secara Serta Merta</p></h2> 
        </div> 
       <hr style="border: 2px solid #2CBFA4;margin-top: 2px;margin-bottom: 2px"><br> 
        <div class="row">
            <?php foreach($datas as $data) : ?>
                <div class="transform-on-hover col-md-12 mb-3" style="background-color:white; border-radius: 12px">
                    <div class="row">
                        <div class="col-md-4 mt-3">
                            <img src="<?= base_url('img/infosertamerta/'.$data['url_image']) ?>" alt="<?= $data['nama'] ?>" class="img-responsive">
                        </div>
                        <div class="col-md-8 mt-3 mb-4">
                            <h4><?= word_limiter(strip_tags(html_entity_decode($data['nama'])), 7) ?></h4>
                            <p class="text-justify">
                                <?= word_limiter(strip_tags(html_entity_decode($data['isi'])), 35) ?>
                            </p>
                            <a href="<?= base_url('informasisertamerta/read/' . $data['slug']) ?>" class="buttonDetailLembaga">Selengkapnya</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- <div class="row">
            <div class="col-md-12">
                <table class="table table-striped table-sm">
                    <thead>
                        <tr>
                            <th scope="col" style="width:5% !important">No.</th>
                            <th scope="col">Informasi</th>
                            <th scope="col">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        
                    </tbody>
                </table>
            </div>
        </div> -->
    </div>
</section>
