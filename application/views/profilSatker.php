<style type="text/css">
    .jumbotron {
        /*background-image: url('<?php echo base_url('img/bg-img/background.jpg'); ?>');*/
        background-attachment: fixed;
        background-size: cover;
        margin-bottom: 0px;
    }

    .about hr,
    .portfolio hr {
        width: 350px;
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
		max-width: 25%;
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
<div class="jumbotron text-center pt-auto pb-2">

    <div class="">
        <div class="col-sm-12">
            <h2 class="text-center"><?php echo $satker['nama_satker'] ?></h2>
            <hr>
        </div>
        <img src="<?php echo base_url('img/foto-pimpinan/' . $profil['file_foto']) ?>" id="img-1" class="img-fluida shadow">
        <h1><?php echo $profil['nama_eselon'] ?></h1>
        <p class="mb-0"><?php echo $profil['jabatan'] ?></p>
    </div>

</div>


<section class="about" id="about">
    <div class="container">
        <div class="row">
            <div class="col-sm-12">
                <h2 class="text-center">Tugas dan Fungsi</h2>
                <hr>
            </div>
        </div>
        <div class="row">
            <?php echo $profil['tugas_satker'] ?>
            <?php echo $profil['fungsi_satker'] ?>
            <!-- <div class="col-sm-10 offset-sm-1 twoColumns" style="text-align: justify;"> -->
            <!-- </div>
        <div class="row"> -->

            <!-- <div class="col-sm-5 offset-sm-1">
                <p>fjdksjfkd jfkdsf kldsj fjkdsljf kldsjfk ds jfkdsjf kds fjsladfjdkl jfkldsj fkljds klfjdskl fkl;dsjf lkdsjfk ljdsklf kldsjf kldsjflk dsjfkldjs klfjd sklfjdk lsjfkds f</p>
            </div>
            <div class="col-sm-5">
                <p>fjdksjfkd jfkdsf kldsj fjkdsljf kldsjfk ds jfkdsjf kds fjsladfjdkl jfkldsj fkljds klfjdskl fkl;dsjf lkdsjfk ljdsklf kldsjf kldsjflk dsjfkldjs klfjd sklfjdk lsjfkds f</p>
            </div> -->
        </div>
    </div>
</section>