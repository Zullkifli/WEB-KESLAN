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
    a:hover {
            color: #0E7478;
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
            body {
                font-family: 'Poppins', sans-serif;
                background-color: #FFFFF0;
            }

            h1,
            h2,
            h3,
            h4,
            h5,
            h6 {
                font-family: 'Poppins', sans-serif;
            }

            p,
            span,
            button,
            ul,
            li {
                font-family: 'Poppins', sans-serif;
            }

            a,
            a:hover,
            a:focus {
                font-family: 'Poppins', sans-serif;
            }

            .font-poppins {
                font-family: 'Poppins', sans-serif;
            }

            .custom-header {
            background-color: #ffffff;
            padding: 10px 20px;
            border-radius: 5px;
          }
          .card-body {
            padding: 20px;
          }
          .container {
            margin-top: 5px;
        }

          .steam-cell-head {
            font-style:italic; 
            color:black;
        }

        /* Mobile styles */
        @media screen and (max-width: 600px) {
            table, thead, tbody, th, td, tr {
                display: block;
            }
            thead tr {
                position: absolute;
                top: -9999px;
                left: -9999px;
            }
            tr {
                margin-bottom: 15px;
            }
            td {
                border: none;
                position: relative;
                padding-left: 50%;
            }
            td:before {
                position: absolute;
                top: 6px;
                left: 6px;
                width: 45%;
                padding-right: 10px;
                white-space: nowrap;
                content: attr(data-label);
                font-weight: bold;
            }
        }

        </style>


<div class="mag-breadcrumb py-3">
  <div class="container">
      <div class="row">
          <div class="col-12">
              <nav aria-label="breadcrumb">
                  <ol class="breadcrumb">
                      <li class="breadcrumb-item"><a href="https://keslan.kemkes.go.id"><i class="fa fa-home" aria-hidden="true"></i> Beranda</a></li>
                      <li class="breadcrumb-item"><a href="terapiselpunca">Sel Punca</a></li>
                      <li class="breadcrumb-item active" aria-current="page">Tabel Regulasi</li>
                  </ol>
              </nav>
          </div>
      </div>
  </div>
</div>

<div class="container">
    <div class="card shadow-sm"style="border-top-left-radius: 0%; border-top-right-radius: 0%; border-bottom-right-radius: 0%; border-bottom-left-radius: 0%;">
        <div class="card-body">
            <div class="row">
                <div class="container">
                    <div >
                        <div class="d-flex flex-row">
                            <div>
                            <h5 style="margin:0%">Daftar Regulasi Sel Punca<span class="steam-cell-head">(Stem Cell)</span></h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
    <section class="regulasi">
    <div class="container">
            <table class="table tabel-hover table-striped table-bordered" style="margin-top: -7px;">
                <thead class="thead-dark">
                    <tr>
                        <th scope="col">No
                        </th>
                        <th scope="col">Nama Regulasi
                        </th>
                        <th scope="col">Tentang</th>
                        <th scope="col">PDF</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no=1?>
                    <?php foreach($regulasi as $reg): ?>
                        <tr>
                            <td><?php echo $no++ ?></td>
                            <td><?php echo $reg['nama_regulasi']?></td>
                            <td><?php echo $reg['tentang_regulasi']?></td>
                            <td><a href="<?php echo $reg['file_regulasi']?>">Lihat</a></td>
                        </tr>
                    <?php endforeach;?>
                </tbody>
            </table>
        </div>
    </section>

<script>
    $(window).on('load', function() {
        $('#modalInfo').modal('show');
    });
</script>
<!-- ##### About Us Area End ##### -->





