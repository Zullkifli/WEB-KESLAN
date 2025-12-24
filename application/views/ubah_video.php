<style type="text/css">
	input[type=text], input[type=file],  select, textarea {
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
	.col-100{
		width: 100%;
		margin-top: 6px;
	}
	#diveditor{
		padding-bottom: 8px;
	}
	@media screen and (max-width: 600px) {
	  	.col-25, .col-75, input[type=submit] {
		    width: 100%;
		    margin-top: 0;
	  	}
	  	label{
	  		padding: 8px 8px 0 0;
	  	}
	  	#diveditor{
	  		padding-bottom: 0;
	  	}
	}
	.error{
		color: #f00;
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
                        <li class="breadcrumb-item active" aria-current="page">Ubah Video</li>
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
            		<h5><a href="<?php echo base_url('listvideo'); ?>"><i class="fa fa-list"></i></a></h5>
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
						<?= form_open_multipart('Ubahvideo/ubah')?>
	              		<div class="row-1">
	                		<div class="col-25">
		                  		<label>Judul Video</label>
		                	</div>
			                <div class="col-75">
			                	<input type="hidden" name="idvideo" value="<?php echo $detailvideo->id_video ?>">
			                	<input type="text" id="namavideo" name="namavideo" ... value="<?= set_value('namavideo',$detailvideo->nama_video) ?>">
								<small id="namavideoErr" class="text-danger"><?= form_error('namavideo') ?></small>
			                	<?php echo form_error('namafoto','<p class="error">', '</p>'); ?>
			                </div>
	              		</div>
	              		<div class="row-1">
	                		<div class="col-25">
	                  			<label for="fname">Isi Video</label>
	                		</div>
	                		<div class="col-75">
	                			<div id="diveditor">
	                  				<textarea id="edtr" name="editor" cols="30" rows="10" class="ckeditor"><?php echo $detailvideo->isi_video ?></textarea>
	                  				<?php echo form_error('editor','<p class="error">', '</p>'); ?>
	                  			</div>
	                		</div>
	              		</div>
	              		<div class="row-1">
	                		<div class="col-25">
		                  		<label>Gambar</label>
		                	</div>
			                <div class="col-75">
			                	<input type="hidden" name="urlimage" value="<?php echo $detailvideo->url_image ?>">
			                	<input id="gambarvideo" name="gambarvideo" type="file" accept=".png, .jpg, .jpeg" />
			                	<?php echo form_error('gambarvideo','<p class="error">', '</p>'); ?>
			                </div>
	              		</div>
	              		<div class="row-1">
	              			<div class="col-25">
		                  		<label>URL Youtube</label>
		                	</div>
		                	<div class="col-75">
			                	<input type="text" id="urlyoutube" name="urlyoutube" placeholder="" value="<?php echo $detailvideo->url_video_real ?>">
			                	<?php echo form_error('urlyoutube','<p class="error">', '</p>'); ?>
			                </div>
	              		</div>
	              		<div class="row-1">
	              			<div class="col-25">
		                  		<label>Status</label>
		                	</div>
		                	<div class="col-75">
		                		<select name="status">
		                			<?php foreach ($status as $key => $value) {
		                				?><option value="<?php echo $value['id_status'] ?>" <?php if($value['id_status']==$detailvideo->id_status) echo "selected";?> ><?php echo $value['nama_status']?></option><?php
			                		} ?>
		                		</select>
		                	</div>
	              		</div>
	              		<div class="row-1">
	              			<div class="col-100">
		              			<input type="submit" value="Ubah">
		              		</div>
	              		</div>
	            	<?= form_close() ?>
            	</div>
            </div>
        </div>
    </div>
</section>
<script>
const nv = document.getElementById('namavideo'),
      nvErr = document.getElementById('namavideoErr'),
      regexNV = /[^a-zA-Z0-9 ]/;
nv.addEventListener('input', () => {
  nvErr.textContent = regexNV.test(nv.value)
    ? 'Hanya huruf, angka & spasi yang diperbolehkan.'
    : '';
});
</script>