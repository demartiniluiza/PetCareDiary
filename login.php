<?php
require_once __DIR__ . '/includes/functions.php';

if (isLoggedIn()) {
    redirect('index.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = trim($_POST['user'] ?? '');
    $password = $_POST['password'] ?? '';

    if (login($user, $password)) {
        redirect('index.php');
    }

    $error = 'Usuario ou senha incorretos.';
}

$pageTitle = 'Login';
$isLoginPage = true;
require_once __DIR__ . '/includes/header.php';
?>
<section class="login-shell">
    <div class="login-card panel">
        <div class="login-brand">
            <span class="brand-mark"><i data-lucide="paw-print"></i></span>
            <div>
                <p class="eyebrow">Acesso ao sistema</p>
                <h1>Entrar no PetCare Diary</h1>
            </div>
        </div>

        <form class="form-card" method="post" data-validate="login">
            <?php if ($error): ?>
                <div class="alert"><?= h($error) ?></div>
            <?php endif; ?>

            <label>Usuario
                <input type="text" name="user" value="<?= h($_POST['user'] ?? '') ?>" required autofocus>
            </label>

            <label>Senha
                <input type="password" name="password" required>
            </label>

            <button class="btn btn-primary" type="submit"><i data-lucide="log-in"></i>Entrar</button>
        </form>

        <p class="login-hint">Ainda nao tem uma conta? <a href="register.php">Cadastre-se</a></p>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
