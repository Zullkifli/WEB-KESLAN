<?php
function dateIndonesia($date)
{
    if ($date != '0000-00-00') {
        $date = explode('-', $date);

        $data = $date[2] . ' ' . bulan($date[1]) . ' ' . $date[0];
    } else {
        $data = 'Format tanggal salah';
    }

    return $data;
}

function bulan($bln)
{
    $bulan = $bln;

    switch ($bulan) {
        case 1:
            $bulan = "Januari";
            break;
        case 2:
            $bulan = "Februari";
            break;
        case 3:
            $bulan = "Maret";
            break;
        case 4:
            $bulan = "April";
            break;
        case 5:
            $bulan = "Mei";
            break;
        case 6:
            $bulan = "Juni";
            break;
        case 7:
            $bulan = "Juli";
            break;
        case 8:
            $bulan = "Agustus";
            break;
        case 9:
            $bulan = "September";
            break;
        case 10:
            $bulan = "Oktober";
            break;
        case 11:
            $bulan = "November";
            break;
        case 12:
            $bulan = "Desember";
            break;
    }
    return $bulan;
}
?>

<style>
    @media only screen and (min-width: 600px) {
        .simrsgos {
            background-image: url("<?= base_url("img/simgos2.jpg"); ?>");
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
            background-size: 100%;
        }
    }

    .card-app {
        border: 1px solid #fff;
        border-radius: 12px;
        background-color: #fff;
        box-shadow: 0px 0px 5px 3px rgba(0, 0, 0, 0.1);
        height: 140px; /* tinggi seragam agar angka sejajar */
        display: flex;
        align-items: stretch;
    }

    .card-body {
        display: flex;
        flex-direction: column;
        justify-content: space-between; /* dorong angka ke bawah */
        padding: 15px;
    }

    .card-subtitle {
        font-weight: 600;
        margin-bottom: 5px;
    }

    .card-text,
    .small {
        margin: 0;
        font-size: 0.8rem;
        color: #555;
    }

    .card-number {
        font-size: 1.8rem;
        font-weight: bold;
        color: #999;
        text-align: right; /* sejajarkan angka ke kanan */
    }

    .card-app:hover {
        border-radius: 8px;
        box-shadow: 0px 0px 10px 10px rgba(0, 0, 0, 0.10) !important;
    }

    /* Added styles for monitoring heading */
    .monitoring-heading h5 {
        color: #2e7d32;              /* hijau */
        font-size: 1.35rem;
        font-weight: 700;
        margin-bottom: 0.25rem;
        letter-spacing: 0.4px;
        text-transform: none;
    }

    .monitoring-heading .subtitle {
        color: #2e7d32;
        opacity: 0.95;
        font-size: 0.95rem;
        margin-top: 0;
        margin-bottom: 0.6rem;
    }

    .monitoring-heading .accent-bar {
        width: 84px;
        height: 4px;
        background: linear-gradient(90deg, #61C3A2 0%, #2e7d32 100%);
        margin: 0.45rem auto 0.65rem;
        border-radius: 4px;
    }
</style>

<!-- ##### Breadcrumb Area End ##### -->
<div class="news-breadcrumb py-3">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo base_url('') ?>"><i class="fa fa-home" aria-hidden="true"></i> Beranda</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Pengguna Simrsgos</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

<!-- Content -->
<!-- <section class="mt-3 mb-3">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h5>Pendaftaran Pelatihan SIMGOS</h5>
                <p>Untuk faskes pengguna SIMGOS yang berminat mengikuti pelatihan SIMGOS dapat mendaftarkan diri pada link berikut  <a style="color:green"  href="https://forms.gle/Q6jvC2GCoKLY7VzHA" target="_blank">https://forms.gle/Q6jvC2GCoKLY7VzHA</a> </p>
            </div>
        </div>
    </div>
</section>

<section class="mt-3 mb-3">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h5>Undangan Pelatihan SIMGOS</h5>
                <table class="table table-striped">
                    <thead>
                        <tr>
                        <th scope="col">No</th>
                        <th scope="col">Undangan</th>
                        <th scope="col">Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td><a href="https://yankes.kemkes.go.id/undangansimgos/undanganpendampingansimgos21nov2023.pdf" target="_blank" style="color:green">Undangan Pendampingan SIMGOS</a></td>
                            <td>21 Oktober 2023</td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td><a href="https://yankes.kemkes.go.id/undangansimgos/undanganpendampingansimgos22nov2023.pdf" target="_blank" style="color:green">Undangan Pendampingan SIMGOS</a></td>
                            <td>22 Oktober 2023</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section> -->

<section class="mt-3 mb-3">
    <div class="container">
        <div class="row">
            <div class="col-md-12 text-center blog-post-heading monitoring-heading">
                <h5><i class="fa fa-heartbeat" aria-hidden="true" style="color:#2e7d32;margin-right:8px"></i>Monitoring SATU SEHAT Pengguna SIM GOS</h5>
                <div class="accent-bar" aria-hidden="true"></div>
                <p class="subtitle">Memantau keterhubungan dan integrasi fasilitas pelayanan kesehatan pengguna SIMGOS dengan SatuSehat </P>
                <p class="subtitle"><strong>(Data 03 November 2025)</strong></p>
            </div>
        </div>
        <div class="row"> 
            <div class="col-md-4 mb-3">
                <div class="card-app">
                    <div class="card-body">
                        <h6 class="card-subtitle">Mendaftar SatuSehat</h6>
                        <p class="small">Terdaftar di SATUSEHAT Portal atau telah memiliki sistem RME di DFO</p>
                        <div class="card-number">
                            <?= is_array($dashboard) ? htmlspecialchars($dashboard['mendaftar_satusehat'], ENT_QUOTES, 'UTF-8') : htmlspecialchars($dashboard->mendaftar_satusehat, ENT_QUOTES, 'UTF-8') ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-3">
                <div class="card-app">
                    <div class="card-body">
                        <h6 class="card-subtitle">Terkoneksi SatuSehat</h6>
                        <p class="small">Telah memperoleh kode akses API production dari SATUSEHAT</p>
                        <div class="card-number">
                            <?= is_array($dashboard)? htmlspecialchars($dashboard['terkoneksi_satusehat'], ENT_QUOTES, 'UTF-8'):htmlspecialchars($dashboard->terkoneksi_satusehat, ENT_QUOTES, 'UTF-8') ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-3">
                <div class="card-app">
                    <div class="card-body">
                        <h6 class="card-subtitle">Terintegrasi SatuSehat</h6>
                        <p class="small">Telah mengirimkan data ke SATUSEHAT</p>
                        <div class="card-number">
                            <?= is_array($dashboard)? htmlspecialchars($dashboard['terintegrasi_satusehat'], ENT_QUOTES, 'UTF-8'):$dashboard->terintegrasi_satusehat ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <!-- <div class="row">
            <div class="col-md-12 text-center blog-post-heading">
                <h5>Jumlah Faskes Pendampingan SIM GOS</h5>
            </div>
        </div> -->
        <!-- <div class="row">
            <div class="col-md-3">
                <div class="card-app">
                    <div class="card-body">
                        <h6 class="card-subtitle">Instalasi</h6>
                        field instalasi
                        <p class="card-text"><span style="font-size:20px"><?= is_array($dashboard)? htmlspecialchars($dashboard['instalasi'], ENT_QUOTES, 'UTF-8'):$dashboard->instalasi ?></span></p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card-app">
                    <div class="card-body">
                        <h6 class="card-subtitle">Mastering</h6>
                        field mastering
                        <p class="card-text"><span style="font-size:20px"><?= is_array($dashboard)? htmlspecialchars($dashboard['mastering'], ENT_QUOTES, 'UTF-8'):$dashboard->mastering ?></span></p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-2">
                <div class="card-app">
                    <div class="card-body">
                        <h6 class="card-subtitle">Uji Coba</h6>
                        field ujicoba
                        <p class="card-text"><span style="font-size:20px"><?= is_array($dashboard)? htmlspecialchars($dashboard['ujicoba'], ENT_QUOTES, 'UTF-8'):$dashboard->ujicoba ?></span></p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-2">
                <div class="card-app">
                    <div class="card-body">
                        <h6 class="card-subtitle">Implementasi & Integrasi</h6>
                        field implementasidanintegrasi
                        <p class="card-text"><span style="font-size:20px"><?= is_array($dashboard)? htmlspecialchars($dashboard['implementasidanintegrasi'], ENT_QUOTES, 'UTF-8'):$dashboard->implementasidanintegrasi ?></span></p>
                    </div>
                </div>
            </div>
        </div> -->
    </div>
</section>

<section class="simrsgos">
    <div class="container">
        <div class="text-center blog-post-heading">
            <h3>Daftar Pengguna SIMGos Versi 2</h3>
        </div>
        <hr>
        <p class="text-center" id="total-pengguna"><em><strong>TOTAL PENGGUNA: [RS: <?= $total_rs; ?>, KLINIK: <?= $total_klinik; ?>, Puskesmas: <?= $total_puskesmas ?>, Lab Kes: <?= $total_labkes ?>,TPMD: <?= $total_tpmd; ?>, TPMDG: <?= $total_tpmdg; ?>]</strong></em></h2>

        <h3 id=aceh>Aceh</h3>
        <table class="table table-hover" width="100%">
            <thead class="text-center" style="background-color: #e6e8ea;">
                <tr>
                    <th width="5%">NO.</th>
                    <th width="55%">Nama Fasilitas Pelayanan Kesehatan</th>
                    <th width="20%">Kab/Kota</th>
                    <th width="20%">Tgl. Operasional</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($data_aceh)) : ?>
                    <?php $aceh = 1; ?>
                    <?php foreach ($data_aceh as $data) : ?>
                        <tr>
                            <td class="text-center"><?= $aceh++ ?>.</td>
                            <td><?= htmlspecialchars((is_array($data) ? $data['nama_rs'] : $data->nama_rs), ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars((is_array($data) ? $data['kab_kota'] : $data->kab_kota), ENT_QUOTES, 'UTF-8') ?></td>
                <td class="text-center"><?= htmlspecialchars((is_array($data) ? $data['tgl_operasional'] : $data->tgl_operasional), ENT_QUOTES, 'UTF-8') ?></td>
            </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr>
                        <td class="text-center" colspan="4">Belum ada data.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <h3 id=bali>Bali</h3>
        <table class="table table-hover" width="100%">
            <thead class="text-center" style="background-color: #e6e8ea;">
                <tr>
                    <th width="5%">NO.</th>
                    <th width="55%">Nama Fasilitas Pelayanan Kesehatan</th>
                    <th width="20%">Kab/Kota</th>
                    <th width="20%">Tgl. Operasional</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($data_bali)) : ?>
                    <?php $bali = 1; ?>
                    <?php foreach ($data_bali as $data) : ?>
                        <tr>
                            <td class="text-center"><?= $bali++ ?>.</td>
                            <td><?= htmlspecialchars((is_array($data) ? $data['nama_rs'] : $data->nama_rs), ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars((is_array($data) ? $data['kab_kota'] : $data->kab_kota), ENT_QUOTES, 'UTF-8') ?></td>
                <td class="text-center"><?= htmlspecialchars((is_array($data) ? $data['tgl_operasional'] : $data->tgl_operasional), ENT_QUOTES, 'UTF-8') ?></td>
            </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr>
                        <td class="text-center" colspan="4">Belum ada data.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <h3 id=banten>Banten</h3>
        <table class="table table-hover" width="100%">
            <thead class="text-center" style="background-color: #e6e8ea;">
                <tr>
                    <th width="5%">NO.</th>
                    <th width="55%">Nama Fasilitas Pelayanan Kesehatan</th>
                    <th width="20%">Kab/Kota</th>
                    <th width="20%">Tgl. Operasional</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($data_banten)) : ?>
                    <?php $banten = 1; ?>
                    <?php foreach ($data_banten as $data) : ?>
                        <tr>
                            <td class="text-center"><?= $banten++ ?>.</td>
                            <td><?= htmlspecialchars((is_array($data) ? $data['nama_rs'] : $data->nama_rs), ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars((is_array($data) ? $data['kab_kota'] : $data->kab_kota), ENT_QUOTES, 'UTF-8') ?></td>
                <td class="text-center"><?= htmlspecialchars((is_array($data) ? $data['tgl_operasional'] : $data->tgl_operasional), ENT_QUOTES, 'UTF-8') ?></td>
            </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr>
                        <td class="text-center" colspan="4">Belum ada data.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <h3 id=bengkulu>Bengkulu</h3>
        <table class="table table-hover" width="100%">
            <thead class="text-center" style="background-color: #e6e8ea;">
                <tr>
                    <th width="5%">NO.</th>
                    <th width="55%">Nama Fasilitas Pelayanan Kesehatan</th>
                    <th width="20%">Kab/Kota</th>
                    <th width="20%">Tgl. Operasional</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($data_bengkulu)) : ?>
                    <?php $bengkulu = 1; ?>
                    <?php foreach ($data_bengkulu as $data) : ?>
                        <tr>
                            <td class="text-center"><?= $bengkulu++ ?>.</td>
                            <td><?= htmlspecialchars((is_array($data) ? $data['nama_rs'] : $data->nama_rs), ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars((is_array($data) ? $data['kab_kota'] : $data->kab_kota), ENT_QUOTES, 'UTF-8') ?></td>
                <td class="text-center"><?= htmlspecialchars((is_array($data) ? $data['tgl_operasional'] : $data->tgl_operasional), ENT_QUOTES, 'UTF-8') ?></td>
            </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr>
                        <td class="text-center" colspan="4">Belum ada data.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <h3 id=dki-jakarta>DKI Jakarta</h3>
        <table class="table table-hover" width="100%">
            <thead class="text-center" style="background-color: #e6e8ea;">
                <tr>
                    <th width="5%">NO.</th>
                    <th width="55%">Nama Fasilitas Pelayanan Kesehatan</th>
                    <th width="20%">Kab/Kota</th>
                    <th width="20%">Tgl. Operasional</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($data_jakarta)) : ?>
                    <?php $jakarta = 1; ?>
                    <?php foreach ($data_jakarta as $data) : ?>
                        <tr>
                            <td class="text-center"><?= $jakarta++ ?>.</td>
                            <td><?= htmlspecialchars((is_array($data) ? $data['nama_rs'] : $data->nama_rs), ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars((is_array($data) ? $data['kab_kota'] : $data->kab_kota), ENT_QUOTES, 'UTF-8') ?></td>
                <td class="text-center"><?= htmlspecialchars((is_array($data) ? $data['tgl_operasional'] : $data->tgl_operasional), ENT_QUOTES, 'UTF-8') ?></td>
            </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr>
                        <td class="text-center" colspan="4">Belum ada data.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <h3 id=gorontalo>Gorontalo</h3>
        <table class="table table-hover" width="100%">
            <thead class="text-center" style="background-color: #e6e8ea;">
                <tr>
                    <th width="5%">NO.</th>
                    <th width="55%">Nama Fasilitas Pelayanan Kesehatan</th>
                    <th width="20%">Kab/Kota</th>
                    <th width="20%">Tgl. Operasional</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($data_gorontalo)) : ?>
                    <?php $gorontalo = 1; ?>
                    <?php foreach ($data_gorontalo as $data) : ?>
                        <tr>
                            <td class="text-center"><?= $gorontalo++ ?>.</td>
                            <td><?= htmlspecialchars((is_array($data) ? $data['nama_rs'] : $data->nama_rs), ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars((is_array($data) ? $data['kab_kota'] : $data->kab_kota), ENT_QUOTES, 'UTF-8') ?></td>
                <td class="text-center"><?= htmlspecialchars((is_array($data) ? $data['tgl_operasional'] : $data->tgl_operasional), ENT_QUOTES, 'UTF-8') ?></td>
            </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr>
                        <td class="text-center" colspan="4">Belum ada data.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <h3 id=jambi>Jambi</h3>
        <table class="table table-hover" width="100%">
            <thead class="text-center" style="background-color: #e6e8ea;">
                <tr>
                    <th width="5%">NO.</th>
                    <th width="55%">Nama Fasilitas Pelayanan Kesehatan</th>
                    <th width="20%">Kab/Kota</th>
                    <th width="20%">Tgl. Operasional</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($data_jambi)) : ?>
                    <?php $jambi = 1; ?>
                    <?php foreach ($data_jambi as $data) : ?>
                        <tr>
                            <td class="text-center"><?= $jambi++ ?>.</td>
                            <td><?= htmlspecialchars((is_array($data) ? $data['nama_rs'] : $data->nama_rs), ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars((is_array($data) ? $data['kab_kota'] : $data->kab_kota), ENT_QUOTES, 'UTF-8') ?></td>
                <td class="text-center"><?= htmlspecialchars((is_array($data) ? $data['tgl_operasional'] : $data->tgl_operasional), ENT_QUOTES, 'UTF-8') ?></td>
            </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr>
                        <td class="text-center" colspan="4">Belum ada data.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <h3 id=jawa-barat>Jawa Barat</h3>
        <table class="table table-hover" width="100%">
            <thead class="text-center" style="background-color: #e6e8ea;">
                <tr>
                    <th width="5%">NO.</th>
                    <th width="55%">Nama Fasilitas Pelayanan Kesehatan</th>
                    <th width="20%">Kab/Kota</th>
                    <th width="20%">Tgl. Operasional</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($data_jabar)) : ?>
                    <?php $jabar = 1; ?>
                    <?php foreach ($data_jabar as $data) : ?>
                        <tr>
                            <td class="text-center"><?= $jabar++ ?>.</td>
                            <td><?= htmlspecialchars((is_array($data) ? $data['nama_rs'] : $data->nama_rs), ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars((is_array($data) ? $data['kab_kota'] : $data->kab_kota), ENT_QUOTES, 'UTF-8') ?></td>
                <td class="text-center"><?= htmlspecialchars((is_array($data) ? $data['tgl_operasional'] : $data->tgl_operasional), ENT_QUOTES, 'UTF-8') ?></td>
            </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr>
                        <td class="text-center" colspan="4">Belum ada data.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <h3 id=jawa-tengah>Jawa Tengah</h3>
        <table class="table table-hover" width="100%">
            <thead class="text-center" style="background-color: #e6e8ea;">
                <tr>
                    <th width="5%">NO.</th>
                    <th width="55%">Nama Fasilitas Pelayanan Kesehatan</th>
                    <th width="20%">Kab/Kota</th>
                    <th width="20%">Tgl. Operasional</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($data_jateng)) : ?>
                    <?php $jateng = 1; ?>
                    <?php foreach ($data_jateng as $data) : ?>
                        <tr>
                            <td class="text-center"><?= $jateng++ ?>.</td>
                            <td><?= htmlspecialchars((is_array($data) ? $data['nama_rs'] : $data->nama_rs), ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars((is_array($data) ? $data['kab_kota'] : $data->kab_kota), ENT_QUOTES, 'UTF-8') ?></td>
                <td class="text-center"><?= htmlspecialchars((is_array($data) ? $data['tgl_operasional'] : $data->tgl_operasional), ENT_QUOTES, 'UTF-8') ?></td>
            </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr>
                        <td class="text-center" colspan="4">Belum ada data.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <h3 id=jawa-timur>Jawa Timur</h3>
        <table class="table table-hover" width="100%">
            <thead class="text-center" style="background-color: #e6e8ea;">
                <tr>
                    <th width="5%">NO.</th>
                    <th width="55%">Nama Fasilitas Pelayanan Kesehatan</th>
                    <th width="20%">Kab/Kota</th>
                    <th width="20%">Tgl. Operasional</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($data_jatim)) : ?>
                    <?php $jatim = 1; ?>
                    <?php foreach ($data_jatim as $data) : ?>
                        <tr>
                            <td class="text-center"><?= $jatim++ ?>.</td>
                            <td><?= htmlspecialchars((is_array($data) ? $data['nama_rs'] : $data->nama_rs), ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars((is_array($data) ? $data['kab_kota'] : $data->kab_kota), ENT_QUOTES, 'UTF-8') ?></td>
                <td class="text-center"><?= htmlspecialchars((is_array($data) ? $data['tgl_operasional'] : $data->tgl_operasional), ENT_QUOTES, 'UTF-8') ?></td>
            </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr>
                        <td class="text-center" colspan="4">Belum ada data.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <h3 id=jawa-timur>Di Yogyakarta</h3>
        <table class="table table-hover" width="100%">
            <thead class="text-center" style="background-color: #e6e8ea;">
                <tr>
                    <th width="5%">NO.</th>
                    <th width="55%">Nama Fasilitas Pelayanan Kesehatan</th>
                    <th width="20%">Kab/Kota</th>
                    <th width="20%">Tgl. Operasional</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($data_di_yogyakarta)) : ?>
                    <?php $di_yogyakarta = 1; ?>
                    <?php foreach ($data_di_yogyakarta as $data) : ?>
                        <tr>
                            <td class="text-center"><?= $di_yogyakarta++ ?>.</td>
                            <td><?= htmlspecialchars((is_array($data) ? $data['nama_rs'] : $data->nama_rs), ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars((is_array($data) ? $data['kab_kota'] : $data->kab_kota), ENT_QUOTES, 'UTF-8') ?></td>
                <td class="text-center"><?= htmlspecialchars((is_array($data) ? $data['tgl_operasional'] : $data->tgl_operasional), ENT_QUOTES, 'UTF-8') ?></td>
            </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr>
                        <td class="text-center" colspan="4">Belum ada data.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <h3 id=kalimantan-barat>Kalimantan Barat</h3>
        <table class="table table-hover" width="100%">
            <thead class="text-center" style="background-color: #e6e8ea;">
                <tr>
                    <th width="5%">NO.</th>
                    <th width="55%">Nama Fasilitas Pelayanan Kesehatan</th>
                    <th width="20%">Kab/Kota</th>
                    <th width="20%">Tgl. Operasional</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($data_kalbar)) : ?>
                    <?php $kalbar = 1; ?>
                    <?php foreach ($data_kalbar as $data) : ?>
                        <tr>
                            <td class="text-center"><?= $kalbar++ ?>.</td>
                            <td><?= htmlspecialchars((is_array($data) ? $data['nama_rs'] : $data->nama_rs), ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars((is_array($data) ? $data['kab_kota'] : $data->kab_kota), ENT_QUOTES, 'UTF-8') ?></td>
                <td class="text-center"><?= htmlspecialchars((is_array($data) ? $data['tgl_operasional'] : $data->tgl_operasional), ENT_QUOTES, 'UTF-8') ?></td>
            </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr>
                        <td class="text-center" colspan="4">Belum ada data.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <h3 id=kalimantan-selatan>Kalimantan Selatan</h3>
        <table class="table table-hover" width="100%">
            <thead class="text-center" style="background-color: #e6e8ea;">
                <tr>
                    <th width="5%">NO.</th>
                    <th width="55%">Nama Fasilitas Pelayanan Kesehatan</th>
                    <th width="20%">Kab/Kota</th>
                    <th width="20%">Tgl. Operasional</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($data_kalsel)) : ?>
                    <?php $kalsel = 1; ?>
                    <?php foreach ($data_kalsel as $data) : ?>
                        <tr>
                            <td class="text-center"><?= $kalsel++ ?>.</td>
                            <td><?= htmlspecialchars((is_array($data) ? $data['nama_rs'] : $data->nama_rs), ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars((is_array($data) ? $data['kab_kota'] : $data->kab_kota), ENT_QUOTES, 'UTF-8') ?></td>
                <td class="text-center"><?= htmlspecialchars((is_array($data) ? $data['tgl_operasional'] : $data->tgl_operasional), ENT_QUOTES, 'UTF-8') ?></td>
            </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr>
                        <td class="text-center" colspan="4">Belum ada data.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <h3 id=kalimantan-tengah>Kalimantan Tengah</h3>
        <table class="table table-hover" width="100%">
            <thead class="text-center" style="background-color: #e6e8ea;">
                <tr>
                    <th width="5%">NO.</th>
                    <th width="55%">Nama Fasilitas Pelayanan Kesehatan</th>
                    <th width="20%">Kab/Kota</th>
                    <th width="20%">Tgl. Operasional</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($data_kalteng)) : ?>
                    <?php $kalteng = 1; ?>
                    <?php foreach ($data_kalteng as $data) : ?>
                        <tr>
                            <td class="text-center"><?= $kalteng++ ?>.</td>
                            <td><?= htmlspecialchars((is_array($data) ? $data['nama_rs'] : $data->nama_rs), ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars((is_array($data) ? $data['kab_kota'] : $data->kab_kota), ENT_QUOTES, 'UTF-8') ?></td>
                <td class="text-center"><?= htmlspecialchars((is_array($data) ? $data['tgl_operasional'] : $data->tgl_operasional), ENT_QUOTES, 'UTF-8') ?></td>
            </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr>
                        <td class="text-center" colspan="4">Belum ada data.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <h3 id=kalimantan-timur>Kalimantan Timur</h3>
        <table class="table table-hover" width="100%">
            <thead class="text-center" style="background-color: #e6e8ea;">
                <tr>
                    <th width="5%">NO.</th>
                    <th width="55%">Nama Fasilitas Pelayanan Kesehatan</th>
                    <th width="20%">Kab/Kota</th>
                    <th width="20%">Tgl. Operasional</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($data_kaltim)) : ?>
                    <?php $kaltim = 1; ?>
                    <?php foreach ($data_kaltim as $data) : ?>
                        <tr>
                            <td class="text-center"><?= $kaltim++ ?>.</td>
                            <td><?= htmlspecialchars((is_array($data) ? $data['nama_rs'] : $data->nama_rs), ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars((is_array($data) ? $data['kab_kota'] : $data->kab_kota), ENT_QUOTES, 'UTF-8') ?></td>
                <td class="text-center"><?= htmlspecialchars((is_array($data) ? $data['tgl_operasional'] : $data->tgl_operasional), ENT_QUOTES, 'UTF-8') ?></td>
            </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr>
                        <td class="text-center" colspan="4">Belum ada data.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <h3 id=kalimantan-utara>Kalimantan Utara</h3>
        <table class="table table-hover" width="100%">
            <thead class="text-center" style="background-color: #e6e8ea;">
                <tr>
                    <th width="5%">NO.</th>
                    <th width="55%">Nama Fasilitas Pelayanan Kesehatan</th>
                    <th width="20%">Kab/Kota</th>
                    <th width="20%">Tgl. Operasional</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($data_kalut)) : ?>
                    <?php $kalut = 1; ?>
                    <?php foreach ($data_kalut as $data) : ?>
                        <tr>
                            <td class="text-center"><?= $kalut++ ?>.</td>
                            <td><?= htmlspecialchars((is_array($data) ? $data['nama_rs'] : $data->nama_rs), ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars((is_array($data) ? $data['kab_kota'] : $data->kab_kota), ENT_QUOTES, 'UTF-8') ?></td>
                <td class="text-center"><?= htmlspecialchars((is_array($data) ? $data['tgl_operasional'] : $data->tgl_operasional), ENT_QUOTES, 'UTF-8') ?></td>
            </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr>
                        <td class="text-center" colspan="4">Belum ada data.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <h3 id=kepulauan-bangka-belitung>Kepulauan Bangka Belitung</h3>
        <table class="table table-hover" width="100%">
            <thead class="text-center" style="background-color: #e6e8ea;">
                <tr>
                    <th width="5%">NO.</th>
                    <th width="55%">Nama Fasilitas Pelayanan Kesehatan</th>
                    <th width="20%">Kab/Kota</th>
                    <th width="20%">Tgl. Operasional</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($data_bangka)) : ?>
                    <?php $bangka = 1; ?>
                    <?php foreach ($data_bangka as $data) : ?>
                        <tr>
                            <td class="text-center"><?= $bangka++ ?>.</td>
                            <td><?= htmlspecialchars((is_array($data) ? $data['nama_rs'] : $data->nama_rs), ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars((is_array($data) ? $data['kab_kota'] : $data->kab_kota), ENT_QUOTES, 'UTF-8') ?></td>
                <td class="text-center"><?= htmlspecialchars((is_array($data) ? $data['tgl_operasional'] : $data->tgl_operasional), ENT_QUOTES, 'UTF-8') ?></td>
            </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr>
                        <td class="text-center" colspan="4">Belum ada data.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <h3 id=lampung>Lampung</h3>
        <table class="table table-hover" width="100%">
            <thead class="text-center" style="background-color: #e6e8ea;">
                <tr>
                    <th width="5%">NO.</th>
                    <th width="55%">Nama Fasilitas Pelayanan Kesehatan</th>
                    <th width="20%">Kab/Kota</th>
                    <th width="20%">Tgl. Operasional</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($data_lampung)) : ?>
                    <?php $lampung = 1; ?>
                    <?php foreach ($data_lampung as $data) : ?>
                        <tr>
                            <td class="text-center"><?= $lampung++ ?>.</td>
                            <td><?= htmlspecialchars((is_array($data) ? $data['nama_rs'] : $data->nama_rs), ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars((is_array($data) ? $data['kab_kota'] : $data->kab_kota), ENT_QUOTES, 'UTF-8') ?></td>
                <td class="text-center"><?= htmlspecialchars((is_array($data) ? $data['tgl_operasional'] : $data->tgl_operasional), ENT_QUOTES, 'UTF-8') ?></td>
            </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr>
                        <td class="text-center" colspan="4">Belum ada data.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <h3 id=maluku>Maluku</h3>
        <table class="table table-hover" width="100%">
            <thead class="text-center" style="background-color: #e6e8ea;">
                <tr>
                    <th width="5%">NO.</th>
                    <th width="55%">Nama Fasilitas Pelayanan Kesehatan</th>
                    <th width="20%">Kab/Kota</th>
                    <th width="20%">Tgl. Operasional</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($data_maluku)) : ?>
                    <?php $maluku = 1; ?>
                    <?php foreach ($data_maluku as $data) : ?>
                        <tr>
                            <td class="text-center"><?= $maluku++ ?>.</td>
                            <td><?= htmlspecialchars((is_array($data) ? $data['nama_rs'] : $data->nama_rs), ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars((is_array($data) ? $data['kab_kota'] : $data->kab_kota), ENT_QUOTES, 'UTF-8') ?></td>
                <td class="text-center"><?= htmlspecialchars((is_array($data) ? $data['tgl_operasional'] : $data->tgl_operasional), ENT_QUOTES, 'UTF-8') ?></td>
            </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr>
                        <td class="text-center" colspan="4">Belum ada data.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <h3 id=maluku>Maluku Utara</h3>
        <table class="table table-hover" width="100%">
            <thead class="text-center" style="background-color: #e6e8ea;">
                <tr>
                    <th width="5%">NO.</th>
                    <th width="55%">Nama Fasilitas Pelayanan Kesehatan</th>
                    <th width="20%">Kab/Kota</th>
                    <th width="20%">Tgl. Operasional</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($data_malut)) : ?>
                    <?php $malut = 1; ?>
                    <?php foreach ($data_malut as $data) : ?>
                        <tr>
                            <td class="text-center"><?= $malut++ ?>.</td>
                            <td><?= htmlspecialchars((is_array($data) ? $data['nama_rs'] : $data->nama_rs), ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars((is_array($data) ? $data['kab_kota'] : $data->kab_kota), ENT_QUOTES, 'UTF-8') ?></td>
                <td class="text-center"><?= htmlspecialchars((is_array($data) ? $data['tgl_operasional'] : $data->tgl_operasional), ENT_QUOTES, 'UTF-8') ?></td>
            </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr>
                        <td class="text-center" colspan="4">Belum ada data.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <h3 id=nusa-tenggara-barat>Nusa Tenggara Barat</h3>
        <table class="table table-hover" width="100%">
            <thead class="text-center" style="background-color: #e6e8ea;">
                <tr>
                    <th width="5%">NO.</th>
                    <th width="55%">Nama Fasilitas Pelayanan Kesehatan</th>
                    <th width="20%">Kab/Kota</th>
                    <th width="20%">Tgl. Operasional</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($data_ntb)) : ?>
                    <?php $ntb = 1; ?>
                    <?php foreach ($data_ntb as $data) : ?>
                        <tr>
                            <td class="text-center"><?= $ntb++ ?>.</td>
                            <td><?= htmlspecialchars((is_array($data) ? $data['nama_rs'] : $data->nama_rs), ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars((is_array($data) ? $data['kab_kota'] : $data->kab_kota), ENT_QUOTES, 'UTF-8') ?></td>
                <td class="text-center"><?= htmlspecialchars((is_array($data) ? $data['tgl_operasional'] : $data->tgl_operasional), ENT_QUOTES, 'UTF-8') ?></td>
            </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr>
                        <td class="text-center" colspan="4">Belum ada data.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <h3 id=nusa-tenggara-timur>Nusa Tenggara Timur</h3>
        <table class="table table-hover" width="100%">
            <thead class="text-center" style="background-color: #e6e8ea;">
                <tr>
                    <th width="5%">NO.</th>
                    <th width="55%">Nama Fasilitas Pelayanan Kesehatan</th>
                    <th width="20%">Kab/Kota</th>
                    <th width="20%">Tgl. Operasional</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($data_ntt)) : ?>
                    <?php $ntt = 1; ?>
                    <?php foreach ($data_ntt as $data) : ?>
                        <tr>
                            <td class="text-center"><?= $ntt++ ?>.</td>
                            <td><?= htmlspecialchars((is_array($data) ? $data['nama_rs'] : $data->nama_rs), ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars((is_array($data) ? $data['kab_kota'] : $data->kab_kota), ENT_QUOTES, 'UTF-8') ?></td>
                <td class="text-center"><?= htmlspecialchars((is_array($data) ? $data['tgl_operasional'] : $data->tgl_operasional), ENT_QUOTES, 'UTF-8') ?></td>
            </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr>
                        <td class="text-center" colspan="4">Belum ada data.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <h3 id=riau>Riau</h3>
        <table class="table table-hover" width="100%">
            <thead class="text-center" style="background-color: #e6e8ea;">
                <tr>
                    <th width="5%">NO.</th>
                    <th width="55%">Nama Fasilitas Pelayanan Kesehatan</th>
                    <th width="20%">Kab/Kota</th>
                    <th width="20%">Tgl. Operasional</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($data_riau)) : ?>
                    <?php $riau = 1; ?>
                    <?php foreach ($data_riau as $data) : ?>
                        <tr>
                            <td class="text-center"><?= $riau++ ?>.</td>
                            <td><?= htmlspecialchars((is_array($data) ? $data['nama_rs'] : $data->nama_rs), ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars((is_array($data) ? $data['kab_kota'] : $data->kab_kota), ENT_QUOTES, 'UTF-8') ?></td>
                <td class="text-center"><?= htmlspecialchars((is_array($data) ? $data['tgl_operasional'] : $data->tgl_operasional), ENT_QUOTES, 'UTF-8') ?></td>
            </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr>
                        <td class="text-center" colspan="4">Belum ada data.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <h3 id=riau>Kepulauan Riau</h3>
        <table class="table table-hover" width="100%">
            <thead class="text-center" style="background-color: #e6e8ea;">
                <tr>
                    <th width="5%">NO.</th>
                    <th width="55%">Nama Fasilitas Pelayanan Kesehatan</th>
                    <th width="20%">Kab/Kota</th>
                    <th width="20%">Tgl. Operasional</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($data_kep_riau)) : ?>
                    <?php $kep_riau = 1; ?>
                    <?php foreach ($data_kep_riau as $data) : ?>
                        <tr>
                            <td class="text-center"><?= $kep_riau++ ?>.</td>
                            <td><?= htmlspecialchars((is_array($data) ? $data['nama_rs'] : $data->nama_rs), ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars((is_array($data) ? $data['kab_kota'] : $data->kab_kota), ENT_QUOTES, 'UTF-8') ?></td>
                <td class="text-center"><?= htmlspecialchars((is_array($data) ? $data['tgl_operasional'] : $data->tgl_operasional), ENT_QUOTES, 'UTF-8') ?></td>
            </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr>
                        <td class="text-center" colspan="4">Belum ada data.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <h3 id=sulawesi-barat>Sulawesi Barat</h3>
        <table class="table table-hover" width="100%">
            <thead class="text-center" style="background-color: #e6e8ea;">
                <tr>
                    <th width="5%">NO.</th>
                    <th width="55%">Nama Fasilitas Pelayanan Kesehatan</th>
                    <th width="20%">Kab/Kota</th>
                    <th width="20%">Tgl. Operasional</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($data_sulbar)) : ?>
                    <?php $sulbar = 1; ?>
                    <?php foreach ($data_sulbar as $data) : ?>
                        <tr>
                            <td class="text-center"><?= $sulbar++ ?>.</td>
                            <td><?= htmlspecialchars((is_array($data) ? $data['nama_rs'] : $data->nama_rs), ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars((is_array($data) ? $data['kab_kota'] : $data->kab_kota), ENT_QUOTES, 'UTF-8') ?></td>
                <td class="text-center"><?= htmlspecialchars((is_array($data) ? $data['tgl_operasional'] : $data->tgl_operasional), ENT_QUOTES, 'UTF-8') ?></td>
            </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr>
                        <td class="text-center" colspan="4">Belum ada data.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <h3 id=sulawesi-selatan>Sulawesi Selatan</h3>
        <table class="table table-hover" width="100%">
            <thead class="text-center" style="background-color: #e6e8ea;">
                <tr>
                    <th width="5%">NO.</th>
                    <th width="55%">Nama Fasilitas Pelayanan Kesehatan</th>
                    <th width="20%">Kab/Kota</th>
                    <th width="20%">Tgl. Operasional</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($data_sulsel)) : ?>
                    <?php $sulsel = 1; ?>
                    <?php foreach ($data_sulsel as $data) : ?>
                        <tr>
                            <td class="text-center"><?= $sulsel++ ?>.</td>
                            <td><?= htmlspecialchars((is_array($data) ? $data['nama_rs'] : $data->nama_rs), ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars((is_array($data) ? $data['kab_kota'] : $data->kab_kota), ENT_QUOTES, 'UTF-8') ?></td>
                <td class="text-center"><?= htmlspecialchars((is_array($data) ? $data['tgl_operasional'] : $data->tgl_operasional), ENT_QUOTES, 'UTF-8') ?></td>
            </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr>
                        <td class="text-center" colspan="4">Belum ada data.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <h3 id=sulawesi-tengah>Sulawesi Tengah</h3>
        <table class="table table-hover" width="100%">
            <thead class="text-center" style="background-color: #e6e8ea;">
                <tr>
                    <th width="5%">NO.</th>
                    <th width="55%">Nama Fasilitas Pelayanan Kesehatan</th>
                    <th width="20%">Kab/Kota</th>
                    <th width="20%">Tgl. Operasional</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($data_sulteng)) : ?>
                    <?php $sulteng = 1; ?>
                    <?php foreach ($data_sulteng as $data) : ?>
                        <tr>
                            <td class="text-center"><?= $sulteng++ ?>.</td>
                            <td><?= htmlspecialchars((is_array($data) ? $data['nama_rs'] : $data->nama_rs), ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars((is_array($data) ? $data['kab_kota'] : $data->kab_kota), ENT_QUOTES, 'UTF-8') ?></td>
                <td class="text-center"><?= htmlspecialchars((is_array($data) ? $data['tgl_operasional'] : $data->tgl_operasional), ENT_QUOTES, 'UTF-8') ?></td>
            </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr>
                        <td class="text-center" colspan="4">Belum ada data.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <h3 id=sulawesi-tenggara>Sulawesi Tenggara</h3>
        <table class="table table-hover" width="100%">
            <thead class="text-center" style="background-color: #e6e8ea;">
                <tr>
                    <th width="5%">NO.</th>
                    <th width="55%">Nama Fasilitas Pelayanan Kesehatan</th>
                    <th width="20%">Kab/Kota</th>
                    <th width="20%">Tgl. Operasional</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($data_sultra)) : ?>
                    <?php $sultra = 1; ?>
                    <?php foreach ($data_sultra as $data) : ?>
                        <tr>
                            <td class="text-center"><?= $sultra++ ?>.</td>
                            <td><?= htmlspecialchars((is_array($data) ? $data['nama_rs'] : $data->nama_rs), ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars((is_array($data) ? $data['kab_kota'] : $data->kab_kota), ENT_QUOTES, 'UTF-8') ?></td>
                <td class="text-center"><?= htmlspecialchars((is_array($data) ? $data['tgl_operasional'] : $data->tgl_operasional), ENT_QUOTES, 'UTF-8') ?></td>
            </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr>
                        <td class="text-center" colspan="4">Belum ada data.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <h3 id=sulawesi-utara>Sulawesi Utara</h3>
        <table class="table table-hover" width="100%">
            <thead class="text-center" style="background-color: #e6e8ea;">
                <tr>
                    <th width="5%">NO.</th>
                    <th width="55%">Nama Fasilitas Pelayanan Kesehatan</th>
                    <th width="20%">Kab/Kota</th>
                    <th width="20%">Tgl. Operasional</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($data_sulut)) : ?>
                    <?php $sulut = 1; ?>
                    <?php foreach ($data_sulut as $data) : ?>
                        <tr>
                            <td class="text-center"><?= $sulut++ ?>.</td>
                            <td><?= htmlspecialchars((is_array($data) ? $data['nama_rs'] : $data->nama_rs), ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars((is_array($data) ? $data['kab_kota'] : $data->kab_kota), ENT_QUOTES, 'UTF-8') ?></td>
                <td class="text-center"><?= htmlspecialchars((is_array($data) ? $data['tgl_operasional'] : $data->tgl_operasional), ENT_QUOTES, 'UTF-8') ?></td>
            </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr>
                        <td class="text-center" colspan="4">Belum ada data.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <h3 id=sumatera-barat>Sumatera Barat</h3>
        <table class="table table-hover" width="100%">
            <thead class="text-center" style="background-color: #e6e8ea;">
                <tr>
                    <th width="5%">NO.</th>
                    <th width="55%">Nama Fasilitas Pelayanan Kesehatan</th>
                    <th width="20%">Kab/Kota</th>
                    <th width="20%">Tgl. Operasional</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($data_sumbar)) : ?>
                    <?php $sumbar = 1; ?>
                    <?php foreach ($data_sumbar as $data) : ?>
                        <tr>
                            <td class="text-center"><?= $sumbar++ ?>.</td>
                            <td><?= htmlspecialchars((is_array($data) ? $data['nama_rs'] : $data->nama_rs), ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars((is_array($data) ? $data['kab_kota'] : $data->kab_kota), ENT_QUOTES, 'UTF-8') ?></td>
                <td class="text-center"><?= htmlspecialchars((is_array($data) ? $data['tgl_operasional'] : $data->tgl_operasional), ENT_QUOTES, 'UTF-8') ?></td>
            </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr>
                        <td class="text-center" colspan="4">Belum ada data.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <h3 id=sumatera-selatan>Sumatera Selatan</h3>
        <table class="table table-hover" width="100%">
            <thead class="text-center" style="background-color: #e6e8ea;">
                <tr>
                    <th width="5%">NO.</th>
                    <th width="55%">Nama Fasilitas Pelayanan Kesehatan</th>
                    <th width="20%">Kab/Kota</th>
                    <th width="20%">Tgl. Operasional</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($data_sumsel)) : ?>
                    <?php $sumsel = 1; ?>
                    <?php foreach ($data_sumsel as $data) : ?>
                        <tr>
                            <td class="text-center"><?= $sumsel++ ?>.</td>
                            <td><?= htmlspecialchars((is_array($data) ? $data['nama_rs'] : $data->nama_rs), ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars((is_array($data) ? $data['kab_kota'] : $data->kab_kota), ENT_QUOTES, 'UTF-8') ?></td>
                <td class="text-center"><?= htmlspecialchars((is_array($data) ? $data['tgl_operasional'] : $data->tgl_operasional), ENT_QUOTES, 'UTF-8') ?></td>
            </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr>
                        <td class="text-center" colspan="4">Belum ada data.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <h3 id=sumatera-utara>Sumatera Utara</h3>
        <table class="table table-hover" width="100%">
            <thead class="text-center" style="background-color: #e6e8ea;">
                <tr>
                    <th width="5%">NO.</th>
                    <th width="55%">Nama Fasilitas Pelayanan Kesehatan</th>
                    <th width="20%">Kab/Kota</th>
                    <th width="20%">Tgl. Operasional</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($data_sumut)) : ?>
                    <?php $sumut = 1; ?>
                    <?php foreach ($data_sumut as $data) : ?>
                        <tr>
                            <td class="text-center"><?= $sumut++ ?>.</td>
                            <td><?= htmlspecialchars((is_array($data) ? $data['nama_rs'] : $data->nama_rs), ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars((is_array($data) ? $data['kab_kota'] : $data->kab_kota), ENT_QUOTES, 'UTF-8') ?></td>
                <td class="text-center"><?= htmlspecialchars((is_array($data) ? $data['tgl_operasional'] : $data->tgl_operasional), ENT_QUOTES, 'UTF-8') ?></td>
            </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr>
                        <td class="text-center" colspan="4">Belum ada data.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <h3 id=papua>Papua</h3>
        <table class="table table-hover" width="100%">
            <thead class="text-center" style="background-color: #e6e8ea;">
                <tr>
                    <th width="5%">NO.</th>
                    <th width="55%">Nama Fasilitas Pelayanan Kesehatan</th>
                    <th width="20%">Kab/Kota</th>
                    <th width="20%">Tgl. Operasional</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($data_papua)) : ?>
                    <?php $papua = 1; ?>
                    <?php foreach ($data_papua as $data) : ?>
                        <tr>
                            <td class="text-center"><?= $papua++ ?>.</td>
                            <td><?= htmlspecialchars((is_array($data) ? $data['nama_rs'] : $data->nama_rs), ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars((is_array($data) ? $data['kab_kota'] : $data->kab_kota), ENT_QUOTES, 'UTF-8') ?></td>
                <td class="text-center"><?= htmlspecialchars((is_array($data) ? $data['tgl_operasional'] : $data->tgl_operasional), ENT_QUOTES, 'UTF-8') ?></td>
            </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr>
                        <td class="text-center" colspan="4">Belum ada data.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <h3 id=papua_barat>Papua Barat</h3>
        <table class="table table-hover" width="100%">
            <thead class="text-center" style="background-color: #e6e8ea;">
                <tr>
                    <th width="5%">NO.</th>
                    <th width="55%">Nama Fasilitas Pelayanan Kesehatan</th>
                    <th width="20%">Kab/Kota</th>
                    <th width="20%">Tgl. Operasional</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($data_papua_barat)) : ?>
                    <?php $papua_barat = 1; ?>
                    <?php foreach ($data_papua_barat as $data) : ?>
                        <tr>
                            <td class="text-center"><?= $papua_barat++ ?>.</td>
                            <td><?= htmlspecialchars((is_array($data) ? $data['nama_rs'] : $data->nama_rs), ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars((is_array($data) ? $data['kab_kota'] : $data->kab_kota), ENT_QUOTES, 'UTF-8') ?></td>
                <td class="text-center"><?= htmlspecialchars((is_array($data) ? $data['tgl_operasional'] : $data->tgl_operasional), ENT_QUOTES, 'UTF-8') ?></td>
            </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr>
                        <td class="text-center" colspan="4">Belum ada data.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <h3 id=papua_barat>Papua Barat Daya</h3>
        <table class="table table-hover" width="100%">
            <thead class="text-center" style="background-color: #e6e8ea;">
                <tr>
                    <th width="5%">NO.</th>
                    <th width="55%">Nama Fasilitas Pelayanan Kesehatan</th>
                    <th width="20%">Kab/Kota</th>
                    <th width="20%">Tgl. Operasional</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($data_papua_barat_daya)) : ?>
                    <?php $papua_barat_daya = 1; ?>
                    <?php foreach ($data_papua_barat as $data) : ?>
                        <tr>
                            <td class="text-center"><?= $papua_barat_daya++ ?>.</td>
                            <td><?= htmlspecialchars((is_array($data) ? $data['nama_rs'] : $data->nama_rs), ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars((is_array($data) ? $data['kab_kota'] : $data->kab_kota), ENT_QUOTES, 'UTF-8') ?></td>
                <td class="text-center"><?= htmlspecialchars((is_array($data) ? $data['tgl_operasional'] : $data->tgl_operasional), ENT_QUOTES, 'UTF-8') ?></td>
            </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr>
                        <td class="text-center" colspan="4">Belum ada data.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <h3 id=papua_barat>Papua Tengah</h3>
        <table class="table table-hover" width="100%">
            <thead class="text-center" style="background-color: #e6e8ea;">
                <tr>
                    <th width="5%">NO.</th>
                    <th width="55%">Nama Fasilitas Pelayanan Kesehatan</th>
                    <th width="20%">Kab/Kota</th>
                    <th width="20%">Tgl. Operasional</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($data_papua_tengah)) : ?>
                    <?php $papua_tengah = 1; ?>
                    <?php foreach ($data_papua_tengah as $data) : ?>
                        <tr>
                            <td class="text-center"><?= $papua_tengah++ ?>.</td>
                            <td><?= htmlspecialchars((is_array($data) ? $data['nama_rs'] : $data->nama_rs), ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars((is_array($data) ? $data['kab_kota'] : $data->kab_kota), ENT_QUOTES, 'UTF-8') ?></td>
                <td class="text-center"><?= htmlspecialchars((is_array($data) ? $data['tgl_operasional'] : $data->tgl_operasional), ENT_QUOTES, 'UTF-8') ?></td>
            </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr>
                        <td class="text-center" colspan="4">Belum ada data.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <h3 id=papua_barat>Papua Pegunungan</h3>
        <table class="table table-hover" width="100%">
            <thead class="text-center" style="background-color: #e6e8ea;">
                <tr>
                    <th width="5%">NO.</th>
                    <th width="55%">Nama Fasilitas Pelayanan Kesehatan</th>
                    <th width="20%">Kab/Kota</th>
                    <th width="20%">Tgl. Operasional</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($data_papua_pegunungan)) : ?>
                    <?php $papua_pegunungan = 1; ?>
                    <?php foreach ($data_papua_pegunungan as $data) : ?>
                        <tr>
                            <td class="text-center"><?= $papua_pegunungan++ ?>.</td>
                            <td><?= htmlspecialchars((is_array($data) ? $data['nama_rs'] : $data->nama_rs), ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars((is_array($data) ? $data['kab_kota'] : $data->kab_kota), ENT_QUOTES, 'UTF-8') ?></td>
                <td class="text-center"><?= htmlspecialchars((is_array($data) ? $data['tgl_operasional'] : $data->tgl_operasional), ENT_QUOTES, 'UTF-8') ?></td>
            </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr>
                        <td class="text-center" colspan="4">Belum ada data.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <h3 id=papua_selatan>Papua Selatan</h3>
        <table class="table table-hover" width="100%">
            <thead class="text-center" style="background-color: #e6e8ea;">
                <tr>
                    <th width="5%">NO.</th>
                    <th width="55%">Nama Fasilitas Pelayanan Kesehatan</th>
                    <th width="20%">Kab/Kota</th>
                    <th width="20%">Tgl. Operasional</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($data_papua_selatan)) : ?>
                    <?php $papua_selatan = 1; ?>
                    <?php foreach ($data_papua_selatan as $data) : ?>
                        <tr>
                            <td class="text-center"><?= $papua_selatan++ ?>.</td>
                            <td><?= htmlspecialchars((is_array($data) ? $data['nama_rs'] : $data->nama_rs), ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars((is_array($data) ? $data['kab_kota'] : $data->kab_kota), ENT_QUOTES, 'UTF-8') ?></td>
                <td class="text-center"><?= htmlspecialchars((is_array($data) ? $data['tgl_operasional'] : $data->tgl_operasional), ENT_QUOTES, 'UTF-8') ?></td>
            </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr>
                        <td class="text-center" colspan="4">Belum ada data.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
       </div>
</section>
