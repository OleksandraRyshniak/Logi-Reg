<nav>
    <ul>
        <li>
            <a href="avaleht.php">Avaleht</a>
        </li>
        <li>
            <a href="galerii.php">Pildigalerii</a>
        </li>

        <?php
        if (isset($_SESSION['kasutaja'])&& $_SESSION['kasutaja']=='admin') {
            echo       '<li>
                <a href="nimekiri.php">Kohvikuhindade nimekiri</a>
            </li>'.      '<li>
                <a href="admin.php">Administraator</a>
            </li>';
        }
        if (isset($_SESSION['kasutaja'])&& $_SESSION['kasutaja']!=='admin') {
            echo             '<li>
                <a href="nimekiri.php">Kohvikuhindade nimekiri</a>
            </li>';
        }
        if (isset($_SESSION['kasutaja'])) {
        echo '<li><p>';
        echo 'Tere, '.htmlspecialchars($_SESSION['kasutaja']);}
        echo '</li></p>';
        ?>

    </ul>
</nav>
