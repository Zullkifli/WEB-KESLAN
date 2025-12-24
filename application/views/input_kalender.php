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
<script>
    $(function() {
        $("#tanggalkalender").datepicker({
            dateFormat: 'dd-mm-yy'
        });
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
                        <li class="breadcrumb-item active" aria-current="page">Input Kalender</li>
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
            <div class="col-12 col-md-10 mx-auto">
                <div class="post-details-content bg-white mb-30 p-30 box-shadow">
                    <h5><a href="<?php echo base_url('listkalender'); ?>"><i class="fa fa-list"></i> Kembali ke Daftar Kalender</a></h5>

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

                    <!-- Error Message Display -->
                    <div style="color:red">
                        <?php if (isset($errormessage)) {
                            echo $errormessage['error'];
                        } ?>
                    </div>

                    <!-- Form Input Kalender -->
                    <!-- <form action="<?php //echo base_url('Inputkalender/simpan') 
                                        ?>" method="post" enctype="multipart/form-data"> -->
                    <?= form_open('Inputkalender/simpan') ?>
                    <!-- Judul Kalender -->
                    <div class="form-group">
                        <label for="judulkalender">Judul Kalender</label>
                        <input type="text" id="judulkalender" name="judulkalender" class="form-control" value="<?php echo set_value('judulkalender'); ?>">
                        <?php echo form_error('judulkalender', '<p class="text-danger">', '</p>'); ?>
                    </div>

                    <!-- Keterangan Kalender -->
                    <div class="form-group">
                        <label for="editor">Keterangan Kalender</label>
                        <textarea id="editor" name="editor" class="ckeditor form-control" rows="10"><?php echo set_value('editor'); ?></textarea>
                        <?php echo form_error('editor', '<p class="text-danger">', '</p>'); ?>
                    </div>

                    <!-- Tanggal Kalender -->
                    <div class="form-group">
                        <label for="tanggalkalender">Tanggal Kalender</label>
                        <input type="text" id="tanggalkalender" name="tanggalkalender" class="form-control" placeholder="dd-mm-yyyy" value="<?php echo set_value('tanggalkalender'); ?>">
                        <?php echo form_error('tanggalkalender', '<p class="text-danger">', '</p>'); ?>
                    </div>

                    <!-- Status -->
                    <div class="form-group">
                        <label for="status">Status</label>
                        <select name="status" id="status" class="form-control">
                            <?php foreach ($status as $key => $value) {
                                echo '<option value="' . $value['id_status'] . '">' . $value['nama_status'] . '</option>';
                            } ?>
                        </select>
                    </div>

                    <!-- Submit Button -->
                    <div class="row-1">
                        <div class="col-100">
                            <button type="submit" class="btn"><i class="fa fa-floppy-o"> Simpan</i></button>
                        </div>
                    </div>

                    <?= form_close() ?>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- ##### Post Details Area End ##### -->