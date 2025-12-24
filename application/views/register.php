<style type="text/css">
  input[type=submit] {
    background-color: #61C3A2;
    color: white;
    padding: 12px 20px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    width: 100%;
    font:'Poppins';
  }

  input[type=submit]:hover {
    background-color: #61C3A2;
  }

  .gradient-custom {
    /* fallback for old browsers */
    background: #61C3A2;

    /* Chrome 10-25, Safari 5.1-6 */
    /* background: -webkit-linear-gradient(to bottom right, rgba(240, 147, 251, 1), rgba(245, 87, 108, 1)); */

    /* W3C, IE 10+/ Edge, Firefox 16+, Chrome 26+, Opera 12+, Safari 7+ */
    /* background: linear-gradient(to bottom right, rgba(240, 147, 251, 1), rgba(245, 87, 108, 1)) */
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
<!-- ##### Breadcrumb Area Start ##### -->
<!-- <section class="breadcrumb-area bg-img bg-overlay" style="background-image: url(img/bg-img/gambarlogin.jpg);">
    <div class="container h-100">
        <div class="row h-100 align-items-center">
            <div class="col-12">
                <div class="breadcrumb-content">
                    <h2>REGISTRASI</h2>
                </div>
            </div>
        </div>
    </div>
</section> -->
<!-- ##### Breadcrumb Area End ##### -->

<!-- ##### Login Area Start ##### -->
<section class="vh-100 gradient-custom">
  <div class="container py-5 h-100">
    <div class="row justify-content-center align-items-center h-100">
      <div class="col-12 col-lg-9 col-xl-7">
        <div class="card shadow-2-strong card-registration" style="border-radius: 15px;">
          <div class="card-body p-4 p-md-5">
            <h3 class="mb-4 pb-2 pb-md-0 mb-md-5" style="text-align: center;">Form registrasi user satker</h3>
            <form method="post" action="<?= base_url() ?>L09in/register">
              <!-- <div class="row">
                <div class="col-md-6 mb-4">

                  <div class="form-outline">
                    <label class="form-label" for="username">Username : </label>
                    <input type="text" id="username" name="username" class="form-control form-control-lg" />
                  </div>

                </div>
                <div class="col-md-6 mb-4">

                  <div class="form-outline">
                    <label class="form-label" for="password">Password : </label>
                    <input type="password" id="password" name="password" class="form-control form-control-lg" />
                  </div>

                </div>
              </div> -->

              <div class="row">
                <div class="col-md-6 mb-4">

                  <div class="form-outline">
                    <label class="form-label" for="namalengkap">Nama Lengkap : </label>
                    <input type="text" required placeholder="Input Nama Lengkap ..." id="namalengkap" name="namalengkap" class="form-control form-control-lg" />
                  </div>

                </div>
                <div class="col-md-6 mb-4">

                  <div class="form-outline">
                    <label class="form-label" for="emailAddress">Email : </label>
                    <input type="email" required id="emailAddress" placeholder="Input Email Aktif..." name="emailAddress"  class="form-control form-control-lg" />
                  </div>

                </div>
              </div>

              <div class="row">
                <div class="col-md-6 mb-4 d-flex align-items-center">

                  <div class="form-outline datepicker w-100">
                    <label for="nik" class="form-label">Nomer Induk Kependudukan (NIK) :</label>
                    <input type="text" required placeholder="Input NIK ..." class="form-control form-control-lg" name="nik" id="nik" />
                  </div>

                </div>
                <div class="col-md-6 mb-4">
                  <div class="form-outline">
                    <label class="form-label" for="telp">No Telp (aktif) :</label>
                    <input type="tel" required id="telp" placeholder="Input No telp Aktif (WA)" name="telp" class="form-control form-control-lg" />
                  </div>

                </div>
                <!-- <div class="col-md-6 mb-4">

                  <h6 class="mb-2 pb-1">Gender: </h6>

                  <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="inlineRadioOptions" id="femaleGender"
                      value="option1" checked />
                    <label class="form-check-label" for="femaleGender">Female</label>
                  </div>

                  <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="inlineRadioOptions" id="maleGender"
                      value="option2" />
                    <label class="form-check-label" for="maleGender">Male</label>
                  </div>

                  <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="inlineRadioOptions" id="otherGender"
                      value="option3" />
                    <label class="form-check-label" for="otherGender">Other</label>
                  </div>

                </div> -->
              </div>

              <div class="row">
                <div class="col-12">

                  <label class="form-label select-label" for="satker">Satuan Kerja :</label>
                  <!-- <select class="select form-control" name="satker" id="satker">
                    <option value="" selected disabled>Choose option</option>
                    <?php //foreach ($satker->result() as $row) {
                    ?>
                      <option value="<?php //echo $row->id_satker; ?>"><?php //echo $row->nama_satker; ?></option>
                    <?php
                    //}
                    ?>

                  </select> -->
                  <select name="satker" required id="satker" class="form-control">
                    <option disabled selected>Pilih Satker</option>
                    <!-- <option>...</option> -->
                    <?php foreach ($satker->result() as $row) {
                    ?>
                      <option value="<?php echo $row->id_satker; ?>"><?php echo $row->nama_satker; ?></option>
                    <?php
                    }
                    ?>
                  </select>

                </div>
              </div>

              <div class="mt-4 pt-2">
                <input class="btn btn-primary btn-lg" type="submit" name="register" value="Registrasi" />
              </div>

            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- ##### Login Area End ##### -->