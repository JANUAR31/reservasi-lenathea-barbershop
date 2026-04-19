<!DOCTYPE html>
<html>
<head>
    <title>ADMIN LENATHEA BARBERSHOP</title>
    <style>
        body {
            font-family: 'Open-Sans', sans-serif;
            background-image: url('img/GG.jpg');
            background-size: cover;
            margin: 0;
            padding: 30px;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .kotak_login {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            max-width: 400px;
            text-align: center;
        }

        .logo img {
            width: 200px;
        }

        h1 {
            text-transform: uppercase;
            color: black;
            font-size: 24px;
        }

        label {
            font-size: 14px;
            color: black;
        }

        .form_login {
            box-sizing: border-box;
            width: 100%;
            padding: 12px;
            font-size: 14px;
            margin-bottom: 20px;
            border: 1px solid black;
            border-radius: 3px;
        }

        .tombol_login {
            background: #4CAF50;
            color: #fff;
            font-size: 16px;
            width: 100%;
            border: none;
            border-radius: 3px;
            padding: 12px 20px;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <div class="kotak_login">
        <div class="logo">
            <img src="img/logo.png" alt="Logo">
        </div>
        <h1 class="tulisan_login">Silahkan Login</h1>
        <form action="cek_login.php" method="post" role="form" >
            <label>Username</label>
            <input type="text" name ="username" class="form_login" placeholder="Username" autocomplete="off">
            <label>Password</label>
            <input type="password" name = "password" class="form_login" placeholder="Password" autocomplete="off">
            <input type="submit" name="tombol_login" value="Login" class="tombol_login">
        </form>
    </div>
</body>
</html>