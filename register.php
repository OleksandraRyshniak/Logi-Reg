<?php 
session_start();
include('config.php'); ?>
<?php
global $connect;
if (isset($_SESSION['tuvastamine'])) {
    header('Location: avaleht.php');
    exit();
}
//kontrollime kas väljad on täidetud
if (!empty($_POST['login']) && !empty($_POST['pass'])) {
    //eemaldame kasutaja sisestusest kahtlase pahna
    $login = htmlspecialchars(trim($_POST['login']));
    $pass = htmlspecialchars(trim($_POST['pass']));
    //SIIA UUS KONTROLL
    $sool = 'taiestisuvalinetekst';
    $kryp = crypt($pass, $sool);
    $sql = "INSERT INTO kasutajad(kasutaja, parool) 
    VALUES ('$login','$kryp')";

    $valjund = mysqli_query($connect, $sql);
    if ($valjund) {
        $_SESSION['kasutaja'] = $login;
        header('Location: avaleht.php');
        exit();
    }
}
?><link rel="stylesheet" href="style.css">
<h1>Registreerimine</h1>
<div class="login-wrapper">
<form action="" method="post" class="login-form">
    Login: <input type="text" name="login"><br>
    Password: <input type="password" name="pass"><br>
    <div class="btn-group">
    <input type="submit" value="Registreerimine" class="btn">
        <br>
    <a href="login.php" class="btn2" id="login">Logi sisse</a>
    </div>
</form>
</div>
<footer>
    Lehe tegi Oleksandra Ryshniak
</footer>