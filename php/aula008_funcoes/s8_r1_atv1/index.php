<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Autonomia assistida</title>
</head>

<body>
    <?php
        function distribuirSalarios()
        {
            $funcionarios = [
                ["nome" => "João", "saldo" => 1000.00, "salario" => 2200.00],
                ["nome" => "Maria", "saldo" => 1200.00, "salario" => 2200.00],
            ];

            foreach ($funcionarios as $f) {
                $f["saldo"] += $f["salario"];
                echo "<li>" . $f["nome"] . " recebeu seu salário de R$". $f["salario"] ."</li>";
            }
        }

        function calcularLucro($gastos, $faturamento)
        {
            return $faturamento - $gastos;
        }

        function main()
        {
            echo "<h1>Gerenciamento Empresa XPTO123</h1>";

            echo "<h3>Lucro da empresa: R$" . calcularLucro(123000.50, 534000.67) . "</h3>";

            echo "<h3>Status dos salários: </h3>";
            echo "<ul>";
            distribuirSalarios();
            echo "</ul>";
        }

        main();
    ?>
</body>

</html>