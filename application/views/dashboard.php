<div class="container-fluid">

<div id="carouselExampleIndicators" class="carousel slide mb-3" data-ride="carousel">
     <ol class="carousel-indicators">
       <li data-target="#carouselExampleIndicators" data-slide-to="0" class="active"></li>
       <li data-target="#carouselExampleIndicators" data-slide-to="1"></li>
       <li data-target="#carouselExampleIndicators" data-slide-to="2"></li>
     </ol>
      <div class="carousel-inner">
       <div class="carousel-item active">
      <img src="<?php echo base_url('assets/img/slider1.jpg') ?>" style="width: 250px; height: 300px;" class="d-block w-100" alt="...">
       </div>
      <div class="carousel-item">
      <img src="<?php echo base_url('assets/img/slider2.jpg') ?>" style="width: 250px; height: 300px;" class="d-block w-100" alt="...">
     </div>
     <div class="carousel-item">
      <img src="<?php echo base_url('assets/img/slider3.jpg') ?>" style="width: 250px; height: 300px;" class="d-block w-100" alt="...">
     </div>
      </div>
      <a class="carousel-control-prev" href="#carouselExampleIndicators" role="button" data-slide="prev">
       <span class="carousel-control-prev-icon" aria-hidden="true"></span>
       <span class="sr-only">Previous</span>
     </a>
     <a class="carousel-control-next" href="#carouselExampleIndicators" role="button" data-slide="next">
       <span class="carousel-control-next-icon" aria-hidden="true"></span>
       <span class="sr-only">Next</span>
     </a>
    </div>

    <div class="container-fluid">

    

        <div class="row text-center mt-4">
            <?php foreach ($barang as $brg) : ?>

                <a href="<?php echo base_url("dashboard/detail/".$brg->id_brg) ?>">
                <div class="card ml-2 mb-2" style="width: 190px;">

                <?php
        $foto = '';
        if ($brg->gambar == ''){
          $foto = 'dgrhtrrhyryrhyrht.png';
        }else{
          $foto = $brg->gambar;
        }
        $image_url = base_url().'/uploads/'.$foto;
        $image_type_check = @exif_imagetype($image_url);
        if (strpos($http_response_header[0], "200")) { ?>
            <a href="<?php echo base_url('dashboard/detail/'.$brg->id_brg) ?>">
                <img src="<?php echo base_url().'/uploads/'.$brg->gambar ?>" style="width: 188px; height: 165px; object-center: objeck-cover; object-position: 100% 0;" class="card-img-top" alt="card-img-cap">
                        <div class="card-body">
                                <style>
                                    .product-text {
                                        white-space: nowrap;
                                        overflow: hidden;
                                        text-overflow: ellipsis;
                                    }
                                </style>
            </a>
        <?php }else{ ?>
            <a href="<?php echo base_url('dashboard/detail/'.$brg->id_brg) ?>">
                <img src="<?php echo base_url().'/assets/img/kosong.jpg' ?>" style="width: 188px; height: 165px; object-center: objeck-cover; object-position: 100% 0;" class="card-img-top" alt="card-img-cap">
                        <div class="card-body">
                        <style>
                                    .product-text {
                                        white-space: nowrap;
                                        overflow: hidden;
                                        text-overflow: ellipsis;
                                    }
                                </style>
            </a>
        <?php } ?>
    

                                <div class="product-text">
                                    <h6  class="card-title mb-2"><?php echo $brg->nama_brg ?></h6> 
                                </div>
                            <span class="badge badge badge-success mb-6"> <?php 
                                    $disk = $brg->diskon ;
                                    if($disk == ""){
	                                    echo 'Rp. ',number_format($brg->harga, 0,',','.'),'<br>' ;
                                    }else if($disk == "0"){
                                        echo 'Rp. ',number_format($brg->harga, 0,',','.'),'<br>' ;
                                    }else{
	                                    echo 'Rp. ',number_format($brg->diskon, 0,',','.'),'<div></div>';
                                        echo 'Rp. <s>',number_format($brg->harga, 0,',','.'),'</s>' ;
                                    }
                                ?></span>
                        </div>
                </div>
            </a>

            <?php endforeach; ?>
        </div> 
    </div>
</div>
</div>
<div>
</div>