<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Autonomia Assistida</title>
    <style>
        * {
            font-family: 'Comic Sans MS', 'Comic Sans', cursive, sans-serif;
        }
    </style>
</head>

<body>
    <h1>Empresa XPTO123</h1>
    <?php 
        $mesNiverEmpresa = 7;
        $diaNiverEmpresa = 6;

        $mesAtual = 6;
        $diaAtual = 7;

        if ($mesAtual == $mesNiverEmpresa && $diaAtual == $diaNiverEmpresa) {
            echo "<h2>Parabéns empresa! Dia de comemorar!!!</h2>";
        }
        else if ($mesAtual == $mesNiverEmpresa){
            echo "<h2>Esse mês é especial, então todos receberão 2 reais à mais de salário!!!</h2>";
        }
        else {
            echo "Tudo normal, voltem a trabalhar!";
        }
    ?>
</body>

</html>