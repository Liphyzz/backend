<?php
session_start();
if (!isset($_SESSION["numeros"])) {
    $_SESSION["numeros"] = [];
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>sorteio</title>
    <style>
        * {
            font-family: 'Comic Sans MS', 'Comic Sans', cursive, sans-serif;
        }

        html {
            height: 100vh;
            width: 100vw;
            margin: 0;
            display: flex;
            overflow-y: auto;
        }

        body {
            height: 100%;
            width: 100%;
            margin: 0;
            display: flex;
            flex-direction: column;
        }

        header {
            flex: 0;
            height: 8vh;
            width: 100%;
            background-color: darkkhaki;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        main {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-start;
            padding: 40px 10px;
            background-color: aliceblue;
            overflow-y: auto;
        }

        #container-principal {
            flex: 0;
            min-height: 45vh;
            height: 45vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-end;
        }

        #historico-container {
            flex: 1;
            padding: 45px 0 0 0;
            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-start;
        }

        #historico {
            height: 209px;
            background-color: white;
            width: 300px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-start;
            overflow-y: auto;
            border-radius: 10px;
            gap: 10px;
            padding: 20px 0;
            margin: 0;
        }

        .n_historico {
            text-align: center;
            width: 80%;
            font-size: 1.3rem;
            font-weight: 600;
            margin: 0;
            background-color: lightgrey;
            border-radius: 5px;
            padding: 10px;
        }

        form {
            width: 250px;
            max-width: 95vw;
            display: flex;
            flex-direction: column;
            align-items: center;
            background-color: white;
            border-radius: 10px;
            padding: 20px 20px 20px 20px;
            gap: 20px;
        }

        form button {
            background-color: darkkhaki;
            width: 100%;
            border: none;
            padding: 10px;
            text-align: center;
            text-decoration: none;
            display: inline-block;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            border-radius: 8px;
            color: #000000;
            transition: background-color 0.2s ease;
        }

        form button:hover {
            background-color: rgb(156, 152, 89);
        }

        form label {
            font-size: 16px;
        }
    </style>
</head>

<body>
    <header>
        <h1>SORTEIO TELE SENA</h1>
    </header>

    <main>
        <div id="container-principal">
            <form method="POST">
                <label for="btn-sortear">Clique para sortear 6 números:</label>
                <button value="enviar" id="btn-sortear" name="btn-sortear" type="submit">Sortear</button>
                <button value="enviar" id="btn-limpar" name="btn-limpar" type="submit">Limpar Histórico</button>
            </form>

        </div>
        <?php
        if (isset($_POST["btn-sortear"])) {
            $numero = "";

            for ($i = 1; $i <= 6; $i++) {
                if ($numero == "") {
                    $numero .= strval(mt_rand(1, 60));
                } else {
                    $numero .= "-" . strval(mt_rand(1, 60));
                }
            }
            array_unshift($_SESSION["numeros"], $numero);

            // Redireciona para a mesma página para limpar o POST
            header("Location: " . $_SERVER['PHP_SELF']);
            exit(); // Sempre use exit após um header('Location')
        }

        if (isset($_POST["btn-limpar"])) {
            unset($_SESSION['numeros']);

            // Redireciona para a mesma página para limpar o POST
            header("Location: " . $_SERVER['PHP_SELF']);
            exit(); // Sempre use exit após um header('Location')
        }

        // Exibe o histórico apenas se houver dados, fora do bloco POST
        if (!empty($_SESSION["numeros"])) {
            echo "<div id='historico-container'>";
            echo "<h2>Histórico:</h2>";

            echo "<div id='historico'>";
            foreach ($_SESSION["numeros"] as $n) {
                echo "<p class='n_historico'>$n</p>";
            }
            echo "</div>";

            echo "</div>";
        }
        ?>
    </main>
</body>

</html>