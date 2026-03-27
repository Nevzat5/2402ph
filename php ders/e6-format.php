<?php
$s = 'merhababcdef';
$t = 'hello world hello world';
$j = 68;
echo "<pre>"; 
//printf("[%0.4s]\n[%-10s]\n", $s, $s);
printf("[%'x15s]\n", $s);
printf("[%'x15d]\n", $s);
echo "</pre>"; 
?>