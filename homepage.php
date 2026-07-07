<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home – Circolari Scolastiche</title>
    <link rel="stylesheet" href="stile.css">
</head>
<body>
<?php
session_start();
if (!isset($_SESSION['idutente'])) {
    header("Location: index.php");
    exit();
}

$chi     = $_SESSION['chi'];
$nome    = $_SESSION['nome'];
$cognome = $_SESSION['cognome'];

$pagina_attiva = 'home';
include("header_nav.php");
?>

<div class="main-content">
    <div class="info-box">
        <div class="info-icona">👋</div>
        <div>
            <p>Benvenuto, <strong><?= $nome . ' ' . $cognome ?></strong>!</p>
            <p>Sei connesso come <strong>
            <?php
            if ($chi === 'amministratore')   echo 'Amministratore';
            elseif ($chi === 'presidenza')   echo 'Personale di Presidenza';
            elseif ($chi === 'docente')      echo 'Docente';
            elseif ($chi === 'studente')     echo 'Studente';
            ?>
            </strong>.</p>
        </div>
    </div>

    <div class="card">
        <h2>Cosa vuoi fare?</h2>
        <div class="quick-links">
            <?php if ($chi === 'amministratore'): ?>
                <a href="pannello_admin.php" class="quick-card">
                    <div class="qc-icona">⚙️</div>
                    <div class="qc-label">Pannello Admin</div>
                </a>
                <a href="visualizza.php" class="quick-card">
                    <div class="qc-icona">👥</div>
                    <div class="qc-label">Gestione Utenti</div>
                </a>
                <a href="nuovo_utente.php" class="quick-card">
                    <div class="qc-icona">➕</div>
                    <div class="qc-label">Nuovo Utente</div>
                </a>
            <?php elseif ($chi === 'presidenza'): ?>
                <a href="upload_circolare.php" class="quick-card">
                    <div class="qc-icona">📤</div>
                    <div class="qc-label">Carica Circolare</div>
                </a>
            <?php elseif ($chi === 'studente' || $chi === 'docente'): ?>
                <a href="leggi_circolari.php" class="quick-card">
                    <div class="qc-icona">📄</div>
                    <div class="qc-label">Leggi Circolari</div>
                </a>
            <?php endif; ?>
        </div>
    </div>
</div>
</body>
</html>
