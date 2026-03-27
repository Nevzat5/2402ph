<?php
$sayfa_baslik = "A'dan Z'ye PHP";
$baslik = 'Makale başlığım';
$detay = 'Makale içeriğim, makale detayım .';
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title><?php echo $sayfa_baslik; ?></title>
    <style>
        .makale { margin: 4px; padding: 6px; border-bottom: 1px solid silver }
        .baslik { margin: 0px; border-bottom: 1px dashed red; color: orange }
    </style>
</head>
<body>

<div class="makale">
    <h3 class="baslik"><?php echo $baslik; ?></h3>
    <?php echo $detay; ?>
</div>

<div class="makale">
    <h3 class="baslik"><?php echo $baslik; ?></h3>
    <?php echo $detay; ?>
</div>

</body>
</html>
