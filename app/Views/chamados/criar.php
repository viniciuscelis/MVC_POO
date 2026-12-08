<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Novo chamado</title>
</head>
<body>
    <?php require __DIR__ . '/../partials/alertas.php'; ?>

        <form action="?url=chamado/salvar" method="post">
            <?= View::csrfField() ?>
            <label for="titulo">Titulo: </label> <br>
            <input type="text" name="titulo" id="titulo" value="<?= htmlspecialchars(($dadosAntigos['titulo'] ?? '')) ?>"> <br> <br>

            <label for="prioridade">Prioridade: </label> <br>
            <select name="prioridade" id="prioridade">
                <option value="Baixa">Baixa</option>
                <option value="Media">Media</option>
                <option value="Alta">Alta</option>
            </select> <br> <br>
            <label for="descricao">Descrição: </label> <br>
            <textarea name="descricao" id="descricao"><?= htmlspecialchars(($dadosAntigos['descricao'] ?? '')) ?></textarea> <br> <br>
            <button type="submit">Registrar chamado</button>
        </form>
</body>
</html>