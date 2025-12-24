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
<div class="mag-breadcrumb pb-3 pt-5">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="#"><i class="fa fa-home" aria-hidden="true"></i> Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Input Berita</li>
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
            <div class="col-12 col-xl-9"> <?php /* Mengubah col-md-10 menjadi col-xl-9 agar konsisten dengan infografis */ ?>
                <div class="post-details-content bg-white mb-30 p-30 box-shadow">
                    <h5><a href="<?php echo base_url('listberita'); ?>"><i class="fa fa-list"></i></a></h5>
                    <?php if ($this->session->flashdata('success')): /* Mengubah 'pesan' menjadi 'success' */ ?>
                        <div class="alert alert-success alert-dismissible">
                            <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                            <strong>Success!</strong> <?php echo $this->session->flashdata('success'); ?>
                        </div>
                        <?php $this->session->unset_userdata('success'); ?>
                    <?php endif; ?>

                    <?php if ($this->session->flashdata('error')): /* Menambahkan penanganan flashdata error */ ?>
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
                    
                    <?= form_open('Inputberita/simpan', ['enctype' => 'multipart/form-data']); /* Menggunakan form_open() */ ?>
                        <div class="row-1">
                            <div class="col-25">
                                <label>Judul Berita</label>
                            </div>
                            <div class="col-75">
                                <input type="text" id="judulberita" name="judulberita" placeholder="" value="<?php echo set_value('judulberita'); ?>">
                                <?php echo form_error('judulberita','<p class="error">', '</p>'); ?>
                            </div>
                        </div>
                        <div class="row-1">
                            <div class="col-25">
                                <label for="fname">Isi Berita</label>
                            </div>
                            <div class="col-75">
                                <div id="diveditor">
                                    <textarea id="edtr" name="editor" cols="30" rows="10" class="ckeditor"><?php echo set_value('editor'); ?></textarea>
                                    <?php echo form_error('editor','<p class="error">', '</p>'); ?>
                                </div>
                            </div>
                        </div>
                        <div class="row-1">
                            <div class="col-25">
                                <label>Penulis</label>
                            </div>
                            <div class="col-75">
                                <input type="text" id="penulisberita" name="penulisberita" placeholder="" value="<?php echo set_value('penulisberita'); ?>">
                                <?php echo form_error('penulisberita','<p class="error">', '</p>'); ?>
                            </div>
                        </div>
                        <div class="row-1">
                            <div class="col-25">
                                <label>Sumber Berita</label>
                            </div>
                            <div class="col-75">
                                <select id="satker" name="satker">
                                    <?php foreach ($satker as $key => $value) {
                                        // Menggunakan set_select() untuk mempertahankan pilihan setelah validasi gagal
                                        echo '<option value="'.$value['id_satker'].'" '.set_select('satker', $value['id_satker']).'>'.$value['nama_satker'].'</option>';
                                    } ?>
                                </select>
                                <?php echo form_error('satker','<p class="error">', '</p>'); ?>
                            </div>
                        </div>

                        <div class="row-1">
                            <div class="col-25">
                                <label>Gambar</label>
                            </div>
                            <div class="col-75">
                                <input id="gambarberita" name="gambarberita" type="file" accept=".png, .jpg, .jpeg" />
                                <?php echo form_error('gambarberita','<p class="error">', '</p>'); ?>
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
                                        echo '<option value="'.$value['id_status'].'" '.set_select('status', $value['id_status']).'>'.$value['nama_status'].'</option>';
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
                    <?= form_close(); /* Menutup form_open() */ ?>
                </div>
            </div>
        </div>
    </div>
</section>