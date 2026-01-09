<?php
   // Koneksi ke database
   $koneksi = new mysqli("localhost:3307", "root", "", "neovapestore");

   // Memeriksa koneksi
   if ($koneksi->connect_error) {
       die("Connection failed: " . $koneksi->connect_error);
   }
?>
<h2>Detail Pesanan</h2>

<?php 
$id_pesanan = $_GET['id'];
$ambil = $koneksi->query("SELECT * FROM pesanan JOIN pelanggan ON pesanan.id_pelanggan=pelanggan.id_pelanggan WHERE pesanan.id_pesanan='$id_pesanan'");

// Cek apakah query berhasil
if (!$ambil) {
    die("Query error: " . $koneksi->error);
}

$detail = $ambil->fetch_assoc();
?>
<pre><?php print_r($detail); ?></pre>

<strong><?php echo $detail['nama_pelanggan']; ?></strong> <br>
<p>
    <?php echo $detail['nohp_pelanggan']; ?> <br>
    <?php echo $detail['email_pelanggan']; ?> <br>
    Tanggal Pemesanan : <?php echo $detail['tanggal_pesanan']; ?> <br>
    Total Harga : <?php echo $detail['total_harga']; ?>
</p>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Produk</th>
            <th>Harga</th>
            <th>Jumlah</th>
            <th>Subtotal</th>
        </tr>
    </thead>
    <tbody>
    <?php 
        $nomor = 1; 
        $ambil = $koneksi->query("SELECT * FROM pemesanan_produk JOIN produk ON pemesanan_produk.id_produk=produk.id_produk WHERE pemesanan_produk.id_pemesanan_produk='$_GET[id]'");

        // Cek apakah query berhasil
        if (!$ambil) {
            die("Query error: " . $koneksi->error);
        }

        while($pecah = $ambil->fetch_assoc()) { 
        ?>
        <tr>
            <td><?php echo $nomor; ?></td>
            <td><?php echo $pecah['nama_produk']; ?></td>
            <td><?php echo $pecah['harga_produk']; ?></td>
            <td><?php echo $pecah['jumlah']; ?></td>
            <td>
                <?php echo $pecah['harga_produk']*$pecah['jumlah']; ?>
            </td>
        </tr>
        <?php 
        $nomor++; 
        } 
        ?>
    </tbody>
</table>
