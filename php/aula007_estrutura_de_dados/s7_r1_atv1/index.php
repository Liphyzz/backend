<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>lista de produtos</title>
    <style>
        * {
            font-family: 'Comic Sans MS', 'Comic Sans', cursive, sans-serif;
        }
        body {
            width: 100vw;
            height: 100vh;
            margin: 0;
            display: flex;
            justify-content: center;
        }
        main{
            margin: 10vh;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        table {
            width: 400px;
        }
        table, th, td {
            border: 2px solid black;
            font-size: 1.25rem;
        }
        th, td {
            padding: 5px;
        }
    </style>
</head>
<body>
    <main>
        <h1>Lista de Produtos</h1>
        <table>
            <tr>
                <th>Nome</th><th>Preço</th>
            </tr>
            <!-- Após criar uma tabela com os títulos "Nome" e "Preço", usamos um código php para:
            1. Definir os produtos de uma lista, cada um com seus respectivos nomes e preços;
            2. Criar um laço de repetição forEach para percorrer todos os itens da lista produtos (dicionarios) e exibir seus respectivos nomes e preços (cada um em uma linha diferente, e separando uma coluna apenas para os nomes e uma apenas para os preços). -->
            <?php 
                $produtos = [
                    ["nome" => "PlayStation 1", "preco" => 899.00],
                    ["nome" => "PlayStation 2", "preco" => 799.00],
                    ["nome" => "PlayStation 3", "preco" => 1200.00],
                    ["nome" => "PlayStation 4", "preco" => 2299.99],
                    ["nome" => "PlayStation 5", "preco" => 3998.07],
                ];

                forEach ($produtos as $p) {
                    echo
                    "<tr>".
                    "<td>". $p["nome"] ."</td>"."<td>". $p["preco"] ."</td>"
                    ."</tr>";
                }
            ?>
        </table>
    </main>
</body>
</html>