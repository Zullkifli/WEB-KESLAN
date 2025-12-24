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
	.gallery-block .heading{
      margin-bottom: 50px;
      text-align: center;
  }

  .gallery-block .heading h2{
      font-weight: bold;
      font-size: 1.4rem;
      text-transform: uppercase;
  }

  .gallery-block.cards-gallery h6 {
    font-size: 17px;
    font-weight: bold; 
  }

  .gallery-block.cards-gallery .card{
    transition: 0.4s ease; 
  }

  .gallery-block.cards-gallery .card img {
    box-shadow: 0px 2px 10px rgba(0, 0, 0, 0.15); 
  }

  .gallery-block.cards-gallery .card-body {
    text-align: center; 
  }

  .gallery-block.cards-gallery .card-body p {
    font-size: 15px; 
  }

  .gallery-block.cards-gallery a {
    color: #212529; 
  }

  .gallery-block.cards-gallery a:hover {
    text-decoration: none; 
  }

  .gallery-block.cards-gallery .card {
    margin-bottom: 30px; 
    box-shadow: 0px 2px 10px rgba(0, 0, 0, 0.15);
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
                        <li class="breadcrumb-item active" aria-current="page">Input Url Foto</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

<section class="post-details-area">
    <div class="container">
        <div class="row">
            <!-- Post Details Content Area -->
            <div class="col-12 col-xl-9">
            	<div class="post-details-content bg-white mb-30 p-30 box-shadow">
            		<h5><a href="<?php echo base_url('listfoto'); ?>"><i class="fa fa-list"></i></a></h5>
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
					<!-- <form action="<?php echo base_url('Inputurlfoto/simpan') ?>" method="post" enctype="multipart/form-data"> -->
						<?= form_open('Inputurlfoto/simpan', ['enctype' => 'multipart/form-data']) ?>
						<div class="row-1">
	                		<div class="col-25">
		                  		<label>Nama Foto</label>
		                	</div>
			                <div class="col-75">
			                	<!-- <input type="hidden" name="idfoto" value="<?php echo $detailfoto['id_foto'] ?>"> -->
								<input type="hidden" name="idfoto" value="<?= isset($detailfoto['id_foto']) ? $detailfoto['id_foto'] : '' ?>">
			                	<input type="text" id="namafoto" name="namafoto" placeholder="" value="<?php echo $detailfoto['nama_foto'] ?>">
			                	<?php echo form_error('namafoto','<p class="error">', '</p>'); ?>
			                </div>
	              		</div>
	              		<div class="row-1">
	                		<div class="col-25">
		                  		<label>Gambar</label>
		                	</div>
			                <div class="col-75">
			                	<input id="gambarfoto" name="gambarfoto" type="file" accept=".png, .jpg, .jpeg" />
			                	<?php echo form_error('gambarfoto','<p class="error">', '</p>'); ?>
			                </div>
	              		</div>
	              		<div class="row-1">
	              			<div class="col-100">
		              			<!-- <input type="submit" value="Simpan"> -->
		              			<button class="btn"><i class="fa fa-floppy-o"> Simpan</i></button>
		              		</div>
	              		</div>
					</form>
            	</div>
            </div>
        </div>
    </div>
</section>

<section class="gallery-block cards-gallery post-details-area">
    <div class="container">
        <div class="row">
            <!-- Post Details Content Area -->
            <div class="col-12 col-md-9">
            	<div class="post-details-content bg-white mb-30 p-30 box-shadow">
            		<div class="row">
            			<?php
				        foreach ($detailfoto['url_image'] as $key => $value) {
			              	?>
			              	<div class="col-md-3">
			                 	<div class="card border-0 transform-on-hover">
				                    <img src="<?php echo base_url('img/bg-img/'.$value) ?>" alt="Card Image" class="card-img-top" style="border-radius: 0">
				                    <div class="card-body">
				                    </div>
			                  </div>
			              	</div>
				            <?php
				        }
				        ?>
            		</div>
            	</div>
            </div>
        </div>
    </div>
</section>