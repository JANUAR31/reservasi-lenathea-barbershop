<?php

    require ('fpdf.php');



    $pdf = new FPDF('P','mm',"A5");

    $pdf->AddPage();



    $pdf->SetFont('Arial', 'B', 20);

    $pdf->cell(52, 10, '',0,0);
    $pdf->cell(28, 5,'Lenathea Invoice',0,0,'C');
    $pdf->cell(71, 10, '',0,1);

    $pdf->SetFont('Arial', 'B', 20);
    $pdf->cell(50, 10, '',0,0);
    $pdf->cell(26, 5,' Booking',0,0,'C');
    $pdf->cell(71, 15, '',0,1);

     // Koneksi ke database
     require_once("koneksi.php");


    $query = "SELECT * FROM tb_reservasi ORDER BY created_at DESC LIMIT 1";
    $result = mysqli_query($conn, $query);
    
    
    // Tampilkan data terbaru
    if ($row = mysqli_fetch_assoc($result)) {
        $pdf->SetFont('Arial', 'B', 12);
        $pdf->cell(60, 10,'Nama Pemesan',0,0);
        $pdf->SetFont('Arial', '', 12);
        $pdf->cell(20, 5,' ',0,0);
        $pdf->cell(35,10,$row['nama'],0,1);
        
        $pdf->SetFont('Arial', 'B', 12);
        $pdf->Cell(60, 10, 'Nomor Telp', 0, 0);
        $pdf->SetFont('Arial', '', 12); 
        $pdf->Cell(20, 10, ' ', 0, 0);
        $pdf->Cell(35, 10, $row["no_hp"], 0, 1);
        
        $pdf->SetFont('Arial', 'B', 12);
        $pdf->cell(60, 10, 'Jenis Layanan',0,0,);
        $pdf->SetFont('Arial', '', 12); 
        $pdf->cell(20, 10,' ',0,0);
        $pdf->cell(35,10,$row["layanan"],0,1);
        
        if ($row['layanan'] == 'Hair Cut') {
        $pdf->SetFont('Arial', 'B', 12);
        $pdf->Cell(60, 10, 'Catatan', 0, 0);
        $pdf->SetFont('Arial', '', 12);
        $pdf->cell(20, 10,' ',0,0);
        $pdf->Cell(35, 10, $row["catatan"], 0, 1);
        }

        $pdf->SetFont('Arial', 'B', 12);
        $pdf->cell(60, 10, 'Tanggal Pesan',0,0,);
        $pdf->SetFont('Arial', '', 12); 
        $pdf->cell(20, 10,' ',0,0);
        $pdf->cell(35,10,$row["tgl_rsv"],0,1);

        $pdf->SetFont('Arial', 'B', 12);
        $pdf->cell(60, 10, 'Kota',0,0,);
        $pdf->SetFont('Arial', '', 12); 
        $pdf->cell(20, 10,' ',0,0);
        $pdf->cell(35,10,$row["kota"],0,1);

        $pdf->SetFont('Arial', 'B', 12);
        $pdf->cell(60, 10, 'Outlet',0,0,);
        $pdf->SetFont('Arial', '', 12); 
        $pdf->cell(20, 10,' ',0,0);
        $pdf->cell(35,10,$row["outlet"],0,1);

        $pdf->SetFont('Arial', 'B', 12);
        $pdf->cell(60, 10, 'Barberman',0,0,);
        $pdf->SetFont('Arial', '', 12); 
        $pdf->cell(20, 10,' ',0,0);
        $pdf->cell(35,10,$row["barberman"],0,1);

        $pdf->SetFont('Arial', 'B', 12);
        $pdf->cell(60, 10, 'Jam Reservasi',0,0,);
        $pdf->SetFont('Arial', '', 12); 
        $pdf->cell(20, 10,' ',0,0);
        $pdf->cell(35,10,$row["jam_rsv"],0,1);


    } else {
        echo "Belum ada data terbaru.";
    }


    $pdf->SetFont('Arial', '', 11);
    $pdf->cell(0, 40, 'Berikut informasi kewajiban konsumen reservasi saat datang ke outlet yang ',0,0,"L");
    $pdf->cell(20, 0,' ',0,0);
    $pdf->cell(20, 0,' ',0,1);

    $pdf->SetFont('Arial', '', 11);
    $pdf->cell(0, 50, 'wajib diikuti',0,0,);
    $pdf->cell(20, 0,' ',0,0);
    $pdf->cell(20, 7,' ',0,1);

    $pdf->SetFont('Arial', '', 11);
    $pdf->cell(0, 50, '1. WAJIB datang paling lambat 15 menit sebelum jam reservasi, atau',0,0,);
    $pdf->cell(20, 0,'',0,0);
    $pdf->cell(20, 10,' ',0,1);
    $pdf->SetFont('Arial', '', 11);
    $pdf->cell(0, 40, 'reservasi akan otomatis HANGUS.',0,0,);
    $pdf->cell(20, 0,' ',0,0);
    $pdf->cell(20, 12,' ',0,1);
    
    $pdf->SetFont('Arial', '', 11);
    $pdf->cell(0, 30, '2. Setelah sampai outlet WAJIB konfirmasi ke staff/barberman agar dilakukan',0,0,);
    $pdf->cell(20, 0,' ',0,0);
    $pdf->cell(20, 10,' ',0,1);
    $pdf->SetFont('Arial', '', 11);
    $pdf->cell(0, 20, 'pengecekan pada daftar reservasi (tidak langsung duduk di kursi tunggu).',0,0,);
    $pdf->cell(20, 0,' ',0,0);
    $pdf->cell(20, 12,' ',0,1);

    $pdf->SetFont('Arial', '', 11);
    $pdf->cell(0, 12, '3. Tidak ada tambahan biaya, Reservasi adalah layanan bebas biaya',0,0,);
    $pdf->cell(20, 0,' ',0,0);
    $pdf->cell(20, 13,' ',0,1);

    $pdf->SetFont('Arial', '', 12);
    $pdf->cell(47, 10,'==================',0,0);
    $pdf->cell(33, 10,'TERIMA KASIH',0,0,'C');
    $pdf->cell(50,10,'===================',0,1);

    $pdf->Output('Lenathea Invoice Booking.pdf','I');
    mysqli_close($conn);

?>