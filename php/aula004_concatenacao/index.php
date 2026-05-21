<?php 
$funcionarios = 40;

$mediaEmpresa = $funcionarios >= 50;

# Essas linhas comentadas a seguir não são boas, pois, caso a variável mediaEmpresa seja false, vai retornar nulo (nada), e isso não é legal para o usuário:
// echo "Empresa de médio porte?";
// echo $mediaEmpresa;

# O ideal é:
echo "A empresa é de: " . ($mediaEmpresa ? "médio porte" : "pequeno porte");
?>