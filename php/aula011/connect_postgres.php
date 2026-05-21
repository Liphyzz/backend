<?php 
$host = "localhost";
$dbname = "escola";
$user = "postgres";
$pass = "postgres";

try {
    $conexao = new PDO(
        "pgsql:host=$host; dbname=$dbname",
        $user,
        $pass
    );
    echo 
    "
    Conexão com o Postgres OK!<br>
    Postgres está roubando seus dados na velocidade de 10000mb/s<br> 😊
    ";
} catch (PDOException $e) {
    echo "Erro: ". $e->getMessage();
}
?>