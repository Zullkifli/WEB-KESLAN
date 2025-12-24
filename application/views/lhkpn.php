<style>
    ul, ol {
        margin-block-start: 1em;
        margin-block-end: 1em;
        margin-inline-start: 0px;
        margin-inline-end: 0px;
        padding-inline-start: 40px;
    }

    .about-us-content ol li {
        color: #777777;
        margin-bottom: 10px;
    }

    .disc-list li {
        list-style: disc;
    }

    .circle-list li {
        list-style: circle;
    }
    
    .square-list li {
        list-style: square;
    }
    
    .none-list li {
        list-style: none;
    }
    
    .num-list li {
        list-style: decimal;
    }
    
    .alpha-list li {
        list-style: lower-alpha;
    }

    .dlink {
        color: #61c3a2;
    }
    
    .dlink:hover {
        color: #61c3a2;
        text-decoration: underline;
    }
</style>

<style>
    .pdf-container {
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
        justify-content: center;
        margin-top: 20px;
    }

    .pdf-link {
        text-decoration: none;
        text-align: center;
        color: black;
        transition: transform 0.3s ease;
    }

    .pdf-link:hover {
        transform: scale(1.05);
    }

    .pdf-cover {
        width: 150px;
        height: 200px;
        object-fit: cover;
        border-radius: 10px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .pdf-link p {
        margin-top: 10px;
        font-weight: bold;
    }

    .buttonArtikelLainnya {
        border: 2px solid #2CBFA4;
        border-radius: 5px;
        padding-top: 5px;
        padding-bottom: 5px;
        padding-left: 10px;
        padding-right: 10px;
        top: 80%;
        left: 20%;
        background: #2CBFA4;
        color: white;
    }

    .buttonArtikel {
        color: #2CBFA4;
    }

    .download-button {
            background-color: #2CBFA4; 
            color: white; 
            padding: 5px 10px; 
            border-radius: 5px; 
            text-decoration: none; 
            display: inline-block; 
            transition: background-color 0.3s;
        }

        .download-button:hover {
            background-color: #1e9a84; /* Warna latar belakang saat hover */
        }
</style>

<!-- ##### Breadcrumb Area End ##### -->
<div class="mag-breadcrumb py-3">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="#"><i class="fa fa-home" aria-hidden="true"></i> Beranda</a></li>
                        <li class="breadcrumb-item active" aria-current="page">LHKPN</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

<!-- ##### About Us Area Start ##### -->
<section class="about-us-area">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-xl-12">
                <!-- About Us Content -->
                <div class="about-us-content bg-white mb-30 p-30 box-shadow">
                    <!-- Section Title -->
                    <div class="section-heading">
                        <h5>LHKPN</h5>
                    </div>

                    <div class="row">
                        <div class="col-md-12 text-center">
                            <p>
                            <strong><h3 style="color: #777777;"> LAPORAN HARTA KEKAYAAN PENYELENGGARA NEGARA </h3></strong>
                            </p>
                            <p>
                                Laporan Harta Kekayaan Penyelenggara Negara (LHKPN) adalah daftar seluruh harta kekayaan 
                                Penyelenggara Negara yang dituangkan di dalam formulir LHKPN yang ditetapkan oleh Komisi 
                                Pemberantasan Korupsi (KPK).
                            </p>
                            <P>
                                Berikut Laporan Harta Kekayaan Penyelenggara Negara (LHKPN) Pejabat Direktorat Jenderal Pelayanan 
                                Kesehatan seperti yang tercantum dalam situs e-Announcement LHKPN Komisi Pemberantasan Korupsi (KPK). 
                            </P>
                        </div>
                    </div>

                    <div class="content" style="margin-top: 20px;">
                        <div class="pdf-container">
                            <div class="col-md-12 text-center mb-2">
                                <img src="img/foto-pimpinan/aco.jpg" alt="Document 6 Cover" class="pdf-cover" style="background-color: #e9ecef;">
                                <p>dr. Azhar Jaya, S.H., SKM, MARS</p>
                                <strong><h5 style="color: #777777;"> Direktur Jenderal Kesehatan Lanjutan </h5></strong>
                                <a href="<?= base_url('unduhan/lhkpn/LHKPN_Azhar Jaya.pdf'); ?>" target="_blank" class="download-button">
                                    <i class="fa fa-download"></i> Unduh LHKPN
                                </a>
                            </div>

                            <div class="col-md-3 text-center">
                                <img src="img/foto-pimpinan/seskeslan.jpeg" alt="Document 1 Cover" class="pdf-cover" style="background-color: #e9ecef;">
                                <p>dr. Sunarto, M.Kes</p>
                                <strong><h5 style="color: #777777;"> Sekretaris Direktorat Jenderal Kesehatan Lanjutan </h5></strong>
                                <a href="<?= base_url('unduhan/lhkpn/LHKPN_Sunarto.pdf'); ?>" target="_blank" class="download-button">
                                    <i class="fa fa-download"></i> Unduh LHKPN
                                </a>
                            </div>

                            <div class="col-md-3 text-center">
                                <img src="img/foto-pimpinan/pelayanan klinis.jpeg" alt="Document 2 Cover" class="pdf-cover" style="background-color: #e9ecef;">
                                <p>dr. Obrin Parulian, M. Kes</p>
                                <strong><h5 style="color: #777777;"> Direktur Pelayanan Klinis </h5></strong>
                                <a href="<?= base_url('unduhan/lhkpn/LHKPN_Obrin.pdf'); ?>" target="_blank" class="download-button">
                                    <i class="fa fa-download"></i> Unduh LHKPN
                                </a>
                            </div>

                            <div class="col-md-3 text-center">
                                <img src="img/foto-pimpinan/yanti.jpeg" alt="Document 3 Cover" class="pdf-cover" style="background-color: #e9ecef;">
                                <p>dr. Yanti Herman, MH.Kes</p>
                                <strong><h5 style="color: #777777;"> Direktur Pengembangan Pelayanan Kesehatan Rujukan </h5></strong>
                                <a href="<?= base_url('unduhan/lhkpn/LHKPN_Yanti Herman.pdf'); ?>" target="_blank" class="download-button">
                                    <i class="fa fa-download"></i> Unduh LHKPN
                                </a>
                            </div>

                            <div class="col-md-3 text-center">
                                <img src="img/foto-pimpinan/tkpkr.jpg" alt="Document 4 Cover" class="pdf-cover" style="background-color: #e9ecef;">
                                <p>dr. Ockti Palupi Rahayuningtyas, MPH, MH.Kes</p>
                                <strong><h5 style="color: #777777;"> Direktur Tata Kelola Pelayanan Kesehatan Rujukan </h5></strong>
                                <a href="<?= base_url('unduhan/lhkpn/LHKPN_Octi.pdf'); ?>" target="_blank" class="download-button">
                                    <i class="fa fa-download"></i> Unduh LHKPN
                                </a>
                            </div>

                            <div class="col-md-3 text-center">
                                <img src="img/foto-pimpinan/ghotama.jpeg" alt="Document 5 Cover" class="pdf-cover" style="background-color: #e9ecef;">
                                <p>Ghotama Airlangga, SKM, MKM</p>
                                <strong><h5 style="color: #777777;"> Direktur Fasilitas Pelayanan Kesehatan Rujukan </h5></strong>
                                <a href="<?= base_url('unduhan/lhkpn/LHKPN_Ghotama.pdf'); ?>" target="_blank" class="download-button">
                                    <i class="fa fa-download"></i> Unduh LHKPN
                                </a>
                            </div>

                            <div class="col-md-3 text-center">
                                <img src="img/foto-pimpinan/yuli.jpeg" alt="Document 6 Cover" class="pdf-cover" style="background-color: #e9ecef;">
                                <p>drg. Yuli Astuti Saripawan, M.Kes</p>
                                <strong><h5 style="color: #777777;"> Direktur Mutu Pelayanan Kesehatan Rujukan </h5></strong>
                                <a href="<?= base_url('unduhan/lhkpn/LHKPN_Yuliastuti.pdf'); ?>" target="_blank" class="download-button">
                                    <i class="fa fa-download"></i> Unduh LHKPN
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- ##### About Us Area End ##### -->
