<?php
$temel_fiyat = 325000;
$vergi_orani = 200;
$son_fiyat = $temel_fiyat * (1 + ($vergi_orani/100));

$metin = "İthalat fiyatı %d olan bu arabaya tüm vergiler dahil
            yalnızca %d gibi bir ücrete sahip olun!!!!!!";

echo sprintf($metin, $temel_fiyat, $son_fiyat);
//echo printf($metin, $temel_fiyat, $son_fiyat);
//printf($metin, $temel_fiyat, $son_fiyat);
?>