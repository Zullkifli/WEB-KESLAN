<style type="text/css">
	.columnjudul{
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
<style>
    .dataTables_wrapper .dataTables_length select {
        padding: 10px;
    }

    .dataTables_length {
        margin-top: 20px;
    }
    .dataTables_filter input { 
        background: #fcfcfc;
        border-radius: 20px;
        padding-left: 10px;
        margin-top: 35px;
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

    .table-striped>tbody>tr:nth-child(odd)>td,
    tr.found{
        /* background-color: #F1EEC6; */
    }

    .dataTables_scroll {
        margin-bottom: 20px;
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
                        <li class="breadcrumb-item active" aria-current="page">List Unduhan</li>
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
            		<h5><a href="<?php echo base_url('Inputunduhan') ?>"><i class="fa fa-plus"></i> Tambah Data Unduhan</a></h5>
            		<div id="no-more-tables">
						<table id="tblUnduhan" class="table table-striped table-bordered mb-3" style="width:100%">
							<thead class="cf">
								<tr class="">
									<th class="text-center columnjudul">Nama Unduhan</th>
									<th class="text-center columnisiberita">Isi Unduhan</th>
									<th class="text-center columntglposting">Tgl Posting</th>
									<th class="text-center columntglupdate">Tgl Update</th>
									<th class="text-center columnaksi"></th>
								</tr>
							</thead>
							<tbody>
								<?php
								foreach ($unduhan as $key => $value) {
									?>
									<tr>
										<td data-title="JUDUL" class="columnjudul"><?php echo word_limiter(strip_tags($value['nama_unduhan']), 5) ?></td>
										<td data-title="ISI BERITA" class="columnisiberita"><?php echo word_limiter(strip_tags($value['isi_unduhan']), 7) ?></td>
										<td data-title="TGL POSTING" class="columntglposting"><?php echo $value['tanggal_posting'] ?></td>
										<td data-title="TGL UPDATE" class="columntglupdate"><?php echo $value['tanggal_update'] ?></i></a></td>
										<!--<td data-title="AKSI" class="columnaksi"><a href="ubahunduhan/cari/<?php echo $value['id_unduhan'] ?>"><i class="fa fa-edit"></i></a></td>-->
										<td data-title="AKSI" class="columnaksi"><a href="<?php echo base_url('ubahunduhan/cari/') . $value['id_unduhan'] ?>"><i class="fa fa-edit"></i></a></td>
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
</section>
<script type="text/javascript">
	$(document).ready(function() {
		$('#tblUnduhan').DataTable({
			scrollY: '500px',
			scrollCollapse: true,
			paging: true,
			responsive: true,
			order: [2, 'desc']
		});
	});
</script>