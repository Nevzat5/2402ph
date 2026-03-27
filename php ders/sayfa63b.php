<?php
// Daha önce kaydedilen cookie bilgisini okur
echo $_COOKIE["kullanici"];
// Cookie sildik
setcookie("kullanici", "Talha", time() - 3600);
?>