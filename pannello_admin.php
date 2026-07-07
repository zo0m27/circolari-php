<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pannello Admin – Circolari</title>
    <link rel="stylesheet" href="stile.css">
</head>
<body>
<?php
session_start();
if (!isset($_SESSION['idutente']) || $_SESSION['chi'] !== 'amministratore') {
    header("Location: index.php");
    exit();
}
$pagina_attiva = 'admin';
include("header_nav.php");
?>
<div class="main-content">
    <div class="card">
        <h2>⚙️ Pannello Amministratore</h2>
        <div class="quick-links">
            <a href="nuovo_utente.php" class="quick-card">
                <div class="qc-icona">➕</div>
                <div class="qc-label">Registra nuovo utente</div>
            </a>
            <a href="visualizza.php" class="quick-card">
                <div class="qc-icona">👥</div>
                <div class="qc-label">Visualizza &amp; gestisci utenti</div>
            </a>
        </div>
    </div>
</div>
</body>
</html>
