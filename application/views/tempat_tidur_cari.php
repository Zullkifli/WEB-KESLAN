<style type="text/css">
	.table tr td .progress {
        margin-top: 5px
    }

    .progress-bar-danger {
        background-color: #dd4b39
    }

    .progress-xs {
        height: 7px
    }

    .bg-red {
        background-color: #dd4b39 !important;
        color: #fff
    }

    .badge {
        display: inline-block;
        min-width: 10px;
        padding: 3px 7px;
        font-size: 12px;
        font-weight: 700;
        line-height: 1;
        color: #fff;
        text-align: center;
        white-space: nowrap;
        vertical-align: middle;
        background-color: #777;
        border-radius: 10px
    }

    .progress-bar-yellow,.progress-bar-warning {
        background-color: #f39c12
    }

    .progress-bar-red {
    	background: #dd4b39;
    }

    .bg-yellow {
        background-color: #f39c12
    }

    .progress-bar-primary {
        background-color: #3c8dbc
    }

    .bg-light-blue {
        background-color: #3c8dbc
    }

    .progress-bar-success {
        background-color: #00a65a
    }

    .bg-green {
        background-color: #00a65a
    }
</style>
<div class="news-breadcrumb py-3">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="http://keslan.kemkes.go.id/app/siranap"><i class="fa fa-home" aria-hidden="true"></i> Siranap</a></li>
                        <li class="breadcrumb-item active" aria-current="page">
                        	<a href="<?php echo base_url('rumah_sakit') ?>">Rumah Sakit</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">Cari</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

<section>
	<div class="container">
		<div class="row">
		    <div class="col-md-10">
                <h3>
                    <span style="display: inline-block;">
                        <?php echo $rumahsakit['nama_rs'] ?>
                        <hr style="border: 1px solid #2CBFA4;margin-top: 0;margin-bottom: 0">
                        <hr style="border: 1px solid #D1D342;margin-top: 2px;margin-bottom: 0;">
                    </span>
                </h3>
                <div>
                    <i class="fa fa-hospital-o" aria-hidden="true"> <?php echo $rumahsakit['alamat'] ?> </i>
                </div>
                <div>
                    <i class="fa fa-phone" aria-hidden="true"> <?php echo $rumahsakit['telp'] ?></i>
                </div>
                <div>
                    <a href="<?php echo base_url('rumah_sakit/peta/').$rumahsakit['kode_rs']?>/<?php echo create_seo_title('peta '.$rumahsakit['nama_rs'])?>"><i class="fa fa-map-marker" aria-hidden="true"> Peta</i></a>
                </div>
                <div class="table-responsive-sm">
    		        <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th style="width:40%">Ruangan</th>
                                <th style="width:15%">Tempat Tidur</th>
                                <th style="width:10% ">Kosong</th>
                                <th style="width:10%"></th>
                                <th style="width:10%"></th>
                                <th>Tgl Update</th>
                            </tr>
                        </thead>
                        <tbody id="myTable">
                            <?php
                            foreach ($tempat_tidur as $key => $value) {
                            	?>
                            	<tr>
                            		<td><?php echo $value['tt'] ?></td>
                            		<td><?php echo $value['jumlah'] ?></td>
                            		<td><?php echo $value['kosong'] ?></td>
                            		<td>
                            			<?php
                                        // $jumlah_terisi = $value['total_TT'] - $value['jumlah_kosong'];
                                        $jumlah_terisi = $value['jumlah'] - $value['kosong'];
                                        if($jumlah_terisi == 0 && $value['jumlah'] == 0) {
                                            $persentase = 0;
                                            $warna = 'progress-bar progress-bar-success';
                                            $badge = 'badge bg-success';
                                        } else {
                                            $persentase=round($jumlah_terisi/$value['jumlah']*100,2);
                                            if ($persentase == 100 ) {
                                                $warna = 'progress-bar progress-bar-red';
                                                $badge = 'badge bg-red';
                                            }else if ($persentase >= 80 && $persentase < 100 ) {
                                                $warna = 'progress-bar progress-bar-yellow';
                                                $badge = 'badge bg-yellow';
                                            } else  if ($persentase < 80) {
                                                $warna = 'progress-bar progress-bar-success';
                                                $badge = 'badge bg-green';
                                            }    
                                        }
                            			$date_now = date("Y-m-d");
                            			$tgl_update = date_create($value['tgl_update']);
                            			$tgl_update = date_format($tgl_update,'Y-m-d');
                            			if ($tgl_update == $date_now) {
                            				$badge_tanggal_update = 'badge bg-green';
                            			} else {
                            				$badge_tanggal_update = 'badge bg-red';
                            			}

                            			?>
                            			<div class="progress progress-xs progress-striped active">
    	                                    <div class="<?php echo $warna; ?>" style="width: <?php echo $persentase.'%'; ?>"></div>
    	                                </div>
                            		</td>
                            		<td><span class="<?php echo $badge ?>"><?php echo $persentase.' %' ?></span></td>
                            		<td><span class="<?php echo $badge_tanggal_update ?>"><?php echo $value['tgl_update'] ?></span></td>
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
</section>
