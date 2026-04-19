<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <title>Tambah Antrian Reservasi </title>
    <style>
        body {
            background-image: url('img/GG.jpg');
            background-position: center;
        }

        .jam {
            display: flex;
            align-items: center;
            flex-flow: row wrap;
            /* margin-bottom: 10px; */
        }
        .jam-reservasi {
            height: 60px;
            width: 100px;
            position: relative;
            margin-right: -20px;
        }
        .cards {
            -webkit-apperance: none;
            appearance: none;
            background-color: white;
            height: 60%;
            width: 70%;
            border-radius: 10px;
            position: absolute;
            box-shadow: 7px 7px 15px rgba(2, 28, 53, 0.08);
            cursor: pointer;
            outline: none;
        }
        .cards::before {
            content: "";
            position: absolute;
            height: 15px;
            width: 15px;
            border-radius: 50%;
            top: 2px;
            right: 5px;
        }
        .cards::after {
            content: "";
            position: absolute;
            height: 10.5px;
            width: 10.5px;
            background-color: transparent;
            top: 5.68px;
            right: 7.7px;
            border-radius: 50%;
        }
        .jam .jam-reservasi label {
            color:black;
            position: absolute;
            margin-top: 6px;
            margin-left:16px;
            cursor: pointer;
        }
        .jam .jam-reservasi label img {
            position: absolute;
            height:10px;
            width:10px;
        }

        .cards:checked {
            background-color: lightgray;
            color: white;
            box-shadow: 0 0 15px 0px black;
            border: 1px solid black;
        }

        .btn-custom{
            padding:1px 10px;
            color:white;
            margin-left:0.5%;
        }

        .jam-rsv{
            color:white;
        }
        .popup {
            width: 380px;
            background: #fff;
            border-radius: 6px;
            position: absolute;
            top: 0;
            left: 50%;
            transform: translate(-50%, -50%) scale(0.1);
            text-align: center;
            padding: 10px 10px 10px 10px;
            color: #333;
            visibility: hidden;
            transition: transform 0.4s, top 0.4s;
        }

        .open-popup {
            visibility: visible;
            top: 50%;
            transform: translate(-50%, -50%) scale(1);
        }

        .black-bg {
            position: absolute;
            visibility: hidden;
            background-color: rgba(0, 0, 0, 0.5);
            height: 170vh;
            width: 100%;
            left: 0;
            top: 0;
            /* z-index: 100; */
        }
        .black-bg-open {
            visibility: visible;
        }

        .custom-container{
            background-color: white;
            padding: 20px;
            border-radius: 20px;
            box-shadow: rgba(2, 28, 53, 0.08);
            z-index: 1000;
        }
    </style>
</head>
<body>
    <div class="container  mt-5 custom-container">
        <h2>Tambah Antrian Reservasi</h2>
        <p class="btn btn-custom btn-primary" onclick="openPopup()">Price List</p>
        <div class="black-bg" id="black-bg" onclick="closePopup()"></div>
            <div class="popup" id="popup">
                <img src="img/price list.png" alt="" style="widht:500px; height:500px; ">
                <!-- <button type="button" >OK</button> -->
            </div>
        <form action="proses_add_reservasi.php" method="post">
            <!-- Input fields sesuai dengan struktur tabel t_operator -->
            <div class="form-group">
                <label for="nama">Nama Customer </label>
                <input type="text" class="form-control" id="nama" name="nama"  required>
            </div>
            <div class="form-group">
                <label for="no_hp">No. Hp Customer </label>
                <input type="text" class="form-control" id="no_hp" name="no_hp" required>
            </div>
            <div class="form-group">
                <label for="layanan">Mau Layanan Apa?</label>
                <select class="form-control" id="layanan" name="layanan" required onchange="showCatatanField(this)">
                    <option value="--pilih--">--pilih--</option>
                    <option value="Hair Cut">Hair Cut</option>
                    <option value="Pijit">Pijit</option>
                    <option value="Hair Tattoo">Hair Tattoo</option>
                    <option value="Smoothing">Smoothing</option>
                    <option value="Hair Vitamin">Hair Vitamin</option>
                    <option value="Treatment">Treatment</option>
                </select>
            </div>
            <div class="form-group" id="catatanField" style="display: none;">
                <label for="catatan">Mau potong model apa?</label>
                <input type="text" class="form-control" id="catatan" name="catatan">
            </div>
            <div class="form-group">
                <label for="tgl_rsv">Kapan Reservasi Anda?</label>
                <input type="date" class="form-control" id="tgl_rsv" name="tgl_rsv" required>
            </div>
            <div class="form-group">
                <label for="kota">Pilih Kota</label>
                <select class="form-control" id="kota" name="kota" required>
                    <option value="--pilih--">--pilih--</option>
                    <option value="Surakarta">Surakarta</option>
                    <option value="Sukoharjo">Sukoharjo</option>
                    <option value="Karanganyar">Karanganyar</option>
                    <!-- <option value="Boyolali">Boyolali</option> -->
                </select>
            </div>
            <div class="form-group">
                <label for="outlet">Pilih Outlet</label>
                <select class="form-control" id="outlet" name="outlet" required>
                    <option value="--pilih--">--pilih--</option>
                    <!-- <option value="UD01-Kota Barat">Outlet UD01-Kota Barat</option>
                    <option value="UD02-Kota Barat">Outlet UD02-Kota Barat</option>
                    <option value="UD03-Kota Barat">Outlet UD03-Kota Barat</option>
                    <option value="UD04-Kota Barat">Outlet UD04-Kota Barat</option> -->
                </select>
            </div>
            <div class="form-group">
                <label for="barberman">Request Barberman</label>
                <select class="form-control" id="barberman" name="barberman" required>
                    <option value="Tidak ada">Tidak ada</option>
                    <!-- <option value="Fajar">Fajar</option>
                    <option value="Januar">Januar</option>
                    <option value="Vera">Vera</option> -->
                </select>
            </div>
            <label for="jam">Mau Jam Berapa?</label>
            <div class="jam">
                <div class="form-group jam-reservasi">
                    <input type="radio" class="cards form-control" id="jam_rsv1" name="jam_rsv" value="09.00" required>
                    <label for="jam_rsv1">09.00</label>
                </div>
                <div class="form-group jam-reservasi">
                    <input type="radio" class="cards form-control" id="jam_rsv2" name="jam_rsv" value="10.00" required>
                    <label for="jam_rsv2">10.00</label>
                </div>
                <div class="form-group jam-reservasi">
                    <input type="radio" class="cards form-control" id="jam_rsv3" name="jam_rsv" value="11.00" required>
                    <label for="jam_rsv3">11.00</label>
                </div>
                <div class="form-group jam-reservasi">
                    <input type="radio" class="cards form-control" id="jam_rsv4" name="jam_rsv" value="12.00" required>
                    <label for="jam_rsv4">12.00</label>
                </div>
                <div class="form-group jam-reservasi">
                    <input type="radio" class="cards form-control" id="jam_rsv5" name="jam_rsv" value="13.00" required>
                    <label for="jam_rsv5">13.00</label>
                </div>
                <div class="form-group jam-reservasi">
                    <input type="radio" class="cards form-control" id="jam_rsv6" name="jam_rsv" value="14.00" required>
                    <label for="jam_rsv6">14.00</label>
                </div>
                <div class="form-group jam-reservasi">
                    <input type="radio" class="cards form-control" id="jam_rsv7" name="jam_rsv" value="15.00" required>
                    <label for="jam_rsv7">15.00</label>
                </div>
                <div class="form-group jam-reservasi">
                    <input type="radio" class="cards form-control" id="jam_rsv8" name="jam_rsv" value="16.00" required>
                    <label for="jam_rsv8">16.00</label>
                </div>
                <div class="form-group jam-reservasi">
                    <input type="radio" class="cards form-control" id="jam_rsv9" name="jam_rsv" value="17.00" required>
                    <label for="jam_rsv9">17.00</label>
                </div>
                <div class="form-group jam-reservasi">
                    <input type="radio" class="cards form-control" id="jam_rsv11" name="jam_rsv" value="18.00" required>
                    <label for="jam_rsv11">18.00</label>
                </div>
                <div class="form-group jam-reservasi">
                    <input type="radio" class="cards form-control" id="jam_rsv12" name="jam_rsv" value="19.00" required>
                    <label for="jam_rsv12">19.00</label>
                </div>
                <div class="form-group jam-reservasi">
                    <input type="radio" class="cards form-control" id="jam_rsv13" name="jam_rsv" value="20.00" required>
                    <label for="jam_rsv13">20.00</label>
                </div>
            </div>


            <button type="submit" class="btn btn-primary">Tambah Reservasi</button>
        </form>
            <a href="index.html" class="btn btn-secondary mt-3">Kembali ke Home</a>
    </div>
    <script src="domisili.js"></script>
    <script>
    function showCatatanField(selectElement) {
        var catatanField = document.getElementById("catatanField");
        var catatanInput = document.getElementById("catatan");
        if (selectElement.value === "Hair Cut") {
            catatanField.style.display = "block";
        } else {
            catatanField.style.display = "none";
            catatanInput.value = "";
        }
    }

        let popup = document.getElementById("popup");
        let bgPopup = document.getElementById("black-bg");


         function openPopup() {
         popup.classList.add("open-popup");
         bgPopup.classList.add("black-bg-open") 
         }
        function closePopup() {
         popup.classList.remove("open-popup");
         bgPopup.classList.remove("black-bg-open");
         }
    
        
        
    </script>
</body>
</html>
