<div class="container-fluid">

    <div class="card">
        <h5 class="card-header">Detail Produk</h5>
        <div class="card-body">

            <?php foreach($konfirmasi as $confirm): ?>
            <div class="row">
                <div class="col-md-4"> 
                    <video src="<?php echo base_url().'/uploadfoto/'.$confirm->bukti ?>" controls width="320" height="180"></video>

                </div>
                <div class="col-md-8"> 
                    <table class="table">
                        <tr>
                            <td><strong><?php echo $confirm->komentar ?></strong></td>
                        </tr>
                    </table>
                    <?php echo anchor('admin/invoice/konfirmasi_pengembalian/'.$confirm->id_pengiriman, '<div class="btn btn-sm btn-success">Konfirmasi</div>')?>
                    <?php echo anchor('admin/invoice/pengembalian/','<div class="btn btn-sm btn-danger">Kembali</div>')?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>