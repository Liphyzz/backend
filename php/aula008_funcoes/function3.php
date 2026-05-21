<?php 
function calcIdadeEmpresa($anoFundacao, $anoAtual) { 
    $idade = $anoAtual - $anoFundacao;
    echo "<h2>A idade da empresa é: $idade</h2>";
} 
calcIdadeEmpresa(1999, 2025);
?>