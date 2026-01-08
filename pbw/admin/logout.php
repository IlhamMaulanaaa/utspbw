<?php
require_once '../config/database.php';

//hapus session admin
unset($_SESSION['admin_logged_in']);
unset($_SESSION['admin_email']);

// redirect ke login
header('Location: login.php');
exit();
?>