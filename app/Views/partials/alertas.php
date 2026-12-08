<?php if (!empty($mensagem)): ?>
    <p style="color: green; font-weight: bold;">
        <?= htmlspecialchars((string) $mensagem, ENT_QUOTES, 'UTF-8') ?>
    </p>
<?php endif; ?>

<?php if (!empty($erros)): ?>
    <ul style="color: red;">
        <?php foreach ($erros as $erro): ?>
            <li><?= htmlspecialchars((string) $erro, ENT_QUOTES, 'UTF-8') ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
