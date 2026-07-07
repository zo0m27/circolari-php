<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifica Utente – Circolari</title>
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

if (!isset($_GET['id'])) {
    header("Location: visualizza.php");
    exit();
}

$id = (int) $_GET['id'];

$res = mysqli_query($conn, "SELECT * FROM utenti WHERE idutente = $id");
if (!$res || mysqli_num_rows($res) === 0) {
    header("Location: visualizza.php");
    exit();
}
$utente = mysqli_fetch_assoc($res);

$pagina_attiva = 'utenti';
include("header_nav.php");

$messaggio = '';
$tipo_msg  = '';

if (isset($_POST['salva'])) {
    $nuova_email = strtolower(trim(mysqli_real_escape_string($conn, $_POST['email'])));
    $nuovo_stato = mysqli_real_escape_string($conn, $_POST['stato']);

    $check_email = mysqli_query($conn,
        "SELECT idutente FROM utenti WHERE email = '$nuova_email' AND idutente != $id");
    if ($check_email && mysqli_num_rows($check_email) > 0) {
        $messaggio = 'Questa email e gia usata da un altro utente.';
        $tipo_msg  = 'errore';
    } else {
        $query = "UPDATE utenti SET email = '$nuova_email', stato = '$nuovo_stato' WHERE idutente = $id";
        $ris = mysqli_query($conn, $query);

        if ($ris) {
            if (!empty($_POST['nuova_password'])) {
                $nuova_psw = $_POST['nuova_password'];
                $hash      = password_hash($nuova_psw, PASSWORD_BCRYPT);
                $hash_safe = mysqli_real_escape_string($conn, $hash);
                mysqli_query($conn, "UPDATE utenti SET password = '$hash_safe' WHERE idutente = $id");
                $messaggio = 'Dati aggiornati. Nuova password: <strong>' . $nuova_psw . '</strong>';
            } else {
                $messaggio = 'Dati aggiornati con successo.';
            }
            $tipo_msg = 'successo';
            $res    = mysqli_query($conn, "SELECT * FROM utenti WHERE idutente = $id");
            $utente = mysqli_fetch_assoc($res);
        } else {
            $messaggio = 'Errore: ' . mysqli_error($conn);
            $tipo_msg  = 'errore';
        }
    }
}

mysqli_close($conn);
?>

<div class="main-content">
    <div class="card">
        <h2>✏️ Modifica Utente</h2>

        <?php if ($messaggio): ?>
            <p class="msg msg-<?= $tipo_msg ?>"><?= $messaggio ?></p>
        <?php endif; ?>

        <p style="margin-bottom:1rem;color:var(--testo-light);font-size:0.9rem;">
            Stai modificando: <strong><?= $utente['cognome'] . ' ' . $utente['nome'] ?></strong>
            — <?= $utente['chi'] ?>
        </p>

        <form method="post" action="<?= $_SERVER['PHP_SELF'] ?>?id=<?= $id ?>">
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required value="<?= $utente['email'] ?>">
            </div>
            <div class="form-group">
                <label for="stato">Stato</label>
                <select id="stato" name="stato">
                    <option value="attivo"    <?= $utente['stato']==='attivo'    ? 'selected' : '' ?>>Attivo</option>
                    <option value="diplomato" <?= $utente['stato']==='diplomato' ? 'selected' : '' ?>>Diplomato</option>
                </select>
            </div>
            <div class="form-group">
                <label for="nuova_password">Nuova password (lascia vuoto per non cambiarla)</label>
                <input type="text" id="nuova_password" name="nuova_password" placeholder="es. NuovaPsw2026">
            </div>
            <div class="form-actions">
                <button type="submit" name="salva" class="btn btn-primario">Salva modifiche</button>
                <a href="visualizza.php" class="btn btn-secondario">Annulla</a>
            </div>
        </form>
    </div>
</div>
</body>
</html>
