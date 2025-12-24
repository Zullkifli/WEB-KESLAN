<style type="text/css">
	.columnnamaapp{
		width: 17%;
	}
	.columnkategori{
		width: 17%;
	}
	.columntglposting{
		width: 17%;
	}
	.columntglupdate{
		width: 17%;
	}
	@media only screen and (max-width: 800px) {
		/* Force table to not be like tables anymore */
		#no-more-tables table,
		#no-more-tables thead,
		#no-more-tables tbody,
		#no-more-tables th,
		#no-more-tables td,
		#no-more-tables tr {
			display: block;
		}
		.columnjudul{
			width: 100%;
		}
		.columnkategori{
			width: 100%;
		}
		.columntglposting{
			width: 100%;
		}
		.columntglupdate{
			width: 100%;
		}
		/* Hide table headers (but not display: none;, for accessibility) */
		#no-more-tables thead tr {
			position: absolute;
			top: -9999px;
			left: -9999px;
		}
		#no-more-tables tr { border: 1px solid #ccc; }
		#no-more-tables td {
			/* Behave like a "row" */
			border: none;
			border-bottom: 1px solid #eee;
			position: relative;
			padding-left: 50%;
			white-space: normal;
			text-align:left;
		}
		#no-more-tables td:before {
			/* Now like a table header */
			position: absolute;
			/* Top/left values mimic padding */

			left: 6px;
			width: 45%;
			padding-right: 10px;
			white-space: nowrap;
			text-align:left;
			font-weight: bold;
		}
		/*
		Label the data
		*/
		#no-more-tables td:before { content: attr(data-title); }
	}
</style>

<!-- ##### Breadcrumb Area End ##### -->
<div class="mag-breadcrumb py-3">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="#"><i class="fa fa-home" aria-hidden="true"></i> Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">List Pengguna SIMGos</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>
<!-- ##### Breadcrumb Area End ##### -->

<!-- ##### Post Details Area Start ##### -->
<section class="post-details-area">
    <div class="container">
        <div class="row">
            <!-- Post Details Content Area -->
            <div class="col-12 col-xl-12">
            	<div class="post-details-content bg-white mb-30 p-30 box-shadow">
				<div class="mb-2 d-flex justify-content-between">
					<a href="<?php echo base_url('Inputpenggunasimgos') ?>"><i class="fa fa-plus"></i></a>
					<button type="button" class="btn mb-3" data-toggle="modal" data-target="#dashboardModal"><i class="fa fa-edit"></i> Update Dashboard</button>
				</div>

            		<div id="no-more-tables mt-3">
						<table class="col-sm-12 table table-bordered table-striped">
							<thead class="cf">
								<tr>
									<th class="columnno">No</th>
									<th class="columnkodefasyankes">Kode Fasyankes</th>
									<th class="columnnamafasyankes">Nama Fasyankes</th>
									<th class="columnprovinsi">Provinsi</th>
									<th class="columnkabupatenkota">Kabupaten/Kota</th>
									<th class="columntgloperasional">Tanggal Operasional</th>
									<th class="columnaksi">Asksi</th>
								</tr>
							</thead>
							<tbody>
								<?php
								foreach ($apps as $key => $value) {
									?>
									<tr>
										<td data-title="NO" class="columnnO"><?php echo $value['id'] ?></td>
										<td data-title="KODE FASYANKES" class="columnkodefasyankes"><?php echo $value['kode_rs'] ?></td>
										<td data-title="NAMA FASYANKES" class="columnnamafasyankes"><?php echo $value['nama_rs'] ?></td>
										<td data-title="PROVINSI" class="columnprovinsi"><?php echo $value['prov'] ?></i></a></td>
										<td data-title="KAB KOTA" class="columnkabupatenkota"><?php echo $value['kab_kota'] ?></td>
										<td data-title="TGL OPERASIONAL" class="columntgloperasional"><?php echo $value['tgl_operasional'] ?></td>
										<td data-title="AKSI" class="columnaksi"><a href="<?= base_url('Inputpenggunasimgos/hapus/' . $value['id']) ?>"><i class="fa fa-trash"></i></a></td>
									</tr>
									<?php
								} 
								?>
							</tbody>
						</table>
					</div>
					<div class="row">
                        <div class="col">
                            <?php echo $pagination; ?>
                        </div>
                    </div>
            	</div>
            </div>
		</div>
	</div>
</section>

<div class="modal fade" id="dashboardModal" tabindex="-1" role="dialog" aria-labelledby="dashboardModalLabel" aria-hidden="true">
  	<div class="modal-dialog modal-lg" role="document">
    	<div class="modal-content">
      		<div class="modal-header">
				<h5 class="modal-title" id="dashboardModalLabel">Update Data Dashboard</h5>
        		<button type="button" class="close" data-dismiss="modal" aria-label="Close">
          			<span aria-hidden="true">&times;</span>
        		</button>
      		</div>
			<!-- <form action="<?= base_url('Inputpenggunasimgos/update_dashboard') ?>" method="post"> -->
			<?= form_open('Inputpenggunasimgos/update_dashboard') ?>	
			<div class="modal-body">
					<h5>Monitoring SATU SEHAT Pengguna SIM GOS</h5>
					<div class="row-1">
						<div class="col-25">
							<label>Mendaftar SatuSehat</label>
						</div>
						<div class="col-75">
							<input type="number" class="form-control" id="mendaftar_satusehat" name="mendaftar_satusehat" value="<?php echo $dashboard->mendaftar_satusehat; ?>">
							<?php echo form_error('mendaftar_satusehat','<p class="error">', '</p>'); ?>
						</div>
					</div>

					<div class="row-1">
						<div class="col-25">
							<label>Terintegrasi SatuSehat</label>
						</div>
						<div class="col-75">
							<input type="number" class="form-control" id="terintegrasi_satusehat" name="terintegrasi_satusehat" value="<?php echo $dashboard->terintegrasi_satusehat; ?>">
							<?php echo form_error('terintegrasi_satusehat','<p class="error">', '</p>'); ?>
						</div>
					</div>

					<div class="row-1">
						<div class="col-25">
							<label>Terkoneksi SatuSehat</label>
						</div>
						<div class="col-75">
							<input type="number" class="form-control" id="terkoneksi_satusehat" name="terkoneksi_satusehat" value="<?php echo $dashboard->terkoneksi_satusehat; ?>">
							<?php echo form_error('terkoneksi_satusehat','<p class="error">', '</p>'); ?>
						</div>
					</div>

					<h5>Faskes Pendampingan SIM GOS</h5>
					<div class="row-1">
						<div class="col-25">
							<label>Instalasi</label>
						</div>
						<div class="col-75">
							<input type="number" class="form-control" id="instalasi" name="instalasi" value="<?php echo $dashboard->instalasi; ?>">
							<?php echo form_error('instalasi','<p class="error">', '</p>'); ?>
						</div>
					</div>

					<div class="row-1">
						<div class="col-25">
							<label>Mastering</label>
						</div>
						<div class="col-75">
							<input type="number" class="form-control" id="mastering" name="mastering" value="<?php echo $dashboard->mastering; ?>">
							<?php echo form_error('mastering','<p class="error">', '</p>'); ?>
						</div>
					</div>

					<div class="row-1">
						<div class="col-25">
							<label>Uji Coba</label>
						</div>
						<div class="col-75">
							<input type="number" class="form-control" id="ujicoba" name="ujicoba" value="<?php echo $dashboard->ujicoba; ?>">
							<?php echo form_error('ujicoba','<p class="error">', '</p>'); ?>
						</div>
					</div>

					<div class="row-1">
						<div class="col-25">
							<label>Implementasi dan Integrasi</label>
						</div>
						<div class="col-75">
							<input type="number" class="form-control" id="implementasidanintegrasi" name="implementasidanintegrasi" value="<?php echo $dashboard->implementasidanintegrasi; ?>">
							<?php echo form_error('implementasidanintegrasi','<p class="error">', '</p>'); ?>
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
					<button type="submit" class="btn">Simpan</button>
				</div>
				<?= form_close(); ?>
			<!-- </form> -->
    	</div>
  	</div>
</div>