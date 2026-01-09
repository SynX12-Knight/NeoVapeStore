<?php
   // Pastikan untuk mengganti 'your_password' dengan kata sandi pengguna 'root' jika ada
   $koneksi = new mysqli("localhost:3307", "root", "", "neovapestore");

   // Memeriksa koneksi
   if ($koneksi->connect_error) {
       die("Connection failed: " . $koneksi->connect_error);
   }
?>
<h2>Data Pesanan</h2>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Pelanggan</th>
            <th>Tanggal Pesanan</th>
            <th>Total Harga</th>
            <th>Status Pesanan</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php $nomor = 1; ?>
        <?php $ambil=$koneksi->query("SELECT * FROM pesanan JOIN pelanggan ON pesanan.id_pelanggan=pelanggan.id_pelanggan"); ?>
        <?php while($pecah=$ambil->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $nomor; ?></td>
            <td><?php echo $pecah['nama_pelanggan'];?></td>
            <td><?php echo $pecah['tanggal_pesanan'];?></td>
            <td><?php echo $pecah['total_harga'];?></td>
            <td><?php echo $pecah['status_pesanan']?></td>
            <td>
                <a href="index.php?halaman=detail&id=<?php echo $pecah['id_pesanan'];?>" class="btn btn-info btn">detail</a>
            </td>
        </tr>
        <?php $nomor++;?>
        <?php } ?>
    </tbody>
</table>