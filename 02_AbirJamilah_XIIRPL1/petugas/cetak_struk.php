<?php
// Pastikan session jalan
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include '../config/koneksi.php';

// Ambil ID dari URL (?id=...)
$id = isset($_GET['id']) ? mysqli_real_escape_string($koneksi, $_GET['id']) : '';

if (empty($id)) {
    die("Error: ID Transaksi tidak ditemukan di URL.");
}

// Ambil data transaksi JOIN dengan area (biar lengkap)
$query = mysqli_query($koneksi, "SELECT t.*, a.nama_area FROM tb_transaksi t 
                                 LEFT JOIN tb_area_parkir a ON t.id_area = a.id_area 
                                 WHERE t.id_transaksi = '$id'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    die("Error: Data transaksi dengan ID #$id tidak ada di database.");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Struk Parkir #<?php echo $id; ?></title>
    <style>
        @media print {
            .no-print { display: none; }
        }
        body { 
            font-family: 'Courier New', Courier, monospace; 
            width: 300px; 
            margin: 0 auto; 
            padding: 20px;
            color: #000;
        }
        .text-center { text-align: center; }
        .line { border-top: 1px dashed #000; margin: 10px 0; }
        .bold { font-weight: bold; }
        .btn-print {
            background: #000; color: #fff; padding: 5px 10px; 
            text-decoration: none; cursor: pointer; border: none;
        }
    </style>
</head>
<body onload="window.print();">

    <div class="text-center">
        <h2 style="margin:0;">PARKIR DIGITAL</h2>
        <p style="font-size: 10px;">Struk Masuk Kendaraan</p>
    </div>

    <div class="line"></div>

    <table width="100%" style="font-size: 14px;">
        <tr>
            <td>ID Trans</td>
            <td>: #<?php echo $data['id_transaksi']; ?></td>
        </tr>
        <tr>
            <td>Plat No</td>
            <td class="bold">: <?php echo strtoupper($data['plat_nomor']); ?></td>
        </tr>
        <tr>
            <td>Jenis</td>
            <td>: <?php echo $data['jenis_kendaraan']; ?></td>
        </tr>
        <tr>
            <td>Area</td>
            <td>: <?php echo $data['nama_area']; ?></td>
        </tr>
        <tr>
            <td>Masuk</td>
            <td style="font-size: 11px;">: <?php echo $data['waktu_masuk']; ?></td>
        </tr>
    </table>

    <div class="line"></div>

    <div class="text-center" style="font-size: 10px;">
        <p>SIMPAN STRUK INI<br>JANGAN SAMPAI HILANG</p>
        <p>--- TERIMA KASIH ---</p>
    </div>

    <div class="text-center no-print" style="margin-top: 20px;">
        <button onclick="window.print();" class="btn-print">Cetak Ulang</button>
        <a href="index.php" class="btn-print" style="background: #666;">Kembali</a>
    </div>

</body>
</html>