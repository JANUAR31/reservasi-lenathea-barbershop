<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <title>Invoice</title>
</head>
<style>
    body{
        background-image: url('img/GG.jpg');
        background-size: cover;
    }
    .custom-container{
        background-color: white;
        padding: 20px;
        border-radius: 20px;
        z-index: 100;
    }    
</style>
<body>
    <div class="mt-5 mb-5 ml-4 mr-4 custom-container">
        <h2>Invoice Customer</h2>
        <form method="get" action="">
            <div class="form-group ">
                <label for="search">Search:</label>
                <input type="text" class="form-control" id="search" name="search" placeholder="Enter name or phone number"  autocomplete="off">
            </div>
            <button type="submit" class="btn btn-primary mb-3">Search</button>
        </form>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Nama Customer</th>
                    <th>No. Hp Customer</th>
                    <th>Layanan Yang Dipilih </th>
                    <th>Catatan </th>
                    <th>Tanggal Reservasi</th>
                    <th>Kota Yang Dipilih</th>
                    <th>Outlet Yang Dipilih</th>
                    <th>Barberman Yang Dipilih</th>
                    <th>Jam Reservasi</th>
                    <th>Hapus Pemesanan</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Koneksi ke database
                require_once("koneksi.php");

                // Query SQL untuk mengambil data dari tabel tb_reservasi
                $sql = "SELECT * FROM tb_reservasi";
                $result = $conn->query($sql);

                if (isset($_GET['search']) && !empty($_GET['search'])) {
                    $search = $_GET['search'];

                    // Query SQL with search condition
                    $sql = "SELECT * FROM tb_reservasi 
                            WHERE nama LIKE '%$search%' OR no_hp LIKE '%$search%'";
                    $result = $conn->query($sql);
                } else {
                    // Query SQL without search condition
                    $sql = "SELECT * FROM tb_reservasi";
                    $result = $conn->query($sql);
                }

                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . $row["nama"] . "</td>";
                        echo "<td>" . $row["no_hp"] . "</td>";
                        echo "<td>" . $row["layanan"] . "</td>";
                        echo "<td>" . $row["catatan"] . "</td>";
                        echo "<td>" . $row["tgl_rsv"] . "</td>";
                        echo "<td>" . $row["kota"] . "</td>";
                        echo "<td>" . $row["outlet"] . "</td>";
                        echo "<td>" . $row["barberman"] . "</td>";
                        echo "<td>" . $row["jam_rsv"] . "</td>";
                        echo "<td>";
                        echo "<a href='hapus_oprator.php?kode=" . $row["no_hp"] . "' class='btn btn-danger btn-sm' >Hapus</a>";
                        echo "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='9'>Tidak ada data customer.</td></tr>";
                }

                // Tutup koneksi ke database
                $conn->close();
                ?>
            </tbody>
        </table>
        
        <a href="login.php" class="btn btn-primary">Log Out</a>
        <a href="dataCustomerPDF.php" class="btn btn-danger">Print Data</a>
    </div>

</body>
</html>
