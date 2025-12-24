<style>
    .order-card {
        color: #fff;
    }

    .bg-c-blue {
        background: linear-gradient(45deg,#4099ff,#73b4ff);
    }

    .bg-c-green {
        background: linear-gradient(45deg,#2ed8b6,#59e0c5);
    }

    .bg-c-yellow {
        background: linear-gradient(45deg,#FFB64D,#ffcb80);
    }

    .bg-c-pink {
        background: linear-gradient(45deg,#FF5370,#ff869a);
    }
    
    .card-dashboard {
        border-radius: 5px;
        -webkit-box-shadow: 0 1px 2.94px 0.06px rgba(4,26,55,0.16);
        box-shadow: 0 1px 2.94px 0.06px rgba(4,26,55,0.16);
        border: none;
        margin-bottom: 30px;
        -webkit-transition: all 0.3s ease-in-out;
        transition: all 0.3s ease-in-out;
    }

    .card-dashboard .card-block {
        padding: 25px;
    }

    .order-card i {
        font-size: 26px;
    }

    .f-left {
        float: left;
    }

    .f-right {
        float: right;
    }

    .gallery-block .heading{
        margin-bottom: 50px;
        text-align: center;
    }

    .gallery-block .heading h2{
        font-weight: bold;
        font-size: 1.4rem;
        text-transform: uppercase;
    }

    .gallery-block.cards-gallery h6 {
        font-size: 17px;
        font-weight: bold; 
    }

    .gallery-block.cards-gallery .card{
        transition: 0.4s ease; 
    }

    .gallery-block.cards-gallery .card img {
        box-shadow: 0px 2px 10px rgba(0, 0, 0, 0.15); 
    }

    .gallery-block.cards-gallery .card-body {
        text-align: center; 
    }

    .gallery-block.cards-gallery .card-body p {
        font-size: 15px; 
    }

    .gallery-block.cards-gallery .card {
        margin-bottom: 30px; 
        box-shadow: 0px 2px 10px rgba(0, 0, 0, 0.15);
    }


    .transform-on-hover-lpa:hover {
         /* transform: translateY(-5px) scale(1.02); */
         /* transition: 0.4s ease; */
         border-radius: 12px;
         box-shadow: 0px 0px 10px 10px rgba(0, 0, 0, 0.18) !important; 
    }

    @media (min-width: 576px) {

        .gallery-block .transform-on-hover:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0px 10px 10px rgba(0, 0, 0, 0.15) !important;  
        }
    }
    
    .buttonDetailLpa {
        border: 2px solid #2CBFA4;
	    border-radius: 5px;
        padding-top: 3px;
        padding-bottom: 3px;
        padding-left: 5px;
        padding-right: 5px;
        top: 80%;
        left: 20%;
        background: #2CBFA4;
        color: white;
        float: right;
    }
</style>
<section class="pt-3 pb-1" style="background-color: #FFFFF0">
  <div class="container mt-3">
    <div class="row">
        <div class="col-md-12 col-sm-12 mb-2">
            <h2 class="text-center font-weight-bold"><p>LEMBAGA PENYELENGGARA AKREDITASI</p></h2>
            <hr style="border: 2px solid #2CBFA4;margin-top: 2px;margin-bottom: 2px">
        </div>
    </div>

    <div class="gallery-block cards-gallery row pb-5 mb-4">
        <?php foreach($lembaga as $item): ?>
            <div class="transform-on-hover-lpa col-md-12 mb-3 " style="background-color:white; border-radius: 12px">
                    <div class="row">
                    <div class="col-md-4 mt-3">
    <img src="<?= is_array($item) ? htmlspecialchars($item['logo'], ENT_QUOTES, 'UTF-8') : htmlspecialchars($item->logo, ENT_QUOTES, 'UTF-8') ?>" alt="<?= is_array($item) ? htmlspecialchars($item['nama_lembaga'], ENT_QUOTES, 'UTF-8') : htmlspecialchars($item->nama_lembaga, ENT_QUOTES, 'UTF-8') ?>">
</div>
<div class="col-md-8 mt-3 mb-4">
    <h5 class="mb-0"><?= is_array($item) ? htmlspecialchars($item['nama_lembaga'], ENT_QUOTES, 'UTF-8') : htmlspecialchars($item->nama_lembaga, ENT_QUOTES, 'UTF-8') ?></h5>
    <p><?= word_limiter(is_array($item) ? htmlspecialchars($item['deskripsi'], ENT_QUOTES, 'UTF-8') : htmlspecialchars($item->deskripsi, ENT_QUOTES, 'UTF-8'), 50) ?></p>
    <a href="<?= base_url('lpa/detail/' . (is_array($item) ? $item['id'] : $item->id)) ?>" class="buttonDetailLpa">Lihat Lembaga</a>
</div>
                    </div>
                </div>
        <?php endforeach; ?>
    </div>

</section>