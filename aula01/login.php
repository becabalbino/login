<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
</head>
<body>

<?php
if (isset($_GET['erro']) && $_GET['erro'] == 'email') {
    echo "<p style='color:red;'>E-mail não encontrado!</p>";
}
if (isset($_GET['erro']) && $_GET['erro'] == 'senha') {
    echo "<p style='color:red;'>Senha incorreta!</p>";
}
?>

<h2>Login</h2>
<form action="processa_login.php" method="POST">
    <label>E-mail:</label>
    <input type="email" name="email" required><br><br>

    <label>Senha:</label>
    <input type="password" name="senha" required><br><br>

    <input type="submit" value="Entrar">
</form>

</body>
</html>