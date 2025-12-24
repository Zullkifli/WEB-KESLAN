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

<!-- ##### Post Details Area Start ##### -->
<section class="post-details-area">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="single-video-area bg-white mb-30 box-shadow">
                    <iframe src="<?php echo $detailvideo->url_video ?>" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                </div>
            </div>
        </div>

        <div class="row justify-content-center">
            <!-- Post Details Content Area -->
            <div class="col-12 col-xl-8">
                <div class="post-details-content bg-white mb-30 p-30 box-shadow">
                    <div class="blog-content">
                        <h4 class="post-title"><?php echo $detailvideo->nama_video ?></h4>
                        <!-- Post Meta -->
                        <div class="post-meta-2">
                            <a href="#"><i class="fa fa-eye" aria-hidden="true"></i> <?php echo $detailvideo->hits ?></a>
                        </div>

                        <?php echo $detailvideo->isi_video ?>
                    </div>
                </div>
            </div>

            <!-- Sidebar Widget -->
            <div class="col-12 col-md-6 col-lg-5 col-xl-4">
                <div class="sidebar-area bg-white mb-30">
                    <!-- Sidebar Widget -->
                    <div class="single-sidebar-widget p-30">
                       <!-- Section Title -->
                        <div class="section-heading">
                            <h5>Utama</h5>
                        </div>

                        <marquee style="max-height: 430px;" direction = "up" onmouseover="this.stop();" onmouseout="this.start();" scrollamount="6">
                            <!-- Catagory Widget -->
                            <?php
                            foreach ($utama as $key => $value) {
                                # code...
                                ?>
                                <!-- Single Blog Post -->
                                <div class="single-blog-post d-flex">
                                    <div class="post-thumbnail">
                                        <img src="<?php echo base_url('img/bg-img/'.$value['url_image']) ?>" alt="">
                                    </div>
                                    <div class="single-blog-post d-flex">
                                        <div class="post-content">
                                            <a href="<?php echo base_url('read/'.$value['id_berita'].create_seo_title($value['judul_berita']))?>" class="post-title"><?php echo strip_tags($value['judul_berita']); ?></a>
                                        </div>
                                    </div>
                                </div>
                                <?php
                            }
                            ?>
                        </marquee>
                        <div class="section-heading">
                            <h5>Populer</h5>
                        </div>

                        <marquee style="max-height: 430px;" direction = "up" onmouseover="this.stop();" onmouseout="this.start();" scrollamount="6">
                            <!-- Catagory Widget -->
                            <?php
                            foreach ($populer as $key => $value) {
                                # code...
                                ?>
                                <!-- Single Blog Post -->
                                <div class="single-blog-post d-flex">
                                    <div class="post-thumbnail">
                                        <img src="<?php echo base_url('img/bg-img/'.$value['url_image']) ?>" alt="">
                                    </div>
                                    <div class="single-blog-post d-flex">
                                        <div class="post-content">
                                            <a href="<?php echo base_url('read/'.$value['id_berita'].create_seo_title($value['judul_berita']))?>" class="post-title"><?php echo strip_tags($value['judul_berita']); ?></a>
                                        </div>
                                    </div>
                                </div>
                                <?php
                            }
                            ?>
                        </marquee>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
