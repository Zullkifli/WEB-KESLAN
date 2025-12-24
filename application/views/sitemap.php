<style>
        ul, li {
            margin: 0;
            padding: 0;
        }

        .sitemap > .first-list {
            margin-top: .5rem;
        }

        .sitemap > .first-list > ul {
            margin-top: 1.5rem;
        }

        .sitemap > .first-list > a {
            background: #2CBFA4;
            border: 1px solid #2CBFA4;
            color: white;
            display: inline-block;
            min-height: 20px;
            padding: 5px;
        }

        ul {
            list-style: none;
        }

        ul li {
            line-height: 1.5rem;
            vertical-align: top;
            position: relative;
        }

        .sitemap ul li a {
            text-decoration: none;
            color: #888;
            font-style: italic;
            display: inline-block;
        }

        .sitemap ul {
            margin-left: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .sitemap ul li {
            position: relative;
        }

        .sitemap ul li::before {
            content: "";
            display: inline-block;
            width: 3rem;
            height: 100%;
            border-left: 1px #ccc solid;
            position: absolute;
            top: -0.75rem;
        }

        .sitemap ul li::before {
            content: "";
            display: inline-block;
            width: 3rem;
            height: 1.5rem;
            border-bottom: 1px #ccc solid;
            position: absolute;
            top: -0.75rem;
        }

        .sitemap ul li a {
            margin-left: 3.75rem;
        }
    </style>
<!-- ##### Breadcrumb Area End ##### -->
<div class="news-breadcrumb py-3">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo base_url('') ?>"><i class="fa fa-home" aria-hidden="true"></i> Beranda</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Peta Situs</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>
<!-- ##### Breadcrumb Area End ##### -->

<!-- ##### Contact Area Start ##### -->
<section class="contact-area">
    <div class="container">
        <div class="row justify-content-center">
            <ul class="sitemap">
                <li class="first-list">
                   <a href="<?php echo base_url() ?>">Beranda</a>
                    <ul>
                        <li><a href="<?php echo base_url('rumahsakit') ?>">Rumah Sakit</a></li>
                        <li><a href="<?php echo base_url('app/siranap') ?>">Rawat Inap</a></li>
                        <li><a href="<?php echo base_url('klinik') ?>">Klinik</a></li>
                        <li><a href="<?php echo base_url('praktekmandiri') ?>">Prakter Mandiri</a></li>
                        <li><a href="<?php echo base_url('simgos') ?>">SIM Open Source</a></li>
                        <li><a href="<?php echo base_url('asri') ?>">ASRI</a></li>
                        <li><a href="<?php echo base_url('Berita/index') ?>">Berita</a></li>
                        <li><a href="<?php echo base_url('Artikel/index') ?>">Artikel</a></li>
                        <li><a href="#">Foto</a></li>
                        <li><a href="#">Video</a></li>
                        <li><a href="#">Akses Cepat Website UPT</a></li>
                    </ul>
                </li>
                <li class="first-list">
                    <a href="<?php echo base_url('profil') ?>">Profil Ditjen Keslan</a>
                    <ul>
                        <li><a href="<?php echo base_url('profil/satker/Sekretariat%20Direktorat%20Jenderal%20Kesehatan%20Lanjutan') ?>">Sekretariat Direktorat Jenderal Kesehatan Lanjutan</a></li>
                        <li><a href="<?php echo base_url('profil/satker/Direktorat%20Pelayanan%20Klinis') ?>">Direktorat Pelayanan Klinis</a></li>
                        <li><a href="<?php echo base_url('profil/satker/Direktorat%20Pengembangan%20Pelayanan%20Kesehatan%20Rujukan') ?>">Direktorat Pengembangan Pelayanan Kesehatan Rujukan</a></li>
                        <li><a href="<?php echo base_url('profil/satker/Direktorat%20Tata%20Kelola%20Pelayanan%20Kesehatan%20Rujukan') ?>">Direktorat Tata Kelola Pelayanan Kesehatan Rujukan</a></li>
                        <li><a href="<?php echo base_url('profil/satker/Direktorat%20Fasilitas%20Pelayanan%20Kesehatan%20Rujukan') ?>">Direktorat Fasilitas Pelayanan Kesehatan Rujukan</a></li>
                        <li><a href="<?php echo base_url('profil/satker/Direktorat%20Mutu%20Pelayanan%20Kesehatan%20Rujukan') ?>">Direktorat Mutu Pelayanan Kesehatan Rujukan</a></li>
                        <li><a href="<?php echo base_url('upt') ?>">Unit Pelaksana Tugas Ditjen Kesehatan Lanjutan</a></li>
                        <li><a href="<?php echo base_url('Visimisiyankes') ?>">Visi dan Misi</a></li>
                        <li><a href="<?php echo base_url('strukturorganisasi') ?>">Struktur Organisasi</a></li>
                        <li><a href="<?php echo base_url('profil/pejabat') ?>">Profil Pejabat</a></li>
                        <li><a href="<?php echo base_url('lhkpn') ?>">LHKPN Pejabat</a></li>
                    </ul>
                </li>
                <li class="first-list">
                    <a href="#">Profil PPID</a>
                    <ul>
                        <li><a href="<?php echo base_url('Profilppid') ?>">Profil Singkat PPID</a></li>
                        <li><a href="<?php echo base_url('Visimisippid') ?>">Visi dan Misi PPID</a></li>
                        <li><a href="<?php echo base_url('Tugasfungsippid') ?>">Tugas dan Fungsi</a></li>
                        <li><a href="<?php echo base_url() ?>">Struktur PPID</a></li>
                    </ul>
                </li>
                <li class="first-list">
                    <a href="#">Informasi Publik</a>
                    <ul>
                        <li><a href="<?php echo base_url('ppid/informasi-berkala') ?>">Informasi Berkala</a></li>
                        <li><a href="<?php echo base_url('ppid/informasi-setiap-saat') ?>">Informasi Setiap Saat</a></li>
                        <li><a href="<?php echo base_url('ppid/informasi-serta-merta') ?>">Informasi Serta Merta</a></li>
                        <li><a href="<?php echo base_url('Wbs') ?>">WBS Kemenkes</a></li>
                        <li><a href="<?php echo base_url('lapor') ?>">SP4N-Lapor</a></li>
                        <li><a href="<?php echo base_url('pusatbantuan') ?>">FAQ</a></li>
                    </ul>
                </li>
                <li class="first-list">
                    <a href="<?php echo base_url('produkhukum') ?>">Produk Hukum</a>
                    <ul>
                        <li><a href="<?php echo base_url('produkhukum?id=1') ?>">Peraturan Menteri Kesehatan</a></li>
                        <li><a href="<?php echo base_url('produkhukum?id=2') ?>">Keputusan Menteri Kesehatan</a></li>
                        <li><a href="<?php echo base_url('produkhukum?id=3') ?>">Keputusan Direktorat Jenderal</a></li>
                        <li><a href="<?php echo base_url('produkhukum?id=4') ?>">Surat Edaran</a></li>
                    </ul>
                </li>

                <li class="first-list"><a href="<?php echo base_url('contact') ?>">Kontak</a></li><br>
            </ul>
            
            <div class="col-12 col-md-4"></div>
        </div>
    </div>
</section>