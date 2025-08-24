<?php
include "header.php";
?>
<main>
    <h3>Form Tambah Produk</h3>
    <form action="simpan-produk.php" method="post" enctype="multipart/form-data">

    <label>Nama Produk</label>
    <input type="text" name="nama_produk" required>

    <label>Harga</label>
    <input type="number" name="harga" required>

    <label>Deskripsi</label>
    <textarea name="deskripsi" rows="2" required></textarea>

    <label>Gambar Produk</label>
    <input type="file" name="gambar_produk" accept="image/*">

    <input type="submit" value="Simpan">
    </form>

    <hr>
    <h2>Daftar Produk</h2>

    <?php
    if(isset($_SESSION["pesan"])){
        echo "<mark>{$_SESSION["pesan"]}</mark><br>";
        unset($_SESSION["pesan"]);
    }
    ?>
    <table class='daftar'>
        <tr>
            <th>No</th>
            <th>Nama Produk</th>
            <th>Harga</th>
            <th>Action</th>
        </tr>

        <?php
        // ambil semua kolom atau field dari produk
        // berdesarkan id secara menurut (descending)
    $sql = " SELECT * FROM produk 
            ORDER BY ID DESC ";

    $hasil = mysqli_query($koneksi, $sql);

    $no_urut = 1; // tentukan nomor urut pertama

    // gunakan looping while, karena  akan mengulang sendiri
    // selama belum ketemu false
    while( $baris = mysqli_fetch_assoc($hasil) ){
        $harga = number_format($baris["harga"], 0, ",", ".");
        $link_edit = "edit-produk.php?idproduk=$baris[ID]";

        echo"<tr>
        <td>$no_urut</td>
        <td>$baris[nama]</td>
        <td>$harga</td>
        <td><button onclick=\"window.location='$link_edit' \">Edit</button>
            <button onclick='hapus($baris[ID])'>Delete</button></td>
        <td></td>
        </tr>";

        $no_urut++;//tambahkan nomor urut
    }
        ?>

</main>
</body>
</html>


<script>
    function hapus(id_target) {
        if (confirm("Apakah Anda yakin ingin menghapus produk ini?")){
            window.location.href = "hapus-produk.php?idproduk=" + id_target
        } 
    }
</script>