<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width, initial-scale=1.0">
    <title>EmpresaXPTO123</title>
    <style>
        * {
            font-family: 'Comic Sans MS', 'Comic Sans', cursive, sans-serif;
        }
    </style>
</head>
<body>
    <?php
        # Variáveis:
        $anoFundacao = 2010;
        $anoAtual = 2025;
        $statusAtiva = true;
        $gastos = 100000;
        $ganhos = 1000000;

        # Variáveis calculadas:
        $idadeEmpresa = $anoAtual - $anoFundacao;
        $lucro = $ganhos - $gastos;

        # Saídas de dados (usei concatenação sempre que possível):
        echo "<p>Idade da empresa: " . ($anoFundacao) . "</p>";
        echo "<p>Status atual da empresa: " . ($statusAtiva? "Ativa" : "Desativada") . "</p>";
        echo "<p>Lucro: " . ($lucro) . "</p>";
    ?>
</body>
</html>