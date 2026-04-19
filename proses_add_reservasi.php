<?php
// Koneksi ke database
$conn = mysqli_connect("localhost", "root", "", "reservasi");

// Periksa koneksi
if (mysqli_connect_errno()) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Tangkap data dari form
$nama = $_POST['nama'];
$no_hp = $_POST['no_hp'];
$layanan = $_POST['layanan'];
$tgl_rsv = $_POST['tgl_rsv'];
$kota = $_POST['kota'];
$outlet = $_POST['outlet'];
$barberman = $_POST['barberman'];
$jam_rsv = $_POST['jam_rsv'];
$catatan = $_POST['catatan'];

$invoice_html = "
<!DOCTYPE html>
<html>
<head>
    <title>Invoice</title>
    <style>
        body {
            background-color: rgba(0, 0, 0, 0.5);
            height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .container {
            width: 90%;
            max-width: 600px;
            background-color: #fff;
            border-radius: 30px;
            padding: 20px;
        }

        .content-invoice {
            display: flex;
            flex-wrap: wrap;
            width: 80%;
            margin: 0 auto;
            justify-content: space-between;
        }

        h1, h2 {
            color: #333;
            text-align: center;
            width: 100%;
        }

        ul {
            list-style-type: none;
            padding: 0;
        }

        li {
            margin-bottom: 20px;
        }

        .btn {
            text-align: center;
        }

        .btn a {
            display: inline-block;
            text-decoration: none;
            padding: 10px 20px;
            background-color: #008604;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

    @media (max-width: 768px) {
        .container {
            width: 100%;
            border-radius: 0;
        }

        .content-invoice {
            flex-direction: column;
        }

        ul {
            width: 100%;
            text-align: center;
        }
    }
    </style>
</head>
<body>
    <div class='container'>
        <h1>Reservasi Berhasil!</h1>
        <h2>Silahkan Download Invoice Berikut</h2>
        <div class='content-invoice'>
            <ul>
                <li>Nama</li>
                <li>Nomor Hp </li>
                <li>Layanan </li>
                <li>Catatan</li>
                <li>Tanggal Reservasi </li>
                <li>Asal Kota</li>
                <li>Outlet</li>
                <li>Barberman</li>
                <li>Jam Reservasi</li>
            </ul>
            <ul>
            <li>:$nama</li>
            <li>:$no_hp</li>
            <li>:$layanan</li>
            <li>:$catatan</li>
            <li>:$tgl_rsv</li>
            <li>:$kota</li>
            <li>:$outlet</li>
            <li>:$barberman</li>
            <li>:$jam_rsv</li>
            </ul>
        </div>
        <div class='btn'>
            <a href='generatePDF.php' target='_blank'>Download Invoice</a>
        </div>
    </div>
</body>
</html>
";

$invoice_html2 = "
<!DOCTYPE html>
<html>
<head>
    <title>Popup Gagal</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
        }

        #popup-container {
            height: 30vh;
            display: none;
            background-color: #f44336;
            color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.5);
            text-align: center;
            z-index: 101;
        }

        #popup-container.show {
            display: block;
        }

        #close-btn {
            background-color: #fff;
            color: #f44336;
            border: none;
            padding: 8px 16px;
            font-size: 20px;
            cursor: pointer;
            border-radius: 4px;
            text-decoration:none;
        }

        .black-bg {
            position: absolute;
            background-color: rgba(0, 0, 0, 0.5);
            height: 100vh;
            width: 100%;
            left: 0;
            top: 0;
            z-index: 100;
        }
    </style>
</head>
<body>
    <div class='black-bg' id='black-bg'></div>
<div id='popup-container' class='show'>
    <p style='margin-top:40px;font-size:xx-large;'>Tanggal dan jam reservasi sudah ada untuk outlet ini,<br> Silakan pilih yang lain</p>
    <a href='addreservasi.php' id='close-btn'>Kembali ke Reservasi</a>
</div>

</body>
</html>
";

$alert = "
<!DOCTYPE html>
<html>
<head>
    <title>Alert</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
        }

        #popup-container {
            height:20vh;
            display: none;
            background-color: #f44336;
            color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.5);
            text-align: center;
            z-index: 101;
        }

        #popup-container.show {
            display: block;
        }

        #close-btn {
            background-color: #fff;
            color: #f44336;
            border: none;
            padding: 8px 16px;
            font-size: 20px;
            cursor: pointer;
            border-radius: 4px;
            text-decoration:none;
        }

        .black-bg {
            position: absolute;
            background-color: rgba(0, 0, 0, 0.5);
            height: 100vh;
            width: 100%;
            left: 0;
            top: 0;
            z-index: 100;
        }
    </style>
</head>
<body>
    <div class='black-bg' id='black-bg'></div>
<div id='popup-container' class='show'>
    <p style='margin-top:10px;font-size:x-large;'>Nomor handphone sudah ada dalam database,<br>Silahkan Menggunakan Nomor yang Lain</p>
    <a href='addreservasi.php' id='close-btn'>Kembali ke Reservasi</a>
</div>

</body>
</html>
";


$cek_query = "SELECT no_hp FROM tb_reservasi WHERE no_hp = '$no_hp'";
$cek_result = $conn->query($cek_query);

if ($cek_result->num_rows > 0) {
    echo $alert;
} else {
   
    $cek_reservasi_query = "SELECT * FROM tb_reservasi WHERE tgl_rsv = '$tgl_rsv' AND jam_rsv = '$jam_rsv' AND outlet = '$outlet' AND kota = '$kota'";
    $cek_reservasi_result = $conn->query($cek_reservasi_query);

    if ($cek_reservasi_result->num_rows > 0) {
    echo $invoice_html2;
} else {
    $sql = "INSERT INTO tb_reservasi (nama, no_hp, layanan, tgl_rsv, kota, outlet, barberman, jam_rsv, catatan)
            VALUES ('$nama', '$no_hp', '$layanan', '$tgl_rsv', '$kota', '$outlet', '$barberman', '$jam_rsv', '$catatan')";

    if ($conn->query($sql) === TRUE) {
        echo $invoice_html;
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
}
mysqli_close($conn);
?>
