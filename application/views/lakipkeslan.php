<!-- <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css"> -->
<!-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script> -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

<!-- CSS Kustom -->
<style>
    body {
        background-color: #fffff0;
    }
    /* .folder-icon {
        color: #10DCEC;
    }
    .breadcrumb-item a {
        color: #10DCEC;
    } */
</style>

<div class="news-breadcrumb py-3">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item style: color;black"><a href="<?php echo base_url('') ?>"><i class="fa fa-home" aria-hidden="true"></i> Beranda</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Laporan</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

<div class="container">
    <div class="row">
        <div class="col-md-12">
            <h3 class="mt-4">LAPORAN KINERJA</h3>
            
            <div class="accordion" id="accordionExample">
                <?php foreach($lakipkeslan["data"] as $i => $value_i): ?>
                    <div class="card">
                        <div class="card-header" id="heading<?php echo $i ?>">
                            <h2 class="mb-0">
                                <button class="btn btn-link" type="button" data-toggle="collapse" data-target="#collapse<?php echo $i ?>" aria-expanded="true" aria-controls="collapse<?php echo $i ?>">
                                    <i class="fa fa-folder-open folder-icon" aria-hidden="true"></i> <?php echo $value_i['satker'] ?>
                                </button>
                            </h2>
                        </div>
                        <div id="collapse<?php echo $i ?>" class="collapse show" aria-labelledby="heading<?php echo $i ?>" data-parent="#accordionExample">
                            <div class="card-body">
                                <div class="accordion" id="accordion<?php echo $i ?>">
                                    <?php foreach($value_i["lakipkeslan"] as $j => $value_j): ?>
                                        <div class="card">
                                            <div class="card-header" id="heading<?php echo $i ?>-<?php echo $j ?>">
                                                <h2 class="mb-0">
                                                    <button class="btn btn-link" type="button" data-toggle="collapse" data-target="#collapse<?php echo $i ?>-<?php echo $j ?>" aria-expanded="true" aria-controls="collapse<?php echo $i ?>-<?php echo $j ?>">
                                                        <i class="fa fa-folder-open folder-icon" aria-hidden="true"></i> <?php echo $value_j["tahun"] ?>
                                                    </button>
                                                </h2>
                                            </div>
                                            <div id="collapse<?php echo $i ?>-<?php echo $j ?>" class="collapse show" aria-labelledby="heading<?php echo $i ?>-<?php echo $j ?>" data-parent="#accordion<?php echo $i ?>">
                                                <div class="card-body">
                                                    <ul>
                                                        <?php foreach($value_j["berkas"] as $k => $value_k): ?>
                                                            <li>
                                                                <i class="fa fa-file" aria-hidden="true"></i> <a href="<?php echo base_url($value_k["link_berkas"]) ?>" target="_blank" style="text-decoration:none;color:black"><?php echo $value_k["nama_berkas"] ?></a>
                                                            </li>
                                                        <?php endforeach; ?>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>
