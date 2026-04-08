<?php
// 1. CEK SESSION (Hanya satu kali di paling atas)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include '../config/koneksi.php';

$my_id = $_SESSION['id_user'];

// 2. FUNGSI LOG (Hanya satu kali)
function catatLog($koneksi, $id_user, $pesan) {
    mysqli_query($koneksi, "INSERT INTO tb_log (id_user, aktifitas) VALUES ('$id_user', '$pesan')");
}

// 3. SEMUA LOGIKA (DIGABUNG BIAR GAK DOBEL)

// Logic User
if(isset($_POST['tambah_user'])){
    mysqli_query($koneksi, "INSERT INTO tb_user (nama_lengkap, username, password, role) VALUES ('$_POST[nama]', '$_POST[user]', '$_POST[pass]', '$_POST[role]')");
    catatLog($koneksi, $my_id, "Menambah user baru: " . $_POST['nama']);
}
if(isset($_GET['hapus_user'])){
    mysqli_query($koneksi, "DELETE FROM tb_user WHERE id_user='$_GET[hapus_user]'");
    catatLog($koneksi, $my_id, "Menghapus user ID: " . $_GET['hapus_user']);
}

// Logic Tarif
if(isset($_POST['tambah_tarif'])){
    mysqli_query($koneksi, "INSERT INTO tb_tarif (jenis_kendaraan, tarif_per_jam) VALUES ('$_POST[jenis]', '$_POST[tarif]')");
    catatLog($koneksi, $my_id, "Update tarif: " . $_POST['jenis']);
}
if(isset($_GET['hapus_tarif'])){
    mysqli_query($koneksi, "DELETE FROM tb_tarif WHERE id_tarif='$_GET[hapus_tarif]'");
    catatLog($koneksi, $my_id, "Menghapus tarif ID: " . $_GET['hapus_tarif']);
}

// Logic Area
if(isset($_POST['tambah_area'])){
    mysqli_query($koneksi, "INSERT INTO tb_area_parkir (nama_area, kapasitas, terisi) VALUES ('$_POST[nama_area]', '$_POST[kapasitas]', 0)");
    catatLog($koneksi, $my_id, "Menambah area: " . $_POST['nama_area']);
}if(isset($_GET['hapus_kendaraan'])){
    $id_ken = $_GET['hapus_kendaraan'];
    
    // Ambil data dulu SEBELUM dihapus
    $cek = mysqli_query($koneksi, "SELECT no_plat FROM tb_kendaraan WHERE id_kendaraan='$id_ken'");
    
    if(mysqli_num_rows($cek) > 0) {
        $data_ken = mysqli_fetch_assoc($cek);
        $plat_ken = $data_ken['no_plat'];

        // Baru hapus
        mysqli_query($koneksi, "DELETE FROM tb_kendaraan WHERE id_kendaraan='$id_ken'");
        catatLog($koneksi, $my_id, "Menghapus data kendaraan: " . $plat_ken);
    }
    
    // REDIRECT INI YANG PENTING! 
    // Biar URL balik jadi index.php (gak ada ?hapus_kendaraan= lagi)
    header("Location: index.php");
    exit();
}

// --- LOGIKA CRUD KENDARAAN ---
if(isset($_POST['tambah_kendaraan'])){
    $no_plat = $_POST['no_plat'];
    $jenis   = $_POST['jenis_kendaraan'];
    $warna   = $_POST['warna'];
    $pemilik = $_POST['pemilik'];

    mysqli_query($koneksi, "INSERT INTO tb_kendaraan (no_plat, jenis_kendaraan, warna, pemilik, id_user) 
                            VALUES ('$no_plat', '$jenis', '$warna', '$pemilik', '$my_id')");
    
    catatLog($koneksi, $my_id, "Mendaftarkan kendaraan baru: " . $no_plat);
}



if(isset($_GET['hapus_kendaraan'])){
    $id_ken = $_GET['hapus_kendaraan'];
    
    // 1. Cek dulu datanya ada atau tidak
    $cek = mysqli_query($koneksi, "SELECT no_plat FROM tb_kendaraan WHERE id_kendaraan='$id_ken'");
    
    if(mysqli_num_rows($cek) > 0) {
        // 2. Kalau ada, baru ambil datanya buat dicatat di log
        $data_ken = mysqli_fetch_assoc($cek);
        $plat_ken = $data_ken['no_plat'];

        // 3. Hapus datanya
        mysqli_query($koneksi, "DELETE FROM tb_kendaraan WHERE id_kendaraan='$id_ken'");
        
        // 4. Catat ke log aktivitas
        catatLog($koneksi, $my_id, "Menghapus data kendaraan: " . $plat_ken);
    }
    
    // 5. WAJIB REDIRECT biar URL bersih lagi dan gak error pas di-refresh
    header("Location: index.php");
    exit();
}

?> <!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin - Parkir Pro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { background-color: #0b1120 !important; }
        
        input, select {
            background-color: #1e293b !important;
            color: #ffffff !important;
            border: 1px solid #334155 !important;
        }

   .card-custom { 
    background-color: #161d2f; 
    border: 1px solid #1e293b; 
}<?php 
    // ... akhir dari semua logika PHP lo ...
    // (Pastiin kurung kurawal IF terakhir sudah tutup di sini)
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin - Parkir Pro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { background-color: #0b1120 !important; }
        
        input, select {
            background-color: #1e293b !important;
            color: #ffffff !important;
            border: 1px solid #334155 !important;
        }

        .card-custom { 
            background-color: #161d2f; 
            border: 1px solid #1e293b; 
        }
    </style>
</head>
        .card-custom  background-color: #161d2f; border: 1px solid #1e293b; 
    </style>
</head>
<body class="text-slate-300 p-5 md:p-10">
    <div class="max-w-7xl mx-auto">
        
        <div class="mb-10 flex justify-between items-end">
            <div>
                <h1 class="text-4xl font-black text-sky-500 italic uppercase">Control Panel</h1>
                <p class="text-slate-500 text-[10px] tracking-widest font-bold uppercase">Sistem Manajemen Parkir Digital</p>
            </div>
            <a href="../logout.php" class="bg-rose-600 text-white px-6 py-2 rounded-full font-black text-[10px] uppercase">Logout</a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            
            <div class="card-custom p-8 rounded-[40px] shadow-2xl">
                <h3 class="text-sky-500 font-black mb-6 uppercase text-xs italic"># Manajemen Pengguna</h3>
                <form method="POST" class="grid grid-cols-2 gap-2 mb-6">
                    <input type="text" name="nama" placeholder="Nama Lengkap" class="p-3 rounded-xl text-xs" required>
                    <input type="text" name="user" placeholder="Username" class="p-3 rounded-xl text-xs" required>
                    <input type="text" name="pass" placeholder="Password" class="p-3 rounded-xl text-xs" required>
                    <div class="flex gap-2">
                        <select name="role" class="p-3 rounded-xl text-xs w-full">
                            <option value="petugas">Petugas</option>
                            <option value="owner">Owner</option>
                        </select>
                        <button name="tambah_user" class="bg-sky-600 px-5 rounded-xl text-white font-bold">+</button>
                    </div>
                </form>
                <table class="w-full text-[11px] text-left">
                    <tr class="text-slate-500 uppercase border-b border-slate-800"><th class="pb-2">Nama</th><th class="pb-2">Role</th><th class="pb-2 text-right">Aksi</th></tr>
                    <?php
                    $u_q = mysqli_query($koneksi, "SELECT * FROM tb_user");
                    while($u = mysqli_fetch_assoc($u_q)){
                        echo "<tr class='border-b border-slate-800/50'><td class='py-3 font-bold text-white uppercase'>$u[nama_lengkap]</td><td>$u[role]</td><td class='text-right'><a href='?hapus_user=$u[id_user]' class='text-rose-500'>Hapus</a></td></tr>";
                    }
                    ?>
                </table>
            </div>

            <div class="card-custom p-8 rounded-[40px] shadow-2xl">
                <h3 class="text-emerald-500 font-black mb-6 uppercase text-xs italic"># Atur Tarif Parkir</h3>
                <form method="POST" class="flex gap-2 mb-6">
                    <input type="text" name="jenis" placeholder="Motor / Mobil" class="p-4 rounded-xl text-xs w-full" required>
                    <input type="number" name="tarif" placeholder="Tarif/Jam" class="p-4 rounded-xl text-xs w-full" required>
                    <button name="tambah_tarif" class="bg-emerald-600 px-6 rounded-xl text-white font-bold text-xs uppercase">Set</button>
                </form>
                <table class="w-full text-[11px] text-left">
                    <tr class="text-slate-500 border-b border-slate-800 uppercase italic"><th class="pb-2">Jenis</th><th class="pb-2">Tarif</th><th class="pb-2 text-right">Aksi</th></tr>
                    <?php
                    $t_q = mysqli_query($koneksi, "SELECT * FROM tb_tarif");
                    while($t = mysqli_fetch_assoc($t_q)){
                        echo "<tr class='border-b border-slate-800/50'><td class='py-3 font-bold text-white uppercase'>$t[jenis_kendaraan]</td><td class='text-emerald-400 font-bold'>Rp ".number_format($t['tarif_per_jam'])."</td><td class='text-right'><a href='?hapus_tarif=$t[id_tarif]' class='text-rose-500'>Hapus</a></td></tr>";
                    }
                    ?>
                </table>
            </div>

            <div class="card-custom p-8 rounded-[40px] shadow-2xl">
                <h3 class="text-amber-500 font-black mb-6 uppercase text-xs italic"># Area & Kapasitas</h3>
                <form method="POST" class="flex gap-2 mb-6">
                    <input type="text" name="nama_area" placeholder="Nama Area" class="p-4 rounded-xl text-xs w-full" required>
                    <input type="number" name="kapasitas" placeholder="Kaps" class="p-4 rounded-xl text-xs w-24" required>
                    <button name="tambah_area" class="bg-amber-600 px-6 rounded-xl text-white font-bold text-xs">ADD</button>
                </form>
                <div class="space-y-2">
                    <?php
                    $a_q = mysqli_query($koneksi, "SELECT * FROM tb_area_parkir");
                    while($a = mysqli_fetch_assoc($a_q)){
                        echo "<div class='flex justify-between items-center bg-slate-900 p-4 rounded-2xl border border-slate-800 text-[11px]'>
                                <span class='font-bold uppercase text-white'>$a[nama_area] ($a[terisi]/$a[kapasitas])</span>
                                <a href='?hapus_area=$a[id_area]' class='text-rose-500 font-bold'>Hapus</a>
                              </div>";
                    }
                    ?>
                </div>
            </div>

            <div class="card-custom p-8 rounded-[40px] shadow-2xl border border-indigo-900/50">
                <h3 class="text-indigo-400 font-black mb-6 uppercase text-xs italic"># System Activity Log</h3>
                <div class="overflow-auto max-h-60 px-1">
                    <table class="w-full text-[10px] text-left">
                        <tr class="text-slate-500 border-b border-slate-800 uppercase italic"><th class="pb-2">Waktu</th><th class="pb-2">User</th><th class="pb-2">Aksi</th></tr>
                        <?php
                        $log_q = mysqli_query($koneksi, "SELECT tb_log.*, tb_user.nama_lengkap FROM tb_log JOIN tb_user ON tb_log.id_user = tb_user.id_user ORDER BY id_log DESC LIMIT 10");
                        while($l = mysqli_fetch_assoc($log_q)){
                            echo "<tr class='border-b border-slate-800/50'><td class='py-3 text-slate-500'>$l[waktu]</td><td class='text-sky-400 font-bold uppercase'>$l[nama_lengkap]</td><td class='text-white'>$l[aktifitas]</td></tr>";
                        }
                             
                        ?>
                    </table>
                </div>
            </div>

        </div>
    </div>
</body>
</html>


<div class="card-custom p-8 rounded-[40px] shadow-2xl">
            <h3 class="text-sky-400 font-black mb-6 uppercase text-xs italic tracking-widest"># Master Data Kendaraan</h3>
            
            <form method="POST" class="grid grid-cols-2 gap-2 mb-6">
                <input type="text" name="no_plat" placeholder="No Plat" class="p-3 rounded-xl text-xs uppercase" required>
                <input type="text" name="pemilik" placeholder="Pemilik" class="p-3 rounded-xl text-xs" required>
                <input type="text" name="warna" placeholder="Warna" class="p-3 rounded-xl text-xs" required>
                <div class="flex gap-2">
                    <select name="jenis_kendaraan" class="p-3 rounded-xl text-xs w-full">
                        <option value="Mobil">Mobil</option>
                        <option value="Motor">Motor</option>
                    </select>
                    <button name="tambah_kendaraan" class="bg-sky-600 px-5 rounded-xl text-white font-bold">+</button>
                </div>
            </form>

            <div class="overflow-auto max-h-60">
                <table class="w-full text-[11px] text-left">
                    <tr class="text-slate-500 uppercase border-b border-slate-800 italic">
                        <th class="pb-2">Plat</th>
                        <th class="pb-2">Pemilik</th>
                        <th class="pb-2 text-right">Aksi</th>
                    </tr>
                    <?php
                    $ken_q = mysqli_query($koneksi, "SELECT * FROM tb_kendaraan ORDER BY id_kendaraan DESC");
                    while($k = mysqli_fetch_assoc($ken_q)){
                        echo "<tr class='border-b border-slate-800/50'>
                                <td class='py-3 font-bold text-white uppercase'>$k[no_plat]</td>
                                <td class='py-3 text-slate-400'>$k[pemilik] ($k[warna])</td>
                                <td class='py-3 text-right'>
                                    <a href='?hapus_kendaraan=$k[id_kendaraan]' class='text-rose-500'>Hapus</a>
                                </td>
                              </tr>";
                    }
                    ?>
                </table>
            </div>
        </div>

    </div> 
