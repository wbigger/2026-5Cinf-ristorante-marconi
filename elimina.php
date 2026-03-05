<?php
// ============================================================
// elimina.php - Elimina un vino e reindirizza alla home
// Accetta solo richieste GET con ?id=X (il link nella tabella).
// Dopo l'eliminazione usa PRG (redirect) per evitare ricariche.
// ============================================================
require_once 'config/db.php';

// Validazione parametro id
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    header('Location: index.php');
    exit;
}

try {
    $pdo = getDBConnection();

    // Verifica che il vino esista prima di eliminarlo
    $stmt = $pdo->prepare("SELECT IdVino FROM VINO WHERE IdVino = :id");
    $stmt->execute([':id' => $id]);

    if (!$stmt->fetch()) {
        // Vino non trovato: torna alla home senza messaggio
        header('Location: index.php');
        exit;
    }

    // Elimina il vino
    $stmtDel = $pdo->prepare("DELETE FROM VINO WHERE IdVino = :id");
    $stmtDel->execute([':id' => $id]);

    // PRG: redirect con messaggio di successo
    header('Location: index.php?msg=eliminato');
    exit;

} catch (PDOException $e) {
    // In caso di errore DB reindirizza comunque alla home
    header('Location: index.php?msg=errore');
    exit;
}
