<?php
//mulai session
session_start();

//hapus semua data session
$_SESSION = array();

// hancurkan session
session_destroy();

//redirect ke halaman utama
header('Location: ../index.php');
exit();
?>