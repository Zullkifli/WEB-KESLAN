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
    var base_url = "https://keslan.kemkes.go.id/"
</script>
<script src="https://keslan.kemkes.go.id/js/klinikScript.js"></script>

<div class="news-breadcrumb py-3 mt-3">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo base_url('') ?>"><i class="fa fa-home" aria-hidden="true"></i> Beranda</a></li>
                        <li class="breadcrumb-item"><a href="<?php echo base_url('/ppid/informasi-berkala') ?>"><i class="fa fa-home" aria-hidden="true"></i> Informasi Berkala</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Akreditasi</li>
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
                        
                            <form action="/akreditasi/cari" method="get">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="propinsi">Provinsi</label>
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
                                            <label for="kabkota">Kab.Kota</label>
                                            <select class="selectpicker" data-style="select-new" data-live-search="true" data-size="5" id="kabkota" name="kabkota" data-width="100%">
                                                <option value=""></option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="jenisFaskes">Jenis</label>
                                            <select class="selectpicker" data-style="select-new" data-live-search="true" data-size="5" id="jenisFaskes" name="jenisFaskes" data-width="100%">
                                                <option value="rumahsakit" <?php if ($this->input->get('jenisFaskes') == "rumahsakit" ) echo 'selected'; ?>>Rumah Sakit</option>
                                                <option value="puskesmas" <?php if ($this->input->get('jenisFaskes') == "puskesmas" ) echo 'selected'; ?>>Puskesmas</option>
                                                <option value="klinik" <?php if ($this->input->get('jenisFaskes') == "klinik" ) echo 'selected'; ?>>Klinik</option>
                                                <option value="labkes" <?php if ($this->input->get('jenisFaskes') == "labkes" ) echo 'selected'; ?>>Laboratorium Kesehatan</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="namaFaskes">Nama</label>
                                            <input type="text" class="form-control" name="namaFaskes" id="namaFaskes" 
                                            value="<?php 
                                            if(isset($_GET['namaFaskes'])) {
                                                echo $this->input->get('namaFaskes'); 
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
            if (!empty($akreditasi)) {
                ?>
                <div class="container mt-3">
                    <div class="row">
                        <table class="table table-bordered table-striped table-sm">
                            <thead>
                                <tr>
                                    <th scope="col">Faskes</th>
                                    <th scope="col">Alamat</th>
                                    <th scope="col">Status Akreditasi</th>
                                    <th scope="col">Tanggal Mulai Sertifikat</th>
                                    <th scope="col">Tanggal Akhir Sertifikat</th>
                                </tr>
                            </thead>
                            <tbody>
                                <div class="container mt-3">
                                    <div class="row">
                                        <?php foreach($akreditasi["data"] as $key => $value) { ?>
                                            <tr>
                                                <td><?php echo $value["nama_faskes"] ?></td>
                                                <td><?php echo $value["alamat"] ?></td>
                                                <td><?php echo $value["status_akreditasi"] ?></td>
                                                <td style="text-align: center"><?php echo date('d-m-Y',strtotime($value["tgl_mulai_sertifikat"])) ?></td>
                                                <td style="text-align: center"><?php echo date('d-m-Y',strtotime($value["tgl_akhir_sertifikat"])) ?></td>
                                            </tr>    
                                        <?php
                                        }
                                        ?>
                                    </div>
                                </div>
                            </tbody>
                        </table>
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


