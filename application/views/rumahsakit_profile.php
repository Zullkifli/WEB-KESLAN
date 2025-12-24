<link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/dataTables.bootstrap4.min.css">

<script>
    var base_url = "http://192.168.50.142/webbuk/"
</script>
<script src="http://192.168.50.142/webbuk/js/hospitalScript.js"></script>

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

    .foto .owl-dots {
        position: absolute;
        top: 90%;
        left: 25%;
        right: 25%;
    }
    .foto .owl-dot span{
        margin-left: 0px !important;
        background-color: chocolate !important;
    }

    .foto .owl-dot.active span {
        width: 30px !important;
        background-color: cadetblue !important;
    }

    .foto .owl-dot:hover span{
        background-color: cadetblue !important;
    }

    .foto .owl-prev {
        position: absolute;
        top: 45%;
        font-size: 1.5rem !important;
        left: 10px;
        background-color: cadetblue !important;
        border-radius: 15px !important;
    }

    .foto .owl-next {
        position: absolute;
        top: 45%;
        font-size: 1.5rem !important;
        right: 10px;
        background-color: cadetblue !important;
        border-radius: 15px !important;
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
                        <li class="breadcrumb-item"><a href="<?php echo base_url('rumahsakit') ?>">Rumah Sakit</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Profile Rumah Sakit</li>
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
            if ($rumahSakit["data"] != null) {
                ?>
                <h4 class="mb-0" style="line-height: 20px;">
                    <?php echo $rumahSakit["data"]["nama"] ?>
                    <br />
                    <small>
                        <font class="small">
                            <i class="fa fa-road" aria-hidden="true"></i> <?php echo $rumahSakit["data"]["alamat"] ?>
                        </font>
                    </small>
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
        <div class="col-md-7">
            <div class="foto owl-carousel owl-theme">
                <?php
                if (count($rumahSakit["data"]["gambar"]) > 0 ) {
                    foreach ($rumahSakit["data"]["gambar"] as $key => $value) {
                        if ($value['urlFoto'] != null) {
                            ?>
                            <img class="rounded img-fluid img-thumbnail" src="<?php echo $value['urlFoto'] ?>"
                            style="width: 100%;max-height:300px"
                            alt="Gambar Tidak Ada"
                            >
                            <?php
                        }
                    }
                } else if (count($rumahSakit["data"]["gambar"]) == 0) {
                    ?>
                    <img class="rounded img-fluid img-thumbnail" src=""
                    style="width: 100%;max-height:300px"
                    alt="Tidak Ada Foto Rumah Sakit"
                    >
                    <?php
                }
                ?>
            </div>
        </div>
        <div class="col-md-5">
            <i class="fa fa-object-group" aria-hidden="true"></i>
            Jenis :
            <font class="text-info"><?php echo $rumahSakit["data"]["jenis"] ?></font>
            <br />
            <i class="fa fa-hospital-o" aria-hidden="true"></i>
            Kelas :
            <font class="text-info"><?php echo $rumahSakit["data"]["kelas"] ?></font>
            <br />
            <i class="fa fa-university" aria-hidden="true"></i>
            Kepemilikan :
            <font class="text-info"><?php echo $rumahSakit["data"]["kepemilikan"] ?></font>
            <br />
            <i class="fa fa-user" aria-hidden="true"></i>
            Direktur :
            <font class="text-info"><?php echo $rumahSakit["data"]["direktur"] ?></font>
            <br />
            <i class="fa fa-phone" aria-hidden="true"></i>
            Telp. :
            <!-- <font class="text-info"><?php echo $rumahSakit["data"]["telepon"] ?></font> -->
            <br />
            <i class="fa fa-globe" aria-hidden="true"></i>
            Provinsi :
            <font class="text-info"><?php echo $rumahSakit["data"]["provinsiNama"] ?></font>
            <br />
            <i class="fa fa-globe" aria-hidden="true"></i>
            Kab/Kota :
            <font class="text-info"><?php echo $rumahSakit["data"]["kabKotaNama"] ?></font>
        </div>
    </div>

    <?php
    // var_dump($rumahSakitPelayanan['data']);
    ?>
    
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
                                            foreach ($rumahSakitPelayanan["data"] as $key => $value) {
                                                ?>
                                                <tr>
                                                    <td>
                                                        <?php echo $value["pelayananNama"] ?>
                                                    </td>
                                                </tr>
                                                <?php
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
                                                <th>Nama Alat Kesehatan</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                         if (isset($ketersediaanAlkes) && !empty($ketersediaanAlkes['data'])){
                                                ?>
                                                <div>
                                                    <h3>Data Alat Kesehatan tidak ditemukan</h3>
                                                </div>
                                                <?php
                                            } elseif (isset($ketersediaanAlkes['data']) && $ketersediaanAlkes['data'] != null) {
                                                $result = array_reduce($ketersediaanAlkes["data"], function($carry, $item){
                                                    if(!isset($carry[$item['alkes_code']])) {
                                                        $carry[$item['alkes_code']] = [
                                                            'nama'=>$item['nama'],
                                                            'jumlah'=>$item['jumlah']
                                                        ];
                                                    } else {
                                                        $carry[$item['alkes_code']]['jumlah'] += $item['jumlah'];
                                                    }
                                                    return $carry;
                                                });

                                                $newArrayResult = array_filter($result, function($var) {
                                                    return (
                                                        strtolower(substr($var["nama"], 0, 3))== 'ecg' || 
                                                        strtolower(substr($var["nama"], 0, 3)) == 'ekg' ||
                                                        strtolower(substr($var["nama"], 0, 3)) == 'mri' ||
                                                        strtolower(substr($var["nama"], 0, 7)) == 'ct-scan'
                                                    ) ;
                                                });
    
                                                foreach ($newArrayResult as $key => $value) {
                                                    ?>
                                                    <tr>
                                                        <td>
                                                            <?php echo $value["nama"] ?>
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
                                   if (isset($ketersediaanNakes) && !empty($ketersediaanNakes["data"])) {
    $newArrayNakes = array_filter($ketersediaanNakes["data"], function($var) {
        return (substr($var["jenis_nakes_nama"], 0, 6) == 'Dokter');
    });

    foreach ($newArrayNakes as $key => $value) {
        ?>
        <tr>
            <td>
                <?php echo htmlspecialchars($value["jenis_nakes_nama"], ENT_QUOTES, 'UTF-8'); ?>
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
    </div> -->
    
    <div class="row mt-3">
        <div class="col-md-12">
            <h5 class="mb-1">
                <a class="btn" href="<?php echo "https://keslan.kemkes.go.id/app/siranap/tempat_tidur?kode_rs=" . $rumahSakit["data"]["kode"]."&jenis=2" ?>" target="_blank" role="button" style="border: 1px solid #B2B2B2;background-color:#B2B2B2;padding-top:3px;padding-bottom:3px">
                    <i class="fa fa-bed" aria-hidden="true"></i> Ketersediaan Tempat Tidur
                </a>
            </h5>
        </div>
    </div>

    <div class="row mt-3">
        <div class="col-md-12">
            <h5 class="mb-1">
                <a class="btn" href="<?php echo "https://maps.google.com/?q=" . $rumahSakit["data"]["latitude"] . "," . $rumahSakit["data"]["longitude"] ?>" target="_blank" role="button" style="border: 1px solid #B2B2B2;background-color:#B2B2B2;padding-top:3px;padding-bottom:3px">
                    <i class="fa fa-location-arrow" aria-hidden="true"></i> Lokasi
                </a>
            </h5>
        </div>
    </div>
</div>

<script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap4.min.js"></script>

<script>
    $(document).ready(function () {
        $('#tablePelayanan').DataTable({
            "language": {
                "search": "Search:"
            }
        });
        $('#tableNakes').DataTable();
        $('#tableAlkes').DataTable();

        $(".foto").owlCarousel({
            margin: 10,
            dots:false,
            autoplay: true,
            autoplayTimeout: 5000,
            responsiveClass:true,
            loop: true,
            responsive: {
                0: {
                    items: 1,
                    nav: false,
                    dots: false
                },
                600: {
                    items: 1,
                    nav: true,
                    navText: ["<i class='fa fa-arrow-left'></i>", "<i class='fa fa-arrow-right'></i>"],
                    dots: true
                },
                1000: {
                    items: 1,
                    nav: true,
                    navText: ["<i class='fa fa-arrow-left'></i>", "<i class='fa fa-arrow-right'></i>"],
                    dots: true,
                }
            }
        })
    });
</script>
