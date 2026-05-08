<?php
require_once __DIR__ . '/includes/functions.php';
requireLogin();

$pets = fetchPets();
$activities = fetchActivities();
$calendarEvents = array_map(static fn ($activity) => [
    'id' => (int) $activity['id'],
    'petId' => (int) $activity['pet_id'],
    'pet' => $activity['pet_name'],
    'type' => $activity['type'],
    'title' => $activity['title'],
    'date' => $activity['activity_date'],
    'time' => $activity['activity_time'],
    'notes' => $activity['notes'],
], $activities);
$pageTitle = 'Calendário';
require_once __DIR__ . '/includes/header.php';
?>
<section class="calendar-page">
    <div class="page-title">
        <div>
            <p class="eyebrow">Planejamento visual</p>
            <h1>Calendário de cuidados</h1>
        </div>
        <a class="btn btn-primary" href="activity_form.php"><i data-lucide="calendar-plus"></i>Nova atividade</a>
    </div>

    <div class="calendar-layout" data-calendar data-events='<?= h(json_encode($calendarEvents, JSON_UNESCAPED_UNICODE)) ?>'>
        <aside class="calendar-sidebar panel">
            <h2>Filtro rápido</h2>
            <label>Pet
                <select data-calendar-filter>
                    <option value="all">Todos</option>
                    <?php foreach ($pets as $pet): ?>
                        <option value="<?= (int) $pet['id'] ?>"><?= h($pet['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <div class="legend">
                <?php foreach (activityTypes() as $type): ?>
                    <span><b class="<?= h(activityClass($type)) ?>"></b><?= h($type) ?></span>
                <?php endforeach; ?>
            </div>
        </aside>

        <section class="calendar-board panel">
            <div class="calendar-toolbar">
                <button class="icon-link" type="button" data-calendar-prev aria-label="Mês anterior"><i data-lucide="chevron-left"></i></button>
                <h2 data-calendar-title></h2>
                <button class="icon-link" type="button" data-calendar-next aria-label="Próximo mês"><i data-lucide="chevron-right"></i></button>
            </div>
            <div class="weekdays">
                <span>Dom</span><span>Seg</span><span>Ter</span><span>Qua</span><span>Qui</span><span>Sex</span><span>Sab</span>
            </div>
            <div class="calendar-grid" data-calendar-grid></div>
        </section>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>

