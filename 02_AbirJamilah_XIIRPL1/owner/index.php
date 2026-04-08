<?php
session_start();
include '../config/koneksi.php';

// Proteksi: Hanya Owner yang boleh masuk
if($_SESSION['role'] != 'owner'){
    header("location:../index.php");
    exit();
}

// Ambil filter tanggal (default: hari ini)
$mulai   = isset($_GET['mulai']) ? $_GET['mulai'] : date('Y-m-d');
$selesai = isset($_GET['selesai']) ? $_GET['selesai'] : date('Y-m-d');

// Query Rekap berdasarkan waktu
$query = mysqli_query($koneksi, "SELECT t.*, u.nama_lengkap 
                                 FROM tb_transaksi t 
                                 JOIN tb_user u ON t.id_user = u.id_user 
                                 WHERE DATE(t.waktu_masuk) BETWEEN '$mulai' AND '$selesai'
                                 ORDER BY t.waktu_masuk DESC");

// Hitung total uang yang masuk di periode tersebut
$total_query = mysqli_query($koneksi, "SELECT SUM(total_bayar) as total 
                                       FROM tb_transaksi 
                                       WHERE DATE(t.waktu_masuk) BETWEEN '$mulai' AND '$selesai'");
$total_duit = mysqli_fetch_assoc($total_query)['total'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>REKAP OWNER</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#0f172a] text-white p-10 font-sans">
    <div class="max-w-6xl mx-auto">
        
        <div class="flex justify-between items-center mb-10">
            <h1 class="text-3xl font-black italic text-sky-500 uppercase">Rekap Transaksi (Owner)</h1>
            <a href="../logout.php" class="bg-red-600 px-5 py-2 rounded-xl font-bold text-xs uppercase hover:bg-red-700">Logout</a>
        </div>

        <form method="GET" class="bg-slate-800 p-6 rounded-3xl border border-slate-700 flex gap-4 items-end mb-10">
            <div class="flex flex-col gap-2">
                <label class="text-[10px] font-bold text-slate-400 uppercase">Mulai Tanggal</label>
                <input type="date" name="mulai" value="<?= $mulai ?>" class="bg-slate-900 border border-slate-700 p-3 rounded-xl outline-none focus:border-sky-500">
            </div>
            <div class="flex flex-col gap-2">
                <label class="text-[10px] font-bold text-slate-400 uppercase">Sampai Tanggal</label>
                <input type="date" name="selesai" value="<?= $selesai ?>" class="bg-slate-900 border border-slate-700 p-3 rounded-xl outline-none focus:border-sky-500">
            </div>
            <button class="bg-sky-600 px-8 py-3 rounded-xl font-black uppercase hover:bg-sky-500 transition-all">Filter Rekap</button>
        </form>

        <div class="bg-gradient-to-br from-sky-600 to-indigo-700 p-8 rounded-[40px] mb-10 shadow-2xl">
            <p class="text-sky-100 text-xs font-bold uppercase tracking-widest mb-2">Total Pendapatan Periode Ini</p>
            <h2 class="text-5xl font-black italic text-white">Rp <?= number_format($total_duit ?? 0) ?></h2>
        </div>

        <div class="bg-slate-800 rounded-[30px] border border-slate-700 overflow-hidden">
            <table class="w-full text-left">
                <thead class="bg-slate-700/50 text-[10px] font-black uppercase text-slate-400">
                    <tr>
                        <th class="p-5">Waktu</th>
                        <th class="p-5">Plat Nomor</th>
                        <th class="p-5">Jenis</th>
                        <th class="p-5">Petugas</th>
                        <th class="p-5 text-right">Biaya</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-700">
                    <?php while($r = mysqli_fetch_assoc($query)): ?>
                    <tr class="hover:bg-slate-700/30">
                        <td class="p-5 text-xs text-slate-400"><?= $r['waktu_masuk'] ?></td>
                        <td class="p-5 font-bold italic text-white"><?= $r['plat_nomor'] ?></td>
                        <td class="p-5 text-xs uppercase"><?= $r['jenis_kendaraan'] ?></td>
                        <td class="p-5 text-xs text-sky-400"><?= $r['nama_lengkap'] ?></td>
                        <td class="p-5 text-right font-black">Rp <?= number_format($r['total_bayar']) ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

    </div>
</body>
</html>