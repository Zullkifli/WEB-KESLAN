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

	input[type=submit] {
		background-color: #4CAF50;
		color: white;
		padding: 12px 20px;
		border: none;
		border-radius: 4px;
		cursor: pointer;
		float: right;
	}

	input[type=submit]:hover {
		background-color: #45a049;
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

<script type="text/javascript">
	$(function() {
		$('#satker').select2();
		var select2 = $('#satker').select2();
		select2.data('select2').$selection.css('height', '36px');
		select2.data('select2').$selection.css('width', '100%');
		select2.data('select2').$selection.css('padding-top', '3px');
	});
</script>

<!-- ##### Breadcrumb Area End ##### -->
<div class="mag-breadcrumb py-3">
	<div class="container">
		<div class="row">
			<div class="col-12">
				<nav aria-label="breadcrumb">
					<ol class="breadcrumb">
						<li class="breadcrumb-item"><a href="#"><i class="fa fa-home" aria-hidden="true"></i> Home</a></li>
						<li class="breadcrumb-item active" aria-current="page">Ubah Artikel</li>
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
			<div class="col-12 col-md-10">
				<div class="post-details-content bg-white mb-30 p-30 box-shadow">
					<h5><a href="<?php echo base_url('listartikel'); ?>"><i class="fa fa-list"></i></a></h5>
					<?php if ($this->session->flashdata('pesan')): ?>
						<div class="alert alert-success alert-dismissible">
							<a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
							<strong>Success!</strong> <?= $this->session->flashdata('pesan') ?>
						</div>
						<?php $this->session->unset_userdata('pesan'); ?>
					<?php endif; ?>

					<?php if ($this->session->flashdata('error')): ?>
						<div class="alert alert-danger alert-dismissible">
							<a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
							<strong>Gagal!</strong> <?= $this->session->flashdata('error') ?>
						</div>
						<?php $this->session->unset_userdata('error'); ?>
					<?php endif; ?>

					<?php if (isset($errormessage['error'])): ?>
						<div class="alert alert-danger alert-dismissible">
							<a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
							<strong>Upload Gagal!</strong> <?= $errormessage['error'] ?>
						</div>
					<?php endif; ?>
					<?php $id_aksess = $this->session->userdata('id_akses'); ?>
					<?= form_open_multipart('ubahartikel/ubah/' . $id_aksess); ?>
						<div class="row-1">
							<div class="col-25">
								<label>Judul artikel</label>
							</div>
							<div class="col-75">
								<input type="hidden" name="idartikel" value="<?php echo $detailartikel->id_artikel ?>">
								<input type="text" id="judulartikel" name="judulartikel" placeholder="" value="<?php echo $detailartikel->judul_artikel ?>">
								<?php echo form_error('judulartikel', '<p class="error">', '</p>'); ?>
							</div>
						</div>
						<div class="row-1">
							<div class="col-25">
								<label for="fname">Isi Artikel</label>
							</div>
							<div class="col-75">
								<div id="diveditor">
									<textarea id="edtr" name="editor" cols="30" rows="10" class="ckeditor"><?php echo $detailartikel->isi_artikel ?></textarea>
									<?php echo form_error('editor', '<p class="error">', '</p>'); ?>
								</div>
							</div>
						</div>
						<div class="row-1">
							<div class="col-25">
								<label>Penulis</label>
							</div>
							<div class="col-75">
								<input type="text" id="penulisartikel" name="penulisartikel" placeholder="" value="<?php echo $detailartikel->penulis ?>">
								<?php echo form_error('penulisartikel', '<p class="error">', '</p>'); ?>
							</div>
						</div>

						<?php
						if ($id_aksess == '1') {
						?>

							<div class="row-1">
								<div class="col-25">
									<label>Sumber artikel</label>
								</div>
								<div class="col-75">
									<select id="satker" name="satker">
										<?php foreach ($satker as $key => $value) {
										?><option value="<?php echo $value['id_satker'] ?>" <?php if ($value['id_satker'] == $detailartikel->id_satker) echo "selected"; ?>><?php echo $value['nama_satker'] ?></option><?php
																																																					} ?>
									</select>
								</div>
							</div>
							<div class="row-1">
								<div class="col-25">
									<label>Status</label>
								</div>
								<div class="col-75">
									<select name="status">
										<?php foreach ($status as $key => $value) {
										?><option value="<?php echo $value['id_status'] ?>" <?php if ($value['id_status'] == $detailartikel->id_status) echo "selected"; ?>><?php echo $value['nama_status'] ?></option><?php
																																																					} ?>
									</select>
								</div>
							</div>

						<?php } elseif ($id_aksess == '2') {
						?>
							<div class="row-1">
								<div class="col-25">
									<label>Sumber artikel</label>
								</div>
								<div class="col-75">
									<input type="text" readonly id="satker" name="satker" placeholder="<?php echo $this->session->userdata('satker') ?>" value="">
								</div>
							</div>
						<?php
						} ?>

						<div class="row-1">
							<div class="col-25">
								<label>Gambar</label>
							</div>
							<div class="col-75">
								<input type="hidden" name="urlimage" value="<?php echo $detailartikel->url_image ?>">
								<ul>
									<li><img width="100%" src="<?php echo base_url('img/bg-img/' . $detailartikel->url_image) ?>" alt=""></li>
								</ul>
								<input id="gambarartikel" name="gambarartikel" type="file" accept=".png, .jpg, .jpeg" />
								<small id="gambarhelp" class="form-text text-muted">
									format jpg/jpeg, Max 1MB, 1280x720 pixel.
								</small>

								<?php echo form_error('gambarartikel', '<p class="error">', '</p>'); ?>
							</div>
						</div>

						<div class="row-1">
							<div class="col-100">
								<!-- <input type="submit" value="Ubah"> -->
								<button class="btn"><i class="fa fa-floppy-o"> Simpan</i></button>
							</div>
						</div>
					<?= form_close(); ?>
				</div>
			</div>
		</div>
	</div>
</section>