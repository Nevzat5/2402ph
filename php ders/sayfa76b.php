<?php
//$sayi = 10.71;
$sayi = 25;
$a = is_float($sayi) ? "kusuratli sayi." : "tam sayi!";
echo $a;

echo "<br>";
$sayi2 = 15.000;
$b = is_int($sayi2) ? "tam sayi." : "kusuratli sayi.";

echo $b;
?>