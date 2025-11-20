<div class="container-fluid">
    <button class="btn btn-sm btn-primary mb-3"data-toggle="modal"data-target="#tambahbarang"><i class="fas fa-user-plus fa-solid" ></i>  Tambah Admin</button>

    <table class="table table-bordered">
        <tr>
            <th>NO</th>
            <th>NAMA ADMIN</th>
            <th colspan="2"><center>AKSI</center></th>
        </tr>

        <?php
        $no=1;
        foreach($admin as $ai) : ?>

            <tr>
                <td><?php echo $no++ ?></td>
                <td><?php echo $ai->role_akun != 'admin', $ai->username ?></td>
                <td><?php echo anchor('admin/data_admin/edit/' .$ai->id, '<div class="btn btn-primary btn-sm"><i class="fas fa-edit"></i></div>') ?></td>
                <td><button type="button" class="btn btn-danger" onclick="delete_confrims('<?php echo $ai->id ?>')"><i class="fas fa-trash"></i></button></td>
            </tr>

        <?php endforeach; ?>
            
</table> 
</div>

<div class="modal fade" id="tambahbarang" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" >
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">FORM TAMBAH ADMIN</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form action="<?php echo base_url(). 'admin/data_admin/tambah_aksi'; ?>" method="post" enctype="multipart/form-data" >

          <div class="form-group">
            <label>Nama</label>
            <input type="text" name="nama" class="form-control" required>
          </div>

          <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" class="form-control" required>
          </div>

          <div class="form-group">
            <label>Password</label>
            <input type="text" name="password" class="form-control" required>
            <input class="form-control" name="role_akun" value="admin" type="hidden">
          </div>

          
      <div class="modal-footer">
        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary">Simpan</button>
      </div>
      </form>
    </div>
  </div>
</div>