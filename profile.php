<?php
require_once __DIR__ . '/includes/functions.php';
requireLogin();

$user = currentUser();
$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'name' => trim($_POST['name'] ?? ''),
        'username' => trim($_POST['username'] ?? ''),
        'current_password' => $_POST['current_password'] ?? '',
        'new_password' => $_POST['new_password'] ?? '',
        'confirm_password' => $_POST['confirm_password'] ?? '',
    ];

    $errors = updateUserAccount((int) $user['id'], $data);

    if (!$errors) {
        $success = 'Informacoes atualizadas com sucesso.';
        $user = currentUser();
    } else {
        $user = array_merge($user, [
            'name' => $data['name'],
            'username' => $data['username'],
        ]);
    }
}

$pageTitle = 'Minha conta';
require_once __DIR__ . '/includes/header.php';
?>
<section class="form-shell narrow">
    <aside class="account-card panel">
        <span class="account-avatar"><i data-lucide="user-round"></i></span>
        <p class="eyebrow">Perfil do usuario</p>
        <h1><?= h($user['name']) ?></h1>
        <p><?= h($user['username']) ?></p>
        <div class="profile-stats">
            <div><strong>#<?= (int) $user['id'] ?></strong><span>codigo</span></div>
            <div><strong><?= date('d/m/Y', strtotime($user['created_at'])) ?></strong><span>cadastro</span></div>
        </div>
    </aside>

    <form class="panel form-card" method="post" data-validate="account">
        <div>
            <p class="eyebrow">Dados de acesso</p>
            <h2>Minha conta</h2>
        </div>

        <?php if ($success): ?>
            <div class="alert success"><?= h($success) ?></div>
        <?php endif; ?>

        <?php if ($errors): ?>
            <div class="alert">
                <?php foreach ($errors as $error): ?>
                    <p><?= h($error) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <div class="form-grid">
            <label>Nome
                <input type="text" name="name" value="<?= h($user['name']) ?>" required>
            </label>

            <label>Usuario
                <input type="text" name="username" value="<?= h($user['username']) ?>" required minlength="3">
            </label>
        </div>

        <div class="password-section">
            <p class="eyebrow">Alterar senha</p>
            <div class="form-grid">
                <label>Senha atual
                    <input type="password" name="current_password" autocomplete="current-password">
                </label>

                <label>Nova senha
                    <input type="password" name="new_password" minlength="4" autocomplete="new-password">
                </label>

                <label>Confirmar nova senha
                    <input type="password" name="confirm_password" minlength="4" autocomplete="new-password">
                </label>
            </div>
        </div>

        <div class="form-actions">
            <a class="btn btn-ghost" href="index.php">Voltar</a>
            <button class="btn btn-primary" type="submit"><i data-lucide="save"></i>Salvar alteracoes</button>
        </div>
    </form>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
