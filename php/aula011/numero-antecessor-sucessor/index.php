<?php
session_start();

// Cria a sessão caso ela não exista
if (!isset($_SESSION["numeros"])) {
    $_SESSION["numeros"] = [];
}

// BOTÃO DESCOBRIR
if (isset($_POST["btn-sortear"])) {

    $numero = intval($_POST["num"]);

    $nums = [
        strval($numero - 1),
        strval($numero),
        strval($numero + 1)
    ];

    array_unshift($_SESSION["numeros"], $nums);

    // Redireciona para limpar o POST
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

// BOTÃO LIMPAR
if (isset($_POST["btn-limpar"])) {

    $_SESSION["numeros"] = [];

    // Redireciona para limpar o POST
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Antecessor e Sucessor</title>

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
            min-height: 45vh;
            height: 45vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-end;
        }

        #historico-container {
            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding-top: 45px;
        }

        #historico {
            height: 209px;
            background-color: white;
            width: 300px;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            border-radius: 10px;
            gap: 15px;
            padding: 20px 0;
        }

        .container-divs {
            display: flex;
            justify-content: center;
            max-width: 100%;
        }

        .container-p {
            display: flex;
            padding: 0 3px;
            align-items: center;
            white-space: nowrap;
        }

        .p-historico {
            text-align: center;
            font-size: 1.4rem;
            font-weight: 600;
            margin: 0;
            background-color: lightgrey;
            border-radius: 5px;
            padding: 10px 20px;
        }

        form {
            width: 250px;
            max-width: 95vw;
            display: flex;
            flex-direction: column;
            align-items: center;
            background-color: white;
            border-radius: 10px;
            padding: 20px;
            gap: 20px;
        }

        form input {
            width: 93%;
            border: 1px solid lightgrey;
            border-radius: 5px;
            padding: 7px;
        }

        form button {
            background-color: darkkhaki;
            width: 100%;
            border: none;
            padding: 10px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            border-radius: 8px;
            color: black;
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
        <h1>NÚMERO, ANTECESSOR E SUCESSOR</h1>
    </header>

    <main>

        <div id="container-principal">

            <form method="POST">

                <label for="num">
                    Digite um número e descubra seu antecessor e sucessor:
                </label>

                <input
                    type="number"
                    id="num"
                    name="num"
                    placeholder="Digite o número">

                <button
                    id="btn-descobrir"
                    name="btn-sortear"
                    type="submit">
                    Descobrir
                </button>

                <button
                    id="btn-limpar"
                    name="btn-limpar"
                    type="submit">
                    Limpar Histórico
                </button>

            </form>

        </div>

        <?php
        if (!empty($_SESSION["numeros"])) {

            echo "<div id='historico-container'>";
            echo "<h2>Histórico:</h2>";

            echo "<div id='historico'>";

            foreach ($_SESSION["numeros"] as $nums) {

                echo "<div class='container-divs'>";

                foreach ($nums as $n) {

                    echo "
                        <div class='container-p'>
                            <p class='p-historico'>$n</p>
                        </div>
                    ";
                }

                echo "</div>";
            }

            echo "</div>";
            echo "</div>";
        }
        ?>

    </main>

</body>

</html>