<style>
    .card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        overflow: hidden; 
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15), 0 6px 6px rgba(0, 0, 0, 0.1);
    }

    .card-img-top {

        transition: transform 0.5s ease;
    }

    .card:hover .card-img-top {
        transform: scale(1.05);
    }

    .card-title a {
        transition: color 0.3s ease;
    }

    .card-title a:hover {
        color: #2CBFA4 !important; 
    }
</style>

<div class="mag-breadcrumb py-3">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="#"><i class="fa fa-home" aria-hidden="true"></i> Beranda</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Galeri Foto</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>
<section class="contact-area">
  <div class="container">
    <div class="row">
           <?php if(!empty($foto)) : ?>
                <?php foreach ($foto as $value): ?>
                  <?php 
                  $has_image = !empty($value->url_image) && is_string($value->url_image);
                  $image_url = $has_image ? $value->url_image : 'default.jpg';  
                  $link_url = base_url('view_foto/'.$value->id_foto); 
                  ?>                            
                    <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                           <div class="card shadow-sm border-0 h-100">
                                <a href="<?php echo $link_url; ?>">
                                  <img src="<?php echo base_url('img/bg-img/'.$image_url) ?>" 
                                  class="card-img-top img-fluid" 
                                  alt="<?php echo $value->nama_foto; ?>" 
                                  style="object-fit: cover; height: 180px;">
                                </a>
                                <div class="card-body p-3">
                                  <h6 class="card-title mb-1">
                                    <a href="<?php echo $link_url; ?>" class="text-dark">
                                           <?php echo word_limiter($value->nama_foto, 5) ?>
                                    </a>
                                  </h6>
                                  <div class="text-muted small">
                                    <i class="fa fa-calendar"></i> <?php echo format_indo($value->tanggal_posting); ?>
                                  </div>
                                </div>
                           </div>
                    </div>
                  <?php endforeach; ?>
                <?php else: ?>
           <div class="col-12">
                <div class="alert alert-info">
                  <strong>Informasi:</strong> Tidak ada data foto yang tersedia saat ini.
                </div>
           </div>
    <?php endif; ?>
           <div class="col-12"> 
                <?php echo $pagination; ?>
           </div>
    </div>
  </div>
</section>