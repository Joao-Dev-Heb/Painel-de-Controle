<?php
require_once "conection.php";

$query = 'SELECT * FROM terminando';
$stmt = $conn->query($query);
$alunos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="resumo.css">
    <title>Relatorio</title>
</head>

<body>
    <table>
        <h1>Relatorio</h1>
        <tr>
            <td class="tb" id="id">ID</td>
            <td class="tb" id="nome">Nome</td>
            <td class="tb" id="dta">Data de Termino</td>
            <td class="tb" id="dias">Dias do Curso</td>
        </tr>
        <?php
        foreach ($alunos as $aluno):
        ?>
        <?php
        $newData = $aluno['termino'];
        $data_brasileira = (new DateTime($newData))->format('d/m/y');
        ?>
            <tr>
                <td class="tb" id="id"><?php echo $aluno['id']; ?></td>
                <td class="tb" id="nome"><?php echo $aluno['nome']; ?></td>
                <td class="tb" id="dta"><?php echo $aluno['termino']; ?></td>
                <td class="tb" id="dias"><?php echo $aluno['semana']; ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
    <div id="botoes">
        <a class="botao" href="index.php">Registro</a>
        <a class="botao" href="resumo.php">Atualizar</a>
    </div>
</body>

</html>