<div class="container-fluid">
	<table class="table table-bordered table-hover table-striped">
		
		<tr>
			<th>NO</th>
            <th>ID USER</th>
			<th>NAMA PRODUK</th>
			<th>JUMLAH PESANAN</th>
			<th>HARGA SATUAN</th>
			<th>SUB-TOTAL</th>
			<th>PERMASALAHAN</th>
		</tr>

		<?php 
		$total = 0;
		if($batal_kirim){
			$no=1;
			$total_jumlah=0;
		foreach ($batal_kirim as $bki) :
			$subtotal = $bki->jumlah * $bki->harga;
			$total += $subtotal;
			$total_jumlah += $bki->jumlah; 
		 ?>

		 <tr>
			<td><?php echo $no++ ?></td>
			<td><?php echo $bki->id_user ?></td>
		 	<td><?php echo $bki->nama_brg ?></td>
		 	<td><?php echo $bki->jumlah ?></td>
		 	<td><?php echo number_format($bki->harga,0,',','.') ?></td>
		 	<td><?php echo number_format($subtotal,0,',','.') ?></td>
			 <td><?php echo $bki->komentar ?></td>
		 </tr>

		<?php endforeach; } ?>

		
		
	</table>

</div>


