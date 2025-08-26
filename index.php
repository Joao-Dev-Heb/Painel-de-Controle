<?php


require_once "conection.php";


if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!empty($_POST['nome']) && !empty($_POST['date']) && !empty($_POST['day'])) {
        $nome = filter_var($_POST['nome'], FILTER_SANITIZE_STRING);
        $termino = filter_var($_POST['date']);
        $semana = filter_var($_POST['day'], FILTER_SANITIZE_STRING);

        try {
            $checkstmt = $conn->prepare("SELECT * FROM terminando WHERE nome = :nome");
            $checkstmt->bindValue(':nome', $nome);
            $checkstmt->execute();
            if ($checkstmt->rowCount() > 0) {
                echo '<div style="color: green;">
                Aluno ja cadastrado
                </div>';
            } else {

                $stmt = $conn->prepare("INSERT INTO terminando (nome, termino, semana) VALUES (:nome, :termino, :semana)");
                $stmt->bindValue(':nome', $nome);
                $stmt->bindValue(':termino', $termino);
                $stmt->bindValue(':semana', $semana);

                if ($stmt->execute()) {
                    echo "";
                } else {
                    echo "<div class='error'>Erro ao cadastrar aluno</div>";
                }
            }
        } catch (PDOException $e) {
            echo "div class='error'>Erro no banco de dados: " . $e->getMessage() . "</div>";
        }
    } else {
        echo "<div class='error'>Por favor, preencha todos os campos.</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Painel-João</title>
</head>

<body>
    <img src="imagens/logo4.png" alt="logo">
    <div id="form">
        <form method="POST">
            <label>Nome do aluno:</label>
            <input name="nome" type="text" required>
            <label>Data de Termino:</label>
            <input name="date" type="date" required>
            <label>Dia da Semana:</label>
            <input name="day" type="text" required placeholder="AAA-AAA-AAA">
            <div id="botoes">
                <button class="botao" type="submit">Enviar</button>
                <a class="botao" href="resumo.php">Resumo</a>
            </div>
        </form>

    </div>
</body>

</html>

