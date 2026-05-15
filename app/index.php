<!DOCTYPE html>
<html>
<head>
    <title>Cadastro</title>
</head>
<body>

<h2>Cadastro de Pessoas</h2>

<form method="POST">

    Nome:
    <input type="text" name="nome" required>
    <br><br>

    Sobrenome:
    <input type="text" name="sobrenome" required>
    <br><br>

    Endereço:
    <input type="text" name="endereco" required>
    <br><br>

    <button type="submit">Cadastrar</button>

</form>

</body>
</html>

<?php

$host = "db";
$user = "root";
$pass = "root";
$db = "cadastro_db";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Erro de conexão");
}

$sql = "CREATE TABLE IF NOT EXISTS pessoas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100),
    sobrenome VARCHAR(100),
    endereco VARCHAR(255)
)";

$conn->query($sql);

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nome = $_POST['nome'];
    $sobrenome = $_POST['sobrenome'];
    $endereco = $_POST['endereco'];

    $insert = "INSERT INTO pessoas (nome, sobrenome, endereco)
               VALUES ('$nome', '$sobrenome', '$endereco')";

    if ($conn->query($insert) === TRUE) {
        echo "<p>Cadastro realizado com sucesso!</p>";
    } else {
        echo "<p>Erro ao cadastrar</p>";
    }
}

?>
