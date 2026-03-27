<?php
session_start();

echo "Hoşgeldin " .  $_SESSION['ajan'] . "!" . "<br>" . "IP adresin: " . $_SESSION['ipadresi'];

unset($_SESSION['ajan']);
//session_destroy();
?>