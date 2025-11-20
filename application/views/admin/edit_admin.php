<div class="container-fluid">
    <h3> <i class="fas fa-edit"></i> EDIT DATA ADMIN</h3>

    <?php foreach($admin as $ai) : ?>

        <form method="post" action="<?php echo base_url().'admin/data_admin/update' ?>">
            <div class++="for-grub">
                <label>Nama</label>
                <input type="hidden" name="id" class="form-control" value="<?php echo $ai->id ?>">
                <input type="text" name="nama" class="form-control" value="<?php echo $ai->nama ?>">
            </div>

            <div class++="for-grub">
                <label>Alamat</label>
                <input type="text" name="alamat" class="form-control" value="<?php echo $ai->alamat ?>">
            </div>

            <div class++="for-grub">
                <label>No Telp </label>
                <input type="text" name="no_telp" class="form-control" value="<?php echo $ai->no_telp ?>">
            </div>

            <button type="submit" class="btn btn-primary btn-sm">Simpan</button>

        </form>

        

    <?php endforeach; ?>
</div>