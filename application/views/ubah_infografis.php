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

<script type="text/javascript">
	$(function(){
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
                        <li class="breadcrumb-item active" aria-current="page">Ubah Infografis</li>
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
            		<h5><a href="<?php echo base_url('listinfografis'); ?>"><i class="fa fa-list"></i></a></h5>
            		<?php if ($this->session->flashdata('pesan')): ?>
						<div class="alert alert-success alert-dismissible">
							<a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
							<strong>Success!</strong> <?= $this->session->flashdata('pesan') ?>
						</div>
					<?php endif; ?>

					<?php if ($this->session->flashdata('errormessage')): ?>
						<div class="alert alert-danger alert-dismissible">
							<a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
							<strong>Gagal!</strong> <?= $this->session->flashdata('errormessage') ?>
						</div>
					<?php endif; ?>

					
					<?= form_open_multipart('ubahinfografis/ubah'); ?>
	              		<div class="row-1">
	                		<div class="col-25">
		                  		<label>Nama</label>
		                	</div>
			                <div class="col-75">
			                	<input type="hidden" name="idinfografis" value="<?php echo $detailinfografis[0]['no_infografis'] ?>">
			                	<input type="text" id="nama" name="nama" placeholder="" value="<?php echo $detailinfografis[0]['nama'] ?>">
			                	<?php echo form_error('nama','<p class="error">', '</p>'); ?>
			                </div>
	              		</div>
	              		<div class="row-1">
	                		<div class="col-25">
		                  		<label>Gambar</label>
		                	</div>
			                <div class="col-75">
			                	<input type="hidden" name="urlimage" value="<?php echo $detailinfografis[0]['url_infografis'] ?>">
			                	<input id="gambarinfografis" name="gambarinfografis" type="file" accept=".png, .jpg, .jpeg" />
			                	<?php echo form_error('gambarinfografis','<p class="error">', '</p>'); ?>
			                </div>
	              		</div>
	              		<div class="row-1">
	              			<div class="col-25">
		                  		<label>Status</label>
		                	</div>
		                	<div class="col-75">
		                		<select name="status">
		                			<?php foreach ($status as $key => $value) {
		                				?><option value="<?php echo $value['id_status'] ?>" <?php if($value['id_status']==$detailinfografis[0]['id_status']) echo "selected";?> ><?php echo $value['nama_status']?></option><?php
			                		} ?>
		                		</select>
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