<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Circolari – Portale Scolastico</title>
    <link rel="stylesheet" href="stile.css">
</head>
<body>
<?php
session_start();
include("connessione.php");

if (!isset($_SESSION['idutente'])) {
    header("Location: index.php");
    exit();
}

$chi = $_SESSION['chi'];

if ($chi !== 'studente' && $chi !== 'docente') {
    header("Location: homepage.php");
    exit();
}

$pagina_attiva = 'circolari';
include("header_nav.php");

if ($chi === 'studente') {
    $filtro = "'studenti','entrambi'";
} else {
    $filtro = "'docenti','entrambi'";
}

$query = "SELECT nprotocollo, dataupload, titolo, perchi, nomepdf
          FROM circolari
          WHERE perchi IN ($filtro)
          ORDER BY dataupload DESC, nprotocollo DESC";

$ris = mysqli_query($conn, $query);
?>

<div class="main-content wide">
    <div class="card">
        <h2>📄 Le tue circolari</h2>

        <?php if ($ris && mysqli_num_rows($ris) > 0): ?>
        <div class="tabella-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Data</th>
                        <th>Titolo</th>
                        <th>Destinatari</th>
                        <th>Allegato</th>
                    </tr>
                </thead>
                <tbody>
                <?php while ($riga = mysqli_fetch_assoc($ris)): ?>
                    <tr>
                        <td><?= $riga['nprotocollo'] ?></td>
                        <td><?= $riga['dataupload'] ?></td>
                        <td>
                            <a href="Testi_Circolari/<?= $riga['nomepdf'] ?>" target="_blank">
                                <?= $riga['titolo'] ?>
                            </a>
                        </td>
                        <td>
                            <?php
                            if ($riga['perchi'] === 'studenti')     echo 'Solo studenti';
                            elseif ($riga['perchi'] === 'docenti')  echo 'Solo docenti';
                            else                                    echo 'Tutti';
                            ?>
                        </td>
                        <td>
                            <a href="Testi_Circolari/<?= $riga['nomepdf'] ?>" download
                               class="btn btn-secondario btn-piccolo">⬇ Scarica</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
        <?php else: ?>
            <p class="msg msg-info">Non ci sono circolari disponibili per te in questo momento.</p>
        <?php endif; ?>

        <?php mysqli_close($conn); ?>
    </div>
</div>
</body>
</html>
