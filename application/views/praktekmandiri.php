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
    var base_url = "http://192.168.67.135/"
</script>
<script src="http://192.168.67.135/js/klinikScript.js"></script>

<div class="news-breadcrumb pb-3 pt-5">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo base_url('') ?>"><i class="fa fa-home" aria-hidden="true"></i> Beranda</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Praktek Mandiri</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

<div class="container pb-3" style="min-height: 50vh">
    <div class="row">
        <div class="col-md-12">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-body">
                            <form action="/praktekmandiri/cari" method="get">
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
                                            <label for="kategori">Kategori</label>
                                            <select class="selectpicker" data-style="select-new" data-live-search="true" data-size="5" id="kategori" name="kategori" data-width="100%">
                                                <option value="">
                                                    Semua
                                                </option>
                                                <?php 
                                                foreach ($kategori['data'] as $key => $value) {
                                                    ?>
                                                    <option value="<?php echo $value['id'] ?>"
                                                    <?php if($value['id'] == $this->input->get('kategori')) echo 'selected'; ?>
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
                                    <!-- <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="nama">Nama</label>
                                            <input type="text" class="form-control" name="nama" id="nama" 
                                            value="<?php 
                                            //if(isset($_GET['nama'])) {
                                                //echo $this->input->get('nama'); 
                                            //}
                                            ?>" 
                                            style="font-size:14px !important;padding: 0 5px 0 5px !important;height:40px;">
                                        </div>
                                    </div> -->
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="nama">Nama</label>
                                            <input type="text" class="form-control" name="nama" id="nama" 
                                                value="<?php 
                                                if ($this->input->get('nama')) {
                                                    echo htmlspecialchars($this->input->get('nama'), ENT_QUOTES, 'UTF-8'); 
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
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <?php
            if (!empty($praktekMandiri)) {
                ?>
                <div class="container mt-3">
                    <div class="row">
                        <?php foreach($praktekMandiri["data"] as $key => $value) { ?>
                            <div class="col-md-6 mb-3">
                                <div class="row">
                                    <div class="col-md-12 mt-3">
                                        <table style="width: 100%;border-collapse: collapse;">
                                            <tr style="border-bottom: 1pt solid grey">
                                                <td style="color:#0CB7B7;padding-bottom:5px">
                                                <i class="fa fa-hospital-o" aria-hidden="true"></i> <?php echo $value["nama"]; ?>
                                                </td>
                                            </tr>
                                            <tr style="border-bottom: 1pt solid grey;">
                                                <td style="color:grey;padding-bottom:5px">
                                                <i class="fa fa-location-arrow" aria-hidden="true"></i> <?php echo word_limiter($value['alamat'], 7) ?>
                                                </td>
                                            </tr>
                                            <tr style="border-bottom: 1pt solid grey;">
                                                <td style="color:grey;padding-bottom:5px">
                                                <!-- <i class="fa fa-phone" aria-hidden="true"></i> <?php echo $value["noTelp"] ?> -->
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="padding-top:5px">
                                                    <a href="<?php echo base_url("praktekmandiri/profile/") . $this->secure->encrypt($value['idBaru']) ?>" 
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


