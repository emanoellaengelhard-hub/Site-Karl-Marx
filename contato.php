<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Contato</title>
    <link rel="stylesheet" href="css/contato.css">
</head>

<body>
<nav>
        <a href="index.php">Início</a>
    </nav>

<div class="box">
    <h1>Contato</h1>

    <form method="POST">
        <label>Nome:</label>
        <input type="text" name="nome">

        <label>Email:</label>
        <input type="text" name="email">

        <label>Mensagem:</label>
        <textarea name="mensagem"></textarea>

        <button type="submit">Enviar</button>
    </form>
</div>

</body>
</html>