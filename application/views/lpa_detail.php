<style>
    .website-url {
        color:#2CBFA4;
    }

    .website-url:hover {
        color:#D1D342;
    }
</style>
<section class="pt-3 pb-1">
    <div class="container mt-3">
        <div class="row">
            <div class="col-12">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?= base_url('/') ?>"><i class="fa fa-home" aria-hidden="true"></i> Beranda</a></li>
                        <li class="breadcrumb-item"><a href="<?= base_url('lpa') ?>">Daftar Lembaga</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Detail Lembaga <?= is_array($lembaga) ? htmlspecialchars($lembaga['nama_lembaga'], ENT_QUOTES, 'UTF-8') : htmlspecialchars($lembaga->nama_lembaga, ENT_QUOTES, 'UTF-8') ?></li>
 </ol>
                </nav>
            </div>
        </div>
        <div class="row">
    <div class="col-md-4 col-sm-12 justify-content-center align-self-center text-center">
        <img src="<?= is_array($lembaga) ? htmlspecialchars($lembaga['logo'], ENT_QUOTES, 'UTF-8') : htmlspecialchars($lembaga->logo, ENT_QUOTES, 'UTF-8') ?>" class="img-responsive" alt="<?= is_array($lembaga) ? htmlspecialchars($lembaga['nama_lembaga'], ENT_QUOTES, 'UTF-8') : htmlspecialchars($lembaga->nama_lembaga, ENT_QUOTES, 'UTF-8') ?>">
    </div>
    <div class="col-md-8 col-sm-12">
        <h1><?= is_array($lembaga) ? htmlspecialchars($lembaga['nama_lembaga'], ENT_QUOTES, 'UTF-8') : htmlspecialchars($lembaga->nama_lembaga, ENT_QUOTES, 'UTF-8') ?></h1>
        <p><?= is_array($lembaga) ? htmlspecialchars($lembaga['deskripsi'], ENT_QUOTES, 'UTF-8') : htmlspecialchars($lembaga->deskripsi, ENT_QUOTES, 'UTF-8') ?></p>
        <a class="website-url" href="<?= is_array($lembaga) ? $lembaga['website_url'] : $lembaga->website_url ?>" target="_blank">Website <?= is_array($lembaga) ? htmlspecialchars($lembaga['nama_lembaga'], ENT_QUOTES, 'UTF-8') : htmlspecialchars($lembaga->nama_lembaga, ENT_QUOTES, 'UTF-8') ?> <i class="fa fa-arrow-right"></i></a>
    </div>
</div>

        <div class="row mt-4">
            <div class="col-12 text-center">
                <!-- <h5 class="">Visi</h5> -->
                <hr style="border: 1px solid #D1D342;margin-top: 2px;margin-bottom: 0;">
            </div>
            <div class="col-12">
            <?= is_array($lembaga) ? htmlspecialchars($lembaga['visi'], ENT_QUOTES, 'UTF-8') : htmlspecialchars($lembaga->visi, ENT_QUOTES, 'UTF-8') ?>

            </div>
        </div>
        <!-- <div class="row mt-4">
            <div class="col-12 text-center">
                <h5 class="">Misi</h5>
                <hr style="border: 1px solid #D1D342;margin-top: 2px;margin-bottom: 0;">
            </div>
            <div class="col-12">
            <?= is_array($lembaga) ? htmlspecialchars($lembaga['visi'], ENT_QUOTES, 'UTF-8') : htmlspecialchars($lembaga->misi, ENT_QUOTES, 'UTF-8') ?>

            </div>
        </div> -->
    </div>
</section>
