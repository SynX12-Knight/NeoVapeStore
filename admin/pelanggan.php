<?php
   // Pastikan untuk mengganti 'your_password' dengan kata sandi pengguna 'root' jika ada
   $koneksi = new mysqli("localhost:3307", "root", "", "neovapestore");

   // Memeriksa koneksi
   if ($koneksi->connect_error) {
       die("Connection failed: " . $koneksi->connect_error);
   }
?>
<h2>Data Pelanggan</h2>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Nama Pelanggan</th>
            <th>Alamat Pelanggan</th>
            <th>Email Pelanggan</th>
            <th>No HP Pelanggan</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
    <?php 
        $nomor = 1; 
        $ambil = $koneksi->query("SELECT * FROM pelanggan"); 
        while($pecah = $ambil->fetch_assoc()) { 
        ?>
        <tr>
            <td><?php echo $nomor; ?></td>
            <td><?php echo $pecah['nama_pelanggan']; ?></td>
            <td><?php echo $pecah['alamat_pelanggan']; ?></td>
            <td><?php echo $pecah['email_pelanggan']; ?></td>
            <td><?php echo $pecah['nohp_pelanggan']; ?></td>
            <td>
                <a href="" class="btn btn-danger btn">hapus</a>
            </td>
        </tr>
        <?php 
        $nomor++; 
        } 
        ?>
    </tbody>
</table>