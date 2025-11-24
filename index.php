<h2>Usuários</h2>
<?php if (empty($users)): ?>
<p>Nenhum usuário encontrado.</p>
<?php else: ?>
<ul>
<?php foreach ($users as $u): ?>
<li><?= htmlspecialchars($u['nome']) ?> (<?= htmlspecialchars($u['email']) ?>)</li>
<?php endforeach; ?>
</ul>
<?php endif; ?>