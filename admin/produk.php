<?php
   // Pastikan untuk mengganti 'your_password' dengan kata sandi pengguna 'root' jika ada
   $koneksi = new mysqli("localhost:3307", "root", "", "neovapestore");

   // Memeriksa koneksi
   if ($koneksi->connect_error) {
       die("Connection failed: " . $koneksi->connect_error);
   }
?>
<h2>Data Produk</h2>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Harga</th>
            <th>Deskripsi</th>
            <th>Kategori</th>
            <th>Gambar</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php 
        $nomor = 1; 
        $ambil = $koneksi->query("SELECT * FROM produk JOIN kategori ON produk.id_kategori=kategori.id_kategori"); 
        while($pecah = $ambil->fetch_assoc()) { 
        ?>
        <tr>
            <td><?php echo $nomor; ?></td>
            <td><?php echo $pecah['nama_produk']; ?></td>
            <td><?php echo $pecah['harga_produk']; ?></td>
            <td><?php echo $pecah['deskripsi_produk']; ?></td>
            <td><?php echo $pecah['nama_kategori']; ?></td>
            <td>
                <img src="../foto_produk/<?php echo $pecah['gambar_produk']; ?>" width="100"> 
            </td>
            <td>
                <a href="" class="btn btn-danger btn">hapus</a>
                <a href="index.php?halaman=ubahproduk&id=<?php echo $pecah['id_produk'];?>" class="btn btn-warning btn">ubah</a>
            </td>
        </tr>
        <?php 
        $nomor++; 
        } 
        ?>
    </tbody>
</table>
<a href="index.php?halaman=tambahproduk" class="btn btn-primary btn">Tambah Data</a>