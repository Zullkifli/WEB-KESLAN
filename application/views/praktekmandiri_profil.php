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

<div class="news-breadcrumb pb-3 pt-5">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo base_url('') ?>"><i class="fa fa-home" aria-hidden="true"></i> Beranda</a></li>
                        <li class="breadcrumb-item"><a href="<?php echo base_url('praktekmandiri') ?>">Praktek Mandiri</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Profile Praktek Mandiri</li>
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
            if ($praktekMandiri["data"] != null) {
                ?>
                <h4 class="mb-0" style="line-height: 20px;">
                    <?php echo $praktekMandiri["data"]["nama"] ?>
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
            Kategori: <font class="text-info"><?php echo $praktekMandiri["data"]["kategori"] ?></font>
            <br>
            <i class="fa fa-road" aria-hidden="true"></i>
            Alamat :
            <font class="text-info"><?php echo $praktekMandiri["data"]["alamat"] ?></font>
            <br />
            <i class="fa fa-phone" aria-hidden="true"></i>
            Telp. :
            <!-- <font class="text-info"><?php echo $praktekMandiri["data"]["noTelp"] ?></font> -->
            <br />
            <i class="fa fa-globe" aria-hidden="true"></i>
            Provinsi :
            <font class="text-info"><?php echo $praktekMandiri["data"]["provinsiNama"] ?></font>
            <br />
            <i class="fa fa-globe" aria-hidden="true"></i>
            Kab/Kota :
            <font class="text-info"><?php echo $praktekMandiri["data"]["kabKotaNama"] ?></font>
        </div>
    </div>
    
    <div class="row mt-3">
        <div class="col-md-12">
            <h5 class="mb-1">
                <button class="btn" style="border: 1px solid #B2B2B2;background-color:#B2B2B2;" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                    <i class="fa fa-calendar" aria-hidden="true"></i> Jadwal Praktek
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
                                                <th>Hari</th>
                                                <th>Pagi</th>
                                                <th>Sore</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>Senin</td>
                                                <td><?php echo $praktekMandiri["data"]["jamPraktikSeninPagi"] ?></td>
                                                <td><?php echo $praktekMandiri["data"]["jamPraktikSeninSore"] ?></td>
                                            </tr>
                                            <tr>
                                                <td>Selasa</td>
                                                <td><?php echo $praktekMandiri["data"]["jamPraktikSelasaPagi"] ?></td>
                                                <td><?php echo $praktekMandiri["data"]["jamPraktikSelasaSore"] ?></td>
                                            </tr>
                                            <tr>
                                                <td>Rabu</td>
                                                <td><?php echo $praktekMandiri["data"]["jamPraktikRabuPagi"] ?></td>
                                                <td><?php echo $praktekMandiri["data"]["jamPraktikRabuSore"] ?></td>
                                            </tr>
                                            <tr>
                                                <td>Kamis</td>
                                                <td><?php echo $praktekMandiri["data"]["jamPraktikKamisPagi"] ?></td>
                                                <td><?php echo $praktekMandiri["data"]["jamPraktikKamisSore"] ?></td>
                                            </tr>
                                            <tr>
                                                <td>Jum'at</td>
                                                <td><?php echo $praktekMandiri["data"]["jamPraktikJumatPagi"] ?></td>
                                                <td><?php echo $praktekMandiri["data"]["jamPraktikJumatSore"] ?></td>
                                            </tr>
                                            <tr>
                                                <td>Sabtu</td>
                                                <td><?php echo $praktekMandiri["data"]["jamPraktikSabtuPagi"] ?></td>
                                                <td><?php echo $praktekMandiri["data"]["jamPraktikSabtuSore"] ?></td>
                                            </tr>
                                            <tr>
                                                <td>Minggu</td>
                                                <td><?php echo $praktekMandiri["data"]["jamPraktikMingguPagi"] ?></td>
                                                <td><?php echo $praktekMandiri["data"]["jamPraktikMingguSore"] ?></td>
                                            </tr>
                                            <?php
                                            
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
                <a class="btn" href="<?php echo "https://maps.google.com/?q=" . $praktekMandiri["data"]["latitude"] . "," . $praktekMandiri["data"]["longitude"] ?>" target="_blank" role="button" style="border: 1px solid #B2B2B2;background-color:#B2B2B2;padding-top:3px;padding-bottom:3px">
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
            },
            "ordering": false
        });
        $('#tableNakes').DataTable();
        $('#tableAlkes').DataTable();
    });
</script>