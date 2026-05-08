<?php
require_once __DIR__ . '/includes/functions.php';
requireLogin();

$pets = fetchPets();
$activities = fetchActivities();
$recentActivities = array_slice($activities, 0, 5);
$today = date('Y-m-d');
$todayCount = count(array_filter($activities, fn ($activity) => $activity['activity_date'] === $today));
$nextActivities = array_slice(array_values(array_filter($activities, fn ($activity) => $activity['activity_date'] >= $today)), 0, 4);
$pageTitle = 'Início';
require_once __DIR__ . '/includes/header.php';
?>
<section class="hero">
    <div class="hero-content">
        <p class="eyebrow">Diário inteligente de cuidados</p>
        <h1>Organize a rotina dos seus pets com carinho e controle.</h1>
        <p class="hero-copy">
            Cadastre animais, acompanhe alimentação, banho, limpeza, passeios, consultas e tudo que faz a vida deles ficar mais saudável.
        </p>
        <div class="hero-actions">
            <a class="btn btn-primary" href="pet_form.php"><i data-lucide="plus"></i>Cadastrar pet</a>
            <a class="btn btn-ghost" href="calendar.php"><i data-lucide="calendar-days"></i>Ver calendário</a>
        </div>
    </div>
    <div class="hero-panel">
        <div class="orbit-card active">
            <i data-lucide="heart-pulse"></i>
            <strong><?= count($pets) ?></strong>
            <span>pets acompanhados</span>
        </div>
        <div class="orbit-card">
            <i data-lucide="sparkles"></i>
            <strong><?= count($activities) ?></strong>
            <span>cuidados registrados</span>
        </div>
        <div class="orbit-card">
            <i data-lucide="sun"></i>
            <strong><?= $todayCount ?></strong>
            <span>atividades hoje</span>
        </div>
    </div>
</section>

<section class="dashboard-grid">
    <article class="panel glass">
        <div class="panel-heading">
            <div>
                <p class="eyebrow">Companheiros</p>
                <h2>Pets cadastrados</h2>
            </div>
            <a class="icon-link" href="pets.php" aria-label="Ver pets"><i data-lucide="arrow-right"></i></a>
        </div>
        <?php if (!$pets): ?>
            <div class="empty-state">
                <i data-lucide="paw-print"></i>
                <p>Nenhum pet cadastrado ainda.</p>
                <a class="btn btn-small" href="pet_form.php">Começar agora</a>
            </div>
        <?php else: ?>
            <div class="pet-strip">
                <?php foreach (array_slice($pets, 0, 4) as $pet): ?>
                    <a class="mini-pet" href="pet_view.php?id=<?= (int) $pet['id'] ?>">
                        <span class="mini-photo">
                            <?php if ($pet['photo']): ?>
                                <img src="<?= h($pet['photo']) ?>" alt="Foto de <?= h($pet['name']) ?>">
                            <?php else: ?>
                                <i data-lucide="<?= h(speciesIcon($pet['species'])) ?>"></i>
                            <?php endif; ?>
                        </span>
                        <strong><?= h($pet['name']) ?></strong>
                        <small><?= h($pet['species']) ?></small>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </article>

    <article class="panel">
        <div class="panel-heading">
            <div>
                <p class="eyebrow">Linha do tempo</p>
                <h2>Cuidados recentes</h2>
            </div>
            <a class="icon-link" href="activity_form.php" aria-label="Nova atividade"><i data-lucide="plus"></i></a>
        </div>
        <div class="timeline">
            <?php foreach ($recentActivities as $activity): ?>
                <a class="timeline-item" href="activity_form.php?id=<?= (int) $activity['id'] ?>">
                    <span class="activity-dot <?= h(activityClass($activity['type'])) ?>"></span>
                    <div>
                        <strong><?= h($activity['title']) ?></strong>
                        <small><?= h($activity['pet_name']) ?> - <?= date('d/m/Y', strtotime($activity['activity_date'])) ?></small>
                    </div>
                </a>
            <?php endforeach; ?>
            <?php if (!$recentActivities): ?>
                <div class="empty-state compact">Registre o primeiro cuidado do diario.</div>
            <?php endif; ?>
        </div>
    </article>
</section>

<section class="quick-section">
    <div>
        <p class="eyebrow">Agenda</p>
        <h2>Próximas atividades</h2>
    </div>
    <div class="quick-cards">
        <?php foreach ($nextActivities as $activity): ?>
            <article class="quick-card">
                <span><?= date('d/m', strtotime($activity['activity_date'])) ?></span>
                <strong><?= h($activity['title']) ?></strong>
                <small><?= h($activity['pet_name']) ?> as <?= h($activity['activity_time'] ?: '--:--') ?></small>
            </article>
        <?php endforeach; ?>
        <a class="quick-card add-card" href="calendar.php">
            <i data-lucide="calendar-plus"></i>
            <strong>Adicionar no calendário</strong>
            <small>Planeje banho, consulta, alimentação e mais.</small>
        </a>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>

