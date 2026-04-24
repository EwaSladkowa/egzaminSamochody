<!DOCTYPE html>
<html lang="pl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfigurator samochodów</title>
    <link rel="stylesheet" href="styl.css">
</head>

<body>
    <?php
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "samochody";

    $connection = mysqli_connect(
        $servername,
        $username,
        $password,
        $dbname
    );
    ?>
    <header>
        <h1>Serwis konfiguracji samochodów</h1>
    </header>
    <article class="nav">
        <nav>
            <h3>Samochody</h3>
            <h3>Konfigurator</h3>
            <h3>Kontakt</h3>
        </nav>
    </article>
    <article class="blokGl">
        <aside class="lewo">
            <table>
                <?php
                $connection;
                $query1 = "SELECT `marka`, `model`,kolory.nazwa,kolory.doplata + cena cena FROM `pojazdy`,`kolory` WHERE kolory.id = pojazdy.kolor AND model LIKE 'alfa';";
                $result1 = mysqli_query(
                    $connection,
                    $query1
                );
                while ($a1 = mysqli_fetch_array($result1)) {
                    echo "<tr class='tr'>
                        <td>
                        {$a1['marka']}
                        </td>
                        <td>
                        {$a1['model']}
                        </td>
                        <td>
                        {$a1['nazwa']}
                        </td>
                        <td>
                        {$a1['cena']}
                        </td>
                        </tr>";
                }
                // mysqli_close($connection);
                ?>
            </table>
        </aside>
        <section class="srodek">
            <table>
                <thead>
                    <th colspan='2'>Konfiguracja</th>
                    <th>Cena</th>
                </thead>
                <tbody>
                    <tr>
                        <td colspan="3">
                            <img src="a1.jpg" alt="Konfiguracja 1">
                        </td>
                    </tr>
                    <?php
                    $connection;
                    $query2 = 'SELECT `marka`, `model`, `cena` FROM `pojazdy` GROUP BY model ORDER BY RAND() LIMIT 2;';
                    $result2 = mysqli_query(
                        $connection,
                        $query2
                    );
                    $a2 = mysqli_fetch_array($result2);
                    while ($a2 = mysqli_fetch_array($result2)) {
                        echo "
                        <tr>
                        <td>
                        {$a2['marka']}
                        </td> 
                        <td>
                        {$a2['model']}
                        </td>
                        <td>
                        {$a2['cena']}
                        </td>
                        </tr>
                        ";
                        echo "
                        <tr>
                        <td>
                        {$a2['marka']}
                        </td> 
                        <td>
                        {$a2['model']}
                        </td>
                        <td>
                        {$a2['cena']}
                        </td>
                        </tr>
                        ";
                    }
                    echo "<tr>
                        <td colspan='3'>
                            <img src='a2.jpg' alt='Konfiguracja 2'>
                        </td>
                    </tr>";
                    $query2 = 'SELECT `marka`, `model`, `cena` FROM `pojazdy` GROUP BY model ORDER BY RAND() LIMIT 2;';
                    $result2 = mysqli_query(
                        $connection,
                        $query2
                    );
                    $a2 = mysqli_fetch_array($result2);
                    while ($a2 = mysqli_fetch_array($result2)) {
                        echo "
                        <tr>
                        <td>
                        {$a2['marka']}
                        </td> 
                        <td>
                        {$a2['model']}
                        </td>
                        <td>
                        {$a2['cena']}
                        </td>
                        </tr>
                        ";
                        echo "
                        <tr>
                        <td>
                        {$a2['marka']}
                        </td> 
                        <td>
                        {$a2['model']}
                        </td>
                        <td>
                        {$a2['cena']}
                        </td>
                        </tr>
                        ";
                    }
                    mysqli_close($connection);
                    ?>
                </tbody>
            </table>
        </section>
        <aside class="prawo">
            <h3>111 222 444</h3>
            <img src="a3.png" alt="Samochód">
        </aside>
        </section>
    </article>
        <footer>
            <p>Stronę wykonał:Ewa Sladkowa</p>
        </footer>
</body>

</html>