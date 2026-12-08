<?php
$tituloAtual = (string) ($dadosAntigos['titulo'] ?? $chamado['titulo'] ?? '');
$descricaoAtual = (string) ($dadosAntigos['descricao'] ?? $chamado['descricao'] ?? '');
$prioridadeAtual = (string) ($dadosAntigos['prioridade'] ?? $chamado['prioridade'] ?? '');
$statusAtual = (string) ($dadosAntigos['status'] ?? $chamado['status'] ?? '');

$prioridades = ['Baixa', 'Media', 'Alta'];
$statusOpcoes = ['Aberto', 'Em Andamento', 'Concluido'];
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar chamado #<?= (int) $chamado['id'] ?></title>
</head>
<body>
    <h2>Editar Chamado #<?= (int) $chamado['id'] ?></h2>

    <?php if (!empty($erros)): ?>
        <ul style="color: red;">
            <?php foreach ($erros as $erro): ?>
                <li><?= htmlspecialchars((string) $erro, ENT_QUOTES, 'UTF-8') ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form action="?url=chamado/atualizar" method="post">
        <input type="hidden" name="id" value="<?= (int) $chamado['id'] ?>">

        <label for="titulo">Título: </label><br>
        <input
            type="text"
            name="titulo"
            id="titulo"
            value="<?= htmlspecialchars($tituloAtual, ENT_QUOTES, 'UTF-8') ?>"
        ><br><br>

        <label for="prioridade">Prioridade: </label><br>
        <select name="prioridade" id="prioridade">
            <?php foreach ($prioridades as $opcaoPrioridade): ?>
                <option
                    value="<?= htmlspecialchars($opcaoPrioridade, ENT_QUOTES, 'UTF-8') ?>"
                    <?= $prioridadeAtual === $opcaoPrioridade ? 'selected' : '' ?>
                >
                    <?= htmlspecialchars($opcaoPrioridade, ENT_QUOTES, 'UTF-8') ?>
                </option>
            <?php endforeach; ?>
        </select><br><br>

        <label for="status">Status: </label><br>
        <select name="status" id="status">
            <?php foreach ($statusOpcoes as $opcaoStatus): ?>
                <option
                    value="<?= htmlspecialchars($opcaoStatus, ENT_QUOTES, 'UTF-8') ?>"
                    <?= $statusAtual === $opcaoStatus ? 'selected' : '' ?>
                >
                    <?= htmlspecialchars($opcaoStatus, ENT_QUOTES, 'UTF-8') ?>
                </option>
            <?php endforeach; ?>
        </select><br><br>

        <label for="descricao">Descrição: </label><br>
        <textarea name="descricao" id="descricao"><?= htmlspecialchars($descricaoAtual, ENT_QUOTES, 'UTF-8') ?></textarea><br><br>

        <button type="submit">Atualizar chamado</button>
        <a href="?url=chamado/index">Cancelar</a>
    </form>
</body>
</html>
