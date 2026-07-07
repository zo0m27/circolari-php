<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestione Utenti – Circolari</title>
    <link rel="stylesheet" href="stile.css">
</head>
<body>
<?php
session_start();
include("connessione.php");

if (!isset($_SESSION['idutente']) || $_SESSION['chi'] !== 'amministratore') {
    header("Location: index.php");
    exit();
}

$pagina_attiva = 'utenti';
include("header_nav.php");

$ricerca    = '';
$condizione = '';
if (isset($_GET['cerca']) && trim($_GET['cerca']) !== '') {
    $ricerca    = mysqli_real_escape_string($conn, trim($_GET['cerca']));
    $condizione = "WHERE cognome LIKE '%$ricerca%'
                      OR nome    LIKE '%$ricerca%'
                      OR email   LIKE '%$ricerca%'
                      OR chi     LIKE '%$ricerca%'";
}

$query = "SELECT * FROM utenti $condizione ORDER BY cognome, nome";
$ris   = mysqli_query($conn, $query);
?>

<div class="main-content wide">
    <div class="card">
        <h2>👥 Elenco Utenti Registrati</h2>

        <form method="get" action="<?= $_SERVER['PHP_SELF'] ?>">
            <div class="barra-ricerca">
                <input type="text" name="cerca" placeholder="Cerca per nome, email, ruolo..."
                       value="<?= $ricerca ?>">
                <button type="submit" class="btn btn-primario btn-piccolo">Cerca</button>
                <?php if ($ricerca): ?>
                    <a href="visualizza.php" class="btn btn-secondario btn-piccolo">Mostra tutti</a>
                <?php endif; ?>
            </div>
        </form>

        <?php
        function badge_ruolo($ruolo) {
            if ($ruolo === 'amministratore') $classe = 'badge-admin';
            elseif ($ruolo === 'presidenza') $classe = 'badge-presidenza';
            elseif ($ruolo === 'docente')    $classe = 'badge-docente';
            else                             $classe = 'badge-studente';
            return "<span class='badge $classe'>$ruolo</span>";
        }

        if ($ris && mysqli_num_rows($ris) > 0):
        ?>
        <div class="tabella-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Foto</th>
                        <th>Cognome</th>
                        <th>Nome</th>
                        <th>Email</th>
                        <th>Ruolo</th>
                        <th>Stato</th>
                        <th>Azioni</th>
                    </tr>
                </thead>
                <tbody>
                <?php while ($riga = mysqli_fetch_assoc($ris)): ?>
                    <tr>
                        <td><img src="img/<?= $riga['foto'] ?>" width="40" height="40" alt="foto"></td>
                        <td><?= $riga['cognome'] ?></td>
                        <td><?= $riga['nome'] ?></td>
                        <td><?= $riga['email'] ?></td>
                        <td><?= badge_ruolo($riga['chi']) ?></td>
                        <td>
                            <span class="badge badge-<?= $riga['stato'] ?>"><?= $riga['stato'] ?></span>
                        </td>
                        <td>
                            <a href="modifica_utente.php?id=<?= $riga['idutente'] ?>"
                               class="btn btn-secondario btn-piccolo">Modifica</a>
                            <?php if ($riga['chi'] !== 'amministratore' && $riga['stato'] !== 'diplomato'): ?>
                                <a href="elimina_utente.php?id=<?= $riga['idutente'] ?>"
                                   class="btn btn-pericolo btn-piccolo"
                                   onclick="return confirm('Disattivare questo utente?')">Disattiva</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
        <?php else: ?>
            <p class="msg msg-info">Nessun utente trovato.</p>
        <?php endif; ?>

        <?php mysqli_close($conn); ?>
    </div>
</div>
</body>
</html>
