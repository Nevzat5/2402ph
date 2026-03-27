<?php
$urun_adet = 10;
$urun_fiyat = 6;
$kdv = 20;
$odenecek_fiyat = $urun_adet * $urun_fiyat * (1 + ($kdv/100));

echo $odenecek_fiyat;
?>