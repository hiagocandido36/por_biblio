<?php
require_once "../conexao.php";

$nome = $_POST['nome'];
$email = $_POST['email'];
$telefone = $_POST['telefone'];
$foto = $_FILES['foto']['name'];

if (!empty($foto)) {
    move_uploaded_file(
        $_FILES['foto']['tmp_name'],
        "uploads/leitores/" . $foto
    );
}

$sql = "INSERT INTO leitores (nome, email, telefone, foto)
        VALUES ('$nome', '$email', '$telefone', '$foto')";

mysqli_query($conexao, $sql);

header("Location: leitores.php");
?>