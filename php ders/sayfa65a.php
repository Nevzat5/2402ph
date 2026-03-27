<?php
session_start();

$_SESSION['ajan'] = "Ali";

$ip = $_SERVER['REMOTE_ADDR'];
$_SESSION['ipadresi'] = $ip;

echo "Session ataması yapılıyor...<br>";
?>

<a href="sayfa65b.php">
    Session'u Oku
</a>
