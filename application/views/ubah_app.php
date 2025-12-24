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
<style>
/* Popup Styles */
.popup-overlay {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-color: rgba(0,0,0,0.5);
    display: flex;
    justify-content: center;
    align-items: center;
    z-index: 1000;
}
.popup-content {
    background-color: white;
    padding: 20px;
    border-radius: 8px;
    width: 300px;
    box-shadow: 0 4px 8px rgba(0,0,0,0.2);
}
.popup-close {
    float: right;
    cursor: pointer;
    font-weight: bold;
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
                        <li class="breadcrumb-item active" aria-current="page">Ubah App</li>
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
            <div class="col-12 col-xl-9">
            	<div class="post-details-content bg-white mb-30 p-30 box-shadow">
            		<h5><a href="<?php echo base_url('listapp'); ?>"><i class="fa fa-list"></i></a></h5>
            		<?php if ($this->session->flashdata('pesan')) { ?>
	          			<div class="alert alert-success alert-dismissible">
	          				<a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
	          				<strong>Success!</strong>
	          				<?php echo $this->session->flashdata('pesan') ?>
	          			</div> <?php
	      			}
	          		?>
	          		<div style="color:red">
						<?php if(isset($errormessage)){
							echo $errormessage['error'];
						}
						?>
					</div>
					<!-- <form action="<?php echo base_url('ubahapp/ubah') ?>" method="post" enctype="multipart/form-data"> -->
						<?= form_open('ubahapp/ubah') ?>
						<div class="row-1">
							<div class="col-25">
								<label>Nama Singkat App</label>
							</div>
							<div class="col-75">
								<input type="hidden" name="idapp" value="<?= html_escape($detailapp->id_app) ?>">
								<input type="text" id="namasingkatapp" name="namasingkatapp" placeholder="" value="<?= html_escape($detailapp->nama_singkat_app) ?>" oninput="validateField(this, 'namasingkatapp')">
								<?= form_error('namasingkatapp', '<p class="error">', '</p>'); ?>
								<small id="nameErr" class="text-danger"><?= form_error('namasingkatapp'); ?></small>
							</div>
						</div>
						<div class="row-1">
							<div class="col-25">
								<label>Gambar</label>
							</div>
							<div class="col-75">
								<input type="hidden" name="urlimage" value="<?= html_escape($detailapp->url_image) ?>">
								<input id="gambarapp" name="gambarapp" type="file" accept=".png, .jpg, .jpeg" />
								<?= form_error('gambarapp', '<p class="error">', '</p>'); ?>
							</div>
						</div>
						<div class="row-1">
							<div class="col-25">
								<label>URL App</label>
							</div>
							<div class="col-75">
								<input type="text" id="urlapp" name="urlapp" placeholder="" value="<?= html_escape($detailapp->url_app) ?>" oninput="validateField(this, 'urlapp')">
								<?= form_error('urlapp', '<p class="error">', '</p>'); ?>
								<small id="urlErr" class="text-danger"><?= form_error('urlapp'); ?></small>
							</div>
						</div>
						<div class="row-1">
							<div class="col-25">
								<label>Status</label>
							</div>
							<div class="col-75">
								<select name="status">
									<?php foreach ($status as $key => $value) { ?>
										<option value="<?= html_escape($value['id_status']) ?>" <?= ($value['id_status'] == $detailapp->id_status) ? "selected" : ""; ?>>
											<?= html_escape($value['nama_status']) ?>
										</option>
									<?php } ?>
								</select>
							</div>
						</div>
						<div class="row-1">
							<div class="col-100">
								<input type="submit" value="Ubah">
							</div>
						</div>
						<?= form_close(); ?>
					<div class="popup-overlay" id="specialCharPopup" style="display: none;">
						<div class="popup-content">
							<span class="popup-close" onclick="closePopup()">&times;</span>
							<p id="popupMessage">Karakter khusus tidak diperbolehkan!</p>
						</div>
					</div>
            	</div>
            </div>
        </div>
    </div>
</section>
<script>
// Validation patterns
const patterns = {
    namasingkatapp: /^[a-zA-Z0-9\s]+$/, // Letters, numbers, and spaces
    urlapp: /^[a-zA-Z0-9\-._~:\/?#[\]@!$&'()*+,;=]+$/ // Valid URL characters
};

// Error messages
const errorMessages = {
    namasingkatapp: 'Hanya huruf, angka, dan spasi yang diperbolehkan',
    urlapp: 'Karakter khusus URL tidak valid'
};

// Validate a single field
function validateField(input, fieldName) {
    const errElement = document.getElementById(fieldName + 'Err');
    const value = input.value;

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

// Form submission validation
document.querySelector('form').addEventListener('submit', function(e) {
    let isValid = true;

    // Validate all fields before submission
    isValid &= validateField(document.getElementById('namasingkatapp'), 'namasingkatapp');
    isValid &= validateField(document.getElementById('urlapp'), 'urlapp');

    if (!isValid) {
        e.preventDefault();
        showPopup('Harap perbaiki input yang tidak valid sebelum submit');
    }
});
</script>