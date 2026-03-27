<?php
$ad = "Yazılım Müh.";
$dizi = array('ad' => 'Aksaray', 'soyad' => 'Mühendislik');
$_POST['numara'] = 6868;
// Çalışır, çünkü basit bir ifade var. Süslü paranteze gerek yok.
echo "Bu değişken $ad bu değeri taşıyor.";
// Çalışmaz, çünkü karmaşık bir ifadedir. Süslü parantez kullanın.
echo "Bu değişken $dizi['soyad'] bu değeri taşıyor.";
// Çalışır, çünkü karmaşık ifade süslü parantez arasına alınmış.
echo "Bu değişken {$dizi['soyad']} bu değeri taşıyor.";
// Çalışmaz, çünkü karmaşık bir ifadedir. Süslü parantez kullanın.
echo "Bu değişken $_POST['numara'] bu değeri taşıyor.";
// Çalışır, çünkü karmaşık ifade süslü parantez arasına alınmış.
echo "Bu değişken {$_POST['numara']} bu değeri taşıyor.";
?>