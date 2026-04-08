<?php
session_start();
include 'config/koneksi.php';

// Kalau sudah login
if(isset($_SESSION['role'])){
    header("location:" . $_SESSION['role'] . "/index.php");
    exit();
}

if(isset($_POST['login'])){
    $u = mysqli_real_escape_string($koneksi, $_POST['username']);
    $p = mysqli_real_escape_string($koneksi, $_POST['password']);

    // ❗ PETUGAS TIDAK BOLEH LOGIN
    $query = mysqli_query($koneksi, "SELECT * FROM tb_user 
        WHERE username='$u' AND password='$p' 
        AND role != 'petugas'");

    if(mysqli_num_rows($query) > 0){
        $data = mysqli_fetch_assoc($query);

        $_SESSION['id_user'] = $data['id_user'];
        $_SESSION['nama']    = $data['nama_lengkap'];
        $_SESSION['role']    = strtolower($data['role']);

        header("location:" . $_SESSION['role'] . "/index.php");
        exit();
    } else {
        echo "<script>alert('Gagal! Username/Password Salah');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-950 flex items-center justify-center h-screen">

<form method="POST" class="bg-slate-900 p-10 rounded-3xl border border-slate-800 w-96">
    <h2 class="text-blue-500 text-2xl font-black mb-6 text-center italic">
        LOGIN SYSTEM
    </h2>

    <input type="text" name="username" placeholder="Username"
        class="w-full p-4 rounded-xl bg-slate-800 text-white mb-4 outline-none border border-slate-700 focus:border-blue-500"
        required>

    <input type="password" name="password" placeholder="Password"
        class="w-full p-4 rounded-xl bg-slate-800 text-white mb-6 outline-none border border-slate-700 focus:border-blue-500"
        required>

    <button type="submit" name="login"
        class="w-full bg-blue-600 p-4 rounded-xl text-white font-bold hover:bg-blue-500">
        MASUK
    </button>
</form>

</body>
</html>