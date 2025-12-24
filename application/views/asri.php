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

<style>
    .pdf-container {
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
        justify-content: center;
        margin-top: 20px;
    }

    .pdf-link {
        text-decoration: none;
        text-align: center;
        color: black;
        transition: transform 0.3s ease;
    }

    .pdf-link:hover {
        transform: scale(1.05);
    }

    .pdf-cover {
        width: 150px;
        height: 200px;
        object-fit: cover;
        border-radius: 10px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .pdf-link p {
        margin-top: 10px;
        font-weight: bold;
    }

    .buttonArtikelLainnya {
        border: 2px solid #2CBFA4;
        border-radius: 5px;
        padding-top: 5px;
        padding-bottom: 5px;
        padding-left: 10px;
        padding-right: 10px;
        top: 80%;
        left: 20%;
        background: #2CBFA4;
        color: white;
    }

    .buttonArtikel {
        color: #2CBFA4;
    }
</style>

<!-- <div class="modal fade" id="modalInfo" tabindex="-1" aria-labelledby="modalInfoLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-header">
            <button class="close" data-dismiss="modal">X</button>
        </div>
        <div class="modal-content">
            <img src="<?php echo base_url('img/pendampingann.jpg') ?>" alt="Informasi">
        </div>
    </div>
</div> -->

<!-- ##### Breadcrumb Area End ##### -->
<div class="mag-breadcrumb py-3">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="#"><i class="fa fa-home" aria-hidden="true"></i> Beranda</a></li>
                        <li class="breadcrumb-item active" aria-current="page">ASRI</li>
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
                        <h5>ASRI</h5>
                    </div>

                    <div class="row">
                        <div class="col-md-3 mb-4">
                            <a href="unduhan/Juknis Mantis untuk TPMD dan TPMDG.pdf" target="_blank" class="pdf-link">
                                <img src="img/logo asri.jpg" alt="mantis">
                            </a>
                        </div>
                        <div class="col-md-9">
                            <p>
                            ASRI (Aplikasi Sistem Rekam Medis Elektronik Indonesia) adalah aplikasi Rekam medis elektronik 
                            gratis yang disediakan oleh pemerintah khusus bagi Tempat Praktik Mandiri Dokter (TPMD) 
                            dan Tempat Praktik Mandiri Dokter GIGI (TPMDG) agar dapat terintegrasi dengan SatuSehat Platform guna memenuhi syarat akreditasi.
                            </p>
                        </div>
                    </div>

                    <div class="section-heading">
                        <h5>Syarat Registrasi ASRI</h5>
                    </div>

                    <p>
                        Untuk dapat menggunakan Aplikasi ASRI ada empat persyaratan yang harus terpenuhi , yaitu sebagai berikut:
                        <img src="img/Syarat Registrasi ASRI.jpg" class="img-responsive" alt="Responsive image">
                    </p>
                    <p style="margin-bottom: 15px;">
                        Silahkan klik <a href="https://registrasifasyankes.kemkes.go.id/" target="_blank" style="color: #007bff; text-decoration: none;">di sini</a> untuk melakukan <strong>Registrasi Fasyankes</strong>.
                    </p>

                    <!-- Team Member Area -->
                    <div class="section-heading mt-30">
                        <h5>Langkah-langkah pendaftaran ASRI</h5>
                    </div>
                    
                    <ul class="disc-list">
                        <li>Fasyankes sudah teregistrasi dan melakukan update data dasar di registrasifasyankes.kemkes.go.id </li>
                        <li>Melakukan update email untuk setiap Dokter atau Dokter Gigi pada menu “List SDM” di registrasifasyankes.kemkes.go.id</li>
                        <li>Update status RME di registrasifasyankes pada menu “RME” dengan memilih pengembang/penyedia ASRI</li>
                        <li>Menyetujui Ketentuan Aplikasi ASRI</li>
                        <li>Update status RME di registrasifasyankes pada menu “RME” dan menyetujui ketentuan SatuSehat</li>
                        <li>Link login akan dikirimkan melalui email berdasarkan poin nomor 2.</li>
                    </ul>                 
                    
                    <div class="section-heading mt-30" style="background-color: #f2f2f2; padding: 15px; border-radius: 5px; text-align: center;">
                        <h5 style="margin: 0;">Panduan Penggunaan Aplikasi <strong>ASRI</strong></h5>
                    </div>

                    <div class="content" style="margin-top: 20px;">
                        <div class="pdf-container">
                            <a href="unduhan/Juknis ASRI Juli 2024.pdf" target="_blank" class="pdf-link">
                                <img src="img/JUKNISASRI.jpg" alt="Document 6 Cover" class="pdf-cover">
                                <p>Juknis ASRI</p>
                            </a>
                            <a href="unduhan/Module Perawatan.pdf" target="_blank" class="pdf-link">
                                <img src="img/perawatan.jpg" alt="Document 1 Cover" class="pdf-cover">
                                <p>Module Perawatan</p>
                            </a>
                            <a href="unduhan/Module Pasien (Kirim Satu Sehat).pdf" target="_blank" class="pdf-link">
                                <img src="img/pasien.jpg" alt="Document 2 Cover" class="pdf-cover">
                                <p>Module Pasien <br>(Kirim SATUSEHAT)</p>
                            </a>
                            <a href="unduhan/Module Kunjungan TPMDG (RME Kirim Satu Sehat).pdf" target="_blank" class="pdf-link">
                                <img src="img/kunjungan tpmdg.jpg" alt="Document 3 Cover" class="pdf-cover">
                                <p>Module Kunjungan <br>TPMDG</p>
                            </a>
                            <a href="unduhan/Module Kunjungan TPMD (RME Kirim Satu Sehat).pdf" target="_blank" class="pdf-link">
                                <img src="img/kunjungantpmd.jpg" alt="Document 4 Cover" class="pdf-cover">
                                <p>Module Kunjungan <br>TPMD</p>
                            </a>
                            <a href="unduhan/Module Daftar Layanan.pdf" target="_blank" class="pdf-link">
                                <img src="img/DAFTARLAYANAN.jpg" alt="Document 5 Cover" class="pdf-cover">
                                <p>Module Daftar Layanan</p>
                            </a>
                            <a href="unduhan/Module Daftar Farmasi.pdf" target="_blank" class="pdf-link">
                                <img src="img/DAFTAR FARMASI.jpg" alt="Document 6 Cover" class="pdf-cover">
                                <p>Module Daftar Farmasi</p>
                            </a>
                        </div>
                    </div>

                    <div class="section-heading mt-30">
                        <h5>Video Tutorial Penggunaan Aplikasi <strong>ASRI</strong></h5>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-2">
                            <div class="embed-responsive embed-responsive-16by9">
                                <iframe class="embed-responsive-item" src="https://www.youtube.com/embed/videoseries?list=PLib7crfsdF_DEojo1-Cky2Vc-aj_M15MI" allowfullscreen></iframe>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="embed-responsive embed-responsive-16by9">
                                <iframe class="embed-responsive-item" src="https://www.youtube.com/embed/sbbcv92W1Es" allowfullscreen></iframe>
                            </div>
                        </div>
                    </div>
                    <p> 
                        Silahkan kunjungi halaman Youtube berikut untuk mendapatkan video tutorial lainnya seputar penggunaan aplikasi <strong>ASRI</strong><br>
                        <a href="https://www.youtube.com/embed/videoseries?list=PLib7crfsdF_DEojo1-Cky2Vc-aj_M15MI" target="_blank" class="buttonArtikelLainnya">Kunjungi Youtube ASRI Support</a>
                    </p> 

                    <!--grafik asri -->
                    <div class="section-heading mt-30">
                        <h5>Rekap Jumlah Pengguna <strong>ASRI</strong> Nasional</h5>
                    </div>

                    <div class="row mt-4">
                        <div class="col-md-12">
                            <canvas id="myChart" width="400" height="200"></canvas>
                        </div>
                    </div>

                    <div class="section-heading mt-30">
                        <h5>Kendala dalam Penggunaan Aplikasi <strong>ASRI</strong></h5>
                    </div>

                    <div class="row">
                        <div class="col-md-4 border">
                            <a href="unduhan/Juknis Mantis untuk TPMD dan TPMDG.pdf" target="_blank" class="pdf-link">
                                <img src="img/juknis mantis.jpg" alt="mantis">
                                <p>Juknis Mantis</p>
                            </a>
                        </div>
                        <div class="col-md-8">
                            <p>
                                Apabila mengalami kendala dalam penggunaan aplikasi ASRI, Direktorat Jenderal Pelayanan Kesehatan telah menyediakan situs pelaporan kendala yang dikenal dengan MANTIS. Silakan klik 
                                tombol dibawah untuk mengakses situs pelaporan kendala.
                            </p>
                            <a href="https://ts-yankes.kemkes.go.id/" target="_blank" class="buttonArtikelLainnya">Kunjungi Mantis</a><br><br>
                            <p>
                                Pelaporan kendala/pertanyaan dapat diajukan melalui:<br>
                                Email: <b><a href="mailto:asri@kemkes.go.id">asri@kemkes.go.id</a></b><br>
                                WA: <b><a href="https://wa.me/6285819016241">085819016241</a></b>
                            </p>
                        </div>
                    </div> 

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

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
        var ctx = document.getElementById('myChart').getContext('2d');
        var data = <?php echo json_encode($user_data); ?>;
        
        var labels = data.map(function(item) {
            return item.prov;
        });

        var jumlahPengguna = data.map(function(item) {
            return item.jumlah;
        });

        var myChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Jumlah Pengguna ASRI',
                    data: jumlahPengguna,
                    backgroundColor: 'rgba(75, 192, 192, 0.2)',
                    borderColor: 'rgba(75, 192, 192, 1)',
                    borderWidth: 1,
                    hoverBackgroundColor: 'rgba(75, 192, 192, 0.3)',
                    hoverBorderColor: 'rgba(75, 192, 192, 1)'
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false
                    },
                    title: {
                        display: true,
                        text: 'Jumlah Pengguna ASRI di Tiap Provinsi',
                        font: {
                            size: 18
                        }
                    }
                },
                scales: {
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            maxRotation: 90,
                            minRotation: 45,
                            autoSkip: false,
                            font: {
                                size: 12
                            }
                        }
                    },
                    y: {
                        grid: {
                            color: 'rgba(200, 200, 200, 0.3)',
                            borderDash: [5, 5]
                        },
                        beginAtZero: true,
                        ticks: {
                            stepSize: 50
                        }
                    }
                }
            }
        });
    </script>
