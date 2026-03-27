<?php //BINLIK FORMAT
$num1 = 10711453;
number_format($num1);
echo $num1, '<br>'; //degistiremez. yanlis kullanim.
echo number_format($num1), '<br>'; //degistirebilir. dogru kullanim.
echo number_format($num1, 5), '<br>'; //degistirebilir. dogru kullanim.
