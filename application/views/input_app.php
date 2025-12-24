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
                        <li class="breadcrumb-item active" aria-current="page">Input App</li>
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
            <div class="col-12 col-xl-9">
                <div class="post-details-content bg-white mb-30 p-30 box-shadow">
                    <h5><a href="<?php echo base_url('listapp'); ?>"><i class="fa fa-list"></i></a></h5>
                    <?php if ($this->session->flashdata('success')): ?>
                        <div class="alert alert-success alert-dismissible">
                            <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                            <strong>Success!</strong> <?php echo $this->session->flashdata('success'); ?>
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

                    <div style="color:red">
                        <?php 
                        // Menampilkan error dari $errormessage yang dikirim dari controller
                        if (isset($errormessage) && is_array($errormessage) && isset($errormessage['error'])) {
                            echo $errormessage['error'];
                        }
                        ?>
                    </div>
                    
                    <?= form_open('Inputapp/simpan', ['enctype' => 'multipart/form-data']); ?>
                        <div class="row-1">
                            <div class="col-25">
                                <label>Nama Singkat App</label>
                            </div>
                            <div class="col-75">
                                <input type="text" id="namasingkatapp" name="namasingkatapp" placeholder="" value="<?php echo set_value('namasingkatapp'); ?>">
                                <?php echo form_error('namasingkatapp','<p class="error">', '</p>'); ?>
                            </div>
                        </div>
                        <div class="row-1">
                            <div class="col-25">
                                <label>URL App</label>
                            </div>
                            <div class="col-75">
                                <input type="text" id="urlapp" name="urlapp" placeholder="" value="<?php echo set_value('urlapp'); ?>">
                                <?php echo form_error('urlapp','<p class="error">', '</p>'); ?>
                            </div>
                        </div>
                        <div class="row-1">
                            <div class="col-25">
                                <label>Gambar</label>
                            </div>
                            <div class="col-75">
                                <input id="gambarapp" name="gambarapp" type="file" accept=".png, .jpg, .jpeg" />
                                <?php echo form_error('gambarapp','<p class="error">', '</p>'); ?>
                            </div>
                        </div>
                        
                        <div class="row-1">
                            <div class="col-25">
                                <label>Status</label>
                            </div>
                            <div class="col-75">
                                <select name="status">
                                    <?php foreach ($status as $key => $value) {
                                        // Menggunakan set_select() untuk mempertahankan pilihan setelah validasi gagal
                                        echo '<option value="' . $value['id_status'] . '" ' . set_select('status', $value['id_status']) . '>' . $value['nama_status'] . '</option>';
                                    } ?>
                                </select>
                                <?php echo form_error('status','<p class="error">', '</p>'); ?>
                            </div>
                        </div>
                        <div class="row-1">
                            <div class="col-100">
                                <button class="btn"><i class="fa fa-floppy-o"> Simpan</i></button>
                            </div>
                        </div>
                    <?= form_close() ?>
                </div>
            </div>
        </div>
    </div>
</section>