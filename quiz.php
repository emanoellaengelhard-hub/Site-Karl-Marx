<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Quiz Karl Marx</title>
    <link rel="stylesheet" href="css/quiz.css">
    <nav>
        <a href="index.php">Início</a>
    </nav>
</head>
<body>
<h1>Quiz sobre Karl Marx</h1>
<form method="POST">
    <p>1. Em que ano Karl Marx nasceu?</p>
    <input type="radio" name="q1" value="a"> 1818<br>
    <input type="radio" name="q1" value="b"> 1825<br>
    <input type="radio" name="q1" value="c"> 1800<br><br>
    <p>2. Qual foi sua obra mais famosa?</p>
    <input type="radio" name="q2" value="a"> Dom Quixote<br>
    <input type="radio" name="q2" value="b"> O Capital<br>
    <input type="radio" name="q2" value="c"> A República<br><br>
    <p>3. Quem foi seu principal colaborador?</p>
    <input type="radio" name="q3" value="a"> Friedrich Engels<br>
    <input type="radio" name="q3" value="b"> Platão<br>
    <input type="radio" name="q3" value="c"> Aristóteles<br><br>
    <input type="submit" value="Ver Resultado">
</form>
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $pontos = 0;
    if (isset($_POST["q1"]) && $_POST["q1"] == "a") {
        $pontos++;
    }
    if (isset($_POST["q2"]) && $_POST["q2"] == "b") {
        $pontos++;
    }
    if (isset($_POST["q3"]) && $_POST["q3"] == "a") {
        $pontos++;
    }
    echo "<h2>Sua pontuação: $pontos/3</h2>";
    if ($pontos == 3) {
        echo "<p>Excelente! Você conhece muito sobre Karl Marx.</p>";
    } elseif ($pontos == 2) {
        echo "<p>Muito bem! Você acertou a maioria.</p>";
    } elseif ($pontos == 1) {
        echo "<p>Você acertou uma. Vale revisar o conteúdo!</p>";
    } else {
        echo "<p>Tente novamente após estudar mais sobre Karl Marx.</p>";
    }
}
?>
</body>
</html>