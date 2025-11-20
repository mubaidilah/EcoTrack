<div class="container-fluid">
    <h3> <i class="fas fa-edit"></i> EDIT DATA BARANG</h3>

    <?php foreach($barang as $brg) : ?>

        <form method="post" action="<?php echo base_url().'admin/data_barang/update' ?>">
            <div class++="for-grub">
                <label>Nama Barang</label>
                <input type="text" name="nama_brg" class="form-control" value="<?php echo $brg->nama_brg ?>">
            </div>

            <div class++="for-grub">
                <label>Keterangan</label>
                <input type="hidden" name="id_brg" class="form-control" value="<?php echo $brg->id_brg ?>">
                <input type="text" name="keterangan" class="form-control" value="<?php echo $brg->keterangan ?>">
            </div>

            <div class="for-grub">
            <div class="for-grub">
            <label>Kategori</label>
                <select class="form-control" name="kategori">
                    <option <?php if ($brg->kategori == 'Handphone') echo 'selected'; ?>>Handphone</option>
                    <option <?php if ($brg->kategori == 'Elektronik') echo 'selected'; ?>>Elektronik</option>
                    <option <?php if ($brg->kategori == 'Fujifilm') echo 'selected'; ?>>Fujifilm</option>
                    <option <?php if ($brg->kategori == 'Nikon') echo 'selected'; ?>>Nikon</option>
                    <option <?php if ($brg->kategori == 'Sony') echo 'selected'; ?>>Sony</option>
                    <option <?php if ($brg->kategori == 'Canon') echo 'selected'; ?>>Canon</option>
                </select>
            </div>
            </div>


            <div class++="for-grub">
                <label>Harga</label>
                <input type="text" name="harga" class="form-control" value="<?php echo $brg->harga ?>">
            </div>

            <div class++="for-grub">
                <label>Diskon</label>
                <input type="text" name="diskon" class="form-control" Placeholder="Apakah Anda Ingin Memberi Diskon?">
            </div>

            <div class++="for-grub">
                <label>Stok</label>
                <input type="number" min="0" name="stok" class="form-control" value="<?php echo $brg->stok ?>">
            </div>

            <div class++="for-grub">
                <label>Tambah Stok Dari Gudang</label>
                <input type="number" name="stok_gudang" class="form-control"  >
            </div> <br>

            <button type="submit" class="btn btn-primary btn-sm">Simpan</button>

        </form>

        

    <?php endforeach; ?>
    </section>
</div>