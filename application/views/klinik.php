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


<div class="news-breadcrumb py-3 mt-3">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo base_url('') ?>"><i class="fa fa-home" aria-hidden="true"></i> Beranda</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Klinik</li>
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

                            <?= form_open('klinik/cari', ['method' => 'get']) ?>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="propinsi">Provinsi</label>
                                        <select class="selectpicker" data-style="select-new" data-live-search="true" data-size="5" id="propinsi" name="propinsi" data-width="100%">
                                            <option value="">Pilih</option>
                                            <?php
                                            foreach ($allPropinsi['data'] as $key => $value) {
                                            ?>
                                                <option value="<?= htmlspecialchars($value['id'], ENT_QUOTES, 'UTF-8') ?>"
                                                    <?php if ($value['id'] == $this->input->get('propinsi')) echo 'selected'; ?>>
                                                    <?= htmlspecialchars($value['nama'], ENT_QUOTES, 'UTF-8') ?>
                                                </option>

                                            <?php
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="kabkota">Kab.Kota</label>
                                        <select class="selectpicker" data-style="select-new" data-live-search="true" data-size="5" id="kabkota" name="kabkota" data-width="100%">
                                            <option value=""></option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="kabkota">Jenis</label>
                                        <select class="selectpicker" data-style="select-new" data-live-search="true" data-size="5" id="jenis" name="jenis" data-width="100%">
                                            <option value="">Semua</option>
                                            <option value="Pratama" <?php if ($this->input->get('jenis') == "Pratama") echo 'selected'; ?>>Pratama</option>
                                            <option value="Utama" <?php if ($this->input->get('jenis') == "Utama") echo 'selected'; ?>>Utama</option>

                                        </select>
                                    </div>
                                </div>
                                <!-- <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="kabkota">Nama</label>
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
                                            value="<?= htmlspecialchars($this->input->get('nama'), ENT_QUOTES, 'UTF-8') ?>"
                                            style="font-size:14px !important;padding: 0 5px 0 5px !important;height:40px;">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <input type="submit" class="btn" style="background-color:#0CB7B7;color:#FFFFFF;" value="Cari"></input>
                                </div>
                            </div>
                            <?= form_close() ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php
            if (!empty($klinik)) {
            ?>
                <div class="container mt-3">
                    <div class="row">
                        <?php foreach ($klinik["data"] as $key => $value) { ?>
                            <div class="col-md-6 mb-3">
                                <div class="row">
                                    <div class="col-md-12 mt-3">
                                        <table style="width: 100%;border-collapse: collapse;">
                                            <tr style="border-bottom: 1pt solid grey">
                                                <td style="color:#0CB7B7;padding-bottom:5px">
                                                    <i class="fa fa-hospital-o" aria-hidden="true"></i><?= htmlspecialchars($value["nama"], ENT_QUOTES, 'UTF-8') ?>
                                                </td>
                                            </tr>
                                            <tr style="border-bottom: 1pt solid grey;">
                                                <td style="color:grey;padding-bottom:5px">
                                                    <i class="fa fa-location-arrow" aria-hidden="true"></i> <?= htmlspecialchars(word_limiter($value['alamat'], 7), ENT_QUOTES, 'UTF-8') ?>
                                                </td>
                                            </tr>
                                            <tr style="border-bottom: 1pt solid grey;">
                                                <td style="color:grey;padding-bottom:5px">
                                                    <!-- <i class="fa fa-phone" aria-hidden="true"></i> <?php //echo $value["noTelp"] 
                                                                                                        ?> -->
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="padding-top:5px">
                                                    <a href="<?= base_url("klinik/profile/") . $this->secure->encrypt($value['idBaru']) ?>"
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