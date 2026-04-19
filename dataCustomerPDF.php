<?php
    require ('fpdf.php');


    $pdf = new FPDF('l','mm',"A4");
    $pdf->AddPage();

    
    $pdf->SetFont('Arial', 'B', 20);

    $pdf->cell(95, 10, '',0,0);
    $pdf->cell(95, 5,'DATA CUSTOMER',0,0,'C');
    $pdf->cell(71, 10, '',0,1);

    $pdf->SetFont('Arial', 'B', 12);
    $pdf->cell(20, 0, '',0,0);
    $pdf->Cell(40,5,'Nama Customer',1,0,'C');
    $pdf->Cell(30,5,'Tlp Customer',1,0,'C');
    $pdf->Cell(30,5,'Layanan',1,0,'C');
    $pdf->Cell(30,5,'catatan',1,0,'C');
    $pdf->Cell(20,5,'Tanggal ',1,0,'C');
    $pdf->Cell(25,5,'Kota',1,0,'C');
    $pdf->Cell(42,5,'Outlet',1,0,'C');
    $pdf->Cell(40,5,'Barberman',1,0,'C');
    $pdf->Cell(10,5,'Jam',1,0,'C');
    $pdf->cell(0, 5, '',0,1);




    
     require_once("koneksi.php");

   
    $query = "SELECT * FROM tb_reservasi";
    $result = mysqli_query($conn, $query);

    // Tampilkan data terbaru
    while ($row = mysqli_fetch_assoc($result)) {
        $pdf->SetFont('Arial','B',10);
        $pdf->cell(20, 0, '',0,0);
        $pdf->cell(40,10,$row['nama'],1,0);
        $pdf->cell(30,10,$row['no_hp'],1,0);
        $pdf->cell(30,10,$row['layanan'],1,0);
        $pdf->cell(30,10,$row['catatan'],1,0);
        $pdf->cell(20,10,$row['tgl_rsv'],1,0);
        $pdf->cell(25,10,$row['kota'],1,0);
        $pdf->cell(42,10,$row['outlet'],1,0);
        $pdf->cell(40,10,$row['barberman'],1,0);
        $pdf->cell(10,10,$row['jam_rsv'],1,1);
        $pdf->cell(0, 0, '',0,1);
    }


    $pdf->Output('Lenathea Data Customer.pdf','I');
    mysqli_close($conn);

?>