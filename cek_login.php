<?php
include "koneksi.php";

$username = $_POST['username'];
$password = $_POST['password'];

// Create a MySQLi connection
$conn = mysqli_connect("localhost", "root", "", "reservasi");

// Check the connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$masuk="
<!DOCTYPE html>
<html>

<head>
    <title>Admin</title>
    <style>
        body {
            background-color: #F2EE9D;
            font-family: Arial, sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
        }

        #popup-container {
            display: none;
            background-color: #4CAF50; /* Green color for a motivational feel */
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
            color: #4CAF50; /* Green color for a motivational feel */
            border: none;
            padding: 8px 16px;
            font-size: 16px;
            cursor: pointer;
            border-radius: 4px;
            text-decoration:none;
        }

        #motivational-message {
            font-size: 24px;
            font-weight: bold;
            text-align: center;
            margin-bottom: 20px;
        }

    </style>
</head>

<body>
    <div id='popup-container' class='show'>
        <div id='motivational-message'>
            SEMANGAT BEKERJA UNTUK HARI INI :)
        </div>
        <a href='browseopr.php' id='close-btn'>Masuk</a>
    </div>

</body>

</html>
";

$keluar="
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
    <p style='margin-top:30px;font-size:x-large;'>Username dan Password Salah! Silahkan Login Kembali</p>
    <a href='login.php' id='close-btn'>Kembali ke Login</a>
</div>

</body>
</html>
";
// Sanitize user input to prevent SQL injection (you should use prepared statements for better security)
$username = $conn->real_escape_string($username);
$password = $conn->real_escape_string($password);

$sql = "SELECT * FROM db_login WHERE username = '$username' AND password = '$password'";
$result = $conn->query($sql);

if ($result) {
    if ($result->num_rows == 0) {
        echo $keluar;
    } else {
        echo $masuk;
    }
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

// Close the connection
$conn->close();
?>


