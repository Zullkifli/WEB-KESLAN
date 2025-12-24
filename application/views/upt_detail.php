<div class="mag-breadcrumb py-3">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?= base_url(); ?>"><i class="fa fa-home" aria-hidden="true"></i> Beranda</a></li>
                        
                        <li class="breadcrumb-item"><a href="<?= site_url('uptkami'); ?>">UPT Vertikal</a></li>
                        
                        <li class="breadcrumb-item active" aria-current="page"><?= htmlspecialchars($upt->nama_rs ?? 'Detail'); ?></li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

<section class="upt-detail-header pb-3">
    <div class="container">
        <?php 
            if (isset($upt)): 
        ?>

        <div class="row mb-5">
            <div class="col-md-12">
                <div class="image-overlay-container cover-bg" style="background-image: url('<?= base_url('img/coverneww.jpg'); ?>');">
                    
                    <?php 
                        // Logika penentuan URL logo tetap sama
                        $logo_from_db = $upt->logo ?? '';

                        if (!empty($logo_from_db) && (substr($logo_from_db, 0, 7) == 'http://' || substr($logo_from_db, 0, 8) == 'https://')) {
                            $logo_url = $logo_from_db;
                        } else if (!empty($logo_from_db)) {
                            $logo_url = base_url($logo_from_db);
                        } else {
                            $logo_url = 'https://via.placeholder.com/150x80?text=LOGO'; 
                        }
                    ?>
                    
                    <div class="overlay-content p-2 p-md-4">
                        
                        <img src="<?= $logo_url; ?>" alt="Logo <?= htmlspecialchars($upt->nama_rs); ?>" class="upt-logo">
                        
                        <h1 class="section-title text-white mb-0 text-center mt-2 upt-title">
                            <?= htmlspecialchars($upt->nama_rs ?? 'Detail UPT'); ?>
                        </h1> 
                    </div>
                    
                </div>
            </div>
        </div>

        <div class="row mb-5">
            <div class="col-md-6">
                <div class="upt-image-container">
                    <?php 
                        $image_url = !empty($upt->foto_rs_url) ? base_url($upt->foto_rs_url) : 'https://via.placeholder.com/1000x400?text=Foto+Gedung+UPT';
                    ?>
                    <img src="<?= $image_url; ?>" class="img-fluid rounded shadow-sm upt-main-image" alt="Foto Gedung <?= htmlspecialchars($upt->nama_rs); ?>">
                </div>
            </div>

            <div class="col-md-6">
                <div style="max-height: 450px; overflow-y: auto;"> <p class="text-muted">
                        <?= htmlspecialchars($upt->tentang_rs ?? 'Informasi detail Unit Pelaksana Teknis belum tersedia.'); ?>
                    </p>
                </div>
            </div>
        </div>
        
        <div class="row text-center g-4 info-blocks">
            
            <div class="col-lg-3 col-md-6">
                <div class="info-block h-100 p-3">
                    <i class="fa fa-map-marker fa-3x text-success mb-3"></i>
                    <h5 class="fw-bold">Alamat</h5>
                    <p class="text-muted small">
                        <?= nl2br(htmlspecialchars($upt->alamat ?? 'Alamat tidak tersedia.')); ?>
                        <?= htmlspecialchars($upt->kode_pos ?? ''); ?>
                    </p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="info-block h-100 p-3">
                    <i class="fa fa-phone fa-3x text-success mb-3"></i>
                    <h5 class="fw-bold">Hubungi Kami</h5>
                    <p class="text-muted small mb-1">
                        Telepon: <?= htmlspecialchars($upt->no_telfon ?? 'Tidak tersedia'); ?>
                    </p>
                    <p class="text-muted small">
                        WA Chat: <?= htmlspecialchars($upt->no_whatsapp ?? 'Tidak tersedia'); ?>
                    </p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <?php 
                    // 1. Ambil dan bersihkan URL
                    $web_url = trim($upt->web ?? '');
                    $has_web = !empty($web_url) && strtolower($web_url) !== 'tidak tersedia'; 
                    $web_url_formatted = $web_url;

                    if ($has_web) {
                        // 2. Cek apakah URL sudah mengandung http:// atau https:// (case-insensitive)
                        $is_secure = (substr(strtolower($web_url), 0, 8) === 'https://');
                        $is_insecure = (substr(strtolower($web_url), 0, 7) === 'http://');

                        // 3. Jika tidak ada protokol, tambahkan 'http://' sebagai default (Anda bisa ganti ke 'https://')
                        if (!$is_secure && !$is_insecure) {
                            $web_url_formatted = 'http://' . $web_url;
                        }
                        // Jika sudah ada (http/https), $web_url_formatted akan tetap sama dengan $web_url.
                    }
                ?>

                <div class="info-block h-100 p-3 <?= $has_web ? 'clickable-info-block' : ''; ?>">
                    <?php if ($has_web): ?>
                        <a href="<?= htmlspecialchars($web_url_formatted); ?>" 
                        target="_blank" 
                        rel="noopener noreferrer" 
                        class="d-block text-decoration-none text-body">
                    <?php endif; ?>
                        
                        <i class="fa fa-globe fa-3x text-success mb-3"></i>
                        <h5 class="fw-bold">Website</h5>
                        <p class="text-muted small word-break-all mb-0">
                            <?= htmlspecialchars($upt->web ?? 'Tidak tersedia'); ?>
                        </p>
                        
                    <?php if ($has_web): ?>
                        </a>
                    <?php endif; ?>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="info-block h-100 p-3">
                    <i class="fa fa-envelope fa-3x text-success mb-3"></i>
                    <h5 class="fw-bold">Email</h5>
                    <p class="text-muted small word-break-all">
                        <?= htmlspecialchars($upt->email ?? 'Tidak tersedia'); ?>
                    </p>
                </div>
            </div>

        </div>

        <hr class="my-5">

        <div class="row">
            <div class="col-md-12">
                <h3 class="fw-bold mb-3">Informasi Lebih Lanjut</h3>
                <?php if (!empty($upt->deskripsi_lengkap)): ?>
                    <p class="text-justify"><?= nl2br(htmlspecialchars($upt->deskripsi_lengkap)); ?></p>
                <?php else: ?>
                    <p class="text-muted">Informasi lengkap mengenai layanan dan fasilitas UPT ini akan segera ditambahkan.</p>
                <?php endif; ?>
            </div>
        </div>

        <?php else: ?>
            <div class="row">
                <div class="col-12 text-center">
                    <h3 class="text-danger">Data UPT Tidak Ditemukan.</h3>
                </div>
            </div>
        <?php endif; ?>

    </div>
</section>

<style>
    .image-overlay-container {
        position: relative; 
        height: 250px; /* TINGGI TETAP */
        overflow: hidden; 
        border-radius: 6px; 
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    .cover-bg {
        /* background-image disetel inline-php karena butuh base_url() */
        background-size: cover; 
        background-position: center center; 
    }
    .overlay-content {
        position: absolute; 
        top: 0; 
        left: 0; 
        width: 100%; 
        height: 100%; 
        display: flex; 
        flex-direction: column; 
        justify-content: center; 
        align-items: center; 
        color: white; 
        border-radius: 6px; 
        /* Overlay Transparansi (Optional, bisa ditambahkan jika gambar cover terlalu terang) */
        /* background-color: rgba(0, 0, 0, 0.4); */ 
    }
    .upt-logo {
        height: 80px; 
        width: auto; 
        max-width: 100%; 
        object-fit: contain; 
        border-radius: 6px; 
        margin-bottom: 5px; 
    }
    .upt-title {
        text-shadow: 1px 1px 3px rgba(0,0,0,0.8);
        font-size: clamp(1.5rem, 6vw, 2.5rem); 
        line-height: 1.2;
        white-space: normal; 
    }
    .upt-main-image {
        width: 100%; 
        max-height: 450px; 
        object-fit: cover;
    }
    .word-break-all {
        overflow-wrap: break-word; 
        word-break: break-word;
    }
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
    .address-icon-row {
        display: flex; 
        justify-content: space-between; 
        align-items: center; 
        padding-top: 10px; 
        border-top: 1px solid #eee; 
    }
    .address-icon-row .card-text {
        margin-bottom: 0 !important; 
        flex-grow: 1; 
        font-size: 0.9rem; 
    }
    .icon-group a {
        color: #2CBFA4; 
        text-decoration: none;
        margin-left: 15px; 
    }
    .icon-group i.fa {
        font-size: 1.2rem; 
    }
    .info-block {
        border: 1px solid #eee;
        border-radius: 8px;
        transition: transform 0.3s;
    }
    .info-block:hover {
        transform: translateY(-5px);
        box-shadow: 0 4px 10px rgba(0,0,0,0.05);
    }
</style>

