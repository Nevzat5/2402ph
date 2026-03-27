<?php
header("Content-Type: image/png");

$im = imagecreate(240, 160); //200 genişlik, 40 yükseklik

imagecolorallocate($im, 255, 255, 255); //rgb kodu (arka plan için)
$yazirengi = imagecolorallocate($im, 0, 0, 0); // //rgb kodu (metin için)

imagestring($im, 5, 165, 15, " Hello Worldtttt! ", $yazirengi); //5 font büyüklüğü; 15, 15 yazının konumu
imagepng($im);
?>
