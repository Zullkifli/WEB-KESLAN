<style>
    .ahref { 
        position: relative;
        padding-bottom: 5px;
    }

    .ahref:before {
        content: "";
        position: absolute;
        width: 100%;
        height: 3px;
        bottom: 0;
        left: 0;
        background: #D1D342;
        visibility: hidden;
        border-radius: 5px;
        transform: scaleX(0);
        transition: .25s linear;
    }

    .ahref:hover:before,
    .ahref:focus:before {
        visibility: visible;
        transform: scaleX(1);
    }

    .ahrefbutton {
        border: 1px solid #D1D342;
        padding-top: 10px;
        padding-bottom: 10px;
        padding-left: 20px;
        padding-right: 20px;
        border-radius: 15px;
        color:#2CBFA4;
    }

    .ahrefbutton:hover {
        background: #2CBFA4;
        color: white;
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
                        <li class="breadcrumb-item active" aria-current="page">Informasi Setiap Saat</li>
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
                    <img src="http://keslan.kemkes.go.id/img/setiapsaat.png" class="img-responsive" width="350" height="350" style="max-width: 100%; max-height: 100%;"/>
                </div>
            </div>
            <div class="col-md-6">
                <p>
                    <b>Informasi setiap saat </b>adalah informasi yang harus disediakan oleh Badan Publik dan siap tersedia untuk bisa langsung diberikan kepada Pemohon Informasi Publik ketika terdapat permohonan terhadap Informasi Publik tersebut.
                </p>
                <a class="ahrefbutton" href="http://ppid.kemkes.go.id/e-ppid/public/login">Click Disini <i class="fa fa-arrow-right"></i></a>
            </div>
        </div>

        <div>
            <p style="text-align: center; margin-top: 50px;">
                <b>Layanan Informasi Publik</b><br>
                Direktorat Jenderal Kesehatan Lanjutan menyediakan berbagai layanan informasi publik untuk mendukung transparansi dan akuntabilitas. 
                Masyarakat dapat mengajukan permohonan informasi sesuai prosedur yang berlaku. Jika tanggapan tidak memuaskan, tersedia jalur pengajuan keberatan dan penyelesaian sengketa melalui Komisi Informasi. 
                Kami juga menyediakan layanan konsultasi untuk membantu masyarakat mendapatkan informasi secara cepat dan tepat.
            </p>
        </div>

        <div class="content" style="margin-top: 30px;">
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
        </div>

        <div class="narasi-section" style="text-align: center; margin-top: 30px; margin-bottom: 50px;">
            <p>
                Kami terus berupaya meningkatkan kualitas layanan informasi publik. Silakan pilih menu di atas untuk mengakses prosedur yang Anda butuhkan. 
                Saran dan masukan Anda sangat berarti dalam memperbaiki layanan kami ke depannya.
            </p>
        </div>
        
    </div>
</section>
