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
                        <li class="breadcrumb-item active" aria-current="page">Edit Informasi Serta Merta</li>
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
                        <?php $this->session->unset_userdata('success'); ?>
                    <?php endif; ?>

                    <?php if ($this->session->flashdata('error')): ?>
                        <div class="alert alert-danger alert-dismissible">
                            <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                            <strong>Error!</strong> <?php echo $this->session->flashdata('error'); ?>
                        </div>
                        <?php $this->session->unset_userdata('error'); ?>
                    <?php endif; ?>

                    <?php echo validation_errors('<div class="alert alert-danger alert-dismissible"><a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a><strong>Error Validasi!</strong> ', '</div>'); ?>

                    <?= form_open_multipart('Informasisertamerta/update', ['id' => 'formEdit']); ?>
                        <input type="hidden" id="id" name="id" value="<?= html_escape($data->id); ?>">
                        <input type="hidden" id="old_file" name="old_file" value="<?= html_escape($data->url_unduhan); ?>">
                        <input type="hidden" id="old_gambar" name="old_gambar" value="<?= html_escape($data->url_image); ?>">

                        <div class="row-1">
                            <div class="col-25">
                                <label for="nama">Nama Informasi</label>
                            </div>
                            <div class="col-75">
                                <input type="text" id="nama" name="nama" value="<?php echo set_value('nama', $data->nama); ?>">
                                <?php // form_error('nama', '<p class="error">', '</p>'); // Dihandle oleh validation_errors() ?>
                            </div>
                        </div>
                        
                        <div class="row-1">
                            <div class="col-25">
                                <label for="isi">Isi Informasi</label>
                            </div>
                            <div class="col-75">
                                <div id="diveditor">
                                    <textarea id="isi" name="isi" cols="30" rows="10" class="ckeditor"><?php echo set_value('isi', $data->isi); ?></textarea>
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
                                    Format jpg/jpeg/png, Maksimal 3MB, Dimensi disarankan 1280x720 pixel. <br>
                                    <?php if (!empty($data->url_image)) { ?>
                                        File saat ini: **<?= html_escape(basename($data->url_image)); ?>**
                                    <?php } else { ?>
                                        Belum ada gambar yang diunggah.
                                    <?php } ?>
                                </small>
                                <?php echo form_error('gambarsertamerta_required', '<p class="error">', '</p>'); ?>
                            </div>
                        </div>
                        
                        <div class="row-1">
                            <div class="col-25">
                                <label for="fileunduhan">File Unduhan</label>
                            </div>
                            <div class="col-75">
                                <input id="fileunduhan" name="fileunduhan" type="file" accept=".pdf" />
                                <small id="filehelp" class="form-text text-muted">
                                    Format PDF, Maksimal 3MB. <br>
                                    <?php if (!empty($data->url_unduhan)) { ?>
                                        File saat ini: **<?= html_escape(basename($data->url_unduhan)); ?>**
                                    <?php } else { ?>
                                        Belum ada file yang diunggah.
                                    <?php } ?>
                                </small>
                                <?php echo form_error('fileunduhan_required', '<p class="error">', '</p>'); ?>
                            </div>
                        </div>

                        <div class="row-1">
                            <div class="col-25">
                                <label for="status">Status</label>
                            </div>
                            <div class="col-75">
                                <select name="status" id="status">
                                    <?php foreach ($status as $stat) { ?>
                                        <option value="<?= html_escape($stat['id_status']); ?>" <?php echo set_select('status', $stat['id_status'], ($stat['id_status'] == $data->status_id)); ?>>
                                            <?= html_escape($stat['nama_status']); ?>
                                        </option>
                                    <?php } ?>
                                </select>
                                <?php echo form_error('status', '<p class="error">', '</p>'); ?>
                            </div>
                        </div>

                        <div class="row-1">
                            <div class="col-100">
                                <button class="btn" type="submit"><i class="fa fa-floppy-o"> Update</i></button>
                            </div>
                        </div>
                    <?= form_close(); ?>
                </div>
            </div>
        </div>
    </div>
</section>