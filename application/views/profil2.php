<style type="text/css">
	.jumbotron {
		/*background-image: url('<?php echo base_url('img/bg-img/background.jpg'); ?>');*/
		background-attachment: fixed;
		background-size: cover;
		margin-bottom: 0px;
	}

	.about hr, .portfolio hr {
		width: 250px;
		margin: auto;
		border-top: 4px solid #999;
		margin-bottom: 10px;
	}

/*	h1 { 
		font-size: 27px;
		margin-bottom: 0px;
	}*/

	h5{
		font-size: 15px;
	}

	.twoColumns{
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

</style>

<script type="text/javascript">
	$(window).scroll(function(){
		var wScroll = $(this).scrollTop();
		if (wScroll > $('.portfolio').offset().top - 200) {
			$('.portfolio .thumbnail').each(function(i){
				setTimeout(function() {
					$('.portfolio .thumbnail').eq(i).addClass('muncul');
				}, 300 * (i+1));
			});
		} else if (wScroll < $('.portfolio').offset().top - 200) {
			$('.portfolio .thumbnail').removeClass('muncul');
		}
	});
</script>
 	
<!-- jumbotron -->
<div class="jumbotron text-center pt-2 pb-2">
	<div>
		<img src="<?php echo base_url('img/bg-img/abdulkadir.jpeg') ?>" id="img-1" class="img-thumbnail img-fluid">
		<h1>Prof. dr. Abdul Kadir, Ph.D. Sp.THT-KL(K) M.A.R.S.</h1>
		<p class="mb-0">Direktur Jenderal Pelayanan Kesehatan</p>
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
        	<div class="col-sm-10 offset-sm-1 twoColumns">
			    Berdasarkan Peraturan Menteri Kesehatan Republik Indonesia Nomor 64 Tahun 2015 tentang Organisasi dan Tata Kerja Kementerian Kesehatan, Direktorat Jenderal Pelayanan Kesehatan (Ditjen Yankes) mempunyai tugas menyelenggarakan perumusan dan pelaksanaan kebijakan di bidang pelayanan kesehatan sesuai dengan ketentuan peraturan perundang-undangan.
			    Dalam melaksanakan tugas tersebut, Ditjen Yankes menyelenggarakan fungsi:
				perumusan kebijakan di bidang peningkatan pelayanan, fasilitas, dan mutu pelayanan kesehatan primer, rujukan, tradisional, dan komplementer;
				pelaksanaan kebijakan di bidang pelayanan, fasilitas, dan mutu pelayanan kesehatan primer, rujukan, tradisional, dan komplementer;
				penyusunan norma, standar, prosedur, dan kriteria di bidang peningkatan pelayanan, fasilitas, dan mutu pelayanan kesehatan primer, rujukan, tradisional, dan komplementer;
				pemberian bimbingan teknis dan supervisi di bidang peningkatan pelayanan, fasilitas, dan mutu pelayanan kesehatan primer, rujukan, tradisional, dan komplementer;
				pelaksanaan evaluasi, dan pelaporan di bidang peningkatan pelayanan, fasilitas, dan mutu pelayanan kesehatan primer, rujukan, tradisional, dan komplementer;
				pelaksanaan administrasi Direktorat Jenderal Pelayanan Kesehatan; dan
				pelaksanaan fungsi lain yang diberikan oleh Menteri.
			</div>

        	<!-- <div class="col-sm-5 offset-sm-1">
        		<p>fjdksjfkd jfkdsf kldsj fjkdsljf kldsjfk ds jfkdsjf kds fjsladfjdkl jfkldsj fkljds klfjdskl fkl;dsjf lkdsjfk ljdsklf kldsjf kldsjflk dsjfkldjs klfjd sklfjdk lsjfkds f</p>
        	</div>
        	<div class="col-sm-5">
        		<p>fjdksjfkd jfkdsf kldsj fjkdsljf kldsjfk ds jfkdsjf kds fjsladfjdkl jfkldsj fkljds klfjdskl fkl;dsjf lkdsjfk ljdsklf kldsjf kldsjflk dsjfkldjs klfjd sklfjdk lsjfkds f</p>
        	</div> -->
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
	        	<a href="">
	        		<img class="img-thumbnail img-fluid" src="<?php echo base_url('img/bg-img/azharjaya1.jpeg') ?>" alt="">
	        		<h5 style="margin-top: 10px">
	        			Sesditjen Yankes
	        			<br>
	        			<strong>dr. Azhar Jaya, SKM, MARS</strong>
	        		</h5>
	        	</a>
	        </div>
	        <div class="col-lg-4 col-6 text-center thumbnail">
	        	<a href="">
	        		<img class="img-thumbnail img-fluid" src="<?php echo base_url('img/bg-img/sitikhalimah1.jpeg') ?>" alt="">
	        		<h5 style="margin-top: 10px">
	        			Direktur Pelayanan Kesehatan Rujukan
	        			<br>
	        			<strong>dr. SITI KHALIMAH, Sp.KJ, MARS</strong>
	        		</h5>
	        	</a>
	        </div>
	        <div class="col-lg-4 col-6 text-center thumbnail">
	        	<a href="">
	        		<img class="img-thumbnail img-fluid" src="<?php echo base_url('img/bg-img/saraswati1.jpeg') ?>" alt="">
	        		<h5 style="margin-top: 10px">
	        			Direktur Pelayanan Kesehatan Primer
	        			<br>
	        			<strong>drg. Saraswati, MPH</strong>
	        		</h5>
	        	</a>
	        </div>
	        <div class="col-lg-4 col-6 text-center thumbnail">
	        	<a href="">
	        		<img class="img-thumbnail img-fluid" src="<?php echo base_url('img/bg-img/Wirabrata.jpeg') ?>" alt="">
	        		<h5 style="margin-top: 10px">
	        			Plt. Direktur Mutu dan Akreditasi Yankes
	        			<br>
	        			<strong>Dr. apt. Wirabrata, S.Si, M.Kes, MM, MH</strong>
	        		</h5>
	        	</a>
	        </div>
	        <div class="col-lg-4 col-6 text-center thumbnail">
	        	<a href="">
	        		<img class="img-thumbnail img-fluid" src="<?php echo base_url('img/bg-img/azharjaya1.jpeg') ?>" alt="">
	        		<h5 style="margin-top: 10px">
	        			Plt. Direktur Fasilitas Pelayanan Kesehatan
	        			<br>
	        			<strong>dr. Azhar Jaya, SKM, MARS</strong>
	        		</h5>
	        	</a>
	        </div>
	        <div class="col-lg-4 col-6 text-center thumbnail">
	        	<a href="">
	        		<img class="img-thumbnail img-fluid" src="<?php echo base_url('img/bg-img/Wirabrata.jpeg') ?>" alt="">
	        		<h5 style="margin-top: 10px">
	        			Direktur Pelayanan Kesehatan Tradisional
	        			<br>
	        			<strong> Dr. apt. Wirabrata, S.Si, M.Kes, MM, MH</strong>
	        		</h5>
	        	</a>
    		</div>
        </div>
    </div>
<section>