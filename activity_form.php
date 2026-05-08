<?php
require_once __DIR__ . '/includes/functions.php';
requireLogin();

$id = (int) ($_GET['id'] ?? 0);
$activity = $id ? fetchActivity($id) : null;
$pets = fetchPets();
$errors = [];

if ($id && !$activity) {
    redirect('activities.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'pet_id' => (int) ($_POST['pet_id'] ?? 0),
        'type' => $_POST['type'] ?? '',
        'title' => trim($_POST['title'] ?? ''),
        'activity_date' => $_POST['activity_date'] ?? '',
        'activity_time' => $_POST['activity_time'] ?? '',
        'notes' => trim($_POST['notes'] ?? ''),
        'completed' => isset($_POST['completed']) ? 1 : 0,
    ];

    $errors = activityValidationErrors($data);

    if (!$errors) {
        if ($activity) {
            $stmt = db()->prepare(
                'UPDATE activities
                 SET pet_id = :pet_id, type = :type, title = :title, activity_date = :activity_date,
                     activity_time = :activity_time, notes = :notes, completed = :completed
                 WHERE id = :id'
            );
            $stmt->execute(array_merge($data, ['id' => $id]));
        } else {
            $stmt = db()->prepare(
                'INSERT INTO activities (pet_id, type, title, activity_date, activity_time, notes, completed)
                 VALUES (:pet_id, :type, :title, :activity_date, :activity_time, :notes, :completed)'
            );
            $stmt->execute($data);
        }

        redirect('calendar.php');
    }

    $activity = array_merge($activity ?? [], $data);
}

$selectedPet = (int) ($_GET['pet_id'] ?? ($activity['pet_id'] ?? 0));
$selectedDate = $_GET['date'] ?? ($activity['activity_date'] ?? date('Y-m-d'));
$pageTitle = $activity ? 'Editar atividade' : 'Nova atividade';
require_once __DIR__ . '/includes/header.php';
?>
<section class="form-shell narrow">
    <div class="form-intro">
        <p class="eyebrow"><?= $activity ? 'Ajustar registro' : 'Novo cuidado' ?></p>
        <h1><?= $activity ? 'Editar atividade' : 'Registrar atividade' ?></h1>
        <p>Use para banho, veterinário, alimentação, passeio, limpeza da casinha do pet e outras rotinas.</p>
    </div>

    <form class="panel form-card" method="post" data-validate="activity">
        <?php if ($errors): ?>
            <div class="alert">
                <?php foreach ($errors as $error): ?>
                    <p><?= h($error) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if (!$pets): ?>
            <div class="alert">Cadastre um pet antes de criar atividades.</div>
        <?php endif; ?>

        <div class="form-grid">
            <label>Pet *
                <select name="pet_id" required>
                    <option value="">Selecione</option>
                    <?php foreach ($pets as $pet): ?>
                        <option value="<?= (int) $pet['id'] ?>" <?= ($selectedPet === (int) $pet['id']) ? 'selected' : '' ?>><?= h($pet['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>Tipo *
                <select name="type" required>
                    <option value="">Selecione</option>
                    <?php foreach (activityTypes() as $type): ?>
                        <option value="<?= h($type) ?>" <?= (($activity['type'] ?? '') === $type) ? 'selected' : '' ?>><?= h($type) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>Titulo *
                <input type="text" name="title" value="<?= h($activity['title'] ?? '') ?>" required minlength="3">
            </label>
            <label>Data *
                <input type="date" name="activity_date" value="<?= h($selectedDate) ?>" required>
            </label>
            <label>Horario
                <input type="time" name="activity_time" value="<?= h($activity['activity_time'] ?? '') ?>">
            </label>
            <label class="check-row">
                <input type="checkbox" name="completed" <?= (int) ($activity['completed'] ?? 1) === 1 ? 'checked' : '' ?>>
                Já realizada
            </label>
        </div>
        <label>Detalhes
            <textarea name="notes" rows="4"><?= h($activity['notes'] ?? '') ?></textarea>
        </label>
        <div class="form-actions">
            <a class="btn btn-ghost" href="calendar.php">Cancelar</a>
            <button class="btn btn-primary" type="submit" <?= !$pets ? 'disabled' : '' ?>><i data-lucide="save"></i>Salvar atividade</button>
        </div>
    </form>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>

