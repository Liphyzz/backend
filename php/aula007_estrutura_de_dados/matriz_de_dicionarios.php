<?php 
$funcionarios = [
    ["nome" => "Ana", "cargo" => "Analista"],
    ["nome" => "Carlos", "cargo" => "Desenvolvedor"],
    ["nome" => "Mariana", "cargo" => "Gerente"]
];

echo "<p><strong>Funcionario 3: </strong>" . $funcionarios[2]["nome"] . "<br><strong>Cargo: </strong>" . $funcionarios[2]["cargo"]. "<br>";

forEach ($funcionarios as $f) {
    echo $f["nome"] . " - " . $f["cargo"] . "<br>";
}
?>