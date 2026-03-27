<?php
$tarayici = $_SERVER["HTTP_USER_AGENT"];

$msie = strpos($tarayici, 'MSIE') ? true : false;
$firefox = strpos($tarayici, 'Firefox') ? true : false;
$chrome = strpos($tarayici, 'Chrome') ? true : false;

echo ($msie) ? 'Internet Explorer kullanıyorsun' : null;
echo ($firefox) ? 'Firefox kullanıyorsun' : null;
echo ($chrome) ? 'Chrome kullanıyorsun' : null;



echo "<br>";
echo $tarayici;
?>
