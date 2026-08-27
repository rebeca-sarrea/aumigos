<?php
require_once("../conex/conexao.php");

if (!isset($_GET['id'])) {
    die("Erro: ID do cliente não informado.");
}

$id = (int)$_GET['id']; 
$result = $conn->query("SELECT * FROM cliente WHERE id=$id");

if ($result->num_rows == 0) {
    die("Erro: Cliente não encontrado.");
}

$cliente = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $endereco = $_POST['endereco'];
    $telefone = $_POST['telefone'];

    $sql = "UPDATE cliente 
            SET nome='$nome', email='$email', endereco='$endereco', telefone='$telefone' 
            WHERE id=$id";

    if ($conn->query($sql) === TRUE) {
        echo "Cliente atualizado com sucesso!";
    } else {
        echo "Erro: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><title>Editar Cliente</title></head>
<body>
    <h2>Editar Cliente</h2>
    <form method="post">
        Nome: <input type="text" name="nome" value="<?= $cliente['nome'] ?>" required><br><br>
        Email: <input type="email" name="email" value="<?= $cliente['email'] ?>" required><br><br>
        Endereço: <input type="text" name="endereco" value="<?= $cliente['endereco'] ?>" required><br><br>
        Telefone: <input type="text" name="telefone" value="<?= $cliente['telefone'] ?>" required><br><br>
        <input type="submit" value="Salvar">
    </form>
</body>
</html>
