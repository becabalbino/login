<?php
include "conexao.php";

$nome = $_POST["nome"];
$peso = floatval($_POST["peso"]);
$altura = floatval($_POST["altura"]);
$imc = $peso / ($altura * $altura);
$imc = round($imc, 2);

if ($imc < 18.5) {
    $classificaaao = "Abaixo do peso";
}elseif($imc < 25) {
    $classificaaao = "Sobrepeso";
}elseif($imc < 30) {
    $classificaaao = "obesidade grau 1";
}elseif($imc <35) {
    $classificaaao = "obesidade grau 2";
}else {
    $classificaaao = "obesidade grau 3";
}

//inserir no banco
$sql = "INSERT INTO imc (nome, peso, altura, imc, classificaaao)
values ('$nome', $peso, $altura, $imc, '$classificaaao')";

if ($conn->query($sql) === TRUE) {
    echo "Dados cadastrados com Sucesso!";
    echo "<a href='listar.php'>Ver todos os registros</a>";
}else{
    echo "Erro: " . $conn->error;
}

$conn->close();
?>