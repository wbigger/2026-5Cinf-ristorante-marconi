<?php
// ============================================================
// index.php - Home: lista dei vini
// ============================================================
require_once 'config/db.php';

$errore  = '';
$vini    = [];

try {
    $pdo = getDBConnection();

    $sql = "
        SELECT
            v.IdVino,
            v.NomeVino,
            v.TipoVino,
            v.Annata,
            c.Nome        AS NomeCantina,
            p.Regione
        FROM VINO v
        JOIN CANTINA  c ON v.IdCantina   = c.IdCantina
        JOIN PROVINCE p ON c.IdProvincia = p.IdProvincia
        ORDER BY v.IdVino ASC
    ";

    $stmt = $pdo->query($sql);
    $vini = $stmt->fetchAll();

} catch (PDOException $e) {
    $errore = 'Errore di connessione al database: ' . $e->getMessage();
}

// Recupera eventuale messaggio di operazione eseguita
$messaggio = '';
if (isset($_GET['msg'])) {
    switch ($_GET['msg']) {
        case 'inserito':  $messaggio = 'Vino inserito con successo.';   break;
        case 'modificato': $messaggio = 'Vino modificato con successo.'; break;
        case 'eliminato': $messaggio = 'Vino eliminato con successo.';  break;
    }
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ristorante Marconi - Pannello Admin</title>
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
                        <a class="nav-link active" href="index.php">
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

        <h1 class="page-title">Pannello Admin - Lista Vini</h1>

        <?php if ($messaggio !== ''): ?>
            <div class="alert alert-success-custom mb-3" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>
                <?= htmlspecialchars($messaggio) ?>
            </div>
        <?php endif; ?>

        <?php if ($errore !== ''): ?>
            <div class="alert alert-error-custom mb-3" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                <?= htmlspecialchars($errore) ?>
            </div>
        <?php endif; ?>

        <div class="table-responsive table-vini">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome Vino</th>
                        <th>Tipo</th>
                        <th>Annata</th>
                        <th>Cantina</th>
                        <th>Regione</th>
                        <th class="text-center">Azioni</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($vini)): ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                Nessun vino presente. <a href="inserisci.php">Inserisci il primo.</a>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($vini as $vino): ?>
                            <tr>
                                <td><?= htmlspecialchars($vino['IdVino']) ?></td>
                                <td><strong><?= htmlspecialchars($vino['NomeVino']) ?></strong></td>
                                <td>
                                    <?php
                                        $tipo  = htmlspecialchars($vino['TipoVino']);
                                        $class = match (strtolower($vino['TipoVino'])) {
                                            'rosso'  => 'badge-rosso',
                                            'bianco' => 'badge-bianco',
                                            'rosato' => 'badge-rosato',
                                            default  => 'badge-rosso',
                                        };
                                    ?>
                                    <span class="<?= $class ?>"><?= $tipo ?></span>
                                </td>
                                <td><?= htmlspecialchars($vino['Annata']) ?></td>
                                <td><?= htmlspecialchars($vino['NomeCantina']) ?></td>
                                <td><?= htmlspecialchars($vino['Regione']) ?></td>
                                <td class="text-center">
                                    <!-- Modifica -->
                                    <a href="modifica.php?id=<?= (int)$vino['IdVino'] ?>"
                                       class="btn-azione btn-modifica"
                                       title="Modifica">
                                        <i class="bi bi-pencil-fill fs-5"></i>
                                    </a>
                                    <!-- Elimina -->
                                    <a href="elimina.php?id=<?= (int)$vino['IdVino'] ?>"
                                       class="btn-azione btn-elimina ms-2"
                                       title="Elimina"
                                       onclick="return confirm('Sei sicuro di voler eliminare il vino \'<?= htmlspecialchars(addslashes($vino['NomeVino'])) ?>\'?')">
                                        <i class="bi bi-trash-fill fs-5"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </main>

    <footer class="site-footer">
        &copy; <?= date('Y') ?> Ristorante Marconi
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
