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
    .text-custom-primary {
        color: #2CBFA4 !important; /* !important untuk menimpa gaya Bootstrap default */
    }

    .border-custom-primary {
        border-color: #2CBFA4 !important;
    }

    .btn-custom-primary {
        background-color: #2CBFA4;
        border-color: #2CBFA4;
        color: #fff; /* Pastikan teks tombol tetap putih agar kontras */
    }

    .btn-custom-primary:hover {
        background-color: #26a992; /* Warna sedikit lebih gelap saat hover */
        border-color: #26a992;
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
                        <li class="breadcrumb-item active" aria-current="page">Pelayanan Informasi </li>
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
                    <div class="section-heading mb-4">
                        <h5>Pelayanan Informasi</h5>
                    </div>

                    <p>
                        Setiap Badan Publik mempunyai kewajiban untuk membuka akses atas Informasi Publik yang berkaitan dengan Badan Publik 
                        tersebut untuk masyarakat luas. Lingkup Badan Publik dalam Undang-Undang Nomor 14 Tahun 2008 Tentang Keterbukaan 
                        Informasi Publik meliputi lembaga eksekutif, yudikatif, legislatif, serta penyelenggara negara lainnya yang 
                        mendapatkan dana dari Anggaran Pendapatan dan Belanja Negara (APBN)/Anggaran Pendapatan dan Belanja Daerah (APBD) 
                        dan mencakup pula organisasi nonpemerintah, baik yang berbadan hukum maupun yang tidak berbadan hukum, seperti 
                        lembaga swadaya masyarakat, perkumpulan, serta organisasi lainnya yang mengelola atau menggunakan dana yang sebagian 
                        atau seluruhnya bersumber dari APBN/APBD, sumbangan masyarakat, dan/atau luar negeri.
                    </p>

                    <p>
                        Bagi masyarakat yang ingin mendapatkan informasi terkait Direktorat Jenderal Kesehatan Lanjutan, dapat mengirimkan 
                        permintaan melalui: <br>
                        <strong>Email PPID Direktorat Jenderal Kesehatan Lanjutan :</strong> <a href="mailto:ppid.yankes@gmail.com">ppid.yankes@gmail.com</a> <br>
                        dengan mencantumkan data pribadi seperti:
                    </p>

                    <div class="card bg-light p-4 mb-4 border-left border-custom-primary shadow-sm">
                    <h5 class="text-custom-primary mb-3"><i class="fa fa-list-ol mr-2"></i>Persyaratan Permohonan Informasi Publik</h5>
                    <ul class="list-unstyled mb-0">
                        <li class="mb-3">
                            <div class="d-flex align-items-start">
                                <strong class="text-custom-primary mr-2">1.</strong>
                                <div>
                                    Bukti identitas diri warga negara Indonesia yang sah yang dapat membuktikan Pemohon sebagai warga negara Indonesia (KTP) atau bukti pengesahan badan hukum yang diterbitkan oleh kementerian yang membidangi urusan hukum dan hak asasi manusia dalam hal Pemohon merupakan badan hukum Indonesia;
                                </div>
                            </div>
                        </li>
                        <li class="mb-3">
                            <div class="d-flex align-items-start">
                                <strong class="text-custom-primary mr-2">2.</strong>
                                <div>
                                    Selain syarat sebagaimana dimaksud pada angka 1 (satu), juga dilengkapi dengan surat kuasa dan fotokopi Kartu Tanda Penduduk pemberi kuasa dalam hal Pemohon mewakili orang perseorangan, kelompok orang, atau badan hukum Indonesia;
                                </div>
                            </div>
                        </li>
                        <li class="mb-3">
                            <div class="d-flex align-items-start">
                                <strong class="text-custom-primary mr-2">3.</strong>
                                <div>NPWP (Jika ada);</div>
                            </div>
                        </li>
                        <li class="mb-3">
                            <div class="d-flex align-items-start">
                                <strong class="text-custom-primary mr-2">4.</strong>
                                <div>Alamat lengkap;</div>
                            </div>
                        </li>
                        <li class="mb-3">
                            <div class="d-flex align-items-start">
                                <strong class="text-custom-primary mr-2">5.</strong>
                                <div>Alamat email;</div>
                            </div>
                        </li>
                        <li>
                            <div class="d-flex align-items-start">
                                <strong class="text-custom-primary mr-2">6.</strong>
                                <div>Nomor telepon yang dapat dihubungi.</div>
                            </div>
                        </li>
                    </ul>
                </div>
                <p>
                    <a>
                        <img src="img/Ringaksan Informasi.png" alt="ringkasan" class="img-fluid">
                    </a>
                </p>
                    <p>
                        Formulir untuk pengajuan permintaan informasi publik dapat diisi melalui tautan berikut:
                        <a href="http://s.kemkes.go.id/formpermintaaninformasiditjenkeslan" class="btn btn-sm btn-custom-primary"><i class="fa fa-pencil"></i> Isi Formulir</a>
                    </p>

                    <h6 class="mt-4"><strong>Waktu Pelayanan Informasi (Hari Kerja):</strong></h6>
                    <ul class="mb-0">
                        <li><strong>Senin – Kamis:</strong> 09.00 – 15.00 WIB (Istirahat: 12.00 – 13.00 WIB)</li>
                        <li><strong>Jumat:</strong> 09.00 – 15.00 WIB (Istirahat: 11.00 – 13.00 WIB)</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- ##### About Us Area End ##### -->
