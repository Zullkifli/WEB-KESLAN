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

    .address-icon-row {
        display: flex; /* Menggunakan flexbox */
        justify-content: space-between; /* Membuat alamat di kiri, ikon di kanan */
        align-items: center; /* Meratakan vertikal */
        padding-top: 10px; /* Memberi sedikit jarak dari konten atas */
        border-top: 1px solid #eee; /* Menambahkan garis tipis di atas (opsional, untuk pemisah) */
    }

    /* Mengatur gaya ikon dan teks alamat */
    .address-icon-row .card-text {
        margin-bottom: 0 !important; /* Hilangkan margin bawah default dari p */
        flex-grow: 1; /* Biarkan teks alamat mengambil ruang yang tersisa */
        font-size: 0.9rem; /* Sedikit perkecil ukuran teks */
    }

    .icon-group a {
        color: #2CBFA4; /* Ganti warna ikon sesuai tema Anda (misalnya hijau muda) */
        text-decoration: none;
        margin-left: 15px; /* Jarak antar ikon */
    }

    .icon-group i.fa {
        font-size: 1.2rem; /* Ukuran ikon sedikit lebih besar */
    }
    
    /* STYLE TAMBAHAN UNTUK LIST INTEGRASI */
    .integration-list ol {
        padding-left: 20px; /* Atur padding agar penomoran 'a.' terlihat baik */
    }

    .integration-list li p {
        margin-bottom: 5px; /* Jarak antar item lebih kecil */
        line-height: 1.5;
    }
</style>

<style>
    /* ... (CSS sebelumnya tetap sama) ... */

    /* STYLE TAMBAHAN UNTUK LIST INTEGRASI */
    .integration-list ol {
        padding-left: 20px; /* Atur padding agar penomoran 'a.' terlihat baik */
    }

    .integration-list li {
        font-size: 0.95rem; /* Ukuran font sedikit lebih kecil dari default */
        margin-bottom: 8px; /* Jarak antar item daftar */
    }
    
    .integration-list p.intro-text {
        font-size: 1rem;
        margin-bottom: 15px;
    }

    .btn-custom {
        color: #fff; /* Warna teks tombol */
        background-color: #61c3a2;
        border-color: #61c3a2;
    }

    /* Untuk efek hover (saat kursor di atas tombol) */
    .btn-custom:hover {
        background-color: #4da98b; /* Warna sedikit lebih gelap saat hover */
        border-color: #4da98b;
    }

    /* Untuk efek fokus (saat tombol diklik atau di-tab) */
    .btn-custom:focus {
        box-shadow: 0 0 0 0.25rem rgba(97, 195, 162, 0.5); /* Efek bayangan fokus dengan transparansi */
    }
</style>

<div class="mag-breadcrumb py-3">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="#"><i class="fa fa-home" aria-hidden="true"></i> Beranda</a></li>
                        <li class="breadcrumb-item active" aria-current="page">UPT Vertikal</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

<section class="contact-area">
    <div class="container">

        <div class="row mb-4">
            <div class="col-md-12">
                <h2 class="section-title">Unit Pelaksana Teknis Kesehatan Lanjutan</h2>
                <div style="text-align: justify;">
                    <p class="small"> Berdasarkan permenkes no 26 tahun 2022 tentang organisasi dan tata kerja Rumah Sakit di Lingkungan Kementerian Kesehatan, bahwa Unit Pelaksana Teknis yang selanjutnya disingkat  (UPT) adalah satuan kerja yang bersifat mandiri yang melaksanakan tugas teknis operasional tertentu dan/atau tugas teknis penunjang tertentu dari organisasi induknya (pasal 1 ayat 1).</p>
                </div> 
                <div style="text-align: justify;">
                    <p class="small"> Rumah Sakit di lingkungan Kementerian Kesehatan yang selanjutnya disebut Rumah Sakit Vertikal adalah UPT yang menyelenggarakan pelayanan kesehatan perorangan secara paripurna yang menyediakan pelayanan rawat inap, rawat jalan, dan gawat darurat (pasal 1 ayat 2)</p>
                </div>
                <div style="text-align: justify;">
                    <p class="small"> Dalam rangka efisiensi dan efektivitas pelayanan, dilakukan pengintegrasian tugas dan fungsi, sumber daya manusia, sarana dan prasarana, serta anggaran terkait pelayanan kesehatan pada Balai Besar Penelitian dan Pengembangan Tanaman Obat dan Obat Tradisional di Tawangmangu ke dalam RSUP Dr. Sardjito Yogyakarta. (Pasal 117 ayat 1).</p>
                </div>
            </div>
        </div>

        <form action="<?= site_url('uptkami'); ?>" method="GET">
            <div class="row filter-area mb-4 align-items-center">
                
                <div class="col-md-6 col-sm-6 mb-3">
                    <select name="lokasi" class="selectpicker" onchange="this.form.submit()">
                        <option value="">Semua Lokasi</option>
                        <?php 
                        // Menggunakan operator null-coalescing (?? []) untuk keamanan
                        foreach ($list_wilayah ?? [] as $wilayah): 
                            // Pastikan $selected_lokasi sudah dikirim dari Controller
                            $selected = ($wilayah == ($selected_lokasi ?? '')) ? 'selected' : '';
                        ?>
                            <option value="<?= htmlspecialchars($wilayah); ?>" <?= $selected; ?>>
                                <?= htmlspecialchars($wilayah); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-6 col-sm-6 mb-3">
                    <div class="input-group">
                        <input type="text" name="keyword" class="form-control" placeholder="Cari nama/area" 
                               value="<?= htmlspecialchars($selected_keyword ?? ''); ?>">
                        <button class="btn btn-custom" type="submit">
                            <i class="fa fa-search"></i> Cari
                        </button>
                    </div>
                </div>

            </div>
        </form>
        
        <p class="mb-4 text-dark fw-bold">Menampilkan <?= $total_hasil ?? 0; ?> hasil</p>

        <div class="row grid-container g-4"> 
            
            <?php if (!empty($list_upt)): ?>
                <?php foreach ($list_upt as $upt): ?>
                    
                    <div class="col-lg-4 col-md-6 mb-4">
                        <a href="<?= site_url('uptkami/detail/' . $upt->id); ?>" 
                        class="text-decoration-none text-dark">
                            <div class="card upt-card border-0 shadow-sm h-100" style="cursor: pointer;">
                                <?php 
                                    $image_url = !empty($upt->foto_rs_url) 
                                        ? base_url($upt->foto_rs_url) 
                                        : 'https://via.placeholder.com/400x250?text=Image+Not+Available';
                                ?>
                                <img src="<?= $image_url; ?>" 
                                    class="card-img-top upt-card-image text-decoration-none" 
                                    style="height: 200px; object-fit: cover;" 
                                    alt="Foto <?= htmlspecialchars($upt->nama_rs); ?>">
                                    <!-- <h5 class="card-title fw-bold text-dark mb-2"> <a class="text-dark text-decoration-none"> <?= htmlspecialchars($upt->nama_rs); ?> </a> </h5> -->

                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title fw-bold text-dark mb-2">
                                        <?= htmlspecialchars($upt->nama_rs); ?>
                                    </h5>
                                    
                                    <div class="address-icon-row mt-auto">
                                        <p class="card-text text-muted mb-2">
                                            <?= htmlspecialchars($upt->alamat); ?>
                                        </p>

                                        <div class="icon-group d-flex align-items-center gap-3">
                                            <a href="tel:<?= htmlspecialchars($upt->no_telfon); ?>" 
                                            class="text-muted" title="Telepon"
                                            onclick="event.stopPropagation();">
                                                <i class="fa fa-phone"></i>
                                            </a>
                                            <a href="<?= site_url('uptkami/detail/' . $upt->id); ?>" 
                                            class="text-muted" title="Lihat Detail"
                                            onclick="event.stopPropagation();">
                                                <i class="fa fa-location-arrow"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>


                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12">
                    <p class="text-center">Maaf, tidak ada data Rumah Sakit/UPT yang ditemukan saat ini.</p>
                </div>
            <?php endif; ?>

        </div>
        
        <div class="row mb-4 mt-5">
             <div class="col-md-12">
                 <div class="integration-list" style="text-align:justify;">
                     <h4 class="fw-bold mb-3">Pengintegrasian UPT Kementerian Kesehatan</h4>
                     
                     <div style="text-align:justify;">
                        <p>Dalam rangka efisiensi dan efektivitas pelayanan, dilakukan pengintegrasian 6 (enam) UPT Kementerian Kesehatan ke dalam Rumah Sakit Vertikal menjadi unit pelayanan fungsional sebagai berikut:
                            <ol type="a">
                                <li><p>a. Pengintegrasian Balai Kesehatan Tradisional Masyarakat di Makassar dengan RSUP Dr. Tadjuddin Chalid Makassar;</p> </li>
                                <li><p>b. Pengintegrasian Balai Kesehatan Olahraga Masyarakat Bandung dengan RSUP Dr. Hasan Sadikin Bandung;</p> </li>
                                <li><p>c. Pengintegrasian Balai Besar Kesehatan Paru Masyarakat di Bandung dengan RS Paru Dr. H.A. Rotinsulu Bandung;</p> </li>
                                <li><p>d. Pengintegrasian Balai Besar Kesehatan Paru Masyarakat di Makassar dengan RSUP Dr. Tadjuddin Chalid Makassar;</p> </li>
                                <li><p>e. Pengintegrasian Balai Kesehatan Mata Masyarakat Cikampek dengan RS Mata Cicendo Bandung; dan </p></li>
                                <li><p>f. Pengintegrasian Loka Kesehatan Tradisional Masyarakat di Palembang dengan RSUP Dr.Mohammad Hoesin Palembang. (Pasal 117 ayat 2).</p></li>
                            </ol>
                        </p>
                    </div>
                 </div>
             </div>
        </div>
        </div>
</section>