<?php

// Çalışan PHP dosyasının tam dosya yolunu verir
echo __FILE__;
print "<br>\n";

// Bu satırın bulunduğu satır numarasını verir
echo __LINE__;
print "<br>\n";

// Sunucuda çalışan PHP sürümünü gösterir
echo PHP_VERSION;
print "<br>\n";

// PHP'nin çalıştığı işletim sistemini gösterir
echo PHP_OS;
print "<br>\n";

// Mevcut dosyanın bulunduğu dizini verir
echo __DIR__;
print "<br>\n";

// Dosyanın bulunduğu dizini verir ( __DIR__ ile benzer )
echo dirname(__FILE__);
print "<br>\n";

// Dosyanın gerçek (canonical) tam yolunu döndürür
echo realpath(__FILE__);
print "<br>\n";

// PHP'nin include / require için baktığı varsayılan dizin yollarını gösterir
echo DEFAULT_INCLUDE_PATH;
