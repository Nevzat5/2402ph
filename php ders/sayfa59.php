<?php
// Kullanıcının tarayıcı bilgilerini (browser, işletim sistemi vb.) verir
echo $_SERVER['HTTP_USER_AGENT'];
echo "<br><br>";

// Siteye bağlanan kullanıcının IP adresini verir
echo "IP adresin: " . $_SERVER['REMOTE_ADDR'];
echo "<br><br>";
// Kullanıcı başka bir siteden linke tıklayarak geldiyse, o sitenin adresini verir
echo "Bu adresten geldin: " . $_SERVER['HTTP_REFERER'];
echo "<br><br>";
// Sunucunun IP adresini verir
echo "Sunucunun IP adresi: " . $_SERVER['SERVER_ADDR'];
echo "<br><br>";
// Çalışan PHP dosyasının adını verir
echo "Programın adı: " . $_SERVER['SCRIPT_FILENAME'];
echo "<br><br>";
// İstek yapılan adresi ve varsa URL parametrelerini gösterir
// Örn: index.php?ad=riza gibi
echo "İstek adresi: " . $_SERVER['REQUEST_URI'];
?>