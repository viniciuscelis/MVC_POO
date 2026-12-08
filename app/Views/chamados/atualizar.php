<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Novo chamado</title>
</head>
<body>
    <?php if(!empty($erros)): ?>
        <ul style="color: red;">
            <?php foreach($erros as $erro): ?>
                <li><?= htmlspecialchars($erro) ?></li>
                <?php endforeach; ?>
        </ul>
        <?php endif; ?>

        <form action="?url=chamado/atualizar" method="post">
            <?= View::csrfField() ?>

            <label for="id">ID: </label>
            <input type="hidden" name="id" value="<?= htmlspecialchars($chamado['id'] ?? '') ?>">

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
            <button type="submit">Atualizar chamado</button>
        </form>
</body>
</html>