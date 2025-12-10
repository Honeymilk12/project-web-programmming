<?php
session_start();
// Hapus semua session
session_destroy();
// Balik ke login
header("location:login.php");
?>