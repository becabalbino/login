<?php
include "conexao.php";

$sql = "SELECT * FROM imc ORDER BY data_registro DESC";
$result = $conn->query($sql);

echo "<h2>Registros de IMC</h2>";

if ($result->num_rows > 0) {
    $rows = $result->fetch_all(MYSQLI_ASSOC);
    echo "<table border='1' cellpadding='5'>";
    echo "<tr>
            <td>ID</td>
            <td>nome</td>
            <td>peso</td>
            <td>altura</td>
            <td>IMC</td>
            <td>classificaaao</td>
            <td>data</td>
          </tr>";

    foreach ($rows as $row) {
        echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['nome']}</td>
                <td>{$row['peso']}</td>
                <td>{$row['altura']}</td>
                <td>{$row['imc']}</td>
                <td>{$row['classificaaao']}</td>
              </tr>";
    }

    echo "</table>";
    echo "<a href='form.html'>Calcular novo IMC</a>";

} else {
    echo "Nenhum registro encontrado";
}

$conn->close();
?>