<style type="text/css">
    .bg-green {
        background-color: #2CBFA4;
        color: white;
    }
    .gallery-block.cards-gallery .card{
        transition: 0.4s ease; 
    }
    .gallery-block.cards-gallery .card img {
        box-shadow: 0px 2px 10px rgba(0, 0, 0, 0.15); 
    }
    .gallery-block.cards-gallery .card-body {
        text-align: left; 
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
        .gallery-block.cards-gallery .card {
            width: 23rem;
        }
    }
    .badge-info {
        color: white !important;
    }
    .badge-danger {
        color: white !important;
    }
</style>
<div class="news-breadcrumb py-3">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="http://yankes.kemkes.go.id/app/siranap"><i class="fa fa-home" aria-hidden="true"></i> Siranap</a></li>
                        <li class="breadcrumb-item active" aria-current="page">
                            <a href="<?php echo base_url('rumah_sakit') ?>">Rumah Sakit</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">Cari</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

<section class="gallery-block cards-gallery pt-3 pb-1">
    <div class="container">
        <div class="row">
            <!-- Post Details Content Area -->
            <div class="col-12 col-md-12">
                <div class="row">
                    <?php
                    //echo json_encode($hospital);
					foreach ($rumah_sakit as $key => $value) {
						?>
                        <div class="col-12 col-md-4 mb-2">
                            <div class="card h-100 border-0 transform-on-hover rounded">
                                <div class="card-body">
                                    <h5 class="card-title"><?php echo $value['RUMAH_SAKIT'] ?></h5>
                                    <p class="card-text"><?php echo $value['ALAMAT'].'<br>'.$value['telp'] ?></p>
                                    <i class="fa fa-arrow-down" aria-hidden="true"> click untuk info detail</i>
                                    <br>
                                    <a class="badge badge-info" href="<?php echo base_url('rumah_sakit/peta/').$value['kode_rs'] ?>/<?php echo create_seo_title('peta '.$value['RUMAH_SAKIT'])?>"><i class="fa fa-map-marker" aria-hidden="true"> Peta</i></a>
                                    <a class="badge badge-danger" href="<?php echo base_url('rumah_sakit/tempat_tidur/').$value['kode_rs'] ?>"><i class="fa fa-bed" aria-hidden="true"> Tempat Tidur</i></a>
                                </div>
                            </div>
                        </div>
						<?php
					}
					?>
                </div>
            </div>
        </div>
    </div>
</section>
