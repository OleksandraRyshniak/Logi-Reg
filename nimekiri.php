<?php session_start();
 if (isset($_GET['code'])) {die(highlight_file(__FILE__,1));}
?><?php
require ("config.php");
global $connect;
?>
<!DOCTYPE html>
<html lang="et">
<head>
    <title>Kohvikuhindade nimekiri</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h1>Kohvikuhindade nimekiri</h1>
<?php
require ('nav.php');?>
<div class="check">
    <?php
    global $connect;

    $paring=$connect->prepare("SELECT toode, price, image FROM kohvik WHERE avalik=1");
    $paring->bind_result($toode, $price, $image);
    $paring->execute();

    while($paring->fetch()){
        echo "<tr>";
        echo "<img src='$image' alt='kohv'>"."<br>";
        echo "$toode"." : ".$price."€"."<br>";
        echo "</tr>";
    }
    ?>
    <br><br>
    <a href="avaleht.php" class='submit'>Tagasi</a>
</div>
<footer>
    Lehe tegi Oleksandra Ryshniak
</footer>