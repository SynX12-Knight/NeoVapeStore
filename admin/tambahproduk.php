<h2>Tambah Produk</h2>
<form method="post" enctype="multipart/form-data">
    <div class="form-group">
        <label>Nama Produk</label>
        <input type="text" class="form-control" name="nama">
    </div>
    <div class="form-group">
        <label>Harga (Rp)</label>
        <input type="number" class="form-control" name="harga">
    </div>
    <div class="form-group">
        <label>Deskripsi</label>
        <textarea class="form-control" name="deskripsi" rows="10"></textarea>
    </div>
    <div class="form-grpup">
        <label>Kategori</label>
        <input type="number" class="form-control" name="kategori">
    </div>
    <div class="form-group">
        <label>Foto</label>
        <input type="file" class="form-control" name="gambar">
    </div>
    <button class="btn btn-primary" name="save">Simpan</button>
</form>
<?php
if (isset($_POST['save']))
{
    $nama = $_FILES['gambar']['name'];
    $lokasi =$_FILES['gambar']['tmp_name'];
    move_uploaded_file($lokasi, "../foto_produk/".$nama);
    $koneksi->query("INSERT INTO produk
    (nama_produk,harga_produk,deskripsi_produk,id_kategori,gambar_produk) VALUES('$_POST[nama]','$_POST[harga]','$_POST[deskripsi]','$_POST[kategori]','$nama')");

    echo "<div class='alert alert-info'>Data Tersimpan</div>";
    echo "<meta http-equiv='refresh' content='1;url=index.php?halaman=produk'>";
}
?>
