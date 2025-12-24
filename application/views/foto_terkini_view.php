<div class="container">
    <h3>Foto Terkini</h3>
    <div class="row">
        <?php foreach ($foto_terkini as $foto): ?>
            <div class="col-md-3">
                <div class="card" style="margin-bottom:15px;">
                    <img src="<?php echo base_url('uploads/foto/'.$foto->url_image); ?>" 
                         class="card-img-top" alt="<?php echo $foto->nama_foto; ?>">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo $foto->nama_foto; ?></h5>
                        <p class="card-text"><?php echo $foto->keterangan; ?></p>
                        <small class="text-muted">Kategori: <?php echo $foto->nama_kategori; ?></small><br>
                        <small class="text-muted">Diposting: <?php echo $foto->tanggal_posting; ?></small>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
