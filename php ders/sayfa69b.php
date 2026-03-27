<?php
// Linux'ta klasör içeriğini listeleyen komut
$liste = `ls -la`;
echo "<pre>" . $liste . "</pre>";

// Windows'ta klasör içeriğini listeleyen komut
$liste = `dir`;
echo "<pre>" . $liste . "</pre>";
