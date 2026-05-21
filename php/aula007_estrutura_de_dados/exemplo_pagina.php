<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabela de funcionarios</title>
    <style>
        * {
            font-family: 'Comic Sans MS', 'Comic Sans', cursive, sans-serif;
        }
        body {
            width: 100vw;
            height: 100vh;
            margin: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        main {
            padding: 10vh 0 0 0;
        }
        table, td {
            border: 2px solid black;
            font-size: 1.25rem;
        }
        td {
            padding: 5px;
        }
    </style>
</head>

<body>
    <main>
        <h1>Funcionarios:</h1>
        <table>
            <?php 
                $funcionarios = [
                    ["nome" => "Ana", "cargo" => "Analista"],
                    ["nome" => "Carlos", "cargo" => "Desenvolvedor"],
                    ["nome" => "Mariana", "cargo" => "Gerente"]
                ];

                forEach ($funcionarios as $f) {
                    echo
                    "<tr>".
                        "<td>". $f["nome"] ."</td>"."<td>". $f["cargo"] ."</td>"
                    ."</tr>";
                }
            ?>
        </table>
    </main>
</body>

</html>