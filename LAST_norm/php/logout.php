<?php
session_start();

// Hapus session
session_unset();
session_destroy();

// kembali ke halaman login
header('Location: ../indexnolog.php');
exit();






