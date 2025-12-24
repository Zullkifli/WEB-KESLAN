<style type="text/css">
  input[type=submit] {
    background-color: #61C3A2;
    color: white;
    padding: 12px 20px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    width: 100%;
  }

  input[type=submit]:hover {
    background-color: #61C3A2;
  }

  .gradient-custom {
    background: #61C3A2;
  }

  .card-registration .select-input.form-control[readonly]:not([disabled]) {
    font-size: 1rem;
    line-height: 2.15;
    padding-left: .75em;
    padding-right: .75em;
  }

  .card-registration .select-arrow {
    top: 13px;
  }
</style>
<section class="vh-100 gradient-custom">
  <div class="container py-5 h-100">
    <div class="row justify-content-center align-items-center h-100">
      <div class="col-12 col-lg-9 col-xl-7">
        <div class="card shadow-2-strong card-registration" style="border-radius: 15px;">
          <div class="card-body p-4 p-md-5">
            <h3 class="mb-4 pb-2 pb-md-0 mb-md-5" style="text-align: center;">Ubah Password</h3>
            <form method="post" action="<?= base_url() ?>L09in/ubah_password">
             
              <div class="row">
                </div>

              <div class="row">
              </div>

	          <div class="row">
                <div class="col-12">
                  <label class="form-label select-label" for="satker">Password Lama :</label>
                  <input type="text" name="old" id="old" required class="form-control">
                </div>
              </div>


              <div class="row">
                <div class="col-12">

                  <label class="form-label select-label" for="satker">Password Baru :</label>
                  <input type="text" name="new" id="new" required class="form-control">
                </div>
              </div>

              <div class="row">
                <div class="col-12">
                  <label class="form-label select-label" for="satker">Konfirmasi Password Baru :</label>
                  <input type="text" name="konfirm" id="konfirm" required class="form-control">
                </div>
              </div>

              <div class="mt-4 pt-2">
                <input class="btn btn-primary btn-lg" type="submit" name="ubah_password" value="Simpan Perubahan" />
              </div>

            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>