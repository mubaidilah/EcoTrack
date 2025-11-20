<div class="container-fluid">
	<!-- Content Row -->
          <div class="row">

            <!-- Earnings (Monthly) Card Example -->
            <?php
            $total_jumlah_pesanan=0;
            $total_pesanan=0;
            if($pesanan) :
            foreach ($pesanan as $psn): 
            $total_pesanan = $psn->jumlah * $psn->harga;
            $total_jumlah_pesanan += $psn->jumlah;
            ?>
            <?php endforeach;  ?>
            <?php endif; ?>
            <div class="col-xl-3 col-md-6 mb-4">
              <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                  <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                    <h4><strong>PESANAN</strong></h4>
                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">JUMLAH BARANG TERJUAL HARI INI</div>
                      <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $total_jumlah_pesanan; ?></div>
                    </div>              
                  </div>
                </div>
              </div>
            </div>
            


            <!-- Earnings (Monthly) Card Example -->
            <?php 
            $total_jumlah_pengiriman=0;
            $total_pengiriman=0;
            if($pengiriman) :
            foreach ($pengiriman as $kirim): 
            $total_pengiriman = $kirim->jumlah * $kirim->harga;
            $total_jumlah_pengiriman += $kirim->jumlah;
            ?>
            <?php endforeach;  ?>
            <?php endif; ?>
            <div class="col-xl-3 col-md-6 mb-4">
              <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                  <div class="row no-gutters align-items-center">
                  <div class="col mr-2">
                    <h4><strong>PENGIRIMAN</strong></h4>
                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">JUMLAH BARANG DI KIRIM HARI INI</div>
                      <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $total_jumlah_pengiriman; ?></div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            


            <!-- Earnings (Monthly) Card Example -->
            <?php 
            $total_jumlah_penerimaan=0;
            $total_penerimaan=0;
            if($penerimaan) :
            foreach ($penerimaan as $terima): 
            $total_penerimaan = $terima->jumlah * $terima->harga;
            $total_jumlah_penerimaan += $terima->jumlah;
            ?>
            <?php endforeach;  ?>
            <?php endif; ?>
            <div class="col-xl-3 col-md-6 mb-4">
              <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                  <div class="row no-gutters align-items-center">
                  <div class="col mr-2">
                    <h4><strong>PENERIMAAN</strong></h4>
                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">JUMLAH BARANG DI TERIMA HARI INI</div>
                      <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $total_jumlah_penerimaan; ?></div>
                      <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">TOTAL PENDAPATAN HARI INI</div>
                      <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $total_penerimaan; ?></div> 
                    </div>
                  </div>
                </div>
              </div>
            </div>
            


            <!-- Pending Requests Card Example -->
            <?php 
            $total_jumlah_pengembalian=0;
            $total_pengembalian=0;
            if($pengembalian) :
            foreach ($pengembalian as $kembali): 
            $total_pengembalian = $kembali->jumlah * $kembali->harga;
            $total_jumlah_pengembalian += $kembali->jumlah;
            ?>
            <?php endforeach;  ?>
            <?php endif; ?>
            <div class="col-xl-3 col-md-6 mb-4">
              <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                  <div class="row no-gutters align-items-center">
                  <div class="col mr-2">
                    <h4><strong>PENGEMBALIAN</strong></h4>
                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">JUMLAH BARANG DI KEMBALIKAN HARI INI</div>
                      <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $total_jumlah_pengembalian; ?></div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          


          <!-- Content Row -->
</div>