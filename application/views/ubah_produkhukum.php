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
<div class="mag-breadcrumb pb-3 pt-5">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="#"><i class="fa fa-home" aria-hidden="true"></i> Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Ubah Produk Hukum</li>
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
                    <h5><a href="<?php echo base_url('listprodukhukum'); ?>"><i class="fa fa-list"></i></a></h5>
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

                    <?php
                        $id_aksess = $this->session->userdata('id_akses');
                        $nama_user = $this->session->userdata('namalengkap');
                    ?>

                    <?= form_open_multipart('ubahprodukhukum/ubah') ?>
                        <input type="hidden" name="id" value="<?= $detailprodukhukum->id ?>">
                        <div class="row-1">
                            <div class="col-25">
                                <label>Jenis Produk Hukum</label>
                            </div>
                            <div class="col-75">
                                <select name="jenisprodukhukum">
                                    <?php foreach ($jenisprodukhukum as $key => $value) { ?>
                                        <option value="<?= $value->id ?>" <?= $value->id == $detailprodukhukum->jenis_produk_hukum_id ? 'selected' : ''; ?>><?= $value->nama ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>
                        <div class="row-1">
                            <div class="col-25">
                                <label for="nperaturan" class="">Nomor Peraturan</label>
                            </div>
                            <div class="col-75">
                                <textarea name="nperaturan" required id="nperaturan" cols="30" rows="2"><?= $detailprodukhukum->nomor_peraturan ?></textarea>
                                <?php echo form_error('nperaturan', '<p class="error">', '</p>'); ?>
                            </div>
                        </div>
                        <div class="row-1">
                            <div class="col-25">
                                <label for="tahun" class="">Tahun</label>
                            </div>
                            <div class="col-75">
                                <input name="tahun" required id="tahun" type="text" value="<?= $detailprodukhukum->tahun ?>">
                                <?php echo form_error('tahun', '<p class="error">', '</p>'); ?>
                            </div>
                        </div>
                        <div class="row-1">
                            <div class="col-25">
                                <label for="tentangperaturan" class="">Tentang</label>
                            </div>
                            <div class="col-75">
                                <textarea required name="tentangperaturan" id="tentangperaturan" cols="30" rows="2"><?= $detailprodukhukum->tentang ?></textarea>
                                <?php echo form_error('tentangperaturan', '<p class="error">', '</p>'); ?>
                            </div>
                        </div>
                        <div class="row-1">
                            <div class="col-25">
                                <label>Status</label>
                            </div>
                            <div class="col-75">
                                <select name="status">
                                    <?php foreach ($status as $key => $value) { ?>
                                        <option value="<?= $value['id_status'] ?>" <?= $value['id_status'] == $detailprodukhukum->id_status ? 'selected' : ''; ?>><?= $value['nama_status'] ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>
                        <div class="row-1">
                            <div class="col-25">
                                <label>File</label>
                            </div>
                            <div class="col-75">
                                <input id="fileunduhan" name="fileunduhan" type="file" accept=".pdf" />
                                <?php echo form_error('fileunduhan', '<p class="error">', '</p>'); ?>
                                <small class="text-danger">*ps: File yang dipilih akan menggantikan file yang telah ada sebelumnya.</small>
                            </div>
                        </div>
                        <div class="row-1">
	              			<div class="col-100">
		              			<!-- <input type="submit" value="Simpan"> -->
		              			<button class="btn"><i class="fa fa-floppy-o"> Update</i></button>
		              		</div>
	              		</div>
                    <?= form_close(); ?>                   
                </div>
            </div>
        </div>
    </div>
</section>