<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

const SPECIES = ['Cachorro', 'Gato', 'Coelho', 'Ave', 'Outro'];

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
const ACTIVITY_TYPES = ['Alimentação', 'Banho', 'Veterinário', 'Passeio', 'Limpeza', 'Medicação', 'Brincadeira', 'Outro'];

function h(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

function activityTypes(): array
{
    return array_map(
        static fn (string $type): string => $type === 'Limpeza' ? 'Limpeza da casinha do pet' : $type,
        ACTIVITY_TYPES
    );
}

function redirect(string $path): never
{
    header('Location: ' . $path);
    exit;
}

function isLoggedIn(): bool
{
    return ($_SESSION['logged_in'] ?? false) === true;
}

function login(string $user, string $password): bool
{
    $stmt = db()->prepare('SELECT * FROM users WHERE username = :username');
    $stmt->execute(['username' => $user]);
    $registeredUser = $stmt->fetch();

    if ($registeredUser && password_verify($password, $registeredUser['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['logged_in'] = true;
        $_SESSION['user_id'] = (int) $registeredUser['id'];
        $_SESSION['user_name'] = $registeredUser['name'];
        return true;
    }

    return false;
}

function currentUser(): ?array
{
    $userId = (int) ($_SESSION['user_id'] ?? 0);

    if (!$userId) {
        return null;
    }

    $stmt = db()->prepare('SELECT id, name, username, created_at FROM users WHERE id = :id');
    $stmt->execute(['id' => $userId]);
    $user = $stmt->fetch();

    return $user ?: null;
}

function createUser(array $data): array
{
    $errors = userValidationErrors($data);

    if ($errors) {
        return $errors;
    }

    $stmt = db()->prepare(
        'INSERT INTO users (name, username, password_hash)
         VALUES (:name, :username, :password_hash)'
    );

    try {
        $stmt->execute([
            'name' => trim($data['name']),
            'username' => trim($data['username']),
            'password_hash' => password_hash($data['password'], PASSWORD_DEFAULT),
        ]);
    } catch (PDOException) {
        return ['Este usuario ja esta cadastrado.'];
    }

    return [];
}

function userValidationErrors(array $data): array
{
    $errors = [];
    $name = trim($data['name'] ?? '');
    $username = trim($data['username'] ?? '');
    $password = $data['password'] ?? '';
    $confirmPassword = $data['confirm_password'] ?? '';

    if ($name === '') {
        $errors[] = 'Informe seu nome.';
    }

    if ($username === '' || strlen($username) < 3) {
        $errors[] = 'Informe um usuario com pelo menos 3 caracteres.';
    }

    if ($password === '' || strlen($password) < 4) {
        $errors[] = 'Informe uma senha com pelo menos 4 caracteres.';
    }

    if ($password !== $confirmPassword) {
        $errors[] = 'A confirmacao da senha nao confere.';
    }

    return $errors;
}

function updateUserAccount(int $id, array $data): array
{
    $errors = [];
    $name = trim($data['name'] ?? '');
    $username = trim($data['username'] ?? '');
    $currentPassword = $data['current_password'] ?? '';
    $newPassword = $data['new_password'] ?? '';
    $confirmPassword = $data['confirm_password'] ?? '';

    if ($name === '') {
        $errors[] = 'Informe seu nome.';
    }

    if ($username === '' || strlen($username) < 3) {
        $errors[] = 'Informe um usuario com pelo menos 3 caracteres.';
    }

    $stmt = db()->prepare('SELECT * FROM users WHERE id = :id');
    $stmt->execute(['id' => $id]);
    $user = $stmt->fetch();

    if (!$user) {
        return ['Usuario nao encontrado.'];
    }

    if ($newPassword !== '') {
        if (!password_verify($currentPassword, $user['password_hash'])) {
            $errors[] = 'Informe a senha atual corretamente.';
        }

        if (strlen($newPassword) < 4) {
            $errors[] = 'A nova senha deve ter pelo menos 4 caracteres.';
        }

        if ($newPassword !== $confirmPassword) {
            $errors[] = 'A confirmacao da nova senha nao confere.';
        }
    }

    if ($errors) {
        return $errors;
    }

    $params = [
        'name' => $name,
        'username' => $username,
        'id' => $id,
    ];
    $passwordSql = '';

    if ($newPassword !== '') {
        $passwordSql = ', password_hash = :password_hash';
        $params['password_hash'] = password_hash($newPassword, PASSWORD_DEFAULT);
    }

    try {
        $stmt = db()->prepare(
            'UPDATE users
             SET name = :name, username = :username' . $passwordSql . '
             WHERE id = :id'
        );
        $stmt->execute($params);
    } catch (PDOException) {
        return ['Este usuario ja esta cadastrado.'];
    }

    $_SESSION['user_name'] = $name;

    return [];
}

function logout(): void
{
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }

    session_destroy();
}

function requireLogin(): void
{
    if (!isLoggedIn()) {
        redirect('login.php');
    }

    if (!currentUser()) {
        logout();
        redirect('login.php');
    }
}

function fetchPets(): array
{
    return db()->query('SELECT * FROM pets ORDER BY name ASC')->fetchAll();
}

function fetchPet(int $id): ?array
{
    $stmt = db()->prepare('SELECT * FROM pets WHERE id = :id');
    $stmt->execute(['id' => $id]);
    $pet = $stmt->fetch();
    return $pet ?: null;
}

function fetchActivities(?int $petId = null): array
{
    if ($petId) {
        $stmt = db()->prepare(
            'SELECT activities.*, pets.name AS pet_name, pets.species
             FROM activities
             JOIN pets ON pets.id = activities.pet_id
             WHERE pet_id = :pet_id
             ORDER BY activity_date DESC, activity_time DESC'
        );
        $stmt->execute(['pet_id' => $petId]);
        return $stmt->fetchAll();
    }

    return db()->query(
        'SELECT activities.*, pets.name AS pet_name, pets.species
         FROM activities
         JOIN pets ON pets.id = activities.pet_id
         ORDER BY activity_date DESC, activity_time DESC'
    )->fetchAll();
}

function fetchActivity(int $id): ?array
{
    $stmt = db()->prepare('SELECT * FROM activities WHERE id = :id');
    $stmt->execute(['id' => $id]);
    $activity = $stmt->fetch();
    return $activity ?: null;
}

function petValidationErrors(array $data): array
{
    $errors = [];

    if (trim($data['name'] ?? '') === '') {
        $errors[] = 'Informe o nome do pet.';
    }

    if (!in_array($data['species'] ?? '', SPECIES, true)) {
        $errors[] = 'Selecione uma espécie válida.';
    }

    if (($data['species'] ?? '') === 'Outro' && trim($data['custom_species'] ?? '') === '') {
        $errors[] = 'Informe qual e o tipo do pet.';
    }

    if (($data['birth_date'] ?? '') !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $data['birth_date'])) {
        $errors[] = 'Data de nascimento inválida.';
    }

    if (($data['weight'] ?? '') !== '' && (!is_numeric($data['weight']) || (float) $data['weight'] <= 0)) {
        $errors[] = 'O peso deve ser um numero maior que zero.';
    }

    return $errors;
}

function activityValidationErrors(array $data): array
{
    $errors = [];

    if (!fetchPet((int) ($data['pet_id'] ?? 0))) {
        $errors[] = 'Selecione um pet cadastrado.';
    }

    if (!in_array($data['type'] ?? '', activityTypes(), true)) {
        $errors[] = 'Selecione um tipo de atividade valido.';
    }

    if (trim($data['title'] ?? '') === '') {
        $errors[] = 'Informe um título para a atividade.';
    }

    if (($data['activity_date'] ?? '') === '' || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $data['activity_date'])) {
        $errors[] = 'Informe uma data válida.';
    }

    if (($data['activity_time'] ?? '') !== '' && !preg_match('/^\d{2}:\d{2}$/', $data['activity_time'])) {
        $errors[] = 'Informe um horário válido.';
    }

    return $errors;
}

function saveUploadedPhoto(array $file, ?string $currentPhoto = null): ?string
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return $currentPhoto;
    }

    if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Não foi possível enviar a foto.');
    }

    if (($file['size'] ?? 0) > 2 * 1024 * 1024) {
        throw new RuntimeException('A foto deve ter no máximo 2 MB.');
    }

    $tmpPath = $file['tmp_name'] ?? '';
    $mime = mime_content_type($tmpPath);
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    if (!isset($allowed[$mime])) {
        throw new RuntimeException('Envie uma imagem JPG, PNG ou WebP.');
    }

    $fileName = 'pet_' . bin2hex(random_bytes(8)) . '.' . $allowed[$mime];
    $destination = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . $fileName;

    if (!move_uploaded_file($tmpPath, $destination)) {
        throw new RuntimeException('Não foi possível salvar a foto enviada.');
    }

    if ($currentPhoto) {
        $oldPath = dirname(__DIR__) . DIRECTORY_SEPARATOR . $currentPhoto;
        if (is_file($oldPath)) {
            unlink($oldPath);
        }
    }

    return 'uploads/' . $fileName;
}

function ageLabel(?string $birthDate): string
{
    if (!$birthDate) {
        return 'Idade não informada';
    }

    $birth = new DateTime($birthDate);
    $today = new DateTime();
    $diff = $birth->diff($today);

    if ($diff->y > 0) {
        return $diff->y . ' ano' . ($diff->y > 1 ? 's' : '');
    }

    return max(1, $diff->m) . ' mes' . ($diff->m > 1 ? 'es' : '');
}

function activityClass(string $type): string
{
    $type = strtr($type, [
        'á' => 'a', 'à' => 'a', 'ã' => 'a', 'â' => 'a',
        'é' => 'e', 'ê' => 'e',
        'í' => 'i',
        'ó' => 'o', 'õ' => 'o', 'ô' => 'o',
        'ú' => 'u',
        'ç' => 'c',
        'Á' => 'a', 'À' => 'a', 'Ã' => 'a', 'Â' => 'a',
        'É' => 'e', 'Ê' => 'e',
        'Í' => 'i',
        'Ó' => 'o', 'Õ' => 'o', 'Ô' => 'o',
        'Ú' => 'u',
        'Ç' => 'c',
    ]);

    $type = strtolower($type);
    $type = preg_replace('/[^a-z0-9]+/', '-', $type);
    return trim($type ?? '', '-');
}
function speciesIcon(string $species): string
{
    return match ($species) {
        'Cachorro' => 'dog',
        'Gato' => 'cat',
        'Coelho' => 'rabbit',
        'Ave' => 'bird',
        default => 'paw-print',
    };
}

