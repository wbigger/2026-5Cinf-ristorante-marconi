<?php
// ============================================================
// inserisci.php - Form per inserimento nuovo vino
// Usa il pattern PRG (Post/Redirect/Get) per evitare
// il risubmit del form al ricaricamento della pagina.
// ============================================================
require_once 'config/db.php';

$errori  = [];
$success = false;

// Carica l'elenco delle cantine per il menu a tendina
$cantine = [];
try {
    $pdo     = getDBConnection();
    $stmt    = $pdo->query("SELECT IdCantina, Nome FROM CANTINA ORDER BY Nome ASC");
    $cantine = $stmt->fetchAll();
} catch (PDOException $e) {
    $errori[] = 'Impossibile caricare le cantine: ' . $e->getMessage();
}

// Gestione invio del form (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Recupero e sanificazione dati
    $nomeVino  = trim($_POST['NomeVino']  ?? '');
    $tipoVino  = trim($_POST['TipoVino']  ?? '');
    $annata    = trim($_POST['Annata']    ?? '');
    $idCantina = trim($_POST['IdCantina'] ?? '');

    // Validazione
    if ($nomeVino === '') {
        $errori[] = 'Il nome del vino è obbligatorio.';
    }

    $tipiValidi = ['Rosso', 'Bianco', 'Rosato'];
    if (!in_array($tipoVino, $tipiValidi, true)) {
        $errori[] = 'Il tipo di vino non è valido.';
    }

    if (!ctype_digit($annata) || (int)$annata < 1900 || (int)$annata > (int)date('Y')) {
        $errori[] = 'L\'annata deve essere un anno valido (1900 - ' . date('Y') . ').';
    }

    if (!ctype_digit($idCantina)) {
        $errori[] = 'Seleziona una cantina valida.';
    }

    // Inserimento se non ci sono errori
    if (empty($errori)) {
        try {
            $sql  = "INSERT INTO VINO (NomeVino, TipoVino, Annata, IdCantina)
                     VALUES (:nome, :tipo, :annata, :cantina)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':nome'    => $nomeVino,
                ':tipo'    => $tipoVino,
                ':annata'  => (int)$annata,
                ':cantina' => (int)$idCantina,
            ]);

            // PRG: redirect alla home con messaggio di successo
            header('Location: index.php?msg=inserito');
            exit;

        } catch (PDOException $e) {
            $errori[] = 'Errore durante l\'inserimento: ' . $e->getMessage();
        }
    }
}

// Ripopola i campi in caso di errore
$formData = [
    'NomeVino'  => htmlspecialchars($_POST['NomeVino']  ?? ''),
    'TipoVino'  => htmlspecialchars($_POST['TipoVino']  ?? ''),
    'Annata'    => htmlspecialchars($_POST['Annata']    ?? ''),
    'IdCantina' => htmlspecialchars($_POST['IdCantina'] ?? ''),
];
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inserisci vino - Ristorante Marconi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>
<body>

    <!-- ===== Navbar ===== -->
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="bi bi-cup-hot-fill me-2"></i>Ristorante Marconi
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navMenu">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">
                            <i class="bi bi-house-fill me-1"></i>Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="inserisci.php">
                            <i class="bi bi-plus-circle-fill me-1"></i>Inserisci
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- ===== Contenuto principale ===== -->
    <main class="container mt-4">

        <h1 class="page-title">Inserisci nuovo vino</h1>

        <?php if (!empty($errori)): ?>
            <div class="alert alert-error-custom mb-3" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                <strong>Correggi i seguenti errori:</strong>
                <ul class="mb-0 mt-1">
                    <?php foreach ($errori as $err): ?>
                        <li><?= htmlspecialchars($err) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <div class="form-card">
            <form method="post" action="inserisci.php" novalidate>

                <!-- Nome vino -->
                <div class="mb-3">
                    <label for="NomeVino" class="form-label">Nome vino <span class="text-danger">*</span></label>
                    <input
                        type="text"
                        class="form-control"
                        id="NomeVino"
                        name="NomeVino"
                        placeholder="es. Brunello di Montalcino"
                        value="<?= $formData['NomeVino'] ?>"
                        required
                    >
                </div>

                <!-- Tipo vino -->
                <div class="mb-3">
                    <label for="TipoVino" class="form-label">Tipo vino <span class="text-danger">*</span></label>
                    <select class="form-select" id="TipoVino" name="TipoVino" required>
                        <option value="">-- Seleziona tipo --</option>
                        <?php foreach (['Rosso', 'Bianco', 'Rosato'] as $tipo): ?>
                            <option value="<?= $tipo ?>"
                                <?= $formData['TipoVino'] === $tipo ? 'selected' : '' ?>>
                                <?= $tipo ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Annata -->
                <div class="mb-3">
                    <label for="Annata" class="form-label">Annata <span class="text-danger">*</span></label>
                    <input
                        type="number"
                        class="form-control"
                        id="Annata"
                        name="Annata"
                        placeholder="es. 2018"
                        min="1900"
                        max="<?= date('Y') ?>"
                        value="<?= $formData['Annata'] ?>"
                        required
                    >
                </div>

                <!-- Cantina -->
                <div class="mb-4">
                    <label for="IdCantina" class="form-label">Cantina <span class="text-danger">*</span></label>
                    <select class="form-select" id="IdCantina" name="IdCantina" required>
                        <option value="">-- Seleziona cantina --</option>
                        <?php foreach ($cantine as $cantina): ?>
                            <option value="<?= (int)$cantina['IdCantina'] ?>"
                                <?= $formData['IdCantina'] == $cantina['IdCantina'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($cantina['Nome']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Bottoni -->
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary-custom">
                        <i class="bi bi-floppy-fill me-1"></i>Invia
                    </button>
                    <a href="index.php" class="btn btn-secondary-custom">
                        <i class="bi bi-x-circle me-1"></i>Annulla
                    </a>
                </div>

            </form>
        </div>

    </main>

    <footer class="site-footer">
        &copy; <?= date('Y') ?> Ristorante Marconi
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
