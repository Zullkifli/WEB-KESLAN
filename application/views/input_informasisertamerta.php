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

<!-- ##### Breadcrumb Area End ##### -->
<div class="mag-breadcrumb pb-3 pt-5">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="#"><i class="fa fa-home" aria-hidden="true"></i> Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Input Informasi Serta Merta</li>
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
            <div class="col-12 col-md-12">
                <div class="post-details-content bg-white mb-30 p-30 box-shadow">
                    <h5><a href="<?php echo base_url('Informasisertamerta'); ?>"><i class="fa fa-list"></i></a></h5>
                    
                    <?php if ($this->session->flashdata('success')): ?>
                        <div class="alert alert-success alert-dismissible">
                            <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                            <strong>Sukses!</strong> <?php echo $this->session->flashdata('success'); ?>
                        </div>
                        <?php $this->session->unset_userdata('success'); // Hapus flashdata setelah ditampilkan ?>
                    <?php endif; ?>

                    <?php if ($this->session->flashdata('error')): ?>
                        <div class="alert alert-danger alert-dismissible">
                            <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                            <strong>Error!</strong> <?php echo $this->session->flashdata('error'); ?>
                        </div>
                        <?php $this->session->unset_userdata('error'); // Hapus flashdata setelah ditampilkan ?>
                    <?php endif; ?>

                    <?php echo validation_errors('<div class="alert alert-danger alert-dismissible"><a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a><strong>Error Validasi!</strong> ', '</div>'); ?>

                    <?= form_open_multipart('Informasisertamerta/simpan'); ?>
                        <div class="row-1">
                            <div class="col-25">
                                <label for="nama">Nama Informasi</label>
                            </div>
                            <div class="col-75">
                                <input type="text" id="nama" name="nama" placeholder="Masukkan nama informasi" value="<?php echo set_value('nama'); ?>">
                                </div>
                        </div>
                        
                        <div class="row-1">
                            <div class="col-25">
                                <label for="isi">Isi Informasi</label>
                            </div>
                            <div class="col-75">
                                <div id="diveditor">
                                    <textarea id="isi" name="isi" cols="30" rows="10" class="ckeditor"><?php echo set_value('isi'); ?></textarea>
                                    <?php echo form_error('isi', '<p class="error">', '</p>'); ?>
                                </div>
                            </div>
                        </div>

                        <div class="row-1">
                            <div class="col-25">
                                <label for="gambarsertamerta">Gambar</label>
                            </div>
                            <div class="col-75">
                                <input id="gambarsertamerta" name="gambarsertamerta" type="file" accept=".png, .jpg, .jpeg" />
                                <small id="gambarhelp" class="form-text text-muted">
                                    Format jpg/jpeg/png, Maksimal 3MB, Dimensi disarankan 1280x720 pixel.
                                </small>
                                <?php // form_error untuk file biasanya tidak digunakan karena validasi manual di controller ?>
                                <?php echo form_error('gambarsertamerta_required', '<p class="error">', '</p>'); // Ini jika Anda menggunakan trik 'required' di controller ?>
                            </div>
                        </div>
                        
                        <div class="row-1">
                            <div class="col-25">
                                <label for="fileunduhan">File Unduhan</label>
                            </div>
                            <div class="col-75">
                                <input id="fileunduhan" name="fileunduhan" type="file" accept=".pdf" />
                                <small id="filehelp" class="form-text text-muted">
                                    Format PDF, Maksimal 3MB.
                                </small>
                                <?php // form_error untuk file biasanya tidak digunakan karena validasi manual di controller ?>
                                <?php echo form_error('fileunduhan_required', '<p class="error">', '</p>'); // Ini jika Anda menggunakan trik 'required' di controller ?>
                            </div>
                        </div>

                        <div class="row-1">
                            <div class="col-25">
                                <label for="status">Status</label>
                            </div>
                            <div class="col-75">
                                <select name="status" id="status">
                                    <?php foreach ($status as $value) { ?>
                                        <option value="<?php echo $value['id_status']; ?>" <?php echo set_select('status', $value['id_status']); ?>>
                                            <?php echo $value['nama_status']; ?>
                                        </option>
                                    <?php } ?>
                                </select>
                                <?php echo form_error('status', '<p class="error">', '</p>'); ?>
                            </div>
                        </div>

                        <div class="row-1">
                            <div class="col-100">
                                <button class="btn" type="submit"><i class="fa fa-floppy-o"> Simpan</i></button>
                            </div>
                        </div>
                    <?= form_close(); ?>
                </div>
            </div>
        </div>
    </div>
</section>