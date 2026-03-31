<?php
$siteBasligi = "PetCare - Evcil Hayvan Takip";
$hosgeldinMesaji = "Merhaba Irmak, Leo'nun aşı takvimine hoş geldin!";
$ogrenciBilgisi = "Hazırlayan: Zeynep Irmak Cemal (20252425211)";
$guncelDurum = "Şu an sistemde aktif 1 evcil hayvan kaydı bulunmaktadır.";
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title><?php echo $siteBasligi; ?></title> <style>
        body { font-family: 'Helvetica', sans-serif; background-color: #f0f8ff; text-align: center; padding: 50px; }
        .kart { background: white; border: 2px solid #add8e6; padding: 30px; border-radius: 15px; display: inline-block; }
             h1 { color: #2e8b57; }
        .bilgi { color: #555; font-style: italic; }
    </style>
</head>
<body>

    <div class="kart">
        <h1><?php echo $siteBasligi; ?></h1>

        <p><strong><?php echo $hosgeldinMesaji; ?></strong></p>

          <p><?php echo $guncelDurum; ?></p>
        
        <hr>

        <footer class="bilgi"><?php echo $ogrenciBilgisi; ?></footer>
    </div>
</body>
</html>