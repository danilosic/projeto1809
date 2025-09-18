<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>API Pública - POST</title>
</head>
<body>
    <h3>API Pública - POST (Exemplo prático)</h3>
    <form method="POST" action="pagina2.php">
        <label for="titulo">Título: </label>
        <input type="text" name="titulo"><br><br>
        <label for="corpo">Postagem: </label>
        <textarea name="corpo"></textarea><br><br>
        <label for="idUsuario">ID do usuário: </label>
        <input type="text" name="idUsuario"><br><br>
        <button type="submit">Postar</button>
    </form>
</body>
</html>