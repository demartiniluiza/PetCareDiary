<?php
$pageTitle = $pageTitle ?? 'PetCare Diary';
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= h($pageTitle) ?> | Rastreador de Cuidados para Pets</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="https://unpkg.com/lucide@latest" defer></script>
    <script src="assets/js/app.js" defer></script>
</head>
<body>
<?php if (empty($isLoginPage)): ?>
<header class="site-header">
    <a class="brand" href="index.php" aria-label="Ir para início">
        <span class="brand-mark"><i data-lucide="paw-print"></i></span>
        <span>PetCare Diary</span>
    </a>
    <button class="nav-toggle" type="button" aria-label="Abrir menu" data-nav-toggle>
        <i data-lucide="menu"></i>
    </button>
    <nav class="main-nav" data-main-nav>
        <a href="index.php">Início</a>
        <a href="pets.php">Pets</a>
        <a href="calendar.php">Calendário</a>
        <a href="activities.php">Atividades</a>
        <a href="profile.php">Minha conta</a>
        <a class="nav-cta" href="pet_form.php">Novo pet</a>
        <a href="logout.php">Sair</a>
    </nav>
</header>
<?php endif; ?>
<main>

