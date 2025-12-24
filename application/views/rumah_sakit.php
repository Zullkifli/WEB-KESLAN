<style>
  input[type=text], input[type=file],  select, textarea {
    width: 100%;
      padding: 8px;
      border: 1px solid #cc;
      border-radius: 4px;
      resize: vertical;
  }
  label {
      padding: 8px 8px 8px 0;
      display: inline-block;
  }
  button {
    background-color: #61C3A2;
    color: white;
    padding: 12px 20px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    float: right;
  }
  button:hover {
      background-color: #61C3A2;
  }
 
  .row-1:after {
    content: "";
    display: table;
    clear: both;
  }
  .col-25 {
    float: left;
      width: 25%;
      margin-top: 6px;
  }
  .col-75 {
    float: left;
    width: 75%;
    margin-top: 6px;
  }
  .col-100{
    width: 100%;
    margin-top: 6px;
  }
  @media screen and (max-width: 600px) {
      .col-25, .col-75, input[type=submit] {
        width: 100%;
        margin-top: 0;
      }
      label{
        padding: 8px 8px 0 0;
      }
      #diveditor{
        padding-bottom: 0;
      }
  }
  .error{
    color: #f00;
  }
  #map {
      min-height: 400px;
    }
    span{
      display:inline-block;
    }
    .btnCari {
      border: 1px solid #D1D342;
      padding-top: 10px;
      padding-bottom: 10px;
      padding-left: 20px;
      padding-right: 20px;
      border-radius: 15px;
      color:white;
  }
  .btnCari:hover {
      background: #2CBFA4;
      color: white;
  }
  .ahrefbutton {
    border: 1px solid #D1D342;
    padding-top: 10px;
    padding-bottom: 10px;
    padding-left: 20px;
    padding-right: 20px;
    border-radius: 15px;
    color:#2CBFA4;
  }

  .ahrefbutton:hover {
    background: #2CBFA4;
    color: white;
  }
</style>

<script type="text/javascript">
  $(function(){
    $(document).on('change','#propinsi',function() {
      var myObject = new Object();
      myObject.value = $('#propinsi').val();
      myString = JSON.stringify(myObject);
      console.log(myString );
      $('#kabkota').empty();
      $('#kabkota').append(
        '<option value="">All</option>'
      );
      $.ajax({
        url:'<?php echo base_url('Kabkota/filterbykodepropinsi') ?>',
        type:'get',
        data:myObject,
        dataType:"json",
        success:function(data){
          console.log(data);
          $.each(data,function(key,value){
            $('#kabkota').append(
              '<option value="'+value.kab_kota_kode+'">'+value.kab_kota_name+'</option>'
            )
          });
        }
      })
    });

  });
</script>

<section class="pt-3 pb-5 mb-5" style="min-height: 410px">
  <div class="container mt-3 mb-5">
    <div class="row">
      <div class="col-md-12">
        <h3>
          <span>
            Rumah Sakit Yang Melayani Covid 19
            <hr style="border: 1px solid #2CBFA4;margin-top: 0;margin-bottom: 0">
            <hr style="border: 1px solid #D1D342;margin-top: 2px;margin-bottom: 0;">
          </span>
        </h3>
      </div>
      <div class="col-md-9">
        <form action="<?php echo base_url('rumah_sakit/cari') ?>" method="get">
          <div class="row-1">
            <div class="col-25">
              <label>Propinsi</label>
            </div>
            <div class="col-75">
              <select id="propinsi" name="propinsi">
                <?php foreach ($propinsi as $key => $value) {
                  echo '<option value="'.$value['propinsi_kode'].'">'.$value['propinsi_name'].'</option>';
                } ?>
              </select>
            </div>
          </div>
          <div class="row-1">
            <div class="col-25">
              <label>Kabupaten/Kota</label>
            </div>
            <div class="col-75">
              <select id="kabkota" name="kabkota">
                <option value=""></option>
              </select>
            </div>
          </div>
          <div class="row-1">
            <div class="col-100 text-right pt-md-1 pb-md-1 pt-3 mb-3">
              <button class="btn"><i class="fa fa-search"> Cari</i></button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</section>
