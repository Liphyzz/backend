<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Documento</title>
</head>

<body>
    <?php
        $idadeEmpresa = 5;

        if ($idadeEmpresa < 2) {
            echo "Empresa pequena no mercado";
        }
        else if ($idadeEmpresa < 100) {
            echo "Médio porte";
        }
        else {
            echo "Empresa consolidada";
        }
    ?>
</body>

</html>