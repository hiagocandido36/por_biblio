<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Leitor</title>
</head>
<body>

    <h2>Cadastro de Leitor</h2>

    <form action="salvar_leitor.php" method="post" enctype="multipart/form-data">

        Nome: <br>
        <input type="text" name="nome" required>
        <br><br>

        E-mail: <br>
        <input type="email" name="email" required>
        <br><br>

        Telefone: <br>
        <input type="text" name="telefone" required>
        <br><br>

        Foto do leitor: <br>
        <input type="file" name="foto" accept="image/*">
        <br><br>

        <input type="submit" value="Cadastrar Leitor">

    </form>

</body>
</html>
