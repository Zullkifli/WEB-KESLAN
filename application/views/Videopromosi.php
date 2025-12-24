<style>
    /* 1. Gaya Card dan Hover (Selaras dengan viewfoto.php) */
    .card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        overflow: hidden;
        /* Tambahkan pointer untuk mengindikasikan bahwa card dapat diklik */
        cursor: pointer; 
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15), 0 6px 6px rgba(0, 0, 0, 0.1);
    }
    
    /* 2. Gaya Video Embed (Membuat Video Responsif) */
    .video-embed {
        position: relative;
        width: 100%;
        /* Aspect Ratio 16:9 */
        padding-top: 56.25%; 
        background-color: #000;
        /* Tambahkan transisi untuk efek zoom pada video (selaras dengan .card-img-top di viewfoto.php) */
        transition: transform 0.5s ease; 
    }

    .card:hover .video-embed {
        /* Efek zoom saat hover card */
        transform: scale(1.05);
    }

    .video-embed iframe {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        border: none;
    }
    
    /* 3. Gaya Teks Judul */
    .card-title a {
        transition: color 0.3s ease;
        text-decoration: none; 
    }

    .card-title a:hover {
        color: #2CBFA4 !important; 
    }
    
    /* Sembunyikan tombol detail video karena klik sekarang di seluruh card */
    .hidden-detail-btn {
        display: none !important;
    }
    
    /* Hilangkan card-deck yang tidak digunakan di viewfoto.php */
    .card-deck {
        display: block; 
    }
</style>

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

<section class="contact-area">
    <div class="container">
        <div class="row">
            
            <?php if (!empty($video)) : ?>
                <?php foreach ($video as $a) : ?>
                    <?php 
                    // Menyiapkan URL detail video
                    $link_url = base_url('Video/detail_video/'.$this->secure->encrypt($a->id_video)); 
                    ?>
                    
                    <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                        <a href="<?php echo $link_url; ?>" class="text-decoration-none text-dark d-block">
                            <div class="card shadow-sm border-0 h-100">
                                
                                <div class="video-embed">
                                    <iframe 
                                        src="https://www.youtube.com/embed/<?= $a->url_video ?>?rel=0" 
                                        title="YouTube video player - <?= $a->nama_video ?>" 
                                        frameborder="0" 
                                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" 
                                        allowfullscreen>
                                    </iframe>
                                </div>
                                
                                <div class="card-body p-3">
                                    <h6 class="card-title mb-1">
                                        <span class="text-dark">
                                            <?= word_limiter($a->nama_video, 5) ?>
                                        </span>
                                    </h6>
                                    
                                    <div class="text-muted small">
                                        <i class="fa fa-calendar"></i> <?php echo isset($a->tanggal_posting) ? format_indo($a->tanggal_posting) : 'Tanggal Tidak Tersedia'; ?>
                                    </div>
                                    
                                    </div>
                            </div>
                        </a>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="alert alert-info">
                        <strong>Informasi:</strong> Tidak ada data video yang tersedia saat ini.
                    </div>
                </div>
            <?php endif; ?>

            <div class="col-12 text-center mt-4"> 
                <?php echo $pagination; ?>
            </div>
        </div>
    </div>
    <br>
</section>