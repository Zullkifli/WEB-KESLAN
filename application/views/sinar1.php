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

    @media (min-width: 576px) {

        .gallery-block .transform-on-hover:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0px 10px 10px rgba(0, 0, 0, 0.15) !important; 
        }
    }
</style>
<section class="pt-3 pb-1" style="background-color: #f2fffb">
  <div class="container mt-3">
    <div class="row">
        <div class="col-md-12 col-sm-12 mb-2">
            <h1 class="text-center font-weight-bold">SINAR</h1>
            <h5 class="text-center font-weight-bold">Sistem Informasi Akreditasi Rumah Sakit</h5>
            <hr style="border: 2px solid #2CBFA4;margin-top: 2px;margin-bottom: 2px">
            <hr style="border: 1px solid #2CBFA4;margin-top: 0;margin-bottom: 0">
            <h5 class="mt-3">Profil Lembaga</h5>
            <hr style="border: 1px solid #D1D342;margin-top: 2px;margin-bottom: 0;">
        </div>
    </div>
    
    <div class="gallery-block cards-gallery row pb-5 mb-4">
        <?php foreach($lembaga as $item): ?>
            <div class="col-md-4 col-sm-12 mt-3 mb-lg-0">
                <!-- Card-->
                <!-- <div class="card h-100 shadow-sm border-0 transform-on-hover rounded"> -->
                <div class="card h-100 border-0 transform-on-hover rounded">
                    <div class="card-body p-0"><img src="<?= $item->logo ?>" alt="<?= $item->nama_lembaga ?>" class="w-100 card-img-top">
                        <div class="p-4">
                            <h5 class="mb-0"><?= $item->nama_lembaga ?></h5>
                            <p><?= word_limiter($item->deskripsi, 18) ?></p>
                            <a href="<?= base_url('sinar/detail/' . $item->id) ?>" class="btn btn-primary">Lihat Lembaga</a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="row">
        <div class="col-md-12 col-sm-12 mb-2">
            <h5 class="text-center font-weight-bold">DASHBOARD SINAR</h5>
            <hr style="border: 1px solid #D1D342;margin-top: 2px;margin-bottom: 0;">
        </div>
    </div>

    <div class="row pb-5 mb-4">
        <div class="col-md-4 col-sm-12 mt-3 mb-lg-0">
            <div class="contact-content-area bg-white mb-30 p-30 box-shadow text-center" style="height: 250px !important">
                
                <a href="https://sirs.kemkes.go.id/fo/">
                    <img src="http://yankes.kemkes.go.id/img/internet.gif" class="img-responsive" width="150" height="150" />
                </a>
		<h4>RS-Online</h4>
            </div>
        </div>
        <div class="col-md-4 col-sm-12 mt-3 mb-lg-0">
            <div class="contact-content-area bg-white mb-30 p-30 box-shadow text-center" style="height: 250px !important">
                
                <a href="https://dashboard.kemkes.go.id/views/DashboardSINAR/DashboardAkreditasiRS?:showAppBanner=false&:display_count=n&:showVizHome=n&:origin=viz_share_link">
                    <img src="http://yankes.kemkes.go.id/img/diploma.gif" class="img-responsive" width="150" height="150" />
                </a>
		<h4>Akreditasi</h4>
            </div>
        </div>
        <div class="col-md-4 col-sm-12 mt-3 mb-lg-0">
            <div class="contact-content-area bg-white mb-30 p-30 box-shadow text-center" style="height: 250px !important">
                
                <a href="https://dashboard.kemkes.go.id/views/DashboardSINAR/DashboardProsesAkreditasi?:showAppBanner=false&:display_count=n&:showVizHome=n&:origin=viz_share_link">
                    <img src="http://yankes.kemkes.go.id/img/checklist.gif" class="img-responsive" width="150" height="150" />
                </a>
		<h4>Proses Akreditasi</h4>
            </div>
        </div>
    </div>
</section>