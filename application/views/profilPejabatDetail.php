<div class="mag-breadcrumb py-3">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?= base_url() ?>"><i class="fa fa-home" aria-hidden="true"></i> Home</a></li>
                        <li class="breadcrumb-item"><a href="<?= base_url('profil/pejabat') ?>"><i class="fa fa-user" aria-hidden="true"></i> Profil Pejabat</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Detail Profil</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

<section id="sectionInformation"> 
    <div class="container">
        <div class="row">
            <div class="col-md-12 text-center">
                <h2>
                    <span style="color: #2CBFA4">DETAIL</span>
                    <span style="color: #D1D342">PEJABAT</span>
                </h2>
                <hr>
            </div>
        </div>
        <div class="row mb-5">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body p-4">
                        <div class="row mb-3">
                            <div class="col-md-12">
                                <h4 class="title-2" style="font-size: 21px;"><?= $profil[0]['nama_eselon'] ?></h4>
                                <h4 class="title-2" style="font-size: 18px;margin-top:15px;"><?= $profil[0]['jabatan'] ?></h4>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4 col-sm-12">
                                <img src="<?= base_url('img/foto-pimpinan/').$profil[0]['file_foto']; ?>" alt="" class="w-100">
                            </div>
                            <div class="col-md-8 col-sm-12 text-justify">
                                <p class="text-justify">
                                    <?= $profil[0]['profil_pejabat'] ?>
                                </p>
                                <a href="<?= base_url('unduhan/lhkpn/').$profil[0]['lhkpn']; ?>" 
                                   style="float: right; margin: 20px; background-color: #2CBFA4; color: white; padding: 10px 15px; border-radius: 5px; text-decoration: none;" 
                                   onmouseover="this.style.backgroundColor='#239e85';" 
                                   onmouseout="this.style.backgroundColor='#2CBFA4';" 
                                   target="_blank">
                                    <i class="fa fa-download"></i> Unduh LHKPN
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>



