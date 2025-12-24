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


<style>
        * {
            padding: 0;
            margin: 0;
          }
          body {
            font-family: 'Poppins', sans-serif;
            background-color: #FFFFF0;
          }
          html {
            scroll-behavior: smooth;
            
          }

          ul {
        
        padding-left: 0;  /* Menghapus padding default */
        counter-reset: list-counter; /* Reset counter */
        }

    .dd-spasi {
        margin-left: 30px;
        text-align:left;
        text-indent: -20px; /* Mengatur tab pada baris pertama */
        padding-left: 20px; /* Menjaga jarak baris berikutnya dengan tab baris pertama */
    }


 .number .number1{
    padding-left: 30px;  
    text-align: justify; 
    position: relative;  
}

          .number li::before {
            counter-increment: list-counter; 
    content: counter(list-counter) ". "; 
    color: #777777; 
    position: absolute; 
    left: 0; 
    top: 0; 

          }

          
          h1,
          h2,
          h3,
          h4,
          h5,
          h6 {
            font-family: "Poppins", sans-serif;
          }
          
          p,
          span,
          button,
          ul,
          li {
            font-family: "Poppins", sans-serif;
            color: #777777;
            text-align: justify;
          }
          
          a,
          a:hover,
          a:focus {
            font-family: "Poppins", sans-serif;
          }

          .fayaskes a {
            transition: transform 0.3s ease;
          }

          .fayaskes:hover .card-body{
            transform: scale(1.1);

          }

        .fayaskes:hover .card-title, 
        .fayaskes:hover .card-text {
            color: #0E7478; /* Ganti dengan warna yang diinginkan */
        }

        .card-body {
            transition: transform 0.3s ease;
        }

          .fayaskes h5 {
            font-family: "Poppins", sans-serif;
            color: #777777;
          }

          
          .card-app {
    display: block;
    border-radius: 12px;
    position: relative;
    word-wrap: break-word;
    height: 200px;
    width: 250px;
}
        
          
          .font-poppins {
            font-family: "Poppins", sans-serif;
          }
          

          .breadcrumb a {
            color: #000000;
          }

          
          .breadcrumb-item a:hover {
            text-decoration: none;
        
          }
          
          .custom-header {
            background-color: #f5f7f6;
            padding: 10px 20px;
            border-radius: 5px;
          }
          
          
          .custom-header h5 {
            margin: 0;
            font-weight: bold;
            padding: 5px flex;
            
          }
          .tombol {
            padding: 10px;
            margin-left: 30px;
            background-color: #18b2a2;
            border: none;
            border-radius: 5px;
            color: white;
            font-weight: 500;
        }

            
            .tombol:hover {
                background-color: #0E7478;
                text-decoration: none;
                color: white;
            }

            .text-justify {
                text-align: justify;
            }
        a:hover {
            text-decoration: underline;
        }
          
          .dist-list1 li{
            list-style: disc;
            text-align:justify
          }
          
          

        .card-body {
            padding: 30px;
          }

        .steam-cell-head {
            font-style:italic; 
            color:black;
        }

        .container {
            margin-top: 20px;
        }

        p {
            text-align: justify;
            margin: 0%;
        }

        .nav-item :hover {
            color: #0E7478;
            font-weight:500
        }

        .nav-link {
            padding: 0px 0px 0px 20px;
             
        }
        
        .breadcrumb {
            margin: 0%;
        }

        a:hover {
            color: #0E7478;
        }
        .isi-li{
            padding: 0px;
        }
          

        /* Mobile styles */
@media screen and (max-width: 600px) {
    .spasi-yt {
        margin-top: 10px;
    }
}


    </style>


<!-- ##### Breadcrumb Area End ##### -->
<div class="mag-breadcrumb py-3">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="https://keslan.kemkes.go.id/"><i class="fa fa-home" aria-hidden="true"></i> Beranda</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Sel punca</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

<div class="mag-breadcrumb" style="margin-bottom: 20px;">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb" style="padding: 12px 16px; justify-content:center;">
                              <li class="nav-item">
                                <a class="nav-link" href="#info_fasyankes">List Fasyankes</a>
                              </li>
                              <li class="nav-item">
                                <a class="nav-link" href="#regulasi">Regulasi</a>
                              </li>
                              <li class="nav-item">
                                <a class="nav-link" href="#video">Video</a>
                              </li>
                              <li class="nav-item">
                                <a class="nav-link" href="#info">Info</a>
                              </li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
</div>

<div class="container" style="margin-top: 0%;">
        <img src="img/gambar/Group 1.png" alt="logoselpunca" class="img-fluid w-100" style="border-bottom-left-radius: 0%; border-bottom-right-radius: 0%; height: 200px;">
        <div class="card shadow-sm"style="border-top-left-radius: 0%; border-top-right-radius: 0%;">
            <div class="card-body">


                <section id="apa_itu_selpunca">
                    <div class="container">
                        <img src="img/gambar/logo_h.png" class="rounded float-left" alt="" style="width:20px;height:45px;">
                        <div class="custom-header ">
                            <div class="d-flex flex-row" style="margin-left: 30px;">
                                <div class="kotak-header">
                                <h5>Apa Itu Sel Punca <span class="steam-cell-head">(Stem Cell)</span> ?</h5>
                                </div>
                            </div>
                        </div>
                            <div class="row mt-3">
                                <div class="col-md">
                                    <ul class="dist-list1 col-md " style="margin-left: 5px;" >
                                        <li class="rata2"><strong>Sel Punca <span style="font-style: italic;">(Stem Cell)</span></strong> adalah Sel induk yang memiliki kemampuan untuk memperbanyak diri dan berubah menjadi berbagai jenis sel.</li>
                                        <li>Sel induk ini mampu meregenerasi  sel yang mengalami kerusakan dan berpotensi untuk memperbaiki sistem imun</li>
                                        <li>Contohnya yaitu pada pasien peradangan sendi lutut (osteoarthritis), dimana jaringan tulang rawan nya mengalami penipisan sehingga mengganggu kualitas hidup pasien dalam beraktivitas. sel punca  memiliki potensi untuk melakukan regenerasi/ perbaikan tulang rawan  sehingga terdapat perbaikan fungsi.</li>
                                    </ul>
                                </div>
                            </div>
                    </div>
                </section>

                <section id="manfaat_selpunca">
                    <div class="container" >
                        <img src="img/gambar/logo_h.png" class="logo-kotak rounded float-left " alt="" style="width:20px;height:45px;">
                        <div class="custom-header ">
                            <div class="d-flex flex-row" style="margin-left: 30px;">
                                <div class="kotak-header">
                                <h5>Apa Manfaat Terapi Sel Punca <span class="steam-cell-head">(Stem Cell)</span> ?</h5>
                                </div>
                            </div>
                        </div>
                            <div class="row mt-3">
                                <div class="col-md">
                                    <p>
                                        Pelayanan dengan Terapi <strong>Sel Punca <span style="font-style: italic;">(Stem Cell)</span></strong> saat ini masih terus dikembangkan khususnya untuk berbagai penyakit kronis dan penyakit degeneratif yang belum bisa disembuhkan dengan obat-obatan yang sudah ada. 
                                        <br>Beberapa potensi <strong>Sel Punca <span style="font-style: italic;">(Stem Cell)</span></strong> diantaranya yaitu dapat meredakan peradangan, menjaga keseimbangan sistem imun, agen anti-mikrobial, dan lain-lain. 
                                        <br>Potensi tersebut dapat dimanfaatkan dalam proses penyembuhan penyakit degeneratif seperti;
                                    </p>
                                    <ul class="dist-list1 col-md" style="margin-left: 5px;">
                                        <li>Kasus Orthopedi (Tulang) </li>
                                        <li>Stroke</li>
                                        <li>Jantung</li>
                                        <li>Luka Bakar</li>
                                        <li>Kebotakan</li>
                                        <li>dll.</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                </section>

                <section id="risiko_selpunca">
                    <div class="container">
                        <img src="img/gambar/logo_h.png" class="rounded float-left" alt="" style="width:20px;height:45px;">
                        <div class="custom-header ">
                            <div class="d-flex flex-row" style="margin-left: 30px;">
                                <div class="kotak-header">
                                <h5>Apakah Sel Punca <span class="steam-cell-head">(Stem Cell)</span> Ada Risiko Yang Dapat Membahayakan?</h5>
                                </div>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-md">
                                <ul class="col-md dist-list1 text-justify" style="margin-left: 5px;">
                                    <li>Setiap terapi yang dilakukan pasti memiliki risiko. risiko pemberian <strong>Sel Punca <span style="font-style: italic;">(Stem Cell)</span></strong> dipengaruhi oleh beberapa faktor diantaranya :</li>
                                    <dl style="margin: 0px;">
                                        <dd class="dd-spasi">a. Kondisi pasien (pasien harus memenuhi persyaratan screening, resiko reaksi hipersensitivitas),</dd>
                                        <dd class="dd-spasi">b. Kualitas produk sel punca yang digunakan,</dd>
                                        <dd class="dd-spasi">c. Metode, dosis, rute administrasi,</dd>
                                        <dd class="dd-spasi">d. Secara umum, terapi sel dapat menimbulkan respon imun yang tidak diinginkan, peningkatan risiko terjadinya tumor, dan toksisitas serta hipersesitivitas pada pasien tertentu.</dd>                                                                            
                                    </dl>
                                    <li>Oleh sebab itu, pelaksanaan terapi harus dilakukan oleh dokter sesuai keahliannya dan di fasyankes yang mendapat izin. </a></span></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </section>

                <section id="selpunca_yg_diperbolehkan">
                    <div class="container" style="margin-top: 20px;">
                        <img src="img/gambar/logo_h.png" class="rounded float-left" alt="" style="width:20px;height:45px;">
                        <div class="custom-header ">
                            <div class="d-flex flex-row" style="margin-left: 30px;">
                                <div class="kotak-header">
                                <h5>Sel Punca <span class="steam-cell-head">(Stem Cell)</span> Yang Seperti Apa Yang Boleh Digunakan di Indonesia?</h5>
                                </div>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-md">
                                 <ul class="col-md dist-list1" style="margin-left: 5px;">
                                    <li><strong>Sel Punca <span style="font-style: italic;">(Stem Cell)</span></strong> yang boleh digunakan di Indonesia tidak boleh berasal dari sel embrio, selain manusia, dan tidak digunakan untuk cloning</li>
                                    <li><strong>Sel Punca <span style="font-style: italic;">(Stem Cell)</span></strong> yang digunakan harus diperoleh dari fasilitas laboratorium pengolah yang mendapatkan izin dari Kemenkes dan/atau BPOM</li>
                                    <li>Oleh sebab itu, dokter, RS, dan masyarakat perlu memperhatikan sumber <strong>Sel Punca <span style="font-style: italic;">(Stem Cell)</span></strong> yang digunakan.</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </section>

                <section id="penelitian_berbasislayanan">
                    <div class="container">
                       <img src="img/gambar/logo_h.png" class="rounded float-left" alt="" style="width:20px;height:45px;">
                       <div class="custom-header ">
                           <div class="d-flex flex-row" style="margin-left: 30px;">
                               <div class="kotak-header">
                               <h5>Penelitian Berbasis Layanan Itu Apa?</h5>
                               </div>
                           </div>
                       </div>
                           <div class="row mt-3">
                               <div class="col-md">
                                   <p>
                                    Penelitian berbasis pelayanan merupakan penelitian translasional dan aplikasi terapi Sel Punca dan/atau Sel yang dilakukan terhadap Pasien sebagai subyek penelitian.
                                   </p>
                                   <p style="margin-top: 5px;">Penelitian berbasis pelayanan mengikuti protokol yang ketat untuk memastikan keselamatan, efektivitas, dan standar etika sebelum ditawarkan sebagai opsi pengobatan</p>
                               </div>
                           </div>
                   </div>
                </section>

                <section id="penelitian_yg_dilakukan">
                    <div class="container">
                        <img src="img/gambar/logo_h.png" class="rounded float-left" alt="" style="width:20px;height:45px;">
                        <div class="custom-header ">
                            <div class="d-flex flex-row" style="margin-left: 30px;">
                                <div class="kotak-header">
                                <h5>Penelitian Apa Saja Yang Sudah Dilakukan di RS Terkait Pelayanan Sel Punca<span class="steam-cell-head"> (Stem Cell)</span> ?</h5>
                                </div>
                            </div>

                        </div>
                            <div class="row mt-3">
                                <div class="col-md">
                                    <div class="d-flex flex-wrap">
                                        <ul class="dist-list1 col-md" style="margin-left: 5px;">
                                            <li>Orthopedi</li>
                                            <li>Kanker</li>
                                            <li>Jantung</li>
                                            <li>Cerebral palsy</li>
                                        </ul>
                                        <ul class="dist-list1 col-md" style="margin-left: 5px;">
                                            <li>Retinitis pigmentosa</li>
                                            <li>Stroke ischemic</li>
                                            <li>PCOS</li>
                                            <li>Acute Myocardial Infarction</li>
                                        </ul>
                                        <ul class="dist-list1 col-md" style="margin-left: 5px;">
                                            <li>Osteoarthritis</li>
                                            <li>Diabetes mellitus</li>
                                            <li>Liver cirrhosis</li>
                                            <li id="info_fasyankes">dll.</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                         </div>
                </section>

                <section>
                    <div class="container" >
                        <img src="img/gambar/logo_h.png" class="rounded float-left" alt="" style="width:20px;height:45px;">
                        <div class="custom-header">
                            <div class="d-flex flex-row" style="margin-left: 30px;">
                                <div class="kotak-header">
                                <h5>Dimana Bisa Didapatkan Pelayanan Terapi Sel Punca <span class="steam-cell-head">(Stem Cell)</span> ?</h5>
                                </div>
                            </div>
                        </div>
                            <div class="row mt-3">
                                <div class="col-md">
                                    <ul class="col-md dist-list1" style="margin-left: 5px; ">
                                        <li>
                                            Regulasi Kementerian Kesehatan menyatakan bahwa skema penelitian berbasis pelayanan hanya dilaksanakan di RS yang ditetapkan pemerintah atau afiliasinya.
                                        </li>
                                        <li>
                                            Pengembangan pelayanan terapi <strong>Sel Punca <span style="font-style: italic;">(Stem Cell)</span></strong> dilakukan secara bertahap, dimulai dari penelitian klinis, hingga penyusunan standar pelayanan nasional yang nantinya disahkan oleh Menteri sehingga dapat diberikan di fasilitas pelayanan kesehatan.
                                        </li>
                                        <li>
                                            Bila standar tersebut telah disetujui oleh kemenkes, maka pelayanan <strong>Sel Punca <span style="font-style: italic;">(Stem Cell)</span></strong> dapat dilakukan di seluruh Indonesia. informasi standar layanan yang disetujui kementrian kesehatan tercantum dalam link berikut. <a href="#" style="color: #0E7478; ">(klik disini)</a>
                                        </li>
                                        <li>
                                            Mengapa pelayanannya harus bertahap? hal ini dilakukan untuk menjamin keamanan dan keselamatan pasien.
                                        </li>
                                    </ul>
                                </div>
                            </div>
                                <div class="col-md-12 text-center mt-4">
                                    <h5 style="color: #777777; font-weight: bold;">Daftar Fasyankes Penyelenggara Sel Punca</h5>

                                </div>
                            <div>
                                <div class="d-flex flex-wrap justify-content-center">
                                    <div class="col-sm-4 text-center fayaskes" style="max-width: 300px;" >
                                        <a href="selpuncafaskes#rumahsakit" style="text-decoration: none;">
                                            <div class="card-app1">
                                                <div class="card-body">
                                                    <h5 class="card-title">Rumah Sakit</h5>
                                                    <div class="d-flex" style="justify-content: center;">
                                                        <img src="img/gambar/hospital.jpeg" alt="" style="width: 60px; height: 60px;">
                                                        <p class="card-text" style="font-size: 40px; margin-left: 60px; padding-top: -20px;">16</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                    <div class="col-sm-4 text-center fayaskes" style="max-width: 300px;" class="fayaskes">
                                        <a href="selpuncafaskes#labolatorium" style="text-decoration: none;">
                                            <div class="card-app1">
                                                <div class="card-body">
                                                    <h5 class="card-title">Laboratorium</h5>
                                                    <div class="d-flex" style="justify-content: center;">
                                                        <img src="img/gambar/laboratory.jpeg" alt="" style="width: 60px; height: 60px;">
                                                        <p class="card-text" style="font-size: 40px; margin-left: 60px; padding-top: -20px;">12</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                    <div class="col-sm-4 text-center fayaskes" style="max-width: 300px;" class="fayaskes">
                                        <a href="selpuncafaskes#banksel" style="text-decoration: none;">
                                            <div class="card-app">
                                                <div class="card-body">
                                                    <h5 class="card-title">Bank Sel</h5>
                                                    <div class="d-flex" style="justify-content: center;">
                                                        <img src="img/gambar/bank.jpeg" alt="" style="width: 60px; height: 60px;">
                                                        <p class="card-text" style="font-size: 40px; margin-left: 60px; padding-top: -20px;">4</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                            </div>
                    </div>
                </section>


                    

                <section id="klinik_selpunca">
                    <div class="container">
                        <img src="img/gambar/logo_h.png" class="rounded float-left" alt="" style="width:20px;height:45px;">
                        <div class="custom-header ">
                            <div class="d-flex flex-row" style="margin-left: 30px;">
                                <div class="kotak-header">
                                <h5>Apakah Terapi Ini Bisa Dilakukan di Klinik?</h5>
                                </div>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-md">
                                <ul class="col-md dist-list1" style="margin-left: 5px; ">
                                    <li>
                                        Pemberian terapi <strong>Sel Punca <span style="font-style: italic;">(Stem Cell)</span></strong> harus dilakukan oleh tenaga ahli profesi yang sesuai dengan kompetensinya.
                                    </li>
                                    <li>Hingga saat ini, terapi sel punca di klinik masih terbatas pada penggunaan terapi secara: 
                                        <dl style="margin: 0px;">
                                            <dd style="margin: 0px;" class="dd-spasi">a. lokal seperti: penyuntikan diarea lutut, penyuntikan di kulit</dd>
                                            <dd style="margin: 0px;" class="dd-spasi">b. topikal seperti: pengolesan produk sel di area wajah atau kulit</dd>
                                        </dl>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </section>                  
                    
                    


                <section id="regulasi">
                    <div class="container">
                        <img src="img/gambar/logo_h.png" class="rounded float-left" alt="" style="width:20px;height:45px;">
                        <div class="custom-header ">
                            <div class="d-flex flex-row" style="margin-left: 30px;">
                                <div class="kotak-header">
                                <h5>Laboratorium Pengolah Mana Saja Yang Sudah Berizin?</h5>
                                </div>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-md">
                                    <img src="img/gambar/labolatorium.jpg" alt="labolatorium_img" style="width: 150px;height:150px; float:left; margin-right:30px;">
                                    <p>
                                        Beberapa fasilitas laboratorium pengolahan <strong>Sel Punca <span style="font-style: italic;">(Stem Cell)</span></strong> telah memiliki izin operasional. diantaranya yaitu; <a href="selpuncafaskes" style="color: #0E7478; ">Lihat daftar fasilitas </a></p>
                            </div>
                        </div>
                    </div>
                </section>
                    




                <section id="">
                        <div class="container" style="margin-top: 20px;" >
                            <img src="img/gambar/logo_h.png" class="rounded float-left" alt="" style="width:20px;height:45px;">
                            <div class="custom-header ">
                                <div class="d-flex flex-row" style="margin-left: 30px;">
                                    <div class="kotak-header">
                                    <h5>Regulasi</h5>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-3">
                                <div class="col-md">
                                    <ul class="col-md dist-list1" style="margin-left: 5px;">
                                        <li>Undang Undang No. 17 tahun 2023  tentang Kesehatan. </li>
                                        <li>Peraturan pemerintah 28 Tahun 2024 tentang Petunjuk Pelaksana Undang Undang Kesehatan.</li>
                                        <li>Permenkes NO 14 TAHUN 2021 Standar Kegiatan Usaha Dan Produk Pada Penyelenggaraan Perizinan Berusaha Berbasis Risiko Sektor Kesehatan.
                                        </li>
                                        <a  href="Selpuncaregulasi"  style="color: #0E7478;" id="video">Lihat Lebih banyak </a>
                                    </ul>
                                    
                                </div>
                            </div>     
                        </div>
                </section>
                    
                
                        <div  class="container" >
                            <img src="img/gambar/logo_h.png" class="rounded float-left" alt="" style="width:20px;height:45px;">
                            <div class="custom-header ">
                                <div class="d-flex flex-row" style="margin-left: 30px;">
                                    <div class="kotak-header">
                                    <h5>Video</h5>
                                    </div>
                                </div>
                            </div>
                            <div class="row" style="margin-top: 20px;">
                                <div class="col-md-6">
                                    <div class="embed-responsive embed-responsive-16by9"  style="border-radius: 5px;">
                                        <iframe class="embed-responsive-item" src="https://www.youtube.com/embed/xKcLbxcc6oU" allowfullscreen></iframe>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="embed-responsive embed-responsive-16by9 spasi-yt"  style="border-radius: 5px;">
                                        <iframe class="embed-responsive-item" src="https://www.youtube.com/embed/Yp5vXmoK4Js" allowfullscreen></iframe>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <section id="komite">
                            <div class="container">
                                <img src="img/gambar/logo_h.png" class="rounded float-left" alt="" style="width:20px;height:45px;">
                                <div class="custom-header ">
                                    <div class="d-flex flex-row" style="margin-left: 30px;">
                                        <div class="kotak-header">
                                        <h5>Komite</h5>
                                        </div>
                                    </div>
                                </div>
    
                                <div class="container text-center">
                                    <div class="row">
                                      <div class="col" style="padding-left: 0%;">
                                        <img src="img/gambar/komitefoto1.png" alt="" style="width: 500px;">
                                      </div>
                                      <div class="col" style="padding-right: 0%;">
                                        <img src="img/gambar/komitefoto2.png" alt="" style="width: 500px;">
                                      </div>
                                    </div>
                                </div>
    
                                    <div class="row mt-3">
                                        <div class="col-md">
                                            <p >
                                                Berdasarkan Keputusan Menteri Kesehatan Nomor  5679 tahun 2021 tentang Komite Pengembangan Sel Punca dan Sel.
                                            </p>
                                            <p>Komite sebagaimana dimaksud bertugas:</p>
                                            <ul class="number">
                                                <li class="number1">
                                                Memberikan masukan dan pertimbangan kepada Menteri dalam pengambilan kebijakan pengembangan sel punca,dan sel, termasuk pembinaan dan pengawasan pelayanan
                                                bank jaringan dan sel punca di fasilitas pelayanan kesehatan; 
                                                </li>
                                                <li class="number1">Berkoordinasi dengan instansi dan lembaga terkait;
                                                </li>
                                                <li class="number1">Memberikan rekomendasi pemberian dan pencabutan izin pengembangan sel punca dan rekayasa jaringan di fasilitas pelayanan kesehatan;
                                                </li>
                                                <li class="number1">
                                                Membina etika dalam penelitian dan pelayanan sel punca dan rekayasa jaringan;
                                                </li>
                                                <li class="number1">
                                                Membentuk jejaring peneliti pada lembaga-lembaga penelitian berbasis pelayanan/penyelenggaraan pelayanan sel punca dan rekayasa jaringan;
                                                </li>
                                                <li class="number1">
                                                Membuat laporan pelaksanaan pembinaan dan pengawasan secara berkala kepada Menteri paling sedikit 2 (dua) kali dalam 1 (satu) tahun; dan
                                                </li>
                                                <li class="number1">
                                                Membuat laporan kepada Menteri pada akhir masa jabatannya
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                            </div>
                    </section>


                <section id="info">
                        <div class="container" >
                            <img src="img/gambar/logo_h.png" class="rounded float-left" alt="" style="width:20px;height:45px;">
                            <div class="custom-header ">
                                <div class="d-flex flex-row" style="margin-left: 30px;">
                                    <div class="kotak-header">
                                    <h5>Informasi Lebih Lanjut Mengenai Sel Punca <span class="steam-cell-head">(Stem Cell)</span></h5>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-3">
                                <div class="col-md">
                                    <p>Pelaporan kendala/pertanyaan dapat diajukan melalui :
                                        <br>Email: 
                                    <a href="mailto:teknokes.tkpk@kemkes.go.id" style="color: #0E7478;">teknokes.tkpk@kemkes.go.id</a>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>
            </div>
        </div>
</div>

<!-- ##### About Us Area Start ##### -->


<script>
    $(window).on('load', function() {
        $('#modalInfo').modal('show');
    });
</script>
<!-- ##### About Us Area End ##### -->





