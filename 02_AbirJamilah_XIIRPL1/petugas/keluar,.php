<?php
session_start();
include '../config/koneksi.php';

// Cek hak akses
if($_SESSION['role'] != 'petugas') header("location:../index.php");

// Ambil ID dari URL
$id = isset($_GET['id']) ? $_GET['id'] : '';

if(empty($id)) {
    die("ID Transaksi tidak ditemukan.");
}

// Ambil data transaksi & area
$query = mysqli_query($koneksi, "SELECT t.*, a.nama_area 
         FROM tb_transaksi t 
         JOIN tb_area_parkir a ON t.id_area = a.id_area
         WHERE t.id_transaksi = '$id'");
$d = mysqli_fetch_assoc($query);

if(!$d) {
    die("Data tidak ditemukan di database. Cek tabel tb_transaksi.");
}

// --- LOGIKA HITUNG BIAYA (Sederhana) ---
$masuk = new DateTime($d['waktu_masuk']);
$sekarang = new DateTime(); 
$selisih = $masuk->diff($sekarang);

$total_jam = ($selisih->days * 24) + $selisih->h;
if ($selisih->i > 0) $total_jam += 1; // Pembulatan ke atas
if ($total_jam <= 0) $total_jam = 1;

// Set tarif manual Rp 2.000 (biar gak error gara-gara JOIN tb_tarif)
$tarif_per_jam = 2000; 
$total_bayar = $total_jam * $tarif_per_jam;

// --- PROSES TOMBOL BAYAR ---
if(isset($_POST['proses_keluar'])) {
    mysqli_query($koneksi, "UPDATE tb_transaksi SET 
        waktu_keluar = NOW(), 
        total_bayar = '$total_bayar', 
        status = 'SELESAI' 
        WHERE id_transaksi = '$id'");
    
    mysqli_query($koneksi, "UPDATE tb_area_parkir SET terisi = terisi - 1 WHERE id_area = '".$d['id_area']."'");
    
    echo "<script>alert('Pembayaran Berhasil!'); window.location='index.php';</script>";
}
?>

<!DOCTYPE html>
<html>
<head><script src="https://cdn.tailwindcss.com"></script></head>
<body class="bg-[#0f172a] text-white flex items-center justify-center h-screen">
    <div class="bg-[#1e293b] p-10 rounded-[40px] border border-slate-700 w-[450px] shadow-2xl">
        <h2 class="text-sky-500 font-black text-2xl mb-8 italic uppercase text-center">Checkout Parkir</h2>
        
        <div class="space-y-4 mb-10">
            <div class="flex justify-between border-b border-slate-800 pb-2">
                <span class="text-slate-500 text-xs font-bold uppercase">Plat Nomor</span>
                <span class="font-black text-xl italic text-sky-400"><?= $d['plat_nomor'] ?></span>
            </div>
            <div class="flex justify-between border-b border-slate-800 pb-2">
                <span class="text-slate-500 text-xs font-bold uppercase">Area</span>
                <span class="font-bold"><?= $d['nama_area'] ?></span>
            </div>
            <div class="flex justify-between border-b border-slate-800 pb-2">
                <span class="text-slate-500 text-xs font-bold uppercase">Durasi</span>
                <span class="font-bold"><?= $total_jam ?> Jam</span>
            </div>
        </div>

<div class="flex justify-between items-center mb-5">
    <h1 class="text-xl font-black text-sky-500 italic uppercase">Pos Petugas</h1>
    <a href="../logout.php" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg text-xs font-bold uppercase transition-all">
        Keluar / Logout
    </a>
</div>

        <div class="text-center mb-10">
            <p class="text-slate-500 text-[10px] font-black uppercase tracking-[0.3em] mb-2">Total Tagihan</p>
            <h1 class="text-5xl font-black italic">Rp <?= number_format($total_bayar) ?></h1>
        </div>

        <form method="POST">
            <button name="proses_keluar" class="w-full bg-sky-500 text-slate-900 font-black py-5 rounded-2xl shadow-lg shadow-sky-500/20 uppercase tracking-widest hover:scale-105 transition-all">Konfirmasi Bayar</button>
            <a href="index.php" class="block text-center mt-5 text-slate-500 font-bold text-xs uppercase hover:text-white">Batal</a>
        </form>
    </div>
</body>
</html>