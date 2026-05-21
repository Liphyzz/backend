<?php 
require_once 'connect_postgres.php';

$sql = "SELECT * FROM alunos";

// stmt: statement -> refere-se à um objeto PDOStatement no contexto de PDO

$stmt = $conexao->prepare($sql);
$stmt->execute();

$alunos = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "<hr>";
foreach ($alunos as $aluno) {
    echo "ID: {$aluno['id']}<br>";
    echo "Nome: {$aluno['nome']} {$aluno['sobrenome']}<br>";
    echo "Data de Nascimento: {$aluno['data_nascimento']}<br>";
    echo "Turma: {$aluno['turma']}<br>";
    echo "Ativo: {$aluno['ativo']}<hr><br>";
}
?>