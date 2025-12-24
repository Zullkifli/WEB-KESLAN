<style>
        /* PDF Container Styling */
    .pdf-container {
        display: flex;
        gap: 20px;
        justify-content: space-around;
        flex-wrap: wrap;
    }
    .pdf-item {
        text-align: center;
        background-color: #f9f9f9;
        padding: 15px;
        border-radius: 8px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        width: 180px;
    }
    .pdf-item:hover {
        transform: translateY(-5px);
        box-shadow: 0 6px 15px rgba(0, 0, 0, 0.15);
    }

    /* PDF Cover */
    .pdf-cover {
        width: 60px;
        height: 60px;
        margin-bottom: 10px;
    }

    /* PDF Info */
    .pdf-size, .pdf-title {
        font-size: 14px;
        color: #555;
        margin: 0;
    }
    .pdf-title {
        font-weight: bold;
        margin-top: 5px;
    }

    /* Download Button Styling */
    .download-button {
        display: inline-block;
        margin-top: 10px;
        padding: 8px 15px;
        background-color: #61C3A2;
        color: #fff;
        border-radius: 4px;
        text-decoration: none;
        font-size: 14px;
        transition: background-color 0.3s ease;
    }
    .download-button:hover {
        background-color: #4fa88b;
    }
    .download-button i {
        margin-right: 5px;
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
                        <li class="breadcrumb-item active" aria-current="page">DIPA Ditjen Keslan </li>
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
                        <h6>DIPA Direktorat Jenderal Kesehatan Lanjutan</h6>
                    </div>

                    <p>
                    Daftar Isian Pelaksanaan Anggaran (DIPA) adalah dokumen pelaksanaan 
                    anggaran yang disusun oleh Pengguna Anggaran/Kuasa Pengguna Anggaran. 
                    DIPA disusun berdasarkan Keputusan Presiden mengenai rincian anggaran
                     belanja pemerintah pusat. DIPA berfungsi sebagai dasar pelaksanaan 
                     anggaran setelah mendapat pengesahan Menteri Keuangan.
                    </p>

                    <p>Berikut Daftar Isian Pelaksanaan Anggaran Direktorat Jenderal Kesehatan Lanjutan:</p>
                    
                    <div class="content mt-4">
                        <div class="pdf-container d-flex justify-content-around">
                            <div class="pdf-item">
                                <img src="img/icon informasi/pdficon.png" alt="DIPA 2023 Cover" class="pdf-cover">
                                <p class="pdf-size">198KB</p>
                                <p class="pdf-title">DIPA Kantor Pusat Ditjen Yankes 2023</p>
                                <a href="<?= base_url('unduhan/dipa/DIPA Kantor Pusat Ditjen Yankes 2023.pdf'); ?>" target="_blank" class="download-button">
                                    <i class="fa fa-download"></i> Unduh
                                </a>
                            </div>
                            <div class="pdf-item">
                                <img src="img/icon informasi/pdficon.png" alt="DIPA 2024 Cover" class="pdf-cover">
                                <p class="pdf-size">207KB</p>
                                <p class="pdf-title">DIPA Kantor Pusat Ditjen Yankes 2024</p>
                                <a href="<?= base_url('unduhan/dipa/DIPA Kantor Pusat Ditjen Yankes 2024.pdf'); ?>" target="_blank" class="download-button">
                                    <i class="fa fa-download"></i> Unduh
                                </a>
                            </div>
                            <div class="pdf-item">
                                <img src="img/icon informasi/pdficon.png" alt="DIPA 2024 Cover" class="pdf-cover">
                                <p class="pdf-size">276KB</p>
                                <p class="pdf-title">DIPA Kantor Pusat Ditjen Yankes 2025</p>
                                <a href="<?= base_url('unduhan/dipa/DIPA Kantor Pusat Ditjen Yankes 2025.pdf'); ?>" target="_blank" class="download-button">
                                    <i class="fa fa-download"></i> Unduh
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- <div class="row">
                        <div class="col-md-12">
                            <table class="table table-striped table-sm">
                                <thead>
                                    <tr>
                                        <th scope="col" style="width:5% !important">No.</th>
                                        <th scope="col">Nama Laporan</th>
                                        <th scope="col">Tahun</th>
                                        <th scope="col">Jenis File</th>
                                        <th scope="col">Ukuran</th>
                                        <th scope="col">Unduh</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <th scope="row">1</th>
                                        <td>Profil Direktorat Jenderal Pelayanan Kesehatan</td>
                                        <td><a href="https://yankes.kemkes.go.id/profil" target="_blank" style="color: #61C3A2">Lihat</a></td>
                                    </tr>
                                    <tr>
                                        <th scope="row">2</th>
                                        <td>Struktur Organisasi</td>
                                        <td><a href="https://yankes.kemkes.go.id/strukturorganisasi" target="_blank" style="color: #61C3A2">Lihat</a></td>
                                    </tr>
                                    <tr>
                                        <th scope="row">3</th>
                                        <td>Laporan Kinerja</td>
                                        <td><a href="https://yankes.kemkes.go.id/lakip" target="_blank" style="color: #61C3A2">Lihat</a></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div> -->
                    
                </div>
            </div>
        </div>
    </div>
</section>
<!-- ##### About Us Area End ##### -->
