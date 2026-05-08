<?php
require_once __DIR__ . '/includes/functions.php';
requireLogin();

$id = (int) ($_GET['id'] ?? 0);
$pet = $id ? fetchPet($id) : null;
$errors = [];

if ($id && !$pet) {
    redirect('pets.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'name' => trim($_POST['name'] ?? ''),
        'species' => $_POST['species'] ?? '',
        'custom_species' => trim($_POST['custom_species'] ?? ''),
        'breed' => trim($_POST['breed'] ?? ''),
        'birth_date' => $_POST['birth_date'] ?? '',
        'weight' => $_POST['weight'] ?? '',
        'color' => trim($_POST['color'] ?? ''),
        'notes' => trim($_POST['notes'] ?? ''),
    ];

    $errors = petValidationErrors($data);

    try {
        $photo = saveUploadedPhoto($_FILES['photo'] ?? [], $pet['photo'] ?? null);
    } catch (RuntimeException $exception) {
        $errors[] = $exception->getMessage();
        $photo = $pet['photo'] ?? null;
    }

    if (!$errors) {
        if ($data['species'] === 'Outro') {
            $data['species'] = $data['custom_species'];
        }

        $saveData = $data;
        unset($saveData['custom_species']);

        if ($pet) {
            $stmt = db()->prepare(
                'UPDATE pets
                 SET name = :name, species = :species, breed = :breed, birth_date = :birth_date,
                     weight = :weight, color = :color, notes = :notes, photo = :photo
                 WHERE id = :id'
            );
            $stmt->execute(array_merge($saveData, [
                'weight' => $saveData['weight'] === '' ? null : $saveData['weight'],
                'photo' => $photo,
                'id' => $id,
            ]));
        } else {
            $stmt = db()->prepare(
                'INSERT INTO pets (name, species, breed, birth_date, weight, color, notes, photo)
                 VALUES (:name, :species, :breed, :birth_date, :weight, :color, :notes, :photo)'
            );
            $stmt->execute(array_merge($saveData, [
                'weight' => $saveData['weight'] === '' ? null : $saveData['weight'],
                'photo' => $photo,
            ]));
            $id = (int) db()->lastInsertId();
        }

        redirect('pet_view.php?id=' . $id);
    }

    $pet = array_merge($pet ?? [], $data, ['photo' => $photo]);
}

$selectedSpecies = $pet['species'] ?? '';
$isCustomSpecies = $selectedSpecies !== '' && !in_array($selectedSpecies, SPECIES, true);
$speciesValue = $isCustomSpecies ? 'Outro' : $selectedSpecies;
$customSpeciesValue = $pet['custom_species'] ?? ($isCustomSpecies ? $selectedSpecies : '');
$pageTitle = $pet ? 'Editar pet' : 'Novo pet';
require_once __DIR__ . '/includes/header.php';
?>
<section class="form-shell">
    <div class="form-intro">
        <p class="eyebrow"><?= $pet ? 'Atualizar perfil' : 'Novo companheiro' ?></p>
        <h1><?= $pet ? 'Editar ' . h($pet['name']) : 'Cadastrar pet' ?></h1>
        <p>Adicione dados importantes e uma foto para deixar o diario mais pessoal.</p>
    </div>

    <form class="panel form-card" method="post" enctype="multipart/form-data" data-validate="pet">
        <?php if ($errors): ?>
            <div class="alert">
                <?php foreach ($errors as $error): ?>
                    <p><?= h($error) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <div class="photo-picker">
            <div class="photo-preview" data-photo-preview>
                <?php if (($pet['photo'] ?? '') !== ''): ?>
                    <img src="<?= h($pet['photo']) ?>" alt="Foto atual">
                <?php else: ?>
                    <i data-lucide="camera"></i>
                <?php endif; ?>
            </div>
            <label>
                <span>Foto do pet</span>
                <input type="file" name="photo" accept="image/png,image/jpeg,image/webp" data-photo-input>
            </label>
        </div>

        <div class="form-grid">
            <label>Nome *
                <input type="text" name="name" value="<?= h($pet['name'] ?? '') ?>" required minlength="2">
            </label>
            <label>Espécie *
                <select name="species" required data-species-select>
                    <option value="">Selecione</option>
                    <?php foreach (SPECIES as $species): ?>
                        <option value="<?= h($species) ?>" <?= ($speciesValue === $species) ? 'selected' : '' ?>><?= h($species) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label class="custom-species-field" data-custom-species-field>Tipo do pet *
                <input type="text" name="custom_species" value="<?= h($customSpeciesValue) ?>" data-custom-species-input>
            </label>
            <label>Raça
                <input type="text" name="breed" value="<?= h($pet['breed'] ?? '') ?>">
            </label>
            <label>Nascimento
                <input type="date" name="birth_date" value="<?= h($pet['birth_date'] ?? '') ?>">
            </label>
            <label>Peso (kg)
                <input type="number" name="weight" min="0.1" step="0.1" value="<?= h((string) ($pet['weight'] ?? '')) ?>">
            </label>
            <label>Cor
                <input type="text" name="color" value="<?= h($pet['color'] ?? '') ?>">
            </label>
        </div>
        <label>Observações
            <textarea name="notes" rows="4"><?= h($pet['notes'] ?? '') ?></textarea>
        </label>
        <div class="form-actions">
            <a class="btn btn-ghost" href="<?= $id ? 'pet_view.php?id=' . $id : 'pets.php' ?>">Cancelar</a>
            <button class="btn btn-primary" type="submit"><i data-lucide="save"></i>Salvar pet</button>
        </div>
    </form>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>

