<style>
    * {
        font-family: 'Poppins', 'sans-serif';
    }

    #faq {
        background-color: #dbe5e5e6;

    }

    .accordion .card {
        border-radius: 0;
        background: none;
        border-left-width: 0;
        border-right-width: 0;
    }

    .accordion .card .card-header {
        background: none;
        padding-top: 7px;
        padding-bottom: 7px;
        border-radius: 0;
    }

    .accordion .card-header h2 {
        font-size: 1rem;
    }

    .accordion .card-header .btn {
        color: #0c7f90;
        width: 100%;
        text-align: left;
        padding-left: 0;
        padding-right: 0;
    }

    .accordion .card-header i {
        font-size: 1.3rem;
        position: absolute;
        top: 15px;
        right: 1rem;
    }

    .accordion .card-body {
        color: #666;
    }

    .accordion .card-body ul li {
        margin-left: 50px;
        list-style: disc;
    }

    .hoverQuestion:hover {
        cursor: pointer;
    }
</style>
<sectioni id="faqs">
    <div class="container mb-2">
        <div class="row">
            <div class="col-md-2">
                <br>
                <img src="<?php echo base_url('img/bg-img/FAQ.png') ?>" class="img-fluid" alt="Responsive image">
            </div>
        </div>
        <div class="row mt-4">
            <div class="col-md-12 text-center">
                <h6 style="font-family: 'Poppins', 'sans-serif';font-size:1.4rem">Halaman ini memberikan bantuan dengan pertanyaan paling umum tentang Kesehatan Lanjutan.</h6>
            </div>
            <div class="col-md-12 mt-2 text-center">
            <?php echo form_open('', array('method' => 'get')); ?>
                    <input type="text" name="katakunci" id="katakunci" 
                        style="width:40%; height:37px;border-radius:5px;border:1px solid #2CBFA4;padding:10px"
                        value="">
                    <button type="submit" style="padding:5px;border-radius:5px;border: 1px solid  #2CBFA4">
                        <i class="fa fa-search" aria-hidden="true"></i>
                    </button>
                    <?= form_close(); ?>
            </div>
            <div class= "col-lg-10 offset-lg-1">
                <div class="accordion mt-4" id="accordionExample">
                <?php
                    foreach ($faq as $key => $value) {
                        ?>
                        <div class="card">
                            <div class="card-header" id="<?php echo "heading" .$key?>">
                                <h2 class="clearfix mb-0 pt-2 pr-3 pb-2 hoverQuestion" style="width:95%;float:left;color:#387EA3;font-family: 'Poppins', 'sans-serif';font-size: 1.2rem;" data-toggle="collapse" data-target="<?php echo '#collapse'.$key ?>" aria-expanded="true" aria-controllers="<?php echo 'collapse'.$key ?>">
                                    <?php echo htmlentities($value['pertanyaan'], ENT_QUOTES); ?>
                                </h2>
                                <a style="float:left;" class="hoverQuestion" data-toggle="collapse" data-target="<?php echo '#collapse'.$key ?>" aria-expanded="true" aria-controllers="<?php echo 'collapse'.$key ?>">
                                    <i class="fa fa-angle-down" style="color:#387EA3"></i>
                                </a>
                            </div>
                            <div id="<?php echo 'collapse'.$key ?>" class="collapse" aria-labelledby="<?php echo 'heading'.$key ?>" data-parent="#accordionExample">
                                <div class="card-body">
                                    <?php echo ($value['jawaban']) ?>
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
</section>
