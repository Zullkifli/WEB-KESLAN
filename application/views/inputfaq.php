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
        /* float: right; */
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
                        <li class="breadcrumb-item active" aria-current="page">Input FAQ</li>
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
            <div class="col-12 col-md-12">
                <div class="post-details-content bg-white mb-30 p-30 box-shadow">
                    <h5><a href="<?php echo base_url('FAQ/listfaq'); ?>"><i class="fa fa-list"></i></a></h5>
                    <?php if ($this->session->flashdata('pesan')) { ?>
                        <div class="alert alert-success alert-dismissible">
                            <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                            <strong>Berhasil!</strong>
                            <?php echo $this->session->flashdata('pesan') ?>
                        </div> 
                        <?php $this->session->unset_userdata('pesan'); ?>
                    <?php } elseif ($this->session->flashdata('error')) { ?>
                        <div class="alert alert-danger alert-dismissible">
                            <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                            <strong>Gagal Simpan!</strong>
                            <?php echo $this->session->flashdata('error') ?>
                        </div>
                    <?php } ?>
                    <div style="color:red">
                        <?php if (isset($errormessage)) {
                            echo $errormessage['error'];
                        } ?>
                    </div>
                    <?= form_open('FAQ/simpanfaq', ['onsubmit' => 'return validateForm()']) ?>
                        <div class="row-1">
                            <div class="col-25">
                                <label>Pertanyaan</label>
                            </div>
                            <div class="col-75">
                                <input type="text" id="pertanyaan" name="pertanyaan" placeholder="" value="<?php echo set_value('pertanyaan'); ?>">
                                <?php echo form_error('pertanyaan', '<p class="error">', '</p>'); ?>
                            </div>
                        </div>
                        <div class="row-1">
                            <div class="col-25">
                                <label for="jawaban">Jawaban</label>
                            </div>
                            <div class="col-75">
                                <div id="diveditor">
                                    <textarea id="jawaban" name="jawaban" cols="30" rows="10" class="ckeditor"><?php echo set_value('jawaban'); ?></textarea>
                                    <?php echo form_error('jawaban', '<p class="error">', '</p>'); ?>
                                </div>
                            </div>
                        </div>
                        <div class="row-1">
                            <div class="col-25">
                                <label>Status</label>
                            </div>
                            <div class="col-75">
                                <select name="status">
                                    <?php foreach ($status as $key => $value) {
                                        echo '<option value="' . $value['id_status'] . '">' . $value['nama_status'] . '</option>';
                                    } ?>
                                </select>
                            </div>
                        </div>
                        <div class="row-1">
                            <div class="col-100">
                                <button class="btn"><i class="fa fa-floppy-o"></i> Simpan</button>
                            </div>
                        </div>
                    <?= form_close() ?>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
function validateForm() {
    const pertanyaan = document.getElementById('pertanyaan').value;
    const jawaban = document.getElementById('jawaban').value;
    const regex = /^[a-zA-Z0-9., ?!]*$/; // Regex to allow letters, numbers, ., ,, spaces, ?, and !

    if (!regex.test(pertanyaan)) {
        alert('Input Pertanyaan hanya boleh mengandung angka, huruf, titik, koma, spasi, tanda tanya, atau tanda seru.');
        return false; // Prevent form submission
    }

    // if (!regex.test(jawaban)) {
    //     alert('Input Jawaban hanya boleh mengandung angka, huruf, titik, koma, spasi, tanda tanya, atau tanda seru.');
    //     return false; // Prevent form submission
    // }

    return true; // Allow form submission
}
</script>
