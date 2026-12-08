<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de chamados</title>
</head>
<body>
    <?php require __DIR__ . '/../partials/alertas.php'; ?>

    <a href="?url=chamado/criar">Novo Chamado</a>

    <form method="get" action="" style="margin: 10px 0;">
        <input type="hidden" name="url" value="chamado/index">
        <button type="submit" name="status" value="">Todos</button>
        <button type="submit" name="status" value="Aberto">Abertos</button>
        <button type="submit" name="status" value="Em Andamento">Em Andamento</button>
        <button type="submit" name="status" value="Concluido">Concluídos</button>
    </form>
    <ul>
        <?php foreach($chamados as $c): ?>
            <li>
                <strong>#<?= (int) $c['id'] ?> - <?= htmlspecialchars((string) $c['titulo'], ENT_QUOTES, 'UTF-8') ?></strong>
                [<?= htmlspecialchars((string) $c['descricao'], ENT_QUOTES, 'UTF-8') ?> | <?= htmlspecialchars((string) $c['status'], ENT_QUOTES, 'UTF-8') ?>]

                <a href="?url=chamado/editar/<?= (int) $c['id'] ?>">Editar</a>

                <form action="?url=chamado/excluir" method="post" style="display:inline;">
                    <?= View::csrfField() ?>
                    <input type="hidden" name="id" value="<?= (int) $c['id'] ?>">
                    <button type="submit">Excluir</button>
                </form>
            </li>
            <?php endforeach; ?>
    </ul>
</body>
</html>