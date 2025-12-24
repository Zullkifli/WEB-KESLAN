<style>
    .boxJudul {
        -moz-border-radius: 6px;
        -webkit-border-radius: 6px;
        background-color: #f0f7fb;
        background-image: url(<?php echo base_url('img/bg-img/news.png') ?>);
        background-position: 9px 5px;
        background-repeat: no-repeat;
        border: solid 1px #3498db;
        border-radius: 6px;
        line-height: 18px;
        overflow: hidden;
        padding: 10px 40px;
    }
</style>

<script>
    var base_url = <?= json_encode(base_url()); ?>;
</script>
<script src="<?= base_url('js/klinikScript.js'); ?>"></script>

<div class="news-breadcrumb py-5">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo base_url('') ?>"><i class="fa fa-home" aria-hidden="true"></i> Beranda</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Rumah Sakit</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

<div class="container pb-3" style="min-height: 90vh">
    <div class="row">
        <div class="col-md-12">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-body">
                            <!-- <form action="/rumahsakit/cari" method="get"> -->
                            <?php echo form_open('/rumahsakit/cari', array('method' => 'get')); ?>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="exampleInputEmail1">Provinsi</label>
                                            <select class="selectpicker" data-style="select-new" data-live-search="true" data-size="5" id="propinsi" name="propinsi" data-width="100%">
                                                <option value="">Pilih</option>
                                                <?php 
                                                foreach ($allPropinsi['data'] as $key => $value) {
                                                    ?>
                                                    <option value="<?php echo $value['id'] ?>"
                                                    <?php if($value['id'] == $this->input->get('propinsi')) echo 'selected'; ?>
                                                    >
                                                        <?php 
                                                        echo $value['nama'];
                                                        ?>
                                                    </option>
                                                    <?php
                                                } 
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="exampleInputEmail1">Kab.Kota</label>
                                            <select class="selectpicker" data-style="select-new" data-live-search="true" data-size="5" id="kabkota" name="kabkota" data-width="100%">
                                                <option value=""></option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="namapelayanan">Nama Pelayanan</label>
                                            <input type="text" class="form-control" name="namapelayanan" id="namapelayanan" 
                                            value="<?php 
                                            if(isset($_GET['namapelayanan'])) {
                                                echo $this->input->get('namapelayanan'); 
                                            }
                                            ?>" 
                                            style="font-size:14px !important;padding: 0 5px 0 5px !important;height:40px;">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="namarumahsakit">Nama Rumah Sakit</label>
                                            <input type="text" class="form-control" name="namarumahsakit" id="namarumahsakit"
                                                value="<?php 
                                                if($this->input->get('namarumahsakit')) {
                                                    echo htmlspecialchars($this->input->get('namarumahsakit'), ENT_QUOTES, 'UTF-8'); 
                                                }
                                                ?>" 
                                                style="font-size:14px !important;padding: 0 5px 0 5px !important;height:40px;">
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <input type="submit" class="btn" style="background-color:#0CB7B7;color:#FFFFFF;" value="Cari"></input>
                                    </div>
                                </div>
                            <!-- </form> -->
                             <?= form_close(); ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php
            if (!empty($rumahSakit)) {
                ?>
                <div class="container mt-3">
                    <div class="row">
                        <?php
                        foreach($rumahSakit["data"] as $key => $value) {
                            ?>
                            <div class="col-md-6 mb-3">
                                <div class="row">
                                    <!-- <div class="col-md-5">
                                        <div style="height: 180px!important">
                                        <img class="rounded img-fluid img-thumbnail" src="<?php echo htmlspecialchars($value["urlFotoDepan"], ENT_QUOTES, 'UTF-8'); ?>" style="height: 180px !important;width:200px !important">
                                        </div>
                                    </div> -->
                                    <div class="col-md-5">
                                        <div style="height: 180px!important">
                                            <?php
                                                $foto_depan = $value["urlFotoDepan"];
                                                // Tetapkan URL default untuk digunakan di PHP dan JS (saat error)
                                                $default_url = base_url('img/rsthumb.png'); 

                                                $processed_url = processImageUrl($foto_depan);

                                                $url_gambar = ($processed_url !== null)
                                                    ? htmlspecialchars($processed_url, ENT_QUOTES, 'UTF-8') 
                                                    : $default_url; 
                                            ?>
                                            <img class="rounded img-fluid img-thumbnail" 
                                                src="<?php echo $url_gambar; ?>" 
                                                alt="<?php echo htmlspecialchars($value["nama"], ENT_QUOTES, 'UTF-8'); ?> - Foto Depan"
                                                style="height: 180px !important;width:200px !important"
                                                
                                                onerror="this.onerror=null; this.src='<?php echo $default_url; ?>';"> 
                                        </div>
                                    </div>
                                    <div class="col-md-7">
                                        <table style="width: 100%;border-collapse: collapse;">
                                            <tr style="border-bottom: 1pt solid grey">
                                                <td style="color:#0CB7B7;padding-bottom:5px">
                                                <i class="fa fa-hospital-o" aria-hidden="true"></i> <?php echo htmlspecialchars($value["nama"], ENT_QUOTES, 'UTF-8'); ?>
                                                </td>
                                            </tr>
                                            <tr style="border-bottom: 1pt solid grey;">
                                                <td style="color:grey;padding-bottom:5px">
                                                <i class="fa fa-location-arrow" aria-hidden="true"></i> <?php echo word_limiter(htmlspecialchars($value['alamat'], ENT_QUOTES, 'UTF-8'), 7); ?>
                                                 </td>
                                            </tr>
                                            <tr style="border-bottom: 1pt solid grey;">
                                                <td style="color:grey;padding-bottom:5px">
                                                <!-- <i class="fa fa-phone" aria-hidden="true"></i> <?php echo $value["telepon"] ?> -->
                                                </td>
                                            </tr>
                                            <?php
                                            if ($value["statusValidasiTarif"] == 1) {
                                                ?>
                                                <tr style="border-bottom: 1pt solid grey;">
                                                    <td style="color:grey;padding-bottom:5px">
                                                    <a href="<?php echo htmlspecialchars($value["urlTarif"], ENT_QUOTES, 'UTF-8'); ?>" target="_blank" style="color:grey;padding-bottom:5px">
                                                            <i class="fa fa-money" aria-hidden="true"></i> Tarif Layanan
                                                        </a>
                                                    </td>
                                                </tr>
                                                <?php
                                            }
                                            ?>
                                            <tr>
                                                <td style="padding-top:5px">
                                                <a href="<?php echo base_url("rumahsakit/profile/") . $this->secure->encrypt(htmlspecialchars($value['kode'], ENT_QUOTES, 'UTF-8')); ?>" 
                                                        style="color:#A4BD1A;border: 1px solid #D1D342;padding-left: 10px;padding-right: 10px;padding-top:2px;padding-bottom:2px;border-radius: 5px;">
                                                        Lihat
                                                    </a>
                                                </td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <?php
                        }
                        ?>
                    </div>
                    <div class="row">
                        <div class="col">
                            <?php echo $pagination; ?>
                        </div>
                    </div>
                </div>
                <?php
            }
            ?>
        </div>
        <!-- <div class="col-md-4">
            <div class="row">
                <div class="col-md-12">
                    <div class="boxJudul text-secondary">
                        Informasi Lain
                    </div>
                </div>
            </div>
            <div class="row mt-2">
                <?php
                
                ?>
            </div>
        </div> -->
    </div>
</div>


