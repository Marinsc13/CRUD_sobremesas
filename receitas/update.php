<?php
include 'conexao.php'; // Inclui o arquivo de conexão

if (isset($_GET['id'])) { // Verifica se o ID foi passado
    $id = $_GET['id']; // Recebe o ID
    $sql = "SELECT * FROM Sobremesas WHERE id=$id"; // Consulta a sobremesa
    $result = $conn->query($sql); // Executa a consulta
    $sobremesas = $result->fetch_assoc(); // Obtém os dados da sobremesa
}

// Se o formulário foi enviado
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $nome = $_POST['nome']; // Recebe o novo nome
    $sabor = $_POST['sabor']; // Recebe o novo sabor
    $tipo = $_POST['tipo']; // Recebe o novo tipo
    $preco = $_POST['preco']; // Recebe o novo preço

    $sql = "UPDATE Sobremesas SET nome='$nome', sabor='$sabor', tipo='$tipo', preco=$preco WHERE id=$id"; // Prepara a atualização

    if ($conn->query($sql) === TRUE) {
        header("Location: index.php"); // Redireciona se a atualização for bem-sucedida
    } else {
        echo "Erro: " . $conn->error; // Mostra erro se houver
    }
}
?>


<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Atualizar Sobremesas</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Atualizar Sobremesas</h1>

    <form action="" method="POST">
        <label>Nome:</label>
        <input type="text" name="nome" value="<?php echo $sobremesas['nome']; ?>" required><br>

        <label>Sabor:</label>
        <input type="text" name="sabor" value="<?php echo $sobremesas['sabor']; ?>" required><br>

        <label>Tipo:</label>
        <input type="text" name="tipo" value="<?php echo $sobremesas['tipo']; ?>" required><br>

        <label>Preço (R$):</label>
        <input type="number" step="0.01" name="preco" value="<?php echo $sobremesas['preco']; ?>" required><br>

        <input type="submit" value="Atualizar">
    </form>

    <a href="index.php">Cancelar</a> <!-- Link para voltar -->
</body>
</html>
