
<!-- ##### Breadcrumb Area End ##### -->
<div class="mag-breadcrumb py-3">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="#"><i class="fa fa-home" aria-hidden="true"></i> Beranda</a></li>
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
            <div class="card-deck">
                <?php foreach ($video as $a) { ?>
                <div class="col mb-3">
                <div class="card" style="min-height: 450px;">
                    <iframe src="https://www.youtube.com/embed/<?=$a->url_video ?>" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
                    <div class="card-body">
                            <h5 class="card-title"><?= $a->nama_video ?></h5>
                            <p class="card-text"><?= $a->isi_video ?></p>
                    </div>
                    <div class="card-footer">
                        <a class="btn btn-info" href="<?php echo base_url('Video/detail_video/'.$this->secure->encrypt($a->id_video))?>" role="button">Detail Video</a>
                    </div>
                </div>
            </div>
                <?php } ?>
            </div>
            <nav aria-label="Page navigation example center">
            <ul class="pagination">
                <li class="page-item"><a class="page-link" href="#">Previous</a></li>
                <li class="page-item"><a class="page-link" href="#">1</a></li>
                <li class="page-item"><a class="page-link" href="#">Next</a></li>
            </ul>
            </nav>
        </div>
    <br>
    </div>
</section>