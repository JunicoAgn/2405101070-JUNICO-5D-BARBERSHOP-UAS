<?php
session_start();
unset($_SESSION['admin']);
session_destroy();
// setelah keluar dari admin, langsung ke tampilan website utama
header('Location: ../index.php');
exit;
