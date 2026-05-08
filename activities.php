<?php
require_once __DIR__ . '/includes/functions.php';
requireLogin();

$activities = fetchActivities();
$pageTitle = 'Atividades';
require_once __DIR__ . '/includes/header.php';
?>
<section class="page-title">
    <div>
        <p class="eyebrow">Registros do diario</p>
        <h1>Atividades</h1>
    </div>
    <a class="btn btn-primary" href="activity_form.php"><i data-lucide="plus"></i>Nova atividade</a>
</section>

<section class="panel table-panel">
    <div class="responsive-table">
        <table>
            <thead>
                <tr>
                    <th>Data</th>
                    <th>Pet</th>
                    <th>Tipo</th>
                    <th>Titulo</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($activities as $activity): ?>
                    <tr>
                        <td><?= date('d/m/Y', strtotime($activity['activity_date'])) ?> <?= h($activity['activity_time'] ?: '') ?></td>
                        <td><?= h($activity['pet_name']) ?></td>
                        <td><span class="tag"><?= h($activity['type']) ?></span></td>
                        <td><?= h($activity['title']) ?></td>
                        <td class="row-actions">
                            <a class="icon-link" href="activity_form.php?id=<?= (int) $activity['id'] ?>" aria-label="Editar"><i data-lucide="pencil"></i></a>
                            <form method="post" action="delete.php" data-confirm="Excluir esta atividade?">
                                <input type="hidden" name="entity" value="activity">
                                <input type="hidden" name="id" value="<?= (int) $activity['id'] ?>">
                                <button class="icon-link danger" type="submit" aria-label="Excluir"><i data-lucide="trash-2"></i></button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$activities): ?>
                    <tr><td colspan="5">Nenhuma atividade registrada.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>

