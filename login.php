<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Login</h1><br>
    <form action="auth.php" method="post">
        <label for="email">E-mail:</label>
        <input type="text" name="email" id="email" required><br><br>

        <label for="senha">Senha:</label>
        <input type="text" name="senha" id="email" required><br><br>

        <button type="submit">ENVIAR</button>
    </form>
</body>
</html>