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

<!-- ##### Breadcrumb Area End ##### -->
<div class="mag-breadcrumb py-3">
	<div class="container">
		<div class="row">
			<div class="col-12">
				<nav aria-label="breadcrumb">
					<ol class="breadcrumb">
						<li class="breadcrumb-item"><a href="#"><i class="fa fa-home" aria-hidden="true"></i> Home</a></li>
						<li class="breadcrumb-item active" aria-current="page">Rekap Artikel</li>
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
                        <form class="form-inline">
                            <div class="form-group">
                                <input type="date" class="form-control" name="startDate" value="<?= $this->input->get('startDate') ?>" required>
                            </div>
                            <div class="form-group ml-2">
                                <input type="date" class="form-control" name="endDate" value="<?= $this->input->get('endDate') ?>" required>
                            </div>
                            <button type="submit" class="btn btn-primary mb-2 ml-2">Filter</button>
                            <a href="<?= base_url('Rekapartikel') ?>" class="btn btn-danger mb-2 ml-2">Reset</a>
                            <?php
                                $exportUrl = base_url('Rekapartikel/export');
                                if($this->input->get('startDate')) {
                                    $exportUrl .= "?startDate=" . $this->input->get('startDate');
                                }
                                if($this->input->get('endDate')) {
                                    $exportUrl .= "&endDate=" . $this->input->get('endDate');
                                }
                            ?>
                            <a href="<?= $exportUrl ?>" class="btn btn-success mb-2 ml-4"><i class="fa fa-file-excel-o "></i> Export Excel</a>
                        </form>
					<div id="no-more-tables">

						<?php $id_aksess = $this->session->userdata('id_akses'); ?>
						<table class="col-sm-12 table table-bordered table-striped">
							<thead class="cf">
								<tr>
									<th>No.</th>
                                                                        <th class="columnjudul">Nama Satker</th>
									<th class="columnjudul">Jumlah Artikel Terpublish</th>
									<th class="columnisiartikel">Jumlah Artikel Terunggah</th>
									<th class="columntglposting"> Aksi </th>
								</tr>
							</thead>
							<tbody>
                               				 <?php if(count($artikel) > 0): ?>
								<?php
								foreach ($artikel as $item) {
									// var_dump($value);
								?>
									<tr>
                                        <td data-title="NO" class="columnno"><?= $startNumber ?></td>
                                        <td data-title="NAMA SATKER" class="columnnamasatker"><?= $item->nama_satker ?></td>
                                        <td data-title="JUMLAH ARTIKEL TERPUBLISH" class="columnjumlahartikelterpublish"><?= $item->total_artikel_aktif ?></td>
                                        <td data-title="JUMLAH ARTIKEL TERUNGGAH" class="columntotalunggah"><?= $item->total_unggah ?></td>
                                        <td data-title="AKSI" class="columnaksi">
                                            <a href="<?= base_url('lihatartikel') ?>" class="btn btn-info">Lihat Artikel</a>
                                        </td>
									</tr>
								<?php
                                $startNumber++;
								}
								?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" class="text-center">Data tidak ditemukan.</td>
                                    </tr>
                                <?php endif; ?>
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