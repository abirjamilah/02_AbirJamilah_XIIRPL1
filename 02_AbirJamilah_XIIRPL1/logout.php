<?php
session_start();
session_unset();
session_destroy();

// Redirect balik ke halaman login utama
header("location:index.php");
exit();
?>