<style type="text/css">
	input[type=text],
	input[type=file],
	select,
	textarea {
		width: 100%;
		padding: 8px;
		border: 1px solid #ccc;
		border-radius: 4px;
		resize: vertical;
	}

	label {
		padding: 8px 8px 8px 0;
		display: inline-block;
	}

	button {
		background-color: #61C3A2;
		color: white;
		padding: 12px 20px;
		border: none;
		border-radius: 4px;
		cursor: pointer;
		float: right;
	}

	button:hover {
		background-color: #61C3A2;
	}

	.row-1:after {
		content: "";
		display: table;
		clear: both;
	}

	.col-25 {
		float: left;
		width: 25%;
		margin-top: 6px;
	}

	.col-75 {
		float: left;
		width: 75%;
		margin-top: 6px;
	}

	.col-100 {
		width: 100%;
		margin-top: 6px;
	}

	#diveditor {
		padding-bottom: 8px;
	}

	@media screen and (max-width: 600px) {

		.col-25,
		.col-75,
		input[type=submit] {
			width: 100%;
			margin-top: 0;
		}

		label {
			padding: 8px 8px 0 0;
		}

		#diveditor {
			padding-bottom: 0;
		}
	}

	.error {
		color: #f00;
	}
</style>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.10.0/js/bootstrap-datepicker.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.10.0/css/bootstrap-datepicker.min.css" />

<!-- ##### Breadcrumb Area End ##### -->
<div class="mag-breadcrumb pb-3 pt-5">
	<div class="container">
		<div class="row">
			<div class="col-12">
				<nav aria-label="breadcrumb">
					<ol class="breadcrumb">
						<li class="breadcrumb-item"><a href="#"><i class="fa fa-home" aria-hidden="true"></i> Home</a></li>
						<li class="breadcrumb-item active" aria-current="page">Input Pengguna SIMGos</li>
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
		<!-- <form action="<?php //echo base_url('Inputpenggunasimgos/simpan') 
							?>" method="post" enctype="multipart/form-data"> -->
		<?= form_open('Inputpenggunasimgos/simpan') ?>
		<div class="row">
			<!-- Post Details Content Area -->
			<div class="col-12 col-sm-12">
				<div class="post-details-content bg-white mb-30 p-30 box-shadow">
					<h5><a href="<?php echo base_url('listsimgos'); ?>"><i class="fa fa-list"></i></a></h5>
					<?php if ($this->session->flashdata('success')): ?>
						<div class="alert alert-success alert-dismissible">
							<button type="button" class="close" data-dismiss="alert">&times;</button>
							<strong>Success!</strong> <?= $this->session->flashdata('success') ?>
						</div>
						<?php $this->session->unset_userdata('success'); ?>

					<?php endif; ?>

					<!-- Notifikasi Error -->
					<?php if ($this->session->flashdata('error')): ?>
						<div class="alert alert-danger alert-dismissible">
							<button type="button" class="close" data-dismiss="alert">&times;</button>
							<strong>Error!</strong> <?= $this->session->flashdata('error') ?>
						</div>
						<?php $this->session->unset_userdata('error'); ?>

					<?php endif; ?>

					<div style="color:red">
						<?php if (isset($errormessage)) {
							echo $errormessage['error'];
						}
						?>
					</div>
					<!-- Kode -->
					<div class="row-1">
						<div class="col-25">
							<label>Kode Fasyankes</label>
						</div>
						<div class="col-75">
							<input type="number" class="form-control" id="kode_rs" name="kode_rs" placeholder="" value="<?php echo set_value('kode_rs'); ?>">
							<?= form_error('kode_rs', '<small class="text-danger">', '</small>') ?>
						</div>
					</div>

					<!-- Tgl Operasional -->
					<div class="row-1">
						<div class="col-25">
							<label>Tanggal Operasional</label>
						</div>
						<div class="col-75">
							<input type="text" id="tgl_operasional" name="tgl_operasional" placeholder="dd-mm-yyyy" value="<?php echo set_value('tgl_operasional'); ?>">
							<?= form_error('tgl_operasional', '<small class="text-danger">', '</small>') ?>
						</div>
					</div>

					<!-- Nama -->
					<div class="row-1">
						<div class="col-25">
							<label>Nama Fasyankes</label>
						</div>
						<div class="col-75">
							<input type="text" id="nama_rs" name="nama_rs" placeholder="" value="<?php echo set_value('nama_rs'); ?>">
							<?= form_error('nama_rs', '<small class="text-danger">', '</small>') ?>
						</div>
					</div>

					<div class="row-1">
						<div class="col-25">
							<label>Provinsi</label>
						</div>
						<div class="col-75">
							<select name="prov" id="prov" class="form-select">
								<option value="" disabled selected>--pilih provinsi--</option>
								<?php foreach ($provinsi as $prov) { ?>
									<option value="<?= $prov->nama_provinsi ?>" id="<?= $prov->id_provinsi ?>"><?= $prov->nama_provinsi ?></option>
								<?php } ?>
							</select>
							<?= form_error('prov', '<small class="text-danger">', '</small>') ?>
						</div>
					</div>


					<div class="row-1">
						<div class="col-25">
							<label>Kab/Kota</label>
						</div>
						<div class="col-75">
							<select name="kab_kota" id="kab_kota" class="form-select"></select>
							<?= form_error('kab_kota', '<small class="text-danger">', '</small>') ?>
						</div>
					</div>

					<div class="row-1">
						<div class="col-25">
							<label>Jenis Fasyankes</label>
						</div>
						<div class="col-75">
							<select name="jenis_faskes" id="jenis_faskes" class="form-select">
								<option value="">--pilih jenis faskes--</option>
								<option value="RS">RS</option>
								<option value="Klinik">Klinik</option>
								<option value="TPMD">TPMD</option>
								<option value="TPMDG">TPMDG</option>
								<option value="Puskesmas">Puskesmas</option>
							</select>
							<?= form_error('jenis_faskes', '<small class="text-danger">', '</small>') ?>
						</div>
					</div>

					<div class="row-1">
						<div class="col-25">
							<label>Mengikuti Pelatihan</label>
						</div>
						<div class="col-75">
							<select name="ikut_pelatihan" id="ikut_pelatihan" class="form-select">
								<option value="">--pilih keikutsertaan--</option>
								<option value="Pernah">Pernah</option>
								<option value="Tidak Pernah">Tidak Pernah</option>
							</select>
							<?= form_error('ikut_pelatihan', '<small class="text-danger">', '</small>') ?>
						</div>
					</div>

					<div class="row-1">
						<div class="col-25">
							<label>Implementasi</label>
						</div>
						<div class="col-75">
							<select name="implementasi" id="implementasi" class="form-select">
								<option value="">--pilih jenis implementasi--</option>
								<option value="Tahap 1 - Instalasi">Tahap 1 - Instalasi</option>
								<option value="Tahap 2 - Mastering">Tahap 2 - Mastering</option>
								<option value="Tahap 3 - Uji Coba">Tahap 3 - Uji Coba</option>
								<option value="Tahap 4 - Implementasi & Bridgin">Tahap 4 - Implementasi & Bridgin</option>
							</select>
							<?= form_error('implementasi', '<small class="text-danger">', '</small>') ?>
						</div>
					</div>
				</div>
			</div>
		</div>
		<div class="row">
			<div class="col-sm-12">
				<button type="submit" class="btn mb-3">Simpan</button>
			</div>
		</div>
		<?= form_close() ?>
		<!-- </form> -->
	</div>
</section>

<script>
	function getKabupaten(id_prov) {
		fetch("<?= base_url('Inputpenggunasimgos/get_json_kabupaten/') ?>" + id_prov)
			.then((response) => response.json())
			.then((res) => {
				// Kosongkan dulu option yang lama
				$('#kab_kota').empty();

				// Tambahkan placeholder
				$('#kab_kota').append('<option value="">-- Pilih Kabupaten/Kota --</option>');

				// Simpan option sebagai string
				let optHTML = '';
				res.forEach((kab) => {
					optHTML += `<option value="${kab.nama_kota}">${kab.nama_kota}</option>`;
				});

				// Setelah selesai loop, baru sekali append semua option
				$('#kab_kota').append(optHTML);
			})
			.catch((error) => {
				console.error("Gagal mengambil kabupaten:", error);
			});
	}


	$(document).ready(function() {
		$("#prov").on("change", function() {
			id_prov = $(this).children(":selected").attr("id")
			getKabupaten(id_prov)
		});
	});
</script>