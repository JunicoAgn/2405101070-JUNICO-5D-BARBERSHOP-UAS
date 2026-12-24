<?php
session_start();
unset($_SESSION['user']);
session_destroy();
// setelah keluar, kembali ke tampilan website utama
header('Location: ../index.php');
exit;