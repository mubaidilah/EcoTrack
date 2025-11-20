<div class="container-fluid">

    <table class="table table-bordered">
        <tr>
            <th>NO</th>
            <th>NAMA</th>
            <th>NAMA BARANG</th>
            <th>HARGA</th>
            <th>JUMLAH</th>
            <th colspan="3">AKSI</th>
        </tr>

        <?php
        $no=1;
        if($konfirmasi){
        foreach($konfirmasi as $return) : ?>

            <tr>
                <td><?php echo $no++ ?></td>
                <td><?php echo $return->nama ?></td>
                <td><?php echo $return->nama_brg ?></td>
                <td>Rp. <?php echo number_format($return->harga,0,',','.') ?></td>
                <td><?php echo number_format($return->jumlah,0,',','.') ?></td>
                <td><button type="button" class="btn btn-danger btn-sm" onclick="confrim_delete('<?php echo $return->id_pengiriman ?>')"><i class="fa fa-solid fa-trash"></i></button></td>
                <td><?php echo anchor('admin/invoice/detail_konfirmasi/' .$return->id_pengiriman, '<div class="btn btn-primary btn-sm"><i class="fa fa-search-plus"></i></div>') ?></td>
                <td><button class="btn btn-sm btn-success mb-3"data-toggle="modal"data-target="#batal_kirim">Konfirmasi</button></td>
            </tr>

        
            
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
        <form action="<?php echo base_url(). 'admin/invoice/konfirmasi_pengembalian/'.$return->id_pengiriman; ?>" method="post" enctype="multipart/form-data" >
        
        <?php endforeach ;  ?>
        <?php
        foreach($alamat as $alt) : ?>
        <div class="form-groub">
                    <label>Alamat Lengkap</label>
                    <input type="text" name="alamat" placeholder="Alamat Lengkap Anda" class="form-control" value="<?php echo $alt->alamat ?>">
                </div><br>

                <div class="form-groub">
                    <label>No. Telepon</label>
                    <input type="text" name="no_telp" placeholder="Nomor Telepon Anda" class="form-control" value="<?php echo $alt->no_telp ?>">
                </div><br>

        <?php endforeach ; } ?>
      <div class="modal-footer">
        <button type="button" class="btn btn-danger" data-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-primary">Konfirmasi</button>
      </div>
      
      </form>
      
    </div>
  </div>
</div>