<?php 
require_once 'connect_postgres.php';

$sql = "INSERT INTO alunos (
nome,
sobrenome,
data_nascimento,
turma
) VALUES (
:nome,
:sobrenome,
:data_nascimento,
:turma
);";

$stmt = $conexao->prepare($sql);
$stmt->bindValue(":nome", "Mariazinha");
$stmt->bindValue(":sobrenome", "do Corre");
$stmt->bindValue(":data_nascimento", "2021-02-02");
$stmt->bindValue(":turma", "do perigo");

$stmt->execute();

echo "Aluno inserido com sucesso!"

?>