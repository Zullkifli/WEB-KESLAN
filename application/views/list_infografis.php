<style type="text/css">
	.columnnama{
		width: 60%;
	}
	.columntglposting{
		width: 20%;
	}
	.columntglaksi{
		width: 20%;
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
<div class="mag-breadcrumb py-3 mt-3">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="#"><i class="fa fa-home" aria-hidden="true"></i> Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">List Infografis</li>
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
            		<h5><a href="<?php echo base_url('Inputinfografis') ?>"><i class="fa fa-plus"></i></a></h5>
            		<div id="no-more-tables">
						<table class="col-sm-12 table table-bordered table-striped">
							<thead class="cf">
								<tr>
									<th class="columnnama">NAMA</th>
									<th class="columntglposting">TGL POSTING</th>
									<th class="columnaksi"></th>
								</tr>
							</thead>
							<tbody>
								<?php
								foreach ($infografis as $key => $value) {
									?>
									<tr>
										<td data-title="NAMA" class="columnnama"><?php echo $value['nama'] ?></td>
										<td data-title="TGL POSTING" class="columntglposting"><?php echo $value['tanggal_posting'] ?></td>
										<td data-title="AKSI" class="columnaksi"><a href="<?php echo base_url('ubahinfografis/cari/').$value['no_infografis'] ?>"><i class="fa fa-edit"></i></a></td>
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


