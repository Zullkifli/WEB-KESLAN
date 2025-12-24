<!-- <style>
    .a {
         margin-left: 5px;
         color: #777777;
    }
</style> -->
<!-- ##### Breadcrumb Area End ##### -->
<div class="news-breadcrumb py-3">
    <div class="container">
        <div class="row"> 
            <div class="col-12">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo base_url('') ?>"><i class="fa fa-home" aria-hidden="true"></i> Profil</a></li>
                        <li class="breadcrumb-item active" aria-current="page"><a href="<?php echo base_url('Video') ?>" >Video Promosi</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Video</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>
<!-- ##### Breadcrumb Area End ##### -->

<!-- ##### Contact Area Start ##### -->
<section class="contact-area">
    <div class="container">
        <div class="row">
            <?php foreach ($video as $a) { ?>
                <div class="col-md-8">
                    <div class="card" style="min-height: 600px;">
                        <iframe height="400" src="https://www.youtube.com/embed/<?=$a->url_video ?>" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
                        <div class="card-body">
                            <h5 class="card-title"><?=$a->nama_video ?></h5>
                            <p class="card-text"><?=$a->isi_video ?></p>
                        </div>
                    </div>
                </div>
            <?php } ?>
            
            <br>
            <div class="col-md-4">
                <div class="row">
                    <br>
                    <div class="col-md-12 ">
                        <div class="text-white">
                            <a href="<?php echo base_url('video') ?>" class="btn btn-info" style="background-color:#30bfb1;"><i class="fa fa-film" aria-hidden="true"></i> Video Lainnya</a>
                        </div>
                        <br>
                        <?php foreach ($terkini as $a) { ?>
                            <div class="col-md-12 ">
                                <iframe height="160" width="370" src="https://www.youtube.com/embed/<?=$a->url_video ?>" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
                                <a href="<?php echo base_url('Video/detail_video/'.$this->secure->encrypt($a->id_video))?>"><?=$a->nama_video ?></a>
                                <hr>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
        <br>
    </div>
</section>