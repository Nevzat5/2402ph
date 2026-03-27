<?php
$baslik = 'Makale başlığım';
$detay = 'Makale içeriğim, makale detayım .';

echo <<<CSS
<style>
    .makale { margin: 4px; padding: 6px; border-bottom: 1px solid red }
    .baslik { margin: 0px; border-bottom: 1px dashed red; color: red }
</style>
CSS;

echo <<<YAZI
<div class="makale">
    <h3 class="baslik">$baslik 1</h3>
    $detay
</div>
<div class="makale">
    <h3 class='baslik'>$baslik 2</h3>
    $detay
</div>
YAZI;
