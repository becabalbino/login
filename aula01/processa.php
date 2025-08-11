<?php
if($_SERVER ["REQUEST_METHOD"] === "post") {
    $nome = $_POST["nome"];
    $email = $_POST["email"];
    $telefone = $_telefone["telefone"];
    $endereco = $_endereco["endereco"];
    
    //Exibir Mensagem

    echo " <h2>Dados cadastrados com sucesso!</h2>";
    echo $nome;
    echo $email;
    echo $telefone;
    echo $endereco;
}else{
    echo "Acesso negado!";
}
?>          