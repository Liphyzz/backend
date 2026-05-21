<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabela de Tabuada</title>
    <style>
        * {
            font-family: 'Comic Sans MS', 'Comic Sans', cursive, sans-serif;
        }
        body {
            width: 100vw;
            display: flex;
            flex-direction: column;
            align-items: center;
            margin: 0;
        }
        main {
            display: flex;
            flex-direction: row;
        }
        table, td, tr {
            border: 1px solid black;
            font-size: 1.25rem;
            border-radius: 3px;
        }
    </style>
</head>
<body>
    <h1>Tabuada do 1 ao 10</h1>
    <main>
        <?php
            for ($i = 1; $i <= 10; $i++) {
                echo "<table>";
                for ($j = 1; $j <= 10; $j++) {
                    echo 
                    "<tr>
                        <td>$i x $j</td>
                        <td>" . ($i * $j) . "</td>
                    </tr>";
                }
                echo "</table>";
            }
        ?>
    </main>
</body>
</html>