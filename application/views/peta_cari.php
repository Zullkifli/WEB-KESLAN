<style type="text/css">
	.table tr td .progress {
        margin-top: 5px
    }

    .progress-bar-danger {
        background-color: #dd4b39
    }

    .progress-xs {
        height: 7px
    }

    .bg-red {
        background-color: #dd4b39 !important;
        color: #fff
    }

    .badge {
        display: inline-block;
        min-width: 10px;
        padding: 3px 7px;
        font-size: 12px;
        font-weight: 700;
        line-height: 1;
        color: #fff;
        text-align: center;
        white-space: nowrap;
        vertical-align: middle;
        background-color: #777;
        border-radius: 10px
    }

    .progress-bar-yellow,.progress-bar-warning {
        background-color: #f39c12
    }

    .progress-bar-red {
    	background: #dd4b39;
    }

    .bg-yellow {
        background-color: #f39c12
    }

    .progress-bar-primary {
        background-color: #3c8dbc
    }

    .bg-light-blue {
        background-color: #3c8dbc
    }

    .progress-bar-success {
        background-color: #00a65a
    }

    .bg-green {
        background-color: #00a65a
    }

    #map {
        min-height: 400px;
    }
</style>
<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAiyzxLRNDMCMzlD0WTnX2qyPcU4oOJJTY"></script>
<script type="text/javascript">
    $(function(){

        var url = window.location.href;
        var idx = url.indexOf("peta");
        var koders = url.substring(idx).split("/")[1];

        var infoWindow = new google.maps.InfoWindow;

        var myObject = new Object();
        myObject.koders = koders
        myString = JSON.stringify(myObject);
        console.log(myString );
        $.ajax({
            url:'<?php echo base_url('rumah_sakit/jsondatars') ?>',
            type:'get',
            data:myObject,
            dataType:"json",
            success:function(data){
                console.log(data);
                var mapCanvas = document.getElementById('map');      
                // Center maps
                var myLatlng = new google.maps.LatLng(parseFloat(data.alt),data.long);
                // Map Options    
                var mapOptions = {
                  zoom: 7,
                  center: myLatlng
                };
                
                // Create the Map
                map = new google.maps.Map(mapCanvas, mapOptions);
                //set point marker
                var point = new google.maps.LatLng(
                    parseFloat(data.alt),
                    parseFloat(data.long));

                //create pop up info header
                var infowincontent = document.createElement('div');
                var strong = document.createElement('strong');
                strong.textContent = data.nama_rs;
                infowincontent.appendChild(strong);
          
                infowincontent.appendChild(document.createElement('br'));

                //create pop up info content
                var text = document.createElement('text');
                text.textContent = data.alamat;
                infowincontent.appendChild(text);

                //marker option
                var marker = new google.maps.Marker({
                    map: map,
                    animation: google.maps.Animation.DROP,
                    position: point
                    // icon: item.Image_Path
                });

                //popup info 
                marker.addListener('click', function() {
                    infoWindow.setContent(infowincontent);
                    infoWindow.open(map, marker);
                });
            }
        });
    })
</script>
<div class="news-breadcrumb py-3">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo base_url('') ?>"><i class="fa fa-home" aria-hidden="true"></i> Beranda</a></li>
                        <li class="breadcrumb-item active" aria-current="page">
                        	<a href="<?php echo base_url('rumah_sakit') ?>">Rumah Sakit</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">Cari</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

<section>
	<div class="container">
		<div class="row">
		    <div class="col-md-10">
                <h3>
                    <span style="display: inline-block;">
                        <?php echo $rumahsakit['nama_rs'] ?>
                        <hr style="border: 1px solid #2CBFA4;margin-top: 0;margin-bottom: 0">
                        <hr style="border: 1px solid #D1D342;margin-top: 2px;margin-bottom: 0;">
                    </span>
                </h3>
                <div>
                    <i class="fa fa-hospital-o" aria-hidden="true"> <?php echo $rumahsakit['alamat'] ?> </i>
                </div>
                <div>
                    <i class="fa fa-phone" aria-hidden="true"> <?php echo $rumahsakit['telp'] ?></i>
                </div>
                <div id="map" class="mt-1 mb-3"></div>
		    </div>
		</div>
	</div>
</section>