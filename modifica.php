<?php
// ============================================================
// modifica.php - Form per la modifica di un vino esistente
// Accetta ?id=X in GET per caricare il vino da modificare.
// Usa il pattern PRG (Post/Redirect/Get).
// ============================================================
require_once 'config/db.php';

$errori = [];
$vino   = null;

// Validazione parametro id dalla query string
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id <= 0) {
    header('Location: index.php');
    exit;
}

try {
    $pdo = getDBConnection();

    // Carica il vino da modificare
    $stmt = $pdo->prepare("SELECT * FROM VINO WHERE IdVino = :id");
    $stmt->execute([':id' => $id]);
    $vino = $stmt->fetch();

    if (!$vino) {
        // Vino non trovato: torna alla home
        header('Location: index.php');
        exit;
    }

    // Carica l'elenco delle cantine per il menu a tendina
    $stmtCantine = $pdo->query("SELECT IdCantina, Nome FROM CANTINA ORDER BY Nome ASC");
    $cantine     = $stmtCantine->fetchAll();

} catch (PDOException $e) {
    $errori[] = 'Errore di connessione al database: ' . $e->getMessage();
    $cantine  = [];
}

// Gestione invio del form (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Recupero e sanificazione dati
    $nomeVino  = trim($_POST['NomeVino']  ?? '');
    $tipoVino  = trim($_POST['TipoVino']  ?? '');
    $annata    = trim($_POST['Annata']    ?? '');
    $idCantina = trim($_POST['IdCantina'] ?? '');
    $idPost    = filter_input(INPUT_POST, 'IdVino', FILTER_VALIDATE_INT);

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

    if (!$idPost || $idPost !== $id) {
        $errori[] = 'ID vino non valido.';
    }

    // Aggiornamento se non ci sono errori
    if (empty($errori)) {
        try {
            $sql  = "UPDATE VINO
                     SET NomeVino  = :nome,
                         TipoVino  = :tipo,
                         Annata    = :annata,
                         IdCantina = :cantina
                     WHERE IdVino = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':nome'    => $nomeVino,
                ':tipo'    => $tipoVino,
                ':annata'  => (int)$annata,
                ':cantina' => (int)$idCantina,
                ':id'      => $id,
            ]);

            // PRG: redirect alla home con messaggio di successo
            header('Location: index.php?msg=modificato');
            exit;

        } catch (PDOException $e) {
            $errori[] = 'Errore durante la modifica: ' . $e->getMessage();
        }
    }

    // In caso di errori, aggiorna $vino con i dati inviati per ripopolare il form
    $vino['NomeVino']  = $_POST['NomeVino']  ?? '';
    $vino['TipoVino']  = $_POST['TipoVino']  ?? '';
    $vino['Annata']    = $_POST['Annata']    ?? '';
    $vino['IdCantina'] = $_POST['IdCantina'] ?? '';
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifica vino - Ristorante Marconi</title>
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
                        <a class="nav-link" href="inserisci.php">
                            <i class="bi bi-plus-circle-fill me-1"></i>Inserisci
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- ===== Contenuto principale ===== -->
    <main class="container mt-4">

        <h1 class="page-title">
            <i class="bi bi-pencil-fill me-2"></i>Modifica vino
        </h1>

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

        <?php if ($vino): ?>
        <div class="form-card">
            <form method="post" action="modifica.php?id=<?= (int)$id ?>" novalidate>

                <!-- Campo hidden con l'ID del vino -->
                <input type="hidden" name="IdVino" value="<?= (int)$id ?>">

                <!-- Nome vino -->
                <div class="mb-3">
                    <label for="NomeVino" class="form-label">Nome vino <span class="text-danger">*</span></label>
                    <input
                        type="text"
                        class="form-control"
                        id="NomeVino"
                        name="NomeVino"
                        value="<?= htmlspecialchars($vino['NomeVino']) ?>"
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
                                <?= $vino['TipoVino'] === $tipo ? 'selected' : '' ?>>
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
                        min="1900"
                        max="<?= date('Y') ?>"
                        value="<?= htmlspecialchars($vino['Annata']) ?>"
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
                                <?= (int)$vino['IdCantina'] === (int)$cantina['IdCantina'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($cantina['Nome']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Bottoni -->
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary-custom">
                        <i class="bi bi-floppy-fill me-1"></i>Salva modifiche
                    </button>
                    <a href="index.php" class="btn btn-secondary-custom">
                        <i class="bi bi-x-circle me-1"></i>Annulla
                    </a>
                </div>

            </form>
        </div>
        <?php endif; ?>

    </main>

    <footer class="site-footer">
        &copy; <?= date('Y') ?> Ristorante Marconi
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
