<style type="text/css">
	.columnjudul {
		width: 30%;
	}

	.columnisiartikel {
		width: 35%;
	}

	.columntglposting {
		width: 15%;
	}

	.columntglupdate {
		width: 15%;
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

		.columnjudul {
			width: 100%;
		}

		.columnkategori {
			width: 100%;
		}

		.columntglposting {
			width: 100%;
		}

		.columntglupdate {
			width: 100%;
		}

		/* Hide table headers (but not display: none;, for accessibility) */
		#no-more-tables thead tr {
			position: absolute;
			top: -9999px;
			left: -9999px;
		}

		#no-more-tables tr {
			border: 1px solid #ccc;
		}

		#no-more-tables td {
			/* Behave like a "row" */
			border: none;
			border-bottom: 1px solid #eee;
			position: relative;
			padding-left: 50%;
			white-space: normal;
			text-align: left;
		}

		#no-more-tables td:before {
			/* Now like a table header */
			position: absolute;
			/* Top/left values mimic padding */

			left: 6px;
			width: 45%;
			padding-right: 10px;
			white-space: nowrap;
			text-align: left;
			font-weight: bold;
		}

		/*
		Label the data
		*/
		#no-more-tables td:before {
			content: attr(data-title);
		}
	}
</style>

<link rel="stylesheet" type="text/css" href="<?php echo base_url() ?>css/DataTables/DataTables-1.12.1/css/dataTables.bootstrap.min.css" />
<script type="text/javascript" src="<?php echo base_url() ?>css/DataTables/datatables.min.js"></script>


<!-- ##### Breadcrumb Area End ##### -->
<div class="mag-breadcrumb pb-3 pt-5">
	<div class="container">
		<div class="row">
			<div class="col-12">
				<nav aria-label="breadcrumb">
					<ol class="breadcrumb">
						<li class="breadcrumb-item"><a href="#"><i class="fa fa-home" aria-hidden="true"></i> Home</a></li>
						<li class="breadcrumb-item active" aria-current="page">List Artikel</li>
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
					<button type="button" style="margin-bottom: 10px;" class="btn btn-sm"><a href="<?php echo base_url('Inputartikel') ?>"><i class="fa fa-plus"></i>Buat Artikel Baru</a></button>
					<!-- <div id="no-more-tables"> -->

					<?php $id_aksess = $this->session->userdata('id_akses'); ?>
					<!-- <table class="col-sm-12 table table-bordered table-striped">
							<thead class="cf">
								<tr>
									<th class="columnjudul">JUDUL</th>
									<th class="columnisiartikel">ISI ARTIKEL</th>
									<th class="columntglposting">TGL POSTING</th>
									<th class="columntglupdate">TGL UPDATE</th>
									<th class="columnstatus">STATUS</th>
									<?php
									// if ($id_aksess == 1) {
									?>
									<th class="columnaksi"></th>
									<?php
									// }
									?>
								</tr>
							</thead>
							<tbody>
								<?php
								// foreach ($artikel as $key => $value) {
								// var_dump($value);
								?>
									<tr>
										<td data-title="JUDUL" class="columnjudul"><?php //echo word_limiter(strip_tags($value['judul_artikel'], 5)) 
																					?></td>
										<td data-title="ISI ARTIKEL" class="columnisiartikel"><?php //echo word_limiter(strip_tags($value['isi_artikel']), 7) 
																								?></td>
										<td data-title="TGL POSTING" class="columntglposting"><?php //echo $value['tanggal_posting'] 
																								?></td>
										<td data-title="TGL UPDATE" class="columntglupdate"><?php //echo $value['tanggal_update'] 
																							?></i></a></td>
										<td data-title="Status" class="columnstatus"><?php //echo $value['nama_status'] 
																						?></td>
										<?php
										// if ($id_aksess == 1) {
										?>
										<td data-title="AKSI" class="columnaksi"><a href="<?php //echo base_url('ubahartikel/cari/') . $value['id_artikel'] 
																							?>"><i class="fa fa-edit"></i></a></td>
										<?php
										// }
										?>
									</tr>
								<?php
								// }
								?>
							</tbody>
						</table> -->
					<!-- </div> -->
					<!-- <div class="row">
						<div class="col">
							<?php //echo $pagination; 
							?>
						</div>
					</div> -->

					<div id="no-more-tables">
						<table id="listartikel" class="table table-striped table-bordered" style="width:100%">
							<thead>
								<tr>
									<th>JUDUL</th>
									<th>ISI ARTIKEL</th>
									<th>TGL POSTING</th>
									<th>TGL UPDATE</th>
									<th>STATUS</th>
									<th></th>
								</tr>
							</thead>
							<tbody>
								<?php
								foreach ($artikel as $key => $value) {
								?>
									<tr>
										<td data-title="JUDUL" class="columnjudul">
											<?= word_limiter(strip_tags($value['judul_artikel']), 5) ?>
										</td>
										<td data-title="ISI ARTIKEL" class="columnisiartikel">
											<?= word_limiter(strip_tags($value['isi_artikel']), 7) ?>
										</td>
										<td data-title="TGL POSTING" class="columntglposting">
											<?= $value['tanggal_posting'] ?>
										</td>
										<td data-title="TGL UPDATE" class="columntglupdate">
											<?= $value['tanggal_update'] ?>
										</td>
										<td data-title="Status" class="columnstatus">
											<?= $value['nama_status'] ?>
										</td>
										<td data-title="AKSI" class="columnaksi">
											<a href="<?= base_url('ubahartikel/cari/') . urlencode($value['id_artikel']) ?>">
												<i class="fa fa-edit"></i>
											</a>
										</td>

									</tr>
								<?php
								}
								?>
							</tbody>
						</table>
					</div>
					<script>
						$(document).ready(function() {
							$('#listartikel').DataTable({
								scrollY: '300px',
								scrollCollapse: true,
								paging: true,

							});
						});
					</script>
					<?php //var_dump($artikel) 
					?>

				</div>
			</div>
		</div>
	</div>
</section>