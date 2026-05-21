<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>pares e ímpares</title>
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
            background-color:darkkhaki;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        main {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 40px 10px;
            background-color:aliceblue;
            overflow-y: auto;
        }
        #titulo {
            text-align: center;
        }
        #container-principal {
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        #container-resultado {
            width: 600px;
            max-width: 95vw;
            display: flex;
            flex-direction: column;
            background-color: white;
            border-radius: 10px;
            padding: 5px 15px 5px 15px;
        }
        .button {
            background-color: darkkhaki;
            margin: 25px;
            border: none;
            padding: 10px 30px;
            text-align: center;
            text-decoration: none;
            display: inline-block;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            border-radius: 8px;
            color: #000000;
            transition: background-color 0.2s ease;
        }
        .button:hover {
            background-color: rgb(156, 152, 89);
        }
        #erro {
            margin-bottom: 100px;
        }
    </style>
</head>

<body>
    <header>
        <h1>PARES E ÍMPARES</h1>
    </header>

    <main>
        <div id="container-principal">
            <?php
                $tipoValue = $_POST["tipo"];
                $minValue = $_POST["minvalue"];
                $maxValue = $_POST["maxvalue"];
            

                function encontrarNums($tipovalue, $minvalue, $maxvalue) {
                    $listaNums = [];

                    if ($tipovalue == "Pares") {
                        for ($i = $minvalue; $i <= $maxvalue; $i++) {
                            if ($i % 2 == 0) {
                                $listaNums[] = $i; // modo que achei por meio de pesquisa para adicionar um item ao final da lista
                            }
                        }
                    }
                    else {
                        for ($i = $minvalue; $i <= $maxvalue; $i++) {
                            if ($i % 2 != 0) {
                                $listaNums[] = $i; // modo que achei por meio de pesquisa para adicionar um item ao final da lista
                            }
                        }
                    }

                    return $listaNums;
                }

                echo "<h2 id='titulo'>Resultado:</h2>";
                
                echo "<div id='container-resultado'>";
                echo "<ul>";
                
                $lista = encontrarNums($tipoValue, $minValue, $maxValue);

                forEach ($lista as $l) {
                    echo "<li>$l</li>";
                }
                        
                echo "</ul>";
                echo "</div>";

                echo "<a href='index.php' class='button'>Voltar</a>";
            ?>
        </div>
    </main>
</body>

</html>