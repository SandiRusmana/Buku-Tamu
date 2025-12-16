<?php
session_start();
//hapus semua session
$_SESSION = [];
session_unset();
session_destroy();

//rediredt ke halaman login
header('Location: login.php');
exit;
?>