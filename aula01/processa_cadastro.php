<?php
include "conexaoo.php";

$nome = $_POST['nome'];
$email = $_POST['email'];
$senha = $_POST['senha'];

// Criptografar a senha
$senha_cripto = password_hash($senha, PASSWORD_DEFAULT);

$sql = "INSERT INTO usuarios (nome, email, senha_hasch) VALUES ('$nome', '$email', '$senha_cripto')";

if (mysqli_query($conn, $sql)) {
    echo "Cadastro realizado com sucesso! <a href='login.php'>Ir para o login</a>";
} else {
    echo "Erro: " . mysqli_error($conn);
}
?>