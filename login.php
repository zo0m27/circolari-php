<?php
session_start();
include("connessione.php");

if (isset($_SESSION['idutente'])) {
    header("Location: homepage.php");
    exit();
}

if (!isset($_POST['email'])) {
    header("Location: index.php");
    exit();
}

$email    = mysqli_real_escape_string($conn, trim($_POST['email']));
$password = $_POST['password'];

$query = "SELECT * FROM utenti WHERE email = '$email' AND stato = 'attivo'";
$ris   = mysqli_query($conn, $query);

if ($ris && mysqli_num_rows($ris) > 0) {
    $riga = mysqli_fetch_assoc($ris);
    if (password_verify($password, $riga['password'])) {
        $_SESSION['idutente'] = $riga['idutente'];
        $_SESSION['cognome']  = $riga['cognome'];
        $_SESSION['nome']     = $riga['nome'];
        $_SESSION['email']    = $riga['email'];
        $_SESSION['chi']      = $riga['chi'];
        mysqli_close($conn);
        header("Location: homepage.php");
        exit();
    }
}

mysqli_close($conn);
header("Location: index.php?errore=1");
exit();
