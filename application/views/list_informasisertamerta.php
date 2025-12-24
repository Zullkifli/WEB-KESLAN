<style type="text/css">
	.columnjudul{
		width: 40%;
	}

	.columntglposting{
		width: 20%;
	}

	.columntglupdate{
		width: 20%;
	}
	
    .columnstatus{
		width: 10%;
	}
	
    .columnaksi{
		width: 10%;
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
		.columntglposting{
			width: 100%;
		}
		.columntglupdate{
			width: 100%;
		}
		.columnstatus{
			width: 100%;
		}
		.columnaksi{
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

<!-- ##### Breadcrumb Area Start ##### -->
<div class="mag-breadcrumb pb-3 pt-5">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="#"><i class="fa fa-home" aria-hidden="true"></i> Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">List Informasi Serta Merta</li>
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
            <div class="col-12 col-xl-12">
            	<div class="post-details-content bg-white mb-30 p-30 box-shadow">
            		<h5><a href="<?php echo base_url('Informasisertamerta/tambah') ?>"><i class="fa fa-plus"></i> Tambah Informasi Serta Merta</a></h5>
            		<div id="no-more-tables">
						<table id="tblInfoSertaMerta" class="table table-striped table-bordered mb-3" style="width:100%">
							<thead class="cf">
								<tr class="">
									<th class="align-middle text-center columnjudul">Nama Informasi</th>
									<th class="align-middle text-center columntglposting">Tgl Posting</th>
									<th class="align-middle text-center columntglupdate">Tgl Update</th>
									<th class="align-middle text-center columnstatus">Status</th>
									<th class="align-middle text-center columnaksi"></th>
								</tr>
							</thead>
							<tbody>
								<?php
								foreach ($informasi as $key => $value) {
									?>
									<tr>
										<td data-title="" class="columnjudul align-middle"><?php echo $value['nama'] ?></i></a></td>
										<td data-title="" class="columntglposting align-middle text-center"><?php echo $value['created_at'] ?></i></a></td>
										<td data-title="" class="columntglupdate align-middle text-center"><?php echo $value['modified_at'] ?></i></a></td>
										<td data-title="" class="columnstatus align-middle text-center">
											<?php 
												if ($value['status_id'] == 1) {
													echo 'Publikasi';
												} else if ($value['status_id'] == 2) {
													echo 'Tunda';
												} else if ($value['status_id'] == 3) {
													echo 'Unpublish';
												}
											?>
										</td>
										<td data-title="AKSI" class="columnaksi align-middle text-center"><a href="<?php echo base_url('Informasisertamerta/edit/') . $value['id'] ?>"><i class="fa fa-edit"></i></a></td>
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
		$('#tblInfoSertaMerta').DataTable({
			scrollY: '500px',
			scrollCollapse: true,
			paging: true,
			responsive: true,
			order: [1, 'desc']
		});
	});
</script>