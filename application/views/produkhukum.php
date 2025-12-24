<style type="text/css">
    .columnjudul {
        width: 30%;
    }

    .columnisiartikel {
        width: 35%;
    }

    .columntglposting {
        width: 15%;
    }

    .columntglupdate {
        width: 15%;
    }

    @media only screen and (max-width: 800px) {

        /* Force table to not be like tables anymore */
        #no-more-tables table,
        #no-more-tables thead,
        #no-more-tables tbody,
        #no-more-tables th,
        #no-more-tables td,
        #no-more-tables tr {
            display: block;
        }

        .columnjudul {
            width: 100%;
        }

        .columnkategori {
            width: 100%;
        }

        .columntglposting {
            width: 100%;
        }

        .columntglupdate {
            width: 100%;
        }

        /* Hide table headers (but not display: none;, for accessibility) */
        #no-more-tables thead tr {
            position: absolute;
            top: -9999px;
            left: -9999px;
        }

        #no-more-tables tr {
            border: 1px solid #ccc;
        }

        #no-more-tables td {
            /* Behave like a "row" */
            border: none;
            border-bottom: 1px solid #eee;
            position: relative;
            padding-left: 50%;
            white-space: normal;
            text-align: left;
        }

        #no-more-tables td:before {
            /* Now like a table header */
            position: absolute;
            /* Top/left values mimic padding */

            left: 6px;
            width: 45%;
            padding-right: 10px;
            white-space: nowrap;
            text-align: left;
            font-weight: bold;
        }

        /*
		Label the data
		*/
        #no-more-tables td:before {
            content: attr(data-title);
        }
    }
</style>

<style>
    .dataTables_wrapper .dataTables_length select {
        padding: 10px;
    }

    .dataTables_length {
        margin-top: 20px;
    }
    .dataTables_filter input { 
        background: #fcfcfc;
        border-radius: 20px;
        padding-left: 10px;
        margin-top: 35px;
        height: 35px;
        font-size: 14px;
        box-shadow: 0 0 3px #ccc, 0 10px 15px #ebebeb inset;
    }

    .dataTables_length select {
        background: #fcfcfc;
        border-radius: 20px;
        padding: 0 10px 0 10px;
        font-size: 14px;
        box-shadow: 0 0 3px #ccc, 0 10px 15px #ebebeb inset;
    }

    .table-striped>tbody>tr:nth-child(odd)>td,
    tr.found{
        /* background-color: #F1EEC6; */
    }

    .dataTables_scroll {
        margin-bottom: 20px;
    }

    /* untuk iframe */
    /* Container untuk Iframe */
.iframe-container {
    position: relative;
    padding-top: 56.25%; /* Rasio 16:9 */
    width: 100%;
    height: 0;
    margin-top: 20px; /* Jarak atas untuk pemisah dari elemen lain */
    margin-bottom: 20px; /* Jarak bawah untuk pemisah dari elemen lain */
}

.iframe-container iframe {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    border: 0;
}

/* Responsif */
@media (max-width: 768px) {
    .iframe-container {
        padding-top: 75%; /* Menyesuaikan rasio aspek untuk layar lebih kecil */
    }
}

.library-section {
    padding: 40px 0;
}

.bookshelf {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
    justify-content: center;
    margin-bottom: 20px;
}

.book {
    cursor: pointer;
    text-align: center;
    width: 150px;
}

.book img {
    width: 100%;
    border-radius: 8px;
}

.flipbook-container {
    display: none; /* Sembunyikan flipbook container secara default */
    position: relative;
    padding-top: 56.25%; /* Rasio 16:9 */
    width: 100%;
    height: 0;
    margin-top: 20px;
}

.flipbook-container iframe {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    border: 0;
}

</style>




<link rel="stylesheet" type="text/css" href="<?php echo base_url() ?>css/DataTables/DataTables-1.12.1/css/dataTables.bootstrap.min.css" />
<style>
    table.dataTable thead>tr>th.sorting:before, table.dataTable thead>tr>th.sorting_asc:before, table.dataTable thead>tr>th.sorting_desc:before, table.dataTable thead>tr>th.sorting_asc_disabled:before, table.dataTable thead>tr>th.sorting_desc_disabled:before, table.dataTable thead>tr>td.sorting:before, table.dataTable thead>tr>td.sorting_asc:before, table.dataTable thead>tr>td.sorting_desc:before, table.dataTable thead>tr>td.sorting_asc_disabled:before, table.dataTable thead>tr>td.sorting_desc_disabled:before {
        bottom: 50%;
        content: "▴" !important;
    }
</style>
<script type="text/javascript" src="<?php echo base_url() ?>css/DataTables/datatables.min.js"></script>

<!-- ##### Breadcrumb Area End ##### -->
<div class="mag-breadcrumb py-3">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="#"><i class="fa fa-home" aria-hidden="true"></i> Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Produk Hukum</li>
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
            <div class="col-12 col-xl-12">
                <div class="post-details-content bg-white mb-30 p-30 box-shadow">

                    <div id="no-more-tables">
                        <h3 class="text-center text-lg font-bold w-full">
                            Produk Hukum Seputar Kesehatan Lanjutan<br/>
                        </h3>
                        <div class="text-center text-xs mt-2 mb-2">
                            <div class="">
                                <a href="<?= base_url('produkhukum') ?>" class="btn btn-info btn-sm">Semua Jenis Produk Hukum</a>
                            </div>
                            <div class="mt-1">
                                <?php foreach($jenisProdukHukum as $jenis): ?>
                                    <!-- Escape each link parameter to prevent XSS -->
                                    <a href="<?= base_url('produkhukum?id=' . htmlspecialchars((is_array($jenis) ? $jenis['id'] : $jenis->id), ENT_QUOTES, 'UTF-8')) ?>" class="mr-2 btn btn-info btn-sm">
    <?= htmlspecialchars((is_array($jenis) ? $jenis['nama'] : $jenis->nama), ENT_QUOTES, 'UTF-8') ?> 
    (<?= htmlspecialchars((is_array($jenis) ? $jenis['total'] : $jenis->total), ENT_QUOTES, 'UTF-8') ?>)
</a>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <table id="datatable" class="table table-striped table-bordered mb-3" style="width:100%">
                            <thead>
                                <tr>
                                    <th>Tentang</th>
                                    <th>Tahun</th>
                                    <th>Nomor Peraturan</th>
                                    <th>Akses</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($produkHukum as $data): ?>
                                    <tr>
                                    <td><?= htmlspecialchars((is_array($data) ? $data['tentang'] : $data->tentang), ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars((is_array($data) ? $data['tahun'] : $data->tahun), ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars((is_array($data) ? $data['nomor_peraturan'] : $data->nomor_peraturan), ENT_QUOTES, 'UTF-8') ?></td>

                                        <td>
                                        <a href="<?= sprintf('https://keslan.kemkes.go.id/unduhan/%s', htmlspecialchars((is_array($data) ? $data['url_unduhan'] : $data->url_unduhan), ENT_QUOTES, 'UTF-8')) ?>" target="_blank" class="btn btn-primary">Unduh</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>

                        <script>
                            $(document).ready(function() {
                                $('#datatable').DataTable({
                                    scrollY: '500px',
                                    scrollCollapse: true,
                                    paging: true,
                                    responsive: true,
                                    order: [1, 'desc'],
                                });
                            });
                        </script>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>


<script>
    document.addEventListener('DOMContentLoaded', function() {
        const books = document.querySelectorAll('.book');
        const flipbookContainer = document.getElementById('flipbook-container');
        const iframe = document.createElement('iframe');

        books.forEach(book => {
            book.addEventListener('click', function() {
                const flipbookUrl = this.getAttribute('data-flipbook-url');
                iframe.src = flipbookUrl;
                flipbookContainer.innerHTML = ''; // Kosongkan kontainer sebelumnya
                flipbookContainer.appendChild(iframe);
                flipbookContainer.style.display = 'block'; // Tampilkan kontainer flipbook
            });
        });
    });
</script>

