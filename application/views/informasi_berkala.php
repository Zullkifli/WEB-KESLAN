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
    margin-bottom: 20px; 
    
    /* Properti lain untuk memastikan layout tetap rapi */
    display: inline-block;
    vertical-align: top;
    float: none; /* Penting jika menggunakan float */
}

.pdf-link:hover {
    transform: scale(1.05);
}

.pdf-cover {
    width: 100px;
    /* height: 200px; */
    object-fit: cover;
    border-radius: 10px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}

.pdf-link p {
    margin-top: 10px;
    font-weight: bold;
}

.small-icon {
    width: 300px;  /* Ubah nilai ini sesuai keinginan, misalnya 100px atau 120px */
    height: auto; /* Mempertahankan rasio aspek gambar */
}
</style>

<div class="news-breadcrumb py-3">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo base_url('') ?>"><i class="fa fa-home" aria-hidden="true"></i> Beranda</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Informasi Berkala</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

<section>
    <div class="container mb-3">
        <div class="row">
            <div class="col-md-6">
                <div style="text-align: center;">
                    
                    <img src="<?php echo base_url('img/setsat.png') ?>" class="img-responsive" width="550" height="550" style="max-width: 100%; max-height: 100%;"/>
                </div>
            </div>
            <div class="col-md-6">
                <p>
                    <b>Informasi berkala </b>adalah informasi yang diperbaharui kemudian disediakan dan diumumkan kepada publik secara rutin atau berkala sekurang-kurangnya setiap 6 bulan sekali.
                </p>
            </div>
        </div>
        <div>
            <p style="text-align: center;">
                <b>Informasi berkala</b> yang disediakan oleh Direktorat Jenderal Kesehatan Lanjutan meliputi:
            </p>
        </div>

        <div class="content" style="margin-top: 20px;">
            <div class="pdf-container">
                <a href="<?php echo base_url('profil'); ?>" target="_blank" class="col-md-2 pdf-link">
                    <img src="<?php echo base_url('img/icon informasi/profil.png'); ?>" alt="Responsive image" class="pdf-cover small-icon" style="background-color: grey;">
                </a>
                <a href="<?php echo base_url('strukturorganisasi'); ?>" target="_blank" class="col-md-2 pdf-link">
                    <img src="<?php echo base_url('img/icon informasi/strukturorg.png'); ?>" alt="Responsive image" class="pdf-cover small-icon" style="background-color: grey;">
                </a>
                <a href="<?php echo base_url('lakip'); ?>" target="_blank" class="col-md-2 pdf-link">
                    <img src="<?php echo base_url('img/icon informasi/lakip yankes.png'); ?>" alt="Responsive image" class="pdf-cover small-icon" style="background-color: grey;">
                </a>
                <a href="<?php echo base_url('lakipkeslan'); ?>" target="_blank" class="col-md-2 pdf-link">
                    <img src="<?php echo base_url('img/icon informasi/renjaa.jpg'); ?>" alt="Responsive image" class="pdf-cover small-icon" style="background-color: grey;">
                </a>
                <a href="<?php echo base_url('pengguna_simrsgos'); ?>" target="_blank" class="col-md-2 pdf-link">
                    <img src="<?php echo base_url('img/icon informasi/penggunasim.png'); ?>" alt="Responsive image" class="pdf-cover small-icon" style="background-color: grey;">
                </a>
                <a href="<?php echo base_url('upt'); ?>" target="_blank" class="col-md-2 pdf-link">
                    <img src="<?php echo base_url('img/icon informasi/upt2.png'); ?>" alt="Responsive image" class="pdf-cover small-icon" style="background-color: grey;">
                </a>
                <a href="<?php echo base_url('video'); ?>" target="_blank" class="col-md-2 pdf-link">
                    <img src="<?php echo base_url('img/icon informasi/video.png'); ?>" alt="Responsive image" class="pdf-cover small-icon" style="background-color: grey;">
                </a>
                <a href="<?php echo base_url('foto'); ?>" target="_blank" class="col-md-2 pdf-link">
                    <img src="<?php echo base_url('img/icon informasi/foto.png'); ?>" alt="Responsive image" class="pdf-cover small-icon" style="background-color: grey;">
                </a>
                <a href="<?php echo base_url('lpa'); ?>" target="_blank" class="col-md-2 pdf-link">
                    <img src="<?php echo base_url('img/icon informasi/lpa.png'); ?>" alt="Responsive image" class="pdf-cover small-icon" style="background-color: grey;">
                </a>
                <a href="<?php echo base_url('akreditasi'); ?>" target="_blank" class="col-md-2 pdf-link">
                    <img src="<?php echo base_url('img/icon informasi/akreditasi.png'); ?>" alt="Responsive image" class="pdf-cover small-icon" style="background-color: grey;">
                </a>
                <a href="<?php echo base_url('selpuncafaskes'); ?>" target="_blank" class="col-md-2 pdf-link">
                    <img src="<?php echo base_url('img/icon informasi/tsel2.png'); ?>" alt="Responsive image" class="pdf-cover small-icon" style="background-color: grey;">
                </a>
                <a href="<?php echo base_url('kalender'); ?>" target="_blank" class="col-md-2 pdf-link">
                    <img src="<?php echo base_url('img/icon informasi/kalender.png'); ?>" alt="Responsive image" class="pdf-cover small-icon" style="background-color: grey;">
                </a>
                <a href="<?php echo base_url('Dipa'); ?>" target="_blank" class="col-md-2 pdf-link">
                    <img src="<?php echo base_url('img/icon informasi/dipa.png'); ?>" alt="Responsive image" class="pdf-cover small-icon" style="background-color: grey;">
                </a>
                <a href="<?php echo base_url('statistikpegawai'); ?>" target="_blank" class="col-md-2 pdf-link">
                    <img src="<?php echo base_url('img/icon informasi/statistik.png'); ?>" alt="Responsive image" class="pdf-cover small-icon" style="background-color: grey;">
                </a>
                
                <!-- <a href="<?php echo base_url('permohonaninformasi'); ?>" target="_blank" class="col-md-2 pdf-link">
                    <img src="<?php echo base_url('img/icon informasi/prosedureinformasi.png'); ?>" alt="Responsive image" class="pdf-cover small-icon" style="background-color: grey;">
                </a> -->
                <!-- <a href="<?php echo base_url('pengajuankeberatan'); ?>" target="_blank" class="col-md-2 pdf-link">
                    <img src="<?php echo base_url('img/icon informasi/keberatan.png'); ?>" alt="Responsive image" class="pdf-cover small-icon" style="background-color: grey;">
                </a> -->
                <!-- <a href="<?php echo base_url('sengketa'); ?>" target="_blank" class="col-md-2 pdf-link">
                    <img src="<?php echo base_url('img/icon informasi/sengketa.png'); ?>" alt="Responsive image" class="pdf-cover small-icon" style="background-color: grey;">
                </a> -->
                <!-- <a href="<?php echo base_url('pelayananinformasi'); ?>" target="_blank" class="col-md-2 pdf-link">
                    <img src="<?php echo base_url('img/icon informasi/pelayananInformasi.png'); ?>" alt="Responsive image" class="pdf-cover small-icon" style="background-color: grey;">
                </a> -->
                <!-- <a href="<?php echo base_url('phtc'); ?>" target="_blank" class="col-md-2 pdf-link">
                    <img src="<?php echo base_url('img/icon informasi/phtc.png'); ?>" alt="Responsive image" class="pdf-cover small-icon" style="background-color: grey;">
                </a> -->
            </div>
        </div>

        <!-- <div>
            <p style="text-align: center; margin-top: 50px;">
                <b>Layanan Informasi Publik</b><br>
                Direktorat Jenderal Kesehatan Lanjutan menyediakan berbagai layanan informasi publik untuk mendukung transparansi dan akuntabilitas. 
                Masyarakat dapat mengajukan permohonan informasi sesuai prosedur yang berlaku. Jika tanggapan tidak memuaskan, tersedia jalur pengajuan keberatan dan penyelesaian sengketa melalui Komisi Informasi. 
                Kami juga menyediakan layanan konsultasi untuk membantu masyarakat mendapatkan informasi secara cepat dan tepat.
            </p>
        </div> -->

        <!-- <div class="content" style="margin-top: 30px;">
            <div class="pdf-container">
                <a href="<?php echo base_url('permohonaninformasi'); ?>" target="_blank" class="col-md-2 pdf-link">
                    <img src="<?php echo base_url('img/icon informasi/prosedureinformasi.png'); ?>" alt="Prosedur Permohonan Informasi" class="pdf-cover small-icon" style="background-color: grey;">
                </a>
                <a href="<?php echo base_url('pengajuankeberatan'); ?>" target="_blank" class="col-md-2 pdf-link">
                    <img src="<?php echo base_url('img/icon informasi/keberatan.png'); ?>" alt="Prosedur Pengajuan Keberatan" class="pdf-cover small-icon" style="background-color: grey;">
                </a>
                <a href="<?php echo base_url('sengketa'); ?>" target="_blank" class="col-md-2 pdf-link">
                    <img src="<?php echo base_url('img/icon informasi/sengketa.png'); ?>" alt="Prosedur Penyelesaian Sengketa" class="pdf-cover small-icon" style="background-color: grey;">
                </a>
                <a href="<?php echo base_url('pelayananinformasi'); ?>" target="_blank" class="col-md-2 pdf-link">
                    <img src="<?php echo base_url('img/icon informasi/pelayananInformasi.png'); ?>" alt="Pelayanan Informasi" class="pdf-cover small-icon" style="background-color: grey;">
                </a>
            </div>
        </div> -->

        <!-- <div class="narasi-section" style="text-align: center; margin-top: 30px; margin-bottom: 50px;">
            <p>
                Kami terus berupaya meningkatkan kualitas layanan informasi publik. Silakan pilih menu di atas untuk mengakses prosedur yang Anda butuhkan. 
                Saran dan masukan Anda sangat berarti dalam memperbaiki layanan kami ke depannya.
            </p>
        </div> -->


        <!-- <div class="row">
            <div class="col-md-12 mt-4">
                <table class="table table-striped table-sm"> -->
                    <!-- <thead>
                        <tr>
                            <th scope="col" style="width:5% !important">No.</th>
                            <th scope="col">Informasi</th>
                            <th scope="col">Keterangan</th>
                        </tr>
                    </thead> -->
                    <!-- <tbody>
                        <tr>
                            <th scope="row">1</th>
                            <td>Profil Direktorat Jenderal Kesehatan Lanjutan</td>
                            <td><a href="<?php echo base_url('profil') ?>" target="_blank" style="color: #61C3A2">Lihat</a></td>
                        </tr>
                        <tr>
                            <th scope="row">2</th>
                            <td>Struktur Organisasi</td>
                            <td><a href="<?php echo base_url('strukturorganisasi') ?>" target="_blank" style="color: #61C3A2">Lihat</a></td>
                        </tr>
                        <tr>
                            <th scope="row">3</th>
                            <td>Laporan Kinerja Ditjen Yankes 2020-2024</td>
                            <td><a href="<?php echo base_url('lakip') ?>" target="_blank" style="color: #61C3A2">Lihat</a></td>
                        </tr>
                        <tr>
                            <th scope="row">4</th>
                            <td>Rencana Kinerja</td>
                            <td><a href="<?php echo base_url('#') ?>" target="_blank" style="color: #61C3A2">Lihat</a></td>
                        </tr>
                        <tr>
                            <th scope="row">5</th>
                            <td>Pengguna SIM-GOS V2</td>
                            <td><a href="<?php echo base_url('pengguna_simrsgos') ?>" target="_blank" style="color: #61C3A2">Lihat</a></td>
                        </tr>
                        <tr>
                            <th scope="row">6</th>
                            <td>Unit Pelaksana Tugas Ditjen Kesehatan Lanjutan</td>
                            <td><a href="<?php echo base_url('upt') ?>" target="_blank" style="color: #61C3A2">Lihat</a></td>
                        </tr>
                        <tr>
                            <th scope="row">7</th>
                            <td>Video Promosi</td>
                            <td><a href="<?php echo base_url('video') ?>" target="_blank" style="color: #61C3A2">Lihat</a></td>
                        </tr>
                        <tr>
                            <th scope="row">8</th>
                            <td>Lembaga Penyelenggara Akreditasi Fasilitas Pelayanan Kesehatan</td>
                            <td><a href="<?php echo base_url('lpa') ?>" target="_blank" style="color: #61C3A2">Lihat</a></td>
                        </tr>
                        <tr>
                            <th scope="row">9</th>
                            <td>Terapi Sel Punca</td>
                            <td><a href="<?php echo base_url('terapiselpunca') ?>" target="_blank" style="color: #61C3A2">Lihat</a></td>
                        </tr>
                        <tr>
                            <th scope="row">10</th>
                            <td>Kalender Kegiatan</td>
                            <td><a href="<?php echo base_url('kalender') ?>" target="_blank" style="color: #61C3A2">Lihat</a></td>
                        </tr>
                        <tr>
                            <th scope="row">11</th>
                            <td>DIPA Ditjen Kesehatan Lanjutan</td>
                            <td><a href="<?php echo base_url('Dipa') ?>" target="_blank" style="color: #61C3A2">Lihat</a></td>
                        </tr>
                        <tr>
                            <th scope="row">12</th>
                            <td>Statistik Data Pegawai</td>
                            <td><a href="<?php echo base_url('statistikpegawai') ?>" target="_blank" style="color: #61C3A2">Lihat</a></td>
                        </tr>
                        <tr>
                            <th scope="row">13</th>
                            <td>Prosedur Permohonan Informasi</td>
                            <td><a href="<?php echo base_url('permohonaninformasi') ?>" target="_blank" style="color: #61C3A2">Lihat</a></td>
                        </tr>
                        <tr>
                            <th scope="row">14</th>
                            <td>Prosedur Pengajuan Keberatan</td>
                            <td><a href="<?php echo base_url('pengajuankeberatan') ?>" target="_blank" style="color: #61C3A2">Lihat</a></td>
                        </tr>
                        <tr>
                            <th scope="row">15</th>
                            <td>Prosedur Pengajuan Permohonan Penyelesaian Sengketa Ke Komisi Informasi</td>
                            <td><a href="<?php echo base_url('sengketa') ?>" target="_blank" style="color: #61C3A2">Lihat</a></td>
                        </tr>
                        <tr>
                            <th scope="row">16</th>
                            <td>Pelayanan Informasi</td>
                            <td><a href="<?php echo base_url('pelayananinformasi') ?>" target="_blank" style="color: #61C3A2">Lihat</a></td>
                        </tr>
                        <tr>
                            <th scope="row">16</th>
                            <td>Daftar Informasi Publik (DIP)</td>
                            <td><a href="<?php echo base_url('dip') ?>" target="_blank" style="color: #61C3A2">Lihat</a></td>
                        </tr>
                        <tr>
                            <th scope="row">17</th>
                            <td>Program Prioritas Bidang Kesehatan Lanjutan</td>
                            <td><a href="<?php echo base_url('phtc') ?>" target="_blank" style="color: #61C3A2">Lihat</a></td>
                        </tr>
                    </tbody> -->
                    <!-- <tbody>
                        <tr>
                            <th scope="row">4</th>
                            <td>Akreditasi Fasyankes</td>
                            <td><a href="<?php echo base_url('akreditasi') ?>" style="color: #61C3A2">Lihat</a></td>
                        </tr>
                        <tr>
                            <th scope="row">8</th>
                            <td>Dashboard Kesehatan Lanjutan</td>
                            <td><a href="https://perizinan-yankes.kemkes.go.id/fo/home/dashboard_rs?id=0" target="_blank" style="color: #61C3A2">Lihat</a></td>
                        </tr>
                    </tbody> -->
                <!-- </table>
            </div>
        </div> -->
        
    </div>
</section>
