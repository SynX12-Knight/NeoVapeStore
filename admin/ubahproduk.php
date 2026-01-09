<?php
   // Pastikan untuk mengganti 'your_password' dengan kata sandi pengguna 'root' jika ada
   $koneksi = new mysqli("localhost:3307", "root", "", "neovapestore");

   // Memeriksa koneksi
   if ($koneksi->connect_error) {
       die("Connection failed: " . $koneksi->connect_error);
   }
?>
<h2>Ubah Produk</h2>

<?php
$ambil = $koneksi->query("SELECT * FROM produk WHERE id_produk='$_GET[id]'");
$pecah = $ambil->fetch_assoc();

echo "<pre>";
print_r($pecah);
echo "<pre>";
?>

<form method="post" enctype="multipart/form-data">
    <div class="form-group">
        <label>Nama Produk</label>
        <input type="text" class="form-control" name="nama" value="<?php echo $pecah['nama_produk'];?>">
    </div>
    <div class="form-group">
        <label>Harga (Rp)</label>
        <input type="number" class="form-control" name="harga" value="<?php echo $pecah['harga_produk'];?>">
    </div>
    <div class="form-group">
        <label>Deskripsi</label>
        <textarea class="form-control" name="deskripsi" rows="10" value="<?php echo $pecah['deskripsi_produk'];?>"></textarea>
    </div>
    <div class="form-grpup">
        <label>Kategori</label>
        <input type="number" class="form-control" name="kategori" value="<?php echo $pecah['id_produk'];?>">
    </div>
    <div class="form-group">
        <img src="../foto_produk/<?php echo $pecah['gambar_produk']?>" width="200">
    </div>
    <button class="btn btn-primary" name="ubah">Ubah</button>
</form>
<?php
if (isset($_POST['ubah']))
{
    $nama = $_FILES['gambar']['name'];
    $lokasi =$_FILES['gambar']['tmp_name'];
    if (!empty($lokasi))
    {
        move_uploaded_file($lokasi,"../foto_produk/".$nama);

        $koneksi->query("UPDATE produk SET nama_produk='$_POST[nama]',harga_produk='$_POST[harga]',deskripsi_produk='$_POST[deskripsi]',id_kategori='$_POST[kategori]',gambar_produk='$nama' WHERE id_produk='$_GET[id]'");
    }
    else
    {
        $koneksi->query("UPDATE produk SET nama_produk='$_POST[nama]',harga_produk='$_POST[harga]',deskripsi_produk='$_POST[deskripsi]',id_kategori='$_POST[kategori]' WHERE id_produk='$_GET[id]'"); 
    }
    echo "<script>alert('Data Telah Di Ubah')</script>";
    echo "<script>location='index.php?halaman=produk';</script>";
}
?>