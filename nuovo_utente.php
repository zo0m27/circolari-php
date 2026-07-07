<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nuovo Utente – Circolari</title>
    <link rel="stylesheet" href="stile.css">
</head>
<body>
<?php
function passwordGenerator() {
    $chars    = 'abcdefghijkmnpqrstuvwxyzABCDEFGHJKLMNPQRSTUVWXYZ23456789';
    $password = '';
    for ($i = 0; $i < 10; $i++) {
        $password .= $chars[rand(0, strlen($chars) - 1)];
    }
    return $password;
}

session_start();
include("connessione.php");

if (!isset($_SESSION['idutente']) || $_SESSION['chi'] !== 'amministratore') {
    header("Location: index.php");
    exit();
}

$pagina_attiva = 'nuovo_utente';
include("header_nav.php");

$messaggio = '';
$tipo_msg  = '';

if (isset($_POST['invia'])) {
    $cognome  = trim(mysqli_real_escape_string($conn, $_POST['cognome']));
    $nome     = trim(mysqli_real_escape_string($conn, $_POST['nome']));
    $datanasc = mysqli_real_escape_string($conn, $_POST['datanasc']);
    $email    = strtolower(trim(mysqli_real_escape_string($conn, $_POST['email'])));
    $ruolo    = mysqli_real_escape_string($conn, $_POST['ruolo']);

    $check = mysqli_query($conn, "SELECT idutente FROM utenti WHERE email = '$email'");
    if ($check && mysqli_num_rows($check) > 0) {
        $messaggio = 'Esiste gia un utente con questa email. Scegli un altra.';
        $tipo_msg  = 'errore';
    } else {
        $foto = 'default.png';
        if (!empty($_FILES['foto']['name'])) {
            $nome_file = $_FILES['foto']['name'];
            if (move_uploaded_file($_FILES['foto']['tmp_name'], 'img/' . $nome_file)) {
                $foto = $nome_file;
            }
        }

        $password = passwordGenerator();
        $hash     = password_hash($password, PASSWORD_BCRYPT);

        $query = "INSERT INTO utenti (cognome, nome, datanascita, email, password, foto, chi, stato)
                  VALUES ('$cognome','$nome','$datanasc','$email','$hash','$foto','$ruolo','attivo')";
        $ris = mysqli_query($conn, $query);

        if ($ris && mysqli_affected_rows($conn) > 0) {
            $messaggio = 'Utente registrato con successo! Comunica la password generata all utente.';
            $tipo_msg  = 'successo';
            $psw_gen   = $password;
        } else {
            $messaggio = 'Errore durante il salvataggio: ' . mysqli_error($conn);
            $tipo_msg  = 'errore';
        }
    }
}

mysqli_close($conn);
?>

<div class="main-content">
    <div class="card">
        <h2>Registra nuovo utente</h2>

        <?php if ($messaggio): ?>
            <p class="msg msg-<?= $tipo_msg ?>"><?= $messaggio ?></p>
            <?php if ($tipo_msg === 'successo' && isset($psw_gen)): ?>
                <div class="password-box">
                    Password generata: <code><?= $psw_gen ?></code>
                    <br><small>Comunicala subito all utente, non sara piu visibile.</small>
                </div>
                <a href="pannello_admin.php" class="btn btn-primario">Torna al pannello</a>
            <?php endif; ?>
        <?php endif; ?>

        <?php if ($tipo_msg !== 'successo'): ?>
        <form method="post" action="<?= $_SERVER['PHP_SELF'] ?>" enctype="multipart/form-data">
            <div class="form-group">
                <label for="cognome">Cognome *</label>
                <input type="text" id="cognome" name="cognome" required
                       value="<?= isset($_POST['cognome']) ? $_POST['cognome'] : '' ?>">
            </div>
            <div class="form-group">
                <label for="nome">Nome *</label>
                <input type="text" id="nome" name="nome" required
                       value="<?= isset($_POST['nome']) ? $_POST['nome'] : '' ?>">
            </div>
            <div class="form-group">
                <label for="datanasc">Data di nascita *</label>
                <input type="date" id="datanasc" name="datanasc" required
                       value="<?= isset($_POST['datanasc']) ? $_POST['datanasc'] : '' ?>">
            </div>
            <div class="form-group">
                <label for="email">Email *</label>
                <input type="email" id="email" name="email" required
                       value="<?= isset($_POST['email']) ? $_POST['email'] : '' ?>">
            </div>
            <div class="form-group">
                <label for="foto">Foto profilo (opzionale)</label>
                <input type="file" id="foto" name="foto" accept=".jpg,.jpeg,.png">
            </div>
            <div class="form-group">
                <label>Ruolo *</label>
                <div class="radio-group">
                    <label>
                        <input type="radio" name="ruolo" value="presidenza"
                            <?= (isset($_POST['ruolo']) && $_POST['ruolo']==='presidenza') ? 'checked' : '' ?> required>
                        Presidenza
                    </label>
                    <label>
                        <input type="radio" name="ruolo" value="docente"
                            <?= (isset($_POST['ruolo']) && $_POST['ruolo']==='docente') ? 'checked' : '' ?>>
                        Docente
                    </label>
                    <label>
                        <input type="radio" name="ruolo" value="studente"
                            <?= (isset($_POST['ruolo']) && $_POST['ruolo']==='studente') ? 'checked' : '' ?>>
                        Studente
                    </label>
                </div>
            </div>
            <div class="form-actions">
                <button type="submit" name="invia" class="btn btn-primario">Registra utente</button>
                <button type="reset" class="btn btn-secondario">Reset</button>
                <a href="pannello_admin.php" class="btn btn-secondario">Annulla</a>
            </div>
        </form>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
