<style type="text/css">
	.columnjudul{
		width: 30%;
	}
	.columnisiberita{
		width: 35%;
	}
	.columntglposting{
		width: 15%;
	}
	.columntglupdate{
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
<div class="mag-breadcrumb pb-3 pt-5">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="#"><i class="fa fa-home" aria-hidden="true"></i> Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">List Berita</li>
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
            		<h5><a href="<?php echo base_url('Inputberita') ?>"><i class="fa fa-plus"></i></a></h5>
            		<div id="no-more-tables">
						<?php 
							$id_aksess = $this->session->userdata('id_akses');
							echo $id_aksess;
						?>
						<table class="col-sm-12 table table-bordered table-striped">
							<thead class="cf">
								<tr>
									<th class="columnjudul">JUDUL</th>
									<th class="columnisiberita">ISI BERITA</th>
									<th class="columntglposting">TGL POSTING</th>
									<th class="columntglupdate">TGL UPDATE</th>
									<th class="columnaksi"></th>
								</tr>
							</thead>
							<tbody>
								<?php
								foreach ($berita as $key => $value) {
									?>
									<tr>
										<td data-title="JUDUL" class="columnjudul"><?php echo word_limiter(strip_tags($value['judul_berita'],5)) ?></td>
										<td data-title="ISI BERITA" class="columnisiberita"><?php echo word_limiter(strip_tags($value['isi_berita']), 7) ?></td>
										<td data-title="TGL POSTING" class="columntglposting"><?php echo $value['tanggal_posting'] ?></td>
										<td data-title="TGL UPDATE" class="columntglupdate"><?php echo $value['tanggal_update'] ?></i></a></td>
										<td data-title="AKSI" class="columnaksi"><a href="<?php echo base_url('ubahberita/cari/').$value['id_berita'] ?>"><i class="fa fa-edit"></i></a></td>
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


