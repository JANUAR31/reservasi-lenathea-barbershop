<?php
// Koneksi ke database
require_once("koneksi.php");

if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET["kode"])) {
    // Ambil kode produk dari parameter URL
    $no_hp = $_GET["kode"];

    // Query SQL untuk mengambil data produk berdasarkan kode produk
    $sql = "SELECT * FROM tb_reservasi WHERE no_hp = '$no_hp'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $product_name = $row["nama"];
        $product_code = $row["no_hp"];
    }
}

if (isset($_GET["confirm_delete"])) {
    // Pengguna telah mengonfirmasi penghapusan, jalankan query DELETE
    $sql_delete = "DELETE FROM tb_reservasi WHERE no_hp = '$no_hp'";
    
    if ($conn->query($sql_delete) === TRUE) {
        // Penghapusan berhasil
        header("Location: browseopr.php"); // Redirect kembali ke halaman index.php setelah berhasil menghapus
        exit;
    } else {
        // Error saat menghapus
        echo "Error saat menghapus produk: " . $conn->error;
    }
    
    // Tutup koneksi ke database
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <title>Hapus Produk</title>
</head>
<body>
    <div class="container mt-5">
        <h2>Hapus Produk</h2>
        <?php if (isset($product_code)) : ?>
        <p>Nomor Handphone: <?php echo $product_code;   ?></p>
        <p>Nama Reservasi : <?php echo $product_name; ?></p>
        <p>Apakah Anda yakin menghapus produk tersebut?</P>
        <form method="GET">
            <input type="hidden" name="kode" value="<?php echo $_GET['kode']; ?>">
            <input type="hidden" name="confirm_delete" value="1">
            <button type="submit" class="btn btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus produk ini?')">Hapus</button>
            <a href="browseopr.php" class="btn btn-secondary">Kembali ke Index</a>
        </form>
        <?php else : ?>
        <p>Produk tidak ditemukan.</p>
        <a href="browseopr.php" class="btn btn-secondary">Kembali ke Index</a>
        <?php endif; ?>
    </div>
</body>
</html>
