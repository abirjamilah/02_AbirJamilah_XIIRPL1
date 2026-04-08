<?php
session_start();
include '../config/koneksi.php';
if($_SESSION['role'] != 'admin') header("location:../index.php");

// --- LOGIKA TAMBAH TARIF ---
if(isset($_POST['simpan_tarif'])){
    $jenis = $_POST['jenis_kendaraan'];
    $biaya = $_POST['biaya_per_jam'];
    
    $query = mysqli_query($koneksi, "INSERT INTO tb_tarif (jenis_kendaraan, biaya_per_jam) VALUES ('$jenis', '$biaya')");
    
    if($query){
        echo "<script>alert('Tarif Berhasil Ditambahkan!'); window.location='tarif.php';</script>";
    } else {
        echo "<script>alert('Gagal: " . mysqli_error($koneksi) . "');</script>";
    }
}

// --- LOGIKA HAPUS TARIF ---
if(isset($_GET['hapus'])){
    $id = $_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM tb_tarif WHERE id_tarif='$id'");
    header("location:tarif.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Parkir Pro - Settings Tarif</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#0b1120] text-slate-300 p-8">
    <div class="max-w-4xl mx-auto">
        <div class="flex justify-between items-center mb-10">
            <h1 class="text-2xl font-black text-emerald-400 italic italic">SETTINGS / <span class="text-white uppercase font-normal">Tarif Parkir</span></h1>
            <a href="index.php" class="text-xs font-bold text-slate-500 hover:text-white uppercase tracking-widest">&larr; Back to Dashboard</a>
        </div>

        <div class="bg-slate-900/50 border border-slate-800 p-8 rounded-[30px] mb-8">
            <form method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
                <div>
                    <label class="block text-[10px] font-bold text-slate-500 uppercase mb-2">Jenis Kendaraan</label>
                    <input type="text" name="jenis_kendaraan" placeholder="Contoh: MOBIL" class="w-full bg-slate-950 border border-slate-800 p-3 rounded-xl outline-none focus:border-emerald-500 text-white" required>
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-slate-500 uppercase mb-2">Biaya per Jam (Rp)</label>
                    <input type="number" name="biaya_per_jam" placeholder="Contoh: 5000" class="w-full bg-slate-950 border border-slate-800 p-3 rounded-xl outline-none focus:border-emerald-500 text-white" required>
                </div>
                <button name="simpan_tarif" class="bg-emerald-600 hover:bg-emerald-500 text-white font-black py-3 rounded-xl transition uppercase text-xs">Simpan Tarif</button>
            </form>
        </div>

        <div class="bg-slate-900/50 border border-slate-800 rounded-[30px] overflow-hidden">
            <table class="w-full text-left">
                <thead class="bg-slate-800/50 text-[10px] font-black uppercase text-slate-500 tracking-widest">
                    <tr>
                        <th class="p-5">Jenis Kendaraan</th>
                        <th class="p-5">Biaya / Jam</th>
                        <th class="p-5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800">
                    <?php
                    $q = mysqli_query($koneksi, "SELECT * FROM tb_tarif");
                    while($r = mysqli_fetch_assoc($q)){
                    ?>
                    <tr class="hover:bg-slate-800/30 transition">
                        <td class="p-5 font-bold text-white italic uppercase"><?= $r['jenis_kendaraan'] ?></td>
                        <td class="p-5 text-emerald-400 font-mono text-lg">Rp <?= number_format($r['biaya_per_jam']) ?></td>
                        <td class="p-5 text-right">
                            <a href="?hapus=<?= $r['id_tarif'] ?>" onclick="return confirm('Hapus tarif ini?')" class="bg-rose-500/10 text-rose-500 px-4 py-2 rounded-lg text-[10px] font-black hover:bg-rose-500 hover:text-white transition">HAPUS</a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>