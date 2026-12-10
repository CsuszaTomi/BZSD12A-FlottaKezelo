<?php
session_start();

if (!empty($_SESSION['logged_in'])) {
    header('Location: dashboard.php');
    exit;
}
function verifyWpfArgon2id(string $password, string $stored): bool
{
    $parts = explode(':', $stored);
    if (count($parts) !== 2 || $parts[0] === '' || $parts[1] === '') {
        return false;
    }
    $salt = rtrim($parts[0], '=');
    $hash = rtrim($parts[1], '=');

    $phcHash = sprintf('$argon2id$v=19$m=65536,t=3,p=4$%s$%s', $salt, $hash);

    return password_verify($password, $phcHash);
}

$error = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Add meg a nevet és a jelszót.';
    } else {
        try {
            $pdo = new PDO(
                'mysql:host=127.0.0.1;dbname=cardb;charset=utf8mb4',
                'root',
                '',
                [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                ]
            );

            $stmt = $pdo->prepare('SELECT ID, Name, Role, Password FROM `user` WHERE Name = ? LIMIT 1');
            $stmt->execute([$username]);
            $user = $stmt->fetch();

            $stored = $user['Password'] ?? '';
            $ok = false;

            if ($user && $stored !== '') {
                if (str_contains($stored, ':')) {
                    $ok = verifyWpfArgon2id($password, $stored);
                } elseif (str_starts_with($stored, '$2y$') || str_starts_with($stored, '$argon2')) {
                    $ok = password_verify($password, $stored);
                } else {
                    $ok = hash_equals($stored, $password);
                }
            }

            if ($ok) {
                session_regenerate_id(true);
                $_SESSION['logged_in'] = true;
                $_SESSION['user_id']   = (int)$user['ID'];
                $_SESSION['user_name'] = $user['Name'];
                $_SESSION['role']      = $user['Role'];
                header('Location: dashboard.php');
                exit;
            }
            $error = 'Hibás név vagy jelszó.';
        } catch (PDOException $e) {
            $error = 'Adatbázis hiba, próbáld később.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Bejelentkezés</title>
    <style>
        .form-card { max-width: 400px; width: 100%; }
    </style>
</head>
<body class="bg-light">
    <div class="container d-flex justify-content-center align-items-center min-vh-100">
        <div class="form-card bg-white p-4 rounded shadow-sm">
            <h2 class="text-center mb-4">Bejelentkezés</h2>

            <?php if ($error): ?>
                <div class="alert alert-danger py-2"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="mb-3">
                    <label for="nameInput" class="form-label text-uppercase small text-muted">Név</label>
                    <input type="text" class="form-control" id="nameInput" name="username"
                           value="<?= htmlspecialchars($username) ?>" placeholder="Pl. Kovács Péter" required autofocus>
                </div>
                <div class="mb-3">
                    <label for="passwordInput" class="form-label text-uppercase small text-muted">Jelszó</label>
                    <input type="password" class="form-control" id="passwordInput" name="password" required>
                </div>
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="rememberMe">
                        <label class="form-check-label small" for="rememberMe">Emlékezz rám</label>
                    </div>
                    <a href="#" class="small text-decoration-underline text-primary">Elfelejtetted a jelszavad?</a>
                </div>
                <div class="d-grid">
                    <button type="submit" name="login" class="btn btn-dark">Bejelentkezés</button>
                </div>
            </form>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>