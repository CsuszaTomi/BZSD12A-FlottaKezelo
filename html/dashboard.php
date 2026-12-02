<?php
session_start();

// VÉDELEM: Ha nincs bejelentkezve a felhasználó, irányítsuk vissza az index.php-ra
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: index.php');
    exit;
}

// KIJELENTKEZÉS kezelése
if (isset($_GET['logout'])) {
    session_destroy(); // Munkamenet törlése
    header('Location: index.php');
    exit;
}

// Előzmények inicializálása a munkamenetben
if (!isset($_SESSION['history'])) {
    $_SESSION['history'] = [];
}

// Űrlapok feldolgozása (POST kérések)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $time = date('Y.m.d. H:i');
    $action = $_POST['action'] ?? '';
    
    if ($action === 'fuel' && !empty($_POST['fuel'])) {
        $liter = htmlspecialchars($_POST['fuel']);
        array_unshift($_SESSION['history'], "<span class='d-block mb-1 text-muted text-caption-small'>$time</span> Tankolás: <strong>$liter liter</strong>");
    }
    elseif ($action === 'odometer' && !empty($_POST['odometer'])) {
        $km = htmlspecialchars($_POST['odometer']);
        array_unshift($_SESSION['history'], "<span class='d-block mb-1 text-muted text-caption-small'>$time</span> Óraállás: <strong>$km km</strong>");
    }
    elseif ($action === 'damage' && !empty($_POST['damage'])) {
        $damage = htmlspecialchars($_POST['damage']);
        array_unshift($_SESSION['history'], "<span class='d-block mb-1 text-muted text-caption-small'>$time</span> Kár bejelentve: <br><em>$damage</em>");
    }
    
    // PRG minta a dupla űrlapküldés megelőzésére
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}
?>
<!DOCTYPE html>
<html lang="hu">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>Autó nyilvántartó</title>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600&display=swap">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<style>
/* ===== Színek és méretek ===== */
:root {
  --page-bg: #c7c7c7;
  --glass-bg: rgba(255,255,255,.34);
  --glass-border: rgba(255,255,255,.6);
  --tile-bg: rgba(255,255,255,.5);
  --tile-selected: rgba(255,255,255,.88);
  --text: #000;
  --divider: rgba(0,0,0,.1);
  --accent: #129462;
  --shadow: 0 12px 34px rgba(0,0,0,.08);
  --button-size: 48px;
  --bs-body-font-family: Sora, system-ui, -apple-system, "Segoe UI", sans-serif;
  --bs-body-line-height: 1.3;
  --bs-body-color: #000;
  --bs-body-bg: var(--page-bg);
}
body, body * { color: #000 !important; }
::placeholder { color: #000 !important; opacity: .55; }

/* ===== Alap ===== */
body { min-height: 100vh; background: radial-gradient(90% 60% at 45% 25%, rgba(255,255,255,.28), transparent 70%), var(--page-bg); }
button { background: none; border: 0; padding: 0; }
:focus-visible { outline: 2px solid var(--accent); outline-offset: 2px; }
.page-wrapper { max-width: 560px; display: flex; flex-direction: column; min-height: 100vh; min-height: 100dvh; }
.hero-stage { flex: 1 0 auto; padding-bottom: 1rem; }
.info-cards { margin-top: auto !important; margin-bottom: 24px; }
@media (min-width: 768px) { .hero-stage { padding-bottom: 0; } }

/* ===== Újrahasznosított elemek ===== */
.tile { background: var(--tile-bg); border-radius: 18px; }
.outlined { border: 1px solid var(--glass-border); box-shadow: var(--shadow); }
.icon-button { display: grid; place-items: center; flex: none; width: var(--button-size); height: var(--button-size); font-size: 22px; }
.icon-button:hover { background: var(--tile-selected); }
.control-height { height: 56px; }
.glass-card { background: var(--glass-bg); backdrop-filter: blur(26px); -webkit-backdrop-filter: blur(26px); border-radius: 26px; padding: 18px; }
.panel-title { font-size: 18px; }
.panel-heading { padding-bottom: 12px; }
.text-caption { font-size: 13.5px; }
.text-caption-small { font-size: 11.5px; }

/* ===== Fejléc ===== */
.logo { width: 48px; height: 48px; }
.logo::before { content: ""; width: 22px; height: 22px; border: 5px solid #fff; border-radius: 50% 50% 50% 6px; }

/* ===== Autó + cím ===== */
.car-title { font-size: 30px; font-weight: 400; margin: 0; line-height: 1.1; }
.image-spacer { height: calc(34vh - 16px); }

/* ===== Beviteli mezők ===== */
.field { height: 56px; padding: 0 16px; font-size: 17px; width: 100%; border: 1px solid var(--glass-border); background: var(--tile-bg); border-radius: 18px; }
.field-area { padding: 15px 16px; resize: vertical; line-height: 1.3; min-height: 56px; }

/* ===== History ===== */
.history-list { max-height: 300px; overflow-y: auto; }
.history-item { padding: 12px 16px; }

/* ===== Reszponzivitás ===== */
@media (min-width: 768px) {
  .page-wrapper { max-width: 1640px; }
  .hero-stage { grid-template-columns: 1fr clamp(300px, 36vw, 360px); min-height: 70vh; }
  .info-cards { grid-template-columns: 1fr 1fr; }
  .damage-card { grid-column: 1 / -1; }
  .assistant-column { margin-top: max(28vh, calc(var(--button-size) + 16px)); }
  .car-title { font-size: 38px; }
}
@media (min-width: 1080px) {
  :root { --button-size: 56px; }
  .floating { position: absolute; }
  .hero-stage { min-height: min(43vw, 618px); }
  .assistant-column { max-width: clamp(300px, 26.25vw, 378px); margin-top: 0; }
  .info-cards { grid-template-columns: 1fr 1fr clamp(300px, 26.25vw, 378px); margin-bottom: 64px; }
  .damage-card { grid-column: auto; }
  .glass-card { border-radius: 30px; padding: 22px; }
  .car-heading { position: absolute; top: min(3.3vw, 48px); left: min(5.3vw, 76px); }
  .car-title { font-size: clamp(34px, 3.2vw, 46px); }
}
</style>
</head>
<body>
<img id="car-image" class="position-fixed top-0 start-0 w-100 h-100 object-fit-cover z-0" src="Minimalista Porsche 911 GT3 stúdiófotó.png" alt="" onerror="this.style.display='none'">

<div class="page-wrapper position-relative z-1 mx-auto p-3 p-xl-4 pb-xl-5">

  <header class="d-flex align-items-center control-height justify-content-between">
    <div class="logo d-flex justify-content-center align-items-center rounded-4 bg-black" aria-label="Logó"></div>
    <!-- Kijelentkezés gomb -->
    <a href="?logout=1" class="btn btn-sm btn-outline-dark rounded-pill px-3">Kijelentkezés</a>
  </header>

  <main class="hero-stage position-relative d-flex flex-column d-md-grid d-xl-block gap-3 align-items-md-start">
    <div class="car-heading mt-3 mt-md-0">
      <h1 class="car-title">Porsche 911 GT3</h1>
      <p class="text-caption mt-2 mb-0">Autó nyilvántartó</p>
    </div>

    <div class="image-spacer d-md-none"></div>

    <div class="assistant-column floating d-flex flex-column gap-1 w-100" style="top:min(3.3vw,47px);right:0">
      <section class="glass-card outlined">
        <div class="panel-heading border-bottom">
          <h3 class="panel-title m-0 fw-normal">History</h3>
          <p class="text-caption mt-1 mb-0">Korábbi bejegyzések</p>
        </div>
        <div id="history" class="history-list d-flex flex-column gap-2 mt-3">
          <?php if (empty($_SESSION['history'])): ?>
            <div class="tile history-item text-caption">Még nincs bejegyzés.</div>
          <?php else: ?>
            <?php foreach ($_SESSION['history'] as $item): ?>
                <div class="tile history-item text-caption"><?php echo $item; ?></div>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>
      </section>
    </div>
  </main>

  <section class="info-cards d-flex flex-column d-md-grid gap-3 align-items-md-start mt-3 mt-xl-0">

    <!-- Tankolás űrlap -->
    <form method="POST" class="glass-card outlined m-0 w-100">
      <div class="d-flex align-items-start gap-3">
        <div class="panel-heading flex-grow-1 overflow-hidden border-bottom">
          <h3 class="panel-title m-0 fw-normal">Tankolás</h3>
          <p class="text-caption mt-1 mb-0">Tankolt mennyiség (liter)</p>
        </div>
        <button type="submit" name="action" value="fuel" class="icon-button tile outlined" aria-label="Rögzítés"><i class="bi bi-check-lg"></i></button>
      </div>
      <div class="mt-3"><input name="fuel" class="field" type="number" min="0" step="0.1" inputmode="decimal" placeholder="Pl. 45.5" required></div>
    </form>

    <!-- Óraállás űrlap -->
    <form method="POST" class="glass-card outlined m-0 w-100">
      <div class="d-flex align-items-start gap-3">
        <div class="panel-heading flex-grow-1 overflow-hidden border-bottom">
          <h3 class="panel-title m-0 fw-normal">Jelenlegi óraállás</h3>
          <p class="text-caption mt-1 mb-0">Kilométeróra állása (km)</p>
        </div>
        <button type="submit" name="action" value="odometer" class="icon-button tile outlined" aria-label="Rögzítés"><i class="bi bi-check-lg"></i></button>
      </div>
      <div class="mt-3"><input name="odometer" class="field" type="number" min="0" step="1" inputmode="numeric" placeholder="Pl. 84250" required></div>
    </form>

    <!-- Kár bejelentő űrlap -->
    <form method="POST" class="damage-card glass-card outlined m-0 w-100">
      <div class="d-flex align-items-start gap-3">
        <div class="panel-heading flex-grow-1 overflow-hidden border-bottom">
          <h3 class="panel-title m-0 fw-normal">Kár bejelentő</h3>
          <p class="text-caption mt-1 mb-0">A kár leírása</p>
        </div>
        <button type="submit" name="action" value="damage" class="icon-button tile outlined" aria-label="Bejelentés"><i class="bi bi-check-lg"></i></button>
      </div>
      <div class="mt-3"><textarea name="damage" class="field field-area" placeholder="Pl. Karc a jobb első ajtón" required></textarea></div>
    </form>
    
  </section>
</div>

</body>
</html>