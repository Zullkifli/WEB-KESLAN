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

	.img-fluida {
		max-width: 65%;
		height: auto;
	}

</style>

<script type="text/javascript">
	$(window).scroll(function() {
		var wScroll = $(this).scrollTop();
		if (wScroll > $('.portfolio').offset().top - 200) {
			$('.portfolio .thumbnail').each(function(i) {
				setTimeout(function() {
					$('.portfolio .thumbnail').eq(i).addClass('muncul');
				}, 300 * (i + 1));
			});
		} else if (wScroll < $('.portfolio').offset().top - 200) {
			$('.portfolio .thumbnail').removeClass('muncul');
		}
	});
</script>

<!-- jumbotron -->
<!-- <div class="jumbotron text-center pt-5 pb-2">
	<div>
		<img src="<?php echo base_url('img/bg-img/azharjaya1.jpeg') ?>" id="img-1" class="img-fluid">
		<h1>dr. Azhar Jaya, S.H., SKM, MARS</h1>
		<p class="mb-0">Direktur Jenderal Kesehatan Lanjutan</p>
	</div>
</div> -->

<div class="jumbotron text-center pt-5 pb-4" style="background:#eef1f4;">
    <div style="
        max-width: 450px;
        margin: 0 auto;
    ">
        <img 
            src="<?php echo base_url('img/foto-pimpinan/aco.jpg') ?>" 
            alt="dr. Azhar Jaya"
            style="
                width: 100%;
                max-width: 220px;
                height: auto;
                object-fit: contain;
                border-radius: 8px;
                margin-bottom: 20px;
            "
        >

        <h1 style="
			font-size: 28px;
			font-weight: 600;
			margin-bottom: 8px;
			white-space: nowrap;     /* paksa satu baris */
			overflow: hidden;        /* cegah keluar container */
			text-overflow: ellipsis; /* aman kalau layar kecil */
		">
			dr. Azhar Jaya, S.H., SKM, MARS
		</h1>

        <p style="
            font-size: 16px;
            color: #6b7280;
            margin-bottom: 0;
        ">
            Direktur Jenderal Kesehatan Lanjutan
        </p>
    </div>
</div>


<section class="about" id="about">
	<div class="container">
		<div class="row">
			<div class="col-sm-12">
				<h2 class="text-center">Tupoksi</h2>
				<hr>
			</div>
		</div>
		<div class="row">
			<div class="col-sm-12" style="text-align: justify;">
			Berdasarkan Peraturan Menteri Kesehatan Republik Indonesia Nomor 21 Tahun 2024 tentang Organisasi dan Tata Kerja Kementerian Kesehatan, 
			Direktorat Jenderal Kesehatan Lanjutan  mempunyai tugas menyelenggarakan perumusan dan pelaksanaan kebijakan di bidang pengelolaan kesehatan lanjutan.<br> 
			Dalam melaksanakan tugas tersebut,  Direktorat Jenderal Kesehatan Lanjutan menyelenggarakan fungsi: 
			<ul>
			<li>a. perumusan kebijakan di bidang pengelolaan Kesehatan lanjutan;</li>
			<li>b. pelaksanaan kebijakan di bidang pengelolaan Kesehatan lanjutan;</li>
			<li>c. penyusunan norma, standar, prosedur, dan kriteria di bidang pengelolaan kesehatan lanjutan;</li>
			<li>d. pemberian bimbingan teknis dan supervisi di bidang pengelolaan kesehatan lanjutan;</li>
			<li>e. pelaksanaan pemantauan, analisis, evaluasi dan pelaporan di bidang pengelolaan kesehatan lanjutan;</li>
			<li>f. pelaksanaan administrasi Direktorat Jenderal; dan</li>
			<li>g. pelaksanaan fungsi lain yang diberikan oleh Menteri.</li>
			</ul>
			</div>
		</div>
	</div>
</section>

<section class="portfolio" id="portfolio">
	<div class="container">
		<div class="row">
			<div class="col-sm-12">
				<h2 class="text-center">Eselon II</h2>
				<hr>
			</div>
		</div>
		<div class="row">
			<div class="col-lg-4 col-6 text-center thumbnail">
				<a href="<?php echo base_url('profil/satker/Sekretariat Direktorat Jenderal Kesehatan Lanjutan') ?>">
					<img class="transform-on-hover img-fluida" src="<?php echo base_url('img/foto-pimpinan/seskeslan.jpeg') ?>" alt="">
					<h5 style="margin-top: 10px">
						Sekretaris Direktorat Jenderal
						<br>
						<strong>dr. Sunarto, M.Kes</strong>
					</h5>
				</a>
			</div>
			<div class="col-lg-4 col-6 text-center thumbnail">
				<a href="<?php echo base_url('profil/satker/Direktorat Pelayanan Klinis') ?>">
					<img class="transform-on-hover img-fluida" src="<?php echo base_url('img/foto-pimpinan/pelayanan klinis.jpeg') ?>" alt="">
					<h5 style="margin-top: 10px">
						Direktur Pelayanan Klinis
						<br>
						<strong>dr. Obrin Parulian, M. Kes</strong>
						<!-- <strong>drg. Yuli Astuti Saripawan, M.Kes</strong> -->
					</h5>
				</a>
			</div>
			<div class="col-lg-4 col-6 text-center thumbnail">
				<a href="<?php echo base_url('profil/satker/Direktorat Pengembangan Pelayanan Kesehatan Rujukan') ?>">
					<img class="transform-on-hover img-fluida" src="<?php echo base_url('img/foto-pimpinan/yanti.jpeg') ?>" alt="">
					<h5 style="margin-top: 10px">
						Direktur Pengembangan Pelayanan Kesehatan Rujukan
						<br>
						<!-- <strong>dr. Obrin Parulian, M. Kes</strong> -->
						<strong>dr. Yanti Herman, MH.Kes</strong>
					</h5>
				</a>
			</div>
			<div class="col-lg-4 col-6 text-center thumbnail">
				<a href="<?php echo base_url('profil/satker/Direktorat Tata Kelola Pelayanan Kesehatan Rujukan') ?>">
					<img class="transform-on-hover img-fluida" src="<?php echo base_url('img/foto-pimpinan/tkpkr.jpg') ?>" alt="">
					<h5 style="margin-top: 10px">
						Direktur Tata Kelola Pelayanan Kesehatan Rujukan
						<br>
						<strong>dr. Ockti Palupi Rahayuningtyas, MPH, MH.Kes</strong>
					</h5>
				</a>
			</div>
			<!-- <div class="col-lg-4 col-6"></div> -->
			<div class="col-lg-4 col-6 text-center thumbnail">
				<a href="<?php echo base_url('profil/satker/Direktorat Fasilitas Pelayanan Kesehatan Rujukan') ?>">
					<img class="transform-on-hover img-fluida" src="<?php echo base_url('img/foto-pimpinan/ghotama.jpeg') ?>" alt="">
					<h5 style="margin-top: 10px">
						Direktur Fasilitas Pelayanan Kesehatan Rujukan
						<br>
						<strong>Ghotama Airlangga, SKM, MKM</strong>
					</h5>
				</a>
			</div>
			<div class="col-lg-4 col-6 text-center thumbnail">
				<a href="<?php echo base_url('profil/satker/Direktorat Mutu Pelayanan Kesehatan Rujukan') ?>">
					<img class="transform-on-hover img-fluida" src="<?php echo base_url('img/foto-pimpinan/yuli.jpeg') ?>" alt="">
					<h5 style="margin-top: 10px">
						Direktur Mutu Pelayanan Kesehatan Rujukan
						<br>
						<strong>drg. Yuli Astuti Saripawan, M.Kes</strong>
						<!-- <strong>dr. Yanti Herman, MH.Kes</strong> -->
					</h5>
				</a>
			</div>
		</div>
	</div>
	<section>