<?php
$servidor = "localhost";
$usuario = "root";
$senha = "aluno";
$banco = "tarde";
$conn = new mysqli(hostname: $servidor, username: $usuario, password: $senha, database: $banco);

if($conn->connect_error) {
    die("Erro de conexão" . $conn->connect_error);
}
?>