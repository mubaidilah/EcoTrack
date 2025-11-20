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
            <th>DITERIMA TGL</th>
		</tr>

		<?php 
		$total = 0;
		$no = 1;
		if($history){
		foreach ($history as $hsy) :
			$subtotal = $hsy->jumlah * $hsy->harga;
			$total += $subtotal;
		 ?>

		 <tr>
		 <td><?php echo $no++ ?></td>
         <td><?php echo $hsy->id_user ?></td>
		 	<td><?php echo $hsy->nama_brg ?></td>
		 	<td><?php echo $hsy->jumlah ?></td>
		 	<td><?php echo number_format($hsy->harga,0,',','.') ?></td>
		 	<td><?php echo number_format($subtotal,0,',','.') ?></td>
             <td><?php echo $hsy->tanggal ?></td>
		 </tr>

		<?php endforeach; } ?>

	</table>

</div>