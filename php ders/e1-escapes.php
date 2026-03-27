<?php

echo "<pre>"; // \n ve \t etkisini net görmek için

// \'   Tek tırnak kaçışı
echo '1) Tek tırnak kaçışı: A\'dan Z\'ye PHP' . "\n\n";

// \"  Çift tırnak kaçışı
echo "2) Çift tırnak kaçışı: A'dan Z'ye \"PHP\" Referansı\n\n";

// \\  Ters bölü kaçışı
echo "3) Ters bölü kaçışı: C:\\Belgelerim\\yazi.doc\n\n";

// \$  Değişkeni etkisizleştirme
$degisken = "Talha";
echo "4) Değişken kaçışı: \$degisken\n\n";

// \n  Yeni satır
echo "5) Yeni satır örneği:\nA'dan Z'ye\nPHP Referansı\n\n";

// \r  Satır başı (tek başına genelde görünmez)
echo "6) Carriage Return örneği:\rPHP Referansı\n\n";

// \t  Sekme (tab)
echo "7) Tab örneği:\tPHP Referansı\n";

echo "</pre>";
