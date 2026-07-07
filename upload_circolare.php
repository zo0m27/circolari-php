<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carica Circolare – Circolari</title>
    <link rel="stylesheet" href="stile.css">
</head>
<body>
<?php
session_start();
include("connessione.php");

if (!isset($_SESSION['idutente']) || $_SESSION['chi'] !== 'presidenza') {
    header("Location: index.php");
    exit();
}

$pagina_attiva = 'upload';
include("header_nav.php");

$cartella = __DIR__ . "/Testi_Circolari/";
if (!is_dir($cartella)) {
    mkdir($cartella, 0755, true);
}

$messaggio = '';
$tipo_msg  = '';

if (isset($_POST['invia'])) {
    $titolo  = trim(mysqli_real_escape_string($conn, $_POST['titolo']));
    $perchi  = mysqli_real_escape_string($conn, $_POST['perchi']);
    $nomepdf = $_FILES['pdf']['name'];
    $errore_upload = $_FILES['pdf']['error'];

    if ($titolo === '' || $perchi === '' || $nomepdf === '') {
        $messaggio = 'Compila tutti i campi e allega un file PDF.';
        $tipo_msg  = 'errore';
    } elseif ($errore_upload !== UPLOAD_ERR_OK) {
        if ($errore_upload === UPLOAD_ERR_INI_SIZE || $errore_upload === UPLOAD_ERR_FORM_SIZE) {
            $messaggio = 'Il file e troppo grande. Riduci le dimensioni del PDF.';
        } else {
            $messaggio = 'Errore durante il trasferimento del file (codice: ' . $errore_upload . ').';
        }
        $tipo_msg = 'errore';
    } elseif (substr(strtolower($nomepdf), -4) !== '.pdf') {
        $messaggio = 'Il file allegato deve essere in formato PDF.';
        $tipo_msg  = 'errore';
    } else {
        $percorso = $cartella . $nomepdf;
        if (move_uploaded_file($_FILES['pdf']['tmp_name'], $percorso)) {
            $idutente     = (int) $_SESSION['idutente'];
            $nomepdf_safe = mysqli_real_escape_string($conn, $nomepdf);
            $query = "INSERT INTO circolari (dataupload, titolo, perchi, nomepdf, idutente)
                      VALUES (CURDATE(), '$titolo', '$perchi', '$nomepdf_safe', $idutente)";
            $ris = mysqli_query($conn, $query);
            if ($ris) {
                $messaggio = 'Circolare caricata con successo!';
                $tipo_msg  = 'successo';
            } else {
                unlink($percorso);
                $messaggio = 'Errore nel database: ' . mysqli_error($conn);
                $tipo_msg  = 'errore';
            }
        } else {
            $messaggio = 'Caricamento fallito. Cartella: ' . $cartella . ' — Scrivibile: ' . (is_writable($cartella) ? 'SI' : 'NO');
            $tipo_msg  = 'errore';
        }
    }
}

mysqli_close($conn);
?>

<div class="main-content">
    <div class="card">
        <h2>📤 Carica nuova circolare</h2>

        <?php if ($messaggio): ?>
            <p class="msg msg-<?= $tipo_msg ?>"><?= $messaggio ?></p>
        <?php endif; ?>

        <?php if ($tipo_msg !== 'successo'): ?>
        <form method="post" action="<?= $_SERVER['PHP_SELF'] ?>" enctype="multipart/form-data">
            <div class="form-group">
                <label for="titolo">Titolo circolare *</label>
                <input type="text" id="titolo" name="titolo" required maxlength="150"
                       value="<?= isset($_POST['titolo']) ? $_POST['titolo'] : '' ?>"
                       placeholder="es. Assemblea di istituto">
            </div>
            <div class="form-group">
                <label for="pdf">Allegato PDF *</label>
                <input type="file" id="pdf" name="pdf" accept=".pdf" required>
            </div>
            <div class="form-group">
                <label>A chi e rivolta *</label>
                <div class="radio-group">
                    <label>
                        <input type="radio" name="perchi" value="studenti"
                            <?= (isset($_POST['perchi']) && $_POST['perchi']==='studenti') ? 'checked' : '' ?> required>
                        Solo studenti
                    </label>
                    <label>
                        <input type="radio" name="perchi" value="docenti"
                            <?= (isset($_POST['perchi']) && $_POST['perchi']==='docenti') ? 'checked' : '' ?>>
                        Solo docenti
                    </label>
                    <label>
                        <input type="radio" name="perchi" value="entrambi"
                            <?= (isset($_POST['perchi']) && $_POST['perchi']==='entrambi') ? 'checked' : '' ?>>
                        Entrambi
                    </label>
                </div>
            </div>
            <div class="form-actions">
                <button type="submit" name="invia" class="btn btn-primario">Carica circolare</button>
                <button type="reset" class="btn btn-secondario">Reset</button>
            </div>
        </form>
        <?php else: ?>
            <a href="upload_circolare.php" class="btn btn-primario">Carica un altra circolare</a>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
