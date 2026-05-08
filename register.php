<?php
require_once __DIR__ . '/includes/functions.php';

if (isLoggedIn()) {
    redirect('index.php');
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'name' => trim($_POST['name'] ?? ''),
        'username' => trim($_POST['username'] ?? ''),
        'password' => $_POST['password'] ?? '',
        'confirm_password' => $_POST['confirm_password'] ?? '',
    ];

    $errors = createUser($data);

    if (!$errors && login($data['username'], $data['password'])) {
        redirect('index.php');
    }
}

$pageTitle = 'Cadastro';
$isLoginPage = true;
require_once __DIR__ . '/includes/header.php';
?>
<section class="login-shell">
    <div class="login-card panel">
        <div class="login-brand">
            <span class="brand-mark"><i data-lucide="user-plus"></i></span>
            <div>
                <p class="eyebrow">Criar conta</p>
                <h1>Cadastrar usuario</h1>
            </div>
        </div>

        <form class="form-card" method="post" data-validate="login">
            <?php if ($errors): ?>
                <div class="alert">
                    <?php foreach ($errors as $error): ?>
                        <p><?= h($error) ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <label>Nome
                <input type="text" name="name" value="<?= h($_POST['name'] ?? '') ?>" required autofocus>
            </label>

            <label>Usuario
                <input type="text" name="username" value="<?= h($_POST['username'] ?? '') ?>" required minlength="3">
            </label>

            <label>Senha
                <input type="password" name="password" required minlength="4">
            </label>

            <label>Confirmar senha
                <input type="password" name="confirm_password" required minlength="4">
            </label>

            <button class="btn btn-primary" type="submit"><i data-lucide="user-plus"></i>Criar conta</button>
        </form>

        <p class="login-hint">Ja tem uma conta? <a href="login.php">Entrar</a></p>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
