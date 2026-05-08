<?php
require_once __DIR__ . '/includes/functions.php';
requireLogin();

$pets = fetchPets();
$pageTitle = 'Pets';
require_once __DIR__ . '/includes/header.php';
?>
<section class="page-title">
    <div>
        <p class="eyebrow">Cadastro e acompanhamento</p>
        <h1>Pets</h1>
    </div>
    <a class="btn btn-primary" href="pet_form.php"><i data-lucide="plus"></i>Novo pet</a>
</section>

<section class="cards-grid">
    <?php foreach ($pets as $pet): ?>
        <article class="pet-card">
            <a class="pet-photo" href="pet_view.php?id=<?= (int) $pet['id'] ?>">
                <?php if ($pet['photo']): ?>
                    <img src="<?= h($pet['photo']) ?>" alt="Foto de <?= h($pet['name']) ?>">
                <?php else: ?>
                    <i data-lucide="<?= h(speciesIcon($pet['species'])) ?>"></i>
                <?php endif; ?>
            </a>
            <div class="pet-card-body">
                <span class="tag"><?= h($pet['species']) ?></span>
                <h2><?= h($pet['name']) ?></h2>
                <p><?= h(ageLabel($pet['birth_date'])) ?><?= $pet['weight'] ? ' - ' . h((string) $pet['weight']) . ' kg' : '' ?></p>
                <div class="card-actions">
                    <a class="btn btn-small" href="pet_view.php?id=<?= (int) $pet['id'] ?>">Detalhes</a>
                    <a class="btn btn-small btn-ghost" href="pet_form.php?id=<?= (int) $pet['id'] ?>">Editar</a>
                </div>
            </div>
        </article>
    <?php endforeach; ?>
    <?php if (!$pets): ?>
        <div class="empty-state wide">
            <i data-lucide="paw-print"></i>
            <p>Nenhum pet cadastrado. Adicione uma foto e comece o diário.</p>
            <a class="btn btn-primary" href="pet_form.php">Cadastrar primeiro pet</a>
        </div>
    <?php endif; ?>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>

