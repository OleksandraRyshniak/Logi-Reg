<?php
session_start();
global $connect;
?>
<!DOCTYPE html>
<html lang="et">
<head>
    <meta charset="UTF-8">
    <title>Kohvik "KAVA"</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Kohvik "KAVA"</h1>
    </header>
<?php
require ('nav.php');?>
        <div id="osa3">
            <strong>Tere tulemast kohvikusse KAVA!</strong>
            <br>
            Loome hubase ja maitsva atmosfääri, kus iga kohvijook on väike nauding. Meie menüüs on värskelt röstitud kohv, autorijoogid ja värske pagaritoodang.
            Tulge nautima maitset, stiili ja soojust, mis muudavad iga külastuse eriliseks.

    <br><br>
    <?php

    if (isset($_SESSION['kasutaja'])) {
        
    echo 'Tere, '.htmlspecialchars($_SESSION['kasutaja']).'. Sa oled sisse logitud.'.
        '<br>'.'<a href="logout.php" class="btn2" id="login">Logi välja</a>';}
    else{
        
     echo  'Sa ei ole sisse logitud.'.'<br>'.'<a href="login.php" class="btn2" id="login">Logi sisse</a>';
    }
    ?>
    </div>
</body>
<footer>
    Lehe tegi Oleksandra Ryshniak
</footer>
</html>

