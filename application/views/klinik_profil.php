<link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/dataTables.bootstrap4.min.css">

<script>
    var base_url = "http://192.168.50.142/webbuk/"
</script>
<script src="http://192.168.50.142/webbuk/js/klinikScript.js"></script>

<style>
    .dataTables_filter input {
        background: #fcfcfc;
        border-radius: 20px;
        padding-left: 10px;
        height: 35px;
        font-size: 14px;
        box-shadow: 0 0 3px #ccc, 0 10px 15px #ebebeb inset;
    }

    .dataTables_length select {
        background: #fcfcfc;
        border-radius: 20px;
        padding: 0 10px 0 10px;
        font-size: 14px;
        box-shadow: 0 0 3px #ccc, 0 10px 15px #ebebeb inset;
    }

    /* .table-striped>tbody>tr:nth-child(odd)>td,
    tr.found{
        background-color: #F1EEC6;
    } */
</style>

<div class="news-breadcrumb py-3">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo base_url('') ?>"><i class="fa fa-home" aria-hidden="true"></i> Beranda</a></li>
                        <li class="breadcrumb-item"><a href="<?php echo base_url('klinik') ?>">Klinik</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Profile Klinik</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

<div class="container pb-3">
    <div class="row">
        <div class="col-md-12">
            <?php
            if ($klinik["data"] != null) {
            ?>
                <h4 class="mb-0" style="line-height: 20px;">
                    <?php echo $klinik["data"]["nama"] ?>

                </h4>
                <h4 class="mt-2" style="border-bottom:2px solid #D3D3D3"></h4>
            <?php
            } else {
            ?>
                <h4><?php echo "data not found" ?></h4>
            <?php
            }
            ?>
        </div>
    </div>
    <div class="row">
        <div class="col-md-12">
            <i class="fa fa-object-group" aria-hidden="true"></i>
            Jenis Klinik :
            <font class="text-info"><?= htmlspecialchars($klinik["data"]["jenisKlinik"], ENT_QUOTES, 'UTF-8') ?></font>
            <br />

            <i class="fa fa-hospital-o" aria-hidden="true"></i>
            Jenis Perawatan :
            <font class="text-info"><?= htmlspecialchars($klinik["data"]["jenisPerawatan"], ENT_QUOTES, 'UTF-8') ?></font>
            <br />

            <i class="fa fa-road" aria-hidden="true"></i>
            Alamat :
            <font class="text-info"><?= htmlspecialchars($klinik["data"]["alamat"], ENT_QUOTES, 'UTF-8') ?></font>
            <br />

            <i class="fa fa-phone" aria-hidden="true"></i>
            Telp. :
            <!-- <font class="text-info"><?= htmlspecialchars($klinik["data"]["noTelp"], ENT_QUOTES, 'UTF-8') ?></font> -->
            <br />

            <i class="fa fa-globe" aria-hidden="true"></i>
            Provinsi :
            <font class="text-info"><?= htmlspecialchars($klinik["data"]["provinsiNama"], ENT_QUOTES, 'UTF-8') ?></font>
            <br />

            <i class="fa fa-globe" aria-hidden="true"></i>
            Kab/Kota :
            <font class="text-info"><?= htmlspecialchars($klinik["data"]["kabKotaNama"], ENT_QUOTES, 'UTF-8') ?></font>
        </div>

    </div>

    <div class="row mt-3">
        <div class="col-md-12">
            <h5 class="mb-1">
                <button class="btn" style="border: 1px solid #B2B2B2;background-color:#B2B2B2;" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                    <i class="fa fa-list" aria-hidden="true"></i> Pelayanan
                </button>
            </h5>
            <div id="accordionOne">
                <div class="card">
                    <div id="collapseOne" class="collapse" aria-labelledby="headingOne" data-parent="#accordionOne">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <table id="tablePelayanan" class="table table-sm table-striped" style="width:100%">
                                        <thead>
                                            <tr>
                                                <th>Nama Pelayanan</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            if ($ketersediaanPelayanan["data"] == null) {
                                            ?>
                                                <div>
                                                    <h3>Data Pelayanan tidak ditemukan</h3>
                                                </div>
                                                <?php
                                            } elseif ($ketersediaanPelayanan["data"] != null) {
                                                foreach ($ketersediaanPelayanan["data"] as $key => $value) {
                                                ?>
                                                    <tr>
                                                        <td>
                                                            <?= htmlspecialchars($value["nama"], ENT_QUOTES, 'UTF-8') ?>
                                                        </td>
                                                    </tr>
                                            <?php
                                                }
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- <div class="row mt-3">
        <div class="col-md-12">
            <h5 class="mb-1">
                <button style="border: 1px solid #B2B2B2;background-color:#B2B2B2;" class="btn" data-toggle="collapse" data-target="#collapseThree" aria-expanded="true" aria-controls="collapseThree">
                    <i class="fa fa-stethoscope" aria-hidden="true"></i> Alat Kesehatan
                </button>
            </h5>
            <div id="accordionThree">
                <div class="card">
                    <div id="collapseThree" class="collapse" aria-labelledby="headingOne" data-parent="#accordionThree">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <table id="tableAlkes" class="table table-sm table-striped" style="width:100%">
                                        <thead>
                                            <tr>
                                                <th>Sarpras Klinik</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        <?php
                                        // if ($ketersediaanAlkes["data"] == null) {
                                        ?>
                                            <div>
                                                <h3>Data Alat Kesehatan tidak ditemukan</h3>
                                            </div>
                                            <?php
                                            // } elseif ($ketersediaanAlkes["data"] != null) {
                                            //     foreach ($ketersediaanAlkes["data"] as $key => $value) {
                                            ?>
                                                <tr>
                                                    <td>
                                                        <?php //echo $value["sarpras_alkes"] 
                                                        ?>
                                                    </td>
                                                </tr>
                                                <?php
                                                //     }
                                                // }
                                                ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-3">
        <div class="col-md-12">
            <h5 class="mb-1">
                <button style="border: 1px solid #B2B2B2;background-color:#B2B2B2;" class="btn" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="true" aria-controls="collapseTwo">
                    <i class="fa fa-user-md" aria-hidden="true"></i> Tenaga Kesehatan
                </button>
            </h5>
            <div id="accordionTwo">
                <div class="card">
                    <div id="collapseTwo" class="collapse" aria-labelledby="headingOne" data-parent="#accordionTwo">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <table id="tableNakes" class="table table-sm table-striped" style="width:100%">
                                        <thead>
                                            <tr>
                                                <th>
                                                    Jenis Nakes
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            // if ($ketersediaanNakes["data"] == null) {
                                            ?>
                                                <div>
                                                    <h3>Data Tenaga Kesehatan tidak ditemukan</h3>
                                                </div>
                                                <?php
                                                // } elseif ($ketersediaanNakes["data"] != null) {
                                                //     $newArrayNakes = array_filter($ketersediaanNakes["data"], function ($var) {
                                                //         return (substr($var["sdm"], 0, 6) == 'Dokter' || substr($var["sdm"], 0, 6) == 'Bidan');
                                                //     });
                                                //     foreach ($newArrayNakes as $key => $value) {
                                                ?>
                                                    <tr>
                                                        <td>
                                                            <?php //echo $value["sdm"] 
                                                            ?>
                                                        </td>
                                                    </tr>
                                                    <?php
                                                    //     }
                                                    // }
                                                    ?>
                                        </tbody>
                                    </table>
                                </div>
                                
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> -->

    <div class="row mt-3">
        <div class="col-md-12">
            <h5 class="mb-1">
                <a class="btn" href="<?php echo "https://maps.google.com/?q=" . $klinik["data"]["latitude"] . "," . $klinik["data"]["longitude"] ?>" target="_blank" role="button" style="border: 1px solid #B2B2B2;background-color:#B2B2B2;padding-top:3px;padding-bottom:3px">
                    <i class="fa fa-location-arrow" aria-hidden="true"></i> Lokasi
                </a>
            </h5>
        </div>
    </div>
</div>

<script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap4.min.js"></script>

<script>
    $(document).ready(function() {
        $('#tablePelayanan').DataTable({
            "language": {
                "search": "Search:"
            }
        });
        $('#tableNakes').DataTable();
        $('#tableAlkes').DataTable();
    });
</script>