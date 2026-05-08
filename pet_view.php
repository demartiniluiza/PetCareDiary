<?php
require_once __DIR__ . '/includes/functions.php';
requireLogin();

$id = (int) ($_GET['id'] ?? 0);
$pet = fetchPet($id);

if (!$pet) {
    redirect('pets.php');
}

$activities = fetchActivities($id);
$pageTitle = $pet['name'];
require_once __DIR__ . '/includes/header.php';
?>
<section class="profile-layout">
    <aside class="profile-card">
        <div class="profile-photo">
            <?php if ($pet['photo']): ?>
                <img src="<?= h($pet['photo']) ?>" alt="Foto de <?= h($pet['name']) ?>">
            <?php else: ?>
                <i data-lucide="<?= h(speciesIcon($pet['species'])) ?>"></i>
            <?php endif; ?>
        </div>
        <span class="tag"><?= h($pet['species']) ?></span>
        <h1><?= h($pet['name']) ?></h1>
        <p><?= h($pet['breed'] ?: 'Raça não informada') ?></p>
        <div class="profile-stats">
            <div><strong><?= h(ageLabel($pet['birth_date'])) ?></strong><span>idade</span></div>
            <div><strong><?= h($pet['weight'] ? (string) $pet['weight'] . ' kg' : '--') ?></strong><span>peso</span></div>
        </div>
        <div class="card-actions vertical">
            <a class="btn btn-primary" href="activity_form.php?pet_id=<?= (int) $pet['id'] ?>"><i data-lucide="calendar-plus"></i>Novo cuidado</a>
            <a class="btn btn-ghost" href="pet_form.php?id=<?= (int) $pet['id'] ?>"><i data-lucide="pencil"></i>Editar pet</a>
            <form method="post" action="delete.php" data-confirm="Excluir este pet e todas as atividades dele?">
                <input type="hidden" name="entity" value="pet">
                <input type="hidden" name="id" value="<?= (int) $pet['id'] ?>">
                <button class="btn btn-danger" type="submit"><i data-lucide="trash-2"></i>Excluir</button>
            </form>
        </div>
    </aside>

    <section class="panel profile-main">
        <div class="panel-heading">
            <div>
                <p class="eyebrow">Diário de cuidados</p>
                <h2>Historico de <?= h($pet['name']) ?></h2>
            </div>
        </div>
        <?php if ($pet['notes']): ?>
            <div class="note-box"><?= nl2br(h($pet['notes'])) ?></div>
        <?php endif; ?>
        <div class="timeline large">
            <?php foreach ($activities as $activity): ?>
                <article class="timeline-item">
                    <span class="activity-dot <?= h(activityClass($activity['type'])) ?>"></span>
                    <div>
                        <strong><?= h($activity['title']) ?></strong>
                        <small><?= h($activity['type']) ?> - <?= date('d/m/Y', strtotime($activity['activity_date'])) ?> <?= h($activity['activity_time'] ?: '') ?></small>
                        <?php if ($activity['notes']): ?><p><?= h($activity['notes']) ?></p><?php endif; ?>
                    </div>
                    <a class="icon-link" href="activity_form.php?id=<?= (int) $activity['id'] ?>" aria-label="Editar atividade"><i data-lucide="pencil"></i></a>
                </article>
            <?php endforeach; ?>
            <?php if (!$activities): ?>
                <div class="empty-state compact">Ainda não há atividades para este pet.</div>
            <?php endif; ?>
        </div>
    </section>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>

