<style type="text/css">
    input[type=submit] {
        background-color: #61C3A2;
        color: white;
        padding: 12px 20px;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        width: 100%;
    }
    input[type=submit]:hover {
        background-color: #61C3A2;
    }
</style>
<!-- ##### Breadcrumb Area Start ##### -->
<section class="breadcrumb-area bg-img bg-overlay" style="background-image: url(img/bg-img/gambarlogin.jpg);">
    <div class="container h-100">
        <div class="row h-100 align-items-center">
            <div class="col-12">
                <div class="breadcrumb-content">
                    <h2>Login</h2>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- ##### Breadcrumb Area End ##### -->

<!-- ##### Login Area Start ##### -->
<div class="mag-login-area py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-lg-6">
                <div class="login-content bg-white p-30 box-shadow">
                    <!-- Section Title -->
                    <div class="section-heading">
                        <h5>Welcome</h5>
                    </div>

                    <?php if ($this->session->flashdata('pesan')) { ?>
                    <div class="alert alert-danger alert-dismissible">
                            <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                            <strong>Login!</strong>
                            <?php echo $this->session->flashdata('pesan') ?>
                        </div> <?php
                    }
                    ?>
                    <!-- <form action="<?php echo base_url('U7b149t/cek_login') ?>" method="post"> -->
                    <?= form_open('U7b149t/cek_login') ?>
                        <div class="form-group">
                            <input type="hidden"
                            name="<?= $this->security->get_csrf_token_name(); ?>"
                            value="<?= $this->security->get_csrf_hash(); ?>">
                            <input type="text" class="form-control" id="username" name="username" placeholder="User  Name" value="<?= set_value('username'); ?>">
                            <small id="userErr" class="text-danger"><?= form_error('username'); ?></small>
                        </div>
                        <div class="form-group">
                            <input type="password" class="form-control" id="exampleInputPassword1" name="password" placeholder="Password">
                            <small id="passErr" class="text-danger"><?= form_error('password'); ?></small>
                        </div>
                        <div class="form-group">
                            <div class="col-100">
                                <input type="submit" value="Login">
                            </div>
                        </div>
                    <?= form_close(); ?>

                </div>
            </div>
        </div>
    </div>
</div>
<script>
    if (patterns[fieldName].test(value)) {
        errElement.textContent = '';
        input.style.borderColor = '';
        return true;
    } else {
        errElement.textContent = errorMessages[fieldName];
        input.style.borderColor = 'red';
        
        // Show popup if special characters are detected
        if (/[<>"'`;\\]/.test(value)) {
            showPopup('Karakter khusus (< > " \' ` ; \\) tidak diperbolehkan');
        }
        
        return false;
    }
// Show popup notification
function showPopup(message) {
    document.getElementById('popupMessage').textContent = message;
    document.getElementById('specialCharPopup').style.display = 'flex';
    
    // Auto-close after 3 seconds
    setTimeout(closePopup, 3000);
}
// Close popup
function closePopup() {
    document.getElementById('specialCharPopup').style.display = 'none';
}
</script>
<!-- ##### Login Area End ##### -->