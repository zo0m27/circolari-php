<?php
if (!isset($pagina_attiva)) $pagina_attiva = '';
$chi         = isset($_SESSION['chi'])     ? $_SESSION['chi']     : '';
$nome_utente = isset($_SESSION['nome'])    ? $_SESSION['nome'] . ' ' . $_SESSION['cognome'] : '';
?>
<header class="site-header">
    <div class="header-top">
        <a href="homepage.php" class="brand">
            <img src="img/logo.svg" width="36" height="36" alt="Logo">
            <span>
                <span class="brand-title">Circolari Scolastiche</span>
                <span class="brand-subtitle">Portale comunicazioni interne</span>
            </span>
        </a>
        <div class="header-user">
            <span>Ciao, <span class="nome-utente"><?= $nome_utente ?></span></span>
            <a href="logout.php" class="btn-logout">Esci</a>
        </div>
    </div>
</header>
<nav class="site-nav">
    <ul>
        <li><a href="homepage.php" <?= $pagina_attiva=='home' ? 'class="attivo"' : '' ?>>Home</a></li>
        <?php if ($chi === 'amministratore'): ?>
            <li><a href="pannello_admin.php"  <?= $pagina_attiva=='admin'        ? 'class="attivo"' : '' ?>>Pannello Admin</a></li>
            <li><a href="visualizza.php"      <?= $pagina_attiva=='utenti'       ? 'class="attivo"' : '' ?>>Gestione Utenti</a></li>
            <li><a href="nuovo_utente.php"    <?= $pagina_attiva=='nuovo_utente' ? 'class="attivo"' : '' ?>>Nuovo Utente</a></li>
        <?php elseif ($chi === 'presidenza'): ?>
            <li><a href="upload_circolare.php" <?= $pagina_attiva=='upload'    ? 'class="attivo"' : '' ?>>Carica Circolare</a></li>
        <?php elseif ($chi === 'studente' || $chi === 'docente'): ?>
            <li><a href="leggi_circolari.php"  <?= $pagina_attiva=='circolari' ? 'class="attivo"' : '' ?>>Circolari</a></li>
        <?php endif; ?>
    </ul>
</nav>
