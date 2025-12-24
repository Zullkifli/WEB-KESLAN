<!-- ##### Header Area Start ##### -->
<style>
    @media only screen and (max-width: 600px) {
        .hidden {
            display: none !important;
        }

        .logo {
            max-width: 137px;
        }
    }

    /* Pengaturan Container Utama */
    .classy-navbar {
        display: flex !important;
        align-items: center;
        justify-content: space-between;
        width: 100%;
        padding: 0 15px;
    }

    /* Logo Kemenkes (Kiri) */
    .logo-kemkes img {
        max-height: 50px; /* Batasi tinggi agar rapi */
        width: auto;
    }

    /* Area Menu & Search (Tengah) */
    .nav-content {
        flex: 1; 
        display: flex;
        justify-content: center; /* Menu di tengah */
    }

    /* Logo Hastagg (Kanan) */
    .logo-hastagg {
        margin-left: 25px;
        margin-right: 15px; /* Tambahkan baris ini untuk jarak dari kanan layar */
        display: flex;
        align-items: center;
    }

    .logo-hastagg img {
        max-height: 70px; 
        width: auto;
        display: block;
    }

    /* Responsive Mobile */
    @media only screen and (max-width: 991px) {
        .logo-hastagg { display: none; } /* Sembunyikan hastagg di mobile agar tidak sesak */
        .logo-kemkes img { max-width: 150px; }
    }
</style>

<header class="header-area">
    <!-- Navbar Area -->
    <div class="news-main-menu" id="sticker">
        <div class="classy-nav-container breakpoint-off">

            <!-- Menu -->
            <nav style="height:70px;" class="classy-navbar justify-content-between" id="magNav">

                <!-- Nav brand -->
                <a href="<?php echo base_url() ?>" class="logo-kemkes">
                    <img src="<?php echo base_url('img/LogoKemKesDKL.png') ?>" alt="Logo Kemenkes">
                </a>

                <!-- Navbar Toggler -->
                <div class="classy-navbar-toggler">
                    <span class="navbarToggler"><span></span><span></span><span></span></span>
                </div>

                <!-- Nav Content -->
                <div class="nav-content d-flex align-items-center">
                    <div class="classy-menu">

                        <!-- Close Button -->
                        <div class="classycloseIcon">
                            <div class="cross-wrap"><span class="top"></span><span class="bottom"></span></div>
                        </div>

                        <!-- Nav Start -->
                        <?php
                        if ($this->session->userdata('status') != "login") {
                        ?>
                            <div class="classynav">
                                <ul>
                                    <li class="active"><a href="<?php echo base_url(); ?>">Beranda</a></li>
                                    <li><a href="#">Profil</a>
                                        <ul class="dropdown">
                                            <li><a href="#">Profil Ditjen Keslan</a>
                                                <!-- Dropdown untuk Tugas dan Fungsi -->
                                                <ul class="dropdown">
                                                    <li><a href="<?php echo base_url('profil'); ?>">Tugas dan Fungsi</a></li>
                                                    <li><a href="<?php echo base_url('Visimisiyankes'); ?>">Visi dan Misi</a></li>
                                                    <li><a href="<?php echo base_url('strukturorganisasi'); ?>">Struktur Organisasi</a></li>
                                                    <li><a href="<?php echo base_url('profil/pejabat'); ?>">Profil Pejabat</a></li>
                                                    <li><a href="<?php echo base_url('lhkpn'); ?>">LHKPN Pejabat</a></li>
                                                </ul>
                                            </li>
                                            <li><a href="#">Profil PPID</a>
                                                <ul class="dropdown">
                                                    <li><a href="<?php echo base_url('Profilppid'); ?>">Profil Singkat PPID</a></li>
                                                    <li><a href="<?php echo base_url('Visimisippid'); ?>">Visi dan Misi PPID</a></li>
                                                    <li style="display: inline-block;"><a href="<?php echo base_url('Tugasfungsippid'); ?>">Tugas dan Fungsi</a></li>
                                                    <li><a href="<?php echo base_url('Strukturppid'); ?>">Struktur PPID</a></li>
                                                    <li><a href="<?php echo base_url('maklumat'); ?>">Maklumat</a></li>
                                                </ul>
                                            </li>
                                        </ul>
                                    </li>
                                    <li><a href="#">Informasi Publik</a>
                                        <ul class="dropdown" style="width: 200px;">
                                            <li style="display: inline-block;"><a href="<?php echo base_url('ppid/informasi-berkala'); ?>">Informasi Berkala</a></li>
                                            <li style="display: inline-block;"><a href="<?php echo base_url('ppid/informasi-setiap-saat'); ?>">Informasi Setiap Saat</a></li>
                                            <li style="display: inline-block;"><a href="<?php echo base_url('ppid/informasi-serta-merta'); ?>">Informasi Serta Merta</a></li>
                                            <li><a href="<?php echo base_url('Wbs'); ?>">WBS Kemenkes</a></li>
                                            <li><a href="<?php echo base_url('lapor'); ?>">SP4N-Lapor</a></li>
                                            <li style="display: inline-block;"><a href="<?php echo base_url('pusatbantuan'); ?>">FAQ</a></li>
                                        </ul>
                                    </li>
                                    <li><a href="<?php echo base_url('uptkami'); ?>">UPT</a></li>
                                    <li><a href="https://keslan.kemkes.go.id/produkhukum">Produk Hukum</a></li>
                                    <li><a href="<?php echo base_url('contact'); ?>">KONTAK</a></li>
                                </ul>
                            </div>

                        <?php
                        } else {
                            $id_aksess = $this->session->userdata('id_akses');
                        ?>
                            <div class="classynav">
                                <ul>
                                    <?php if ($id_aksess == 1) {
                                    ?>
                                        <li class="active"><a href="<?php echo base_url('Inputapp'); ?>">Apps</a></li>
                                        <li class="active"><a href="<?php echo base_url('Inputberita'); ?>">Berita</a></li>
                                        <li class="active"><a href="#">Artikel</a>
                                            <ul class="dropdown">
                                                <li><a href="<?php echo base_url('Inputartikel'); ?>">Input artikel</a></li>
                                                <li><a href="<?php echo base_url('listartikel'); ?>">List artikel</a></li>
                                                <li><a href="<?php echo base_url('Rekapartikel'); ?>">Rekap artikel</a></li>
                                            </ul>
                                        </li>
                                        <li class="active"><a href="#">Infografis</a>
                                            <ul class="dropdown">
                                                <li><a href="<?php echo base_url('Inputinfografis'); ?>">Banner</a></li>
                                                <li><a href="<?php echo base_url('Inputfoto'); ?>">Foto</a></li>
                                                <li><a href="<?php echo base_url('Inputvideo'); ?>">Video</a></li>
                                            </ul>
                                        </li>

                                        <li class="active"><a href="#">SIMGos</a>
                                            <ul class="dropdown">
                                                <li><a href="<?php echo base_url('Inputpenggunasimgos'); ?>">Input Pengguna</a></li>
                                                <li><a href="<?php echo base_url('Listsimgos'); ?>">List Pengguna</a></li>
                                            </ul>
                                        </li>

                                        <!--<li class="active"><a href="<?php echo base_url('Inputfoto'); ?>">Foto</a></li>-->
                                        <li class="active"><a href="#">Unduhan</a>
                                            <ul class="dropdown" style="width: 200px;">
                                                <li><a href="<?php echo base_url('Inputprodukhukum') ?>">Input Produk Hukum</a></li>
                                                <li><a href="<?php echo base_url('listprodukhukum') ?>">List Produk Hukum</a></li>
                                                <li><a href="<?php echo base_url('Inputunduhan'); ?>">Input Unduhan Lain</a></li>
                                                <li><a href="<?php echo base_url('listunduhan'); ?>">List Unduhan Lain</a></li>
                                                <li><a href="<?php echo base_url('Informasisertamerta'); ?>">Informasi Serta Merta</a></li>
                                            </ul>
                                        </li>
                                        <li class="active"><a href="#">FAQ</a>
                                            <ul class="dropdown">
                                                <li><a href="<?php echo base_url('FAQ/InputFAQ'); ?>">Input FAQ</a></li>
                                                <li><a href="<?php echo base_url('FAQ/ListFAQ'); ?>">List FAQ</a></li>
                                            </ul>
                                        </li>
                                        <li class="active"><a href="<?php echo base_url('Inputkalender'); ?>">Kalender</a>
                                            <!--<li class="active"><a href="<?php echo base_url('Inputvideo'); ?>">Video</a></li>-->
                                        <li class="active"><a href="<?php echo base_url('L09in/register'); ?>">Registrasi</a></li>
                                        <!-- <li class="active"><a href="<?php echo base_url('listartikel'); ?>">List Artikel</a></li>   -->
                                    <?php
                                    } else {
                                    ?>
                                        <li class="active"><a href="<?php echo base_url('Inputartikel'); ?>">Artikel</a></li>
                                        <li class="active"><a href="<?php echo base_url('listartikel'); ?>">List Artikel</a></li>
                                        <li class="active"><a href="<?php echo base_url('U7b149t/ubah_password'); ?>">Ubah Password</a></li>
                                    <?php
                                    }
                                    ?>
                                </ul>
                            </div>
                        <?php
                        }
                        ?>

                        <!-- Nav End -->
                    </div>

                    <div class="top-meta-data d-flex align-items-center ">
                        <!-- Top Search Area -->
                        <div class="top-search-area">
                        <form action="<?= site_url('Cari'); ?>" method="get" autocomplete="off">
                            <input  type="text"                
                                    name="q"
                                    id="q"
                                    placeholder="Search and hit enter..."
                                    value="<?= html_escape($this->input->get('q', TRUE)); ?>"  
                                    maxlength="255"              
                                    pattern="^[a-zA-Z0-9\s.,!?@_-]*$"           
                                    required>
                            <button type="submit" class="btn">
                                <i class="fa fa-search" aria-hidden="true"></i>
                            </button>
                        </form>
                        </div>
                        
                        <!-- Login -->
                        <?php
                        if ($this->session->userdata('status') != "login") {
                        ?>
                            <!-- <a href="<?php //echo base_url('L09in') 
                                            ?>" class="login-btn"><i class="fa fa-user" aria-hidden="true"></i></a> -->
                        <?php
                        } else {
                        ?>
                            <a href="<?php echo base_url('U7b149t/logout') ?>" class="login-btn"><i class="fa fa-sign-out" aria-hidden="true"></i></a>
                        <?php
                        }
                        ?>

                    </div>
                </div>

                <a href="<?php echo base_url() ?>" class="logo-hastagg">
                    <img src="<?php echo base_url('img/Hastag keslan Putih.png') ?>" alt="Hastagg">
                </a>
            </nav>
        </div>
    </div>
</header>

<!-- ##### Header Area End ##### -->