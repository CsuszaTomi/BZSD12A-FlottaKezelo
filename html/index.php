<?php
session_start();

// Ha már be van jelentkezve, egyből a dashboardra küldjük
if (isset($_SESSION['logged_in']) &&$_SESSION['logged_in'] === true) {
    header('Location: dashboard.php');
    exit;
}

// Bejelentkezés feldolgozása (gombnyomásra)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    // Itt a valóságban adatbázisból ellenőriznénk a jelszót, 
    // de most mindenkit beengedünk, aki rányom a gombra.
    $_SESSION['logged_in'] = true;
    header('Location: dashboard.php');
    exit;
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
        .header-bar {
            background-color: #dbeafe;
            height: 40px;
        }
        .form-card {
            max-width: 400px;
            width: 100%;
        }
    </style>
</head>
<body class="bg-light">
    <div class="container d-flex justify-content-center align-items-center min-vh-100">
        <div class="form-card bg-white p-4 rounded shadow-sm">
            <h2 class="text-center mb-4">Bejelentkezés</h2>
            
            <!-- Az űrlap most már POST kérést küld önmagának -->
            <form method="POST" action="">
                <div class="mb-3">
                    <label for="nameInput" class="form-label text-uppercase small text-muted">Név</label>
                    <input type="text" class="form-control" id="nameInput" name="username" value="Gipsz Jakab">
                </div>
                <div class="mb-3">
                    <label for="passwordInput" class="form-label text-uppercase small text-muted">Jelszó</label>
                    <input type="password" class="form-control" id="passwordInput" name="password" value="******">
                </div>
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="rememberMe">
                        <label class="form-check-label small" for="rememberMe">Emlékezz rám</label>
                    </div>
                    <a href="#" class="small text-decoration-underline text-primary">Elfelejtetted a jelszavad?</a>
                </div>
                <div class="d-grid">
                    <!-- A gomb megkapta a name="login" attribútumot -->
                    <button type="submit" name="login" class="btn btn-dark">Bejelentkezés</button>
                </div>
            </form>
            
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>