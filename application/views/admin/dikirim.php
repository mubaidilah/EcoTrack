<div class="container-fluid">
    <div>

	<table class="table table-bordered table-hover table-striped">
		
		<tr>
			<th>NO</th>
            <th>ID USER</th>
			<th>NAMA PRODUK</th>
			<th>JUMLAH PESANAN</th>
			<th>HARGA SATUAN</th>
			<th>SUB-TOTAL</th>
            <th>ESTIMASI SAMPAI</th>
		</tr>

		<?php 
		$total = 0;
		$no = 1;
		if($dikirim){
		foreach ($dikirim as $kirim) :
			$subtotal = $kirim->jumlah * $kirim->harga;
			$total += $subtotal;
		 ?>

		 <tr>
		 <td><?php echo $no++ ?></td>
         <td><?php echo $kirim->id_user ?></td>
		 	<td><?php echo $kirim->nama_brg ?></td>
		 	<td><?php echo $kirim->jumlah ?></td>
		 	<td><?php echo number_format($kirim->harga,0,',','.') ?></td>
		 	<td><?php echo number_format($subtotal,0,',','.') ?></td>
             <td><?php echo $kirim->tanggal ?></td>
		 </tr>

		<?php endforeach; } ?>

	</table>

</div>