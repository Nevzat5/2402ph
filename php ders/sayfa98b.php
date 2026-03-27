
<?php
// İçeriğin PDF dosyası olduğunu tanımlayalım
header('Content-type: application/pdf');

// Dosya ismi indirilen.pdf olsun (orijinal dosya ismi ile aynı olmayabilir)
header('Content-Disposition: attachment; filename="indirilen.pdf"');

// Orjinal dosyayı oku ve buraya yaz
readfile('gercek.pdf');

?>
