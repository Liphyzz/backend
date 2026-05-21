<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>lista de funcionarios</title>
    <style>
        * {
            font-family: 'Comic Sans MS', 'Comic Sans', cursive, sans-serif;
        }
    </style>
</head>

<body>
    <h1>Lista de Funcionarios</h1>
    <?php 
        for ($i = 1; $i < 10; $i++) {
            echo "<p>Funcionário nº". $i;
            if ($i == 5){
                echo " -> número 5 é importante!";
            }
            echo "</p>";
        }
    ?>
</body>

</html>