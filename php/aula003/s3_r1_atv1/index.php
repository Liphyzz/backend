<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>XPTO123</title>
    <style>
        * {
            font-family: comic-sans MS;
        }
    </style>
</head>

<body>
    <?php
        $empresa = "Empresa XPTO";
        $anoFundacao = 1945;
        $qtdFuncionarios = 2;
        $faturamento = 67676767.67;
        $status = true;


        echo "<h1>$empresa</h1>";
        echo "<p>Ano de fundação: $anoFundacao</p>";
        echo "<p>Funcionários: $qtdFuncionarios</p>";
        echo "<p>Faturamento: R$ $faturamento</p>";
        echo "<p>Status da empresa:" . ($status? "Ativa" : "Desativada") . "</p>";
    ?>
</body>

</html>