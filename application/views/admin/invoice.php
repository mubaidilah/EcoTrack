<div class="container-fluid">
    <h4>Invoice Pemesanan Produk</h4>

    <table class="table table-bordered table-hover table-striped">
        <tr>
            <th>NO</th>
            <th>Nama Pemesan</th>
            <th>Alamat Pengiriman</th>
            <th>No Telephone</th>
            <th>No Rekening</th>
            <th>Tanggal Pemesanan</th>
            <th>Batas Pembayaran</th>
            
            <th colspan="3"><center>Aksi</center></th>
        </tr>

        <?php
        $no=1;
        if($invoice){
        foreach ($invoice as $inv): ?>
        <tr>
            <td><?php echo $no++ ?></td>
            <td><?php echo $inv->nama ?></td>
            <td><?php echo $inv->alamat ?></td>
            <td><?php echo $inv->no_telp ?></td>
            <td><?php echo $inv->no_rekening ?></td>
            <td><?php echo $inv->tgl_pesan ?></td>
            <td><?php echo $inv->batas_bayar ?></td>
            <td><button class="btn btn-sm btn-danger mb-3"data-toggle="modal"data-target="#batal_kirim">Batal</button></td>
            <td><?php echo anchor('admin/invoice/detail/'.$inv->id, '<div class="btn btn-sm btn-primary">Detail</div>') ?></td>
            <td><?php echo anchor('admin/invoice/kirim/' .$inv->id, '<div class="btn btn-success btn-sm"><i class="fas fa-paper-plane "></i></div>') ?></td>
        </tr>

        <?php endforeach; } ?>
        
    </table>
</div>

<div class="modal fade" id="batal_kirim" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" >
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel"></h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form action="<?php echo base_url(). 'admin/batal_kirim/batal/'.$inv->id; ?>" method="post" enctype="multipart/form-data" >
        

          <div class="form-group">
            <label>Apa Alasan Anda Membatalkan Pesanan Ini?</label>
            <input type="text" name="komentar" class="form-control" required>
          </div>

          
      <div class="modal-footer">
        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary">Simpan</button>
      </div>
      </form>
    </div>
  </div>
</div>