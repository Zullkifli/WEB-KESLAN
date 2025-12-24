<style>
    ul, ol {
        margin-block-start: 1em;
        margin-block-end: 1em;
        margin-inline-start: 0px;
        margin-inline-end: 0px;
        padding-inline-start: 40px;
    }

    .about-us-content ol li {
        color: #777777;
        margin-bottom: 10px;
    }

    .disc-list li {
        list-style: disc;
    }

    .circle-list li {
        list-style: circle;
    }
    
    .square-list li {
        list-style: square;
    }
    
    .none-list li {
        list-style: none;
    }
    
    .num-list li {
        list-style: decimal;
    }
    
    .alpha-list li {
        list-style: lower-alpha;
    }

    .dlink {
        color: #61c3a2;
    }
    
    .dlink:hover {
        color: #61c3a2;
        text-decoration: underline;
    }
</style>

<!-- ##### Breadcrumb Area End ##### -->
<div class="mag-breadcrumb py-3">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="#"><i class="fa fa-home" aria-hidden="true"></i> Beranda</a></li>
                        <li class="breadcrumb-item active" aria-current="page">WBS Kemenkes</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

<!-- ##### About Us Area Start ##### -->
<section class="about-us-area">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-xl-12">
                <!-- About Us Content -->
                <div class="about-us-content bg-white mb-30 p-30 box-shadow">
                    <!-- Section Title -->
                    <div class="section-heading">
                        <h6>WHISTLEBLOWING SYSTEM (WBS) KEMENKES</h6>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <p>
                            Saluran bagi Anda untuk dapat turut serta melakukan pengawasan terhadap pemerintahan. 
                            Anda dapat melaporkan dugaan pelanggaran seperti: fraud, maladministrasi, pelanggaran aturan kepegawaian/kode etik, dan korupsi. 
                            </p>
                            <p>
                            WBS merupakan bagian dari sistem penanganan pengaduan masyarakat terpadu yang memfokuskan pada penanganan dugaan tindak pidana korupsi. 
                            </p>
                            <p>
                            Anda melihat atau mengetahui dugaan Tindak Pidana Korupsi yang dilakukan pegawai di lingkungan Direktorat 
                            Jenderal Pelayanan Kesehatan Kementerian Kesehatan RI? Silahkan laporkan!. 
                            Jika laporan anda memenuhi syarat/kriteria, maka akan diproses lebih lanjut.   
                            </p>
                        </div>
                    </div>

                    <div class="section-heading">
                        <h6>KRITERIA PELAPORAN</h6>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <ul class="disc-list">
                                <li>Ada penyimpangan kasus yang dilaporkan</li>
                                <li>Menjelaskan Dimana, Kapan kasus tersebut dilakukan</li>
                                <li>Siapa pejabat/pegawai Kemenkes yang melakukan atau terlibat</li>
                                <li>Bagaimana cara perbuatan tersebut dilakukan</li>
                                <li>Dilengkapi dengan bukti permulaan (data, dokumen, gambar dan rekaman) yang mendukung/menjelaskan adanya dugaan Tindak Pidana Korupsi</li>
                            </ul>
                        </div>
                        <div class="col-md-12 mb-4 text-center">
                            <p>Silahkan <a href="https://wbs.kemkes.go.id/" target="_blank" class="pdf-link" 
                                onmouseover="this.style.color='Red';" 
                                onmouseout="this.style.color='';" 
                                style="color: red;">LAPOR DISINI!</a></p>
                        </div>
                    </div>
                    <p>
                        <img src="img/wbs1.jpg" class="img-responsive" alt="Responsive image">
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    $(window).on('load', function() {
        $('#modalInfo').modal('show');
    });
</script>
<!-- ##### About Us Area End ##### -->
