<?php
session_start();
include "conexaoo.php";

$email = $_POST['email'];
$senha = $_POST['senha'];

$sql = "SELECT * FROM usuarios WHERE email='$email'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
    $usuario = mysqli_fetch_assoc($result);

    if (password_verify($senha, $usuario['senha_hasch'])) {
        $_SESSION['usuario'] = $usuario['nome'];
        header("Location: painel.php");
    } else {
        header("Location: login.php?erro=senha");
    }
} else {
    header("Location: login.php?erro=email");
}
?>