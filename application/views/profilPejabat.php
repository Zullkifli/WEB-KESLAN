<style type="text/css">
	.jumbotron {
		/*background-image: url('<?php echo base_url('img/bg-img/background.jpg'); ?>');*/
		background-attachment: fixed;
		background-size: cover;
		margin-bottom: 0px;
	}

	.about hr,
	.portfolio hr {
		width: 250px;
		margin: auto;
		border-top: 4px solid #22c55e;
		margin-bottom: 10px;
	}

	/*	h1 { 
		font-size: 27px;
		margin-bottom: 0px;
	}*/

	h5 {
		font-size: 15px;
	}

	.twoColumns {
		-webkit-column-gap: 20px;
		-moz-column-gap: 20px;
		column-gap: 20px;
		-webkit-column-count: 2;
		-moz-column-count: 2;
		column-count: 2;
	}

	section {
		margin-bottom: 20px;
		padding-top: 20px;
	}

	.portfolio {
		background-color: #eee;
	}

	.portfolio .thumbnail {
		opacity: 0;
		transform: translate(0, -40px);
		transition: .6s;
	}

	.portfolio .thumbnail.muncul {
		opacity: 1;
		transform: translate(0, 0);
	}

    .transform-on-hover:hover {
         transform: translateY(-10px) scale(1.02);
         transition: 0.4s ease;
         box-shadow: 0px 10px 10px rgba(0, 0, 0, 0.15) !important; 
    }
</style>

<style>
    .card-app {
        min-height: auto !important;
        max-height: none !important;
        height: auto !important;
        overflow: hidden;
    }

    .card-app a {
        color: white;
    }

    .card-app a:hover, .card-app a:focus {
        color: #2CBFA4;
        
    }

    .artikel-small {
        min-height: 256px;
        max-height: 256px;
        display: flex;
    }

    .artikel-small .artikel-small-img {
        flex: 0 0 175px;
        max-width: 175px;
    }

    .artikel-small .artikel-small-img-full {
        flex: 0 0 250px;
        max-width: 250px;
    }

    .image-box {
        aspect-ratio: 3 / 4; /* foto potret */
        width: 100%;
        overflow: hidden;
        background-color: #f3f4f6;
        border-radius: 8px;
    }

    .image-box img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        border-radius: 8px;
    }

    .artikel-small .artikel-small-content {
        padding: 10px 15px;
        width: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        align-items: flex-start;
    }

    .text-20 { font-size: 20px; }
    .text-17 { font-size: 17px; line-height: 1.5; }
    .text-12 { font-size: 12px; line-height: 1.5; }

    .artikel-small .more {
        flex: 0 0 35px;
        max-width: 35px;
        align-self: center;
    }

    .btn-detail {
        width: 100% !important;
        border: 2px solid #2CBFA4;
	    border-radius: 5px;
        padding-top: 5px;
        padding-bottom: 5px;
        padding-left: 45%;
        padding-right: 45%;
        background: #2CBFA4;
        color: white;
    }

    .btn-detail-loop {
        width: 100% !important;
        border: 2px solid #2CBFA4;
	    border-radius: 5px;
        padding-top: 5px;
        padding-bottom: 5px;
        padding-left: 40%;
        padding-right: 40%;
        background: #2CBFA4;
        color: white;
    }
</style>

<!-- ##### Breadcrumb Area End ##### -->
<div class="mag-breadcrumb py-3">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="#"><i class="fa fa-home" aria-hidden="true"></i> Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Profil Pejabat</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

<section id="sectionInformation">
    <div class="container">
        <div class="col-md-12 text-center">
            <h2>
                <span style="color: #2CBFA4">PROFIL</span>
                <span style="color: #D1D342">PEJABAT</span>
            </h2>
            <hr>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="card-app" style="padding:20px;">
                    <div class="d-flex align-items-stretch" style="gap:20px;">

                        <!-- FOTO -->
                        <div style="flex:0 0 260px;">
                            <div style="
                                width:100%;
                                aspect-ratio:3/4;
                                background:#f3f4f6;
                                border-radius:10px;
                                overflow:hidden;
                            ">
                                <img 
                                    src="<?php echo base_url('img/foto-pimpinan/aco.jpg')?>"
                                    alt="Foto Pejabat"
                                    style="
                                        width:100%;
                                        height:100%;
                                        object-fit:contain;
                                    "
                                >
                            </div>
                        </div>

                        <!-- KONTEN -->
                        <div style="
                            flex:1;
                            display:flex;
                            flex-direction:column;
                            justify-content:space-between;
                        ">
                            <div>
                                <h3 style="
                                    font-size:22px;
                                    font-weight:600;
                                    margin-bottom:5px;
                                ">
                                    <?php echo word_limiter('dr. Azhar Jaya, S.H., SKM, MARS', 10) ?>
                                </h3>

                                <p style="
                                    font-size:16px;
                                    font-weight:500;
                                    color:#2CBFA4;
                                    margin-bottom:15px;
                                ">
                                    Direktur Jenderal Kesehatan Lanjutan
                                </p>

                                <p style="
                                    font-size:15px;
                                    line-height:1.7;
                                    text-align:justify;
                                    color:#444;
                                ">
                                    <?php echo word_limiter(strip_tags('Pria kelahiran Jakarta ini dilantik sebagai Direktur Jenderal Kesehatan Lanjutan pada tanggal 7 Januari 2025. Peraih gelar Dokter Umum dari Universitas Trisakti, Magister Administrasi Rumah Sakit dari Universitas Indonesia dan lulusan Sarjana Hukum Universitas Jakarta ini sebelumnya menjabat sebagai Sekretaris Direktorat Jenderal Pelayanan Kesehatan (tahun 2020 – 2022) dan Direktur Jenderal Pelayanan Kesehatan (tahun 2022 – 2024).'), 40) ?>
                                </p>
                            </div>

                            <!-- TOMBOL -->
                            <div>
                                <a 
                                    href="<?php echo base_url('profil/pejabat/Direktur Jenderal Pelayanan Kesehatan'); ?>"
                                    style="
                                        display:inline-flex;
                                        align-items:center;
                                        justify-content:center;
                                        gap:8px;
                                        background:#2CBFA4;
                                        color:#fff;
                                        padding:10px 24px;
                                        border-radius:6px;
                                        font-weight:500;
                                        text-decoration:none;
                                        margin-top:15px;
                                    "
                                >
                                    Detail <i class="fa fa-chevron-right"></i>
                                </a>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>


        <hr class="my-3">

        <div class="row">
            <?php foreach ($profil as $key => $value) { ?>
                <!-- Anu Baru -->
                <div class="col-md-6 col-sm-12 mb-3">
                    <div class="card-app">
                            <div class="artikel-small">
                                <div class="artikel-small-img my-auto">
                                    <div class="image-box">
                                        <img src="<?php echo base_url('img/foto-pimpinan/').$value['file_foto']; ?>" class="img-responsive" alt="Responsive image">
                                    </div>
                                </div>
                                <div class="artikel-small-content">
                                    <div class="text-17">
                                        <h4 class="text-17"><?php echo word_limiter($value['nama_eselon'], 7) ?></h4>
                                        <h4 class="text-17" style="
                                            font-size:16px;
                                            font-weight:500;
                                            color:#2CBFA4;
                                            margin-bottom:15px;
                                        "><?php echo word_limiter($value['jabatan'], 3) ?></h4>

                                    </div>
                                    <?php if ($value['profil_pejabat'] != null) : ?>
                                        <p class="text-justify text-17"><?php echo word_limiter(strip_tags($value['profil_pejabat']), 18) ?></p>
                                    <?php endif; ?>
                                    <a href="<?php echo base_url('profil/pejabat/' . $value['jabatan']); ?>" class="btn-detail-loop w-100" style="display: block;">
                                        <i class="fa fa-chevron-right"></i> Detail
                                    </a>
                                </div>
                            </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
</section>