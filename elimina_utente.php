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

$check = mysqli_query($conn, "SELECT chi FROM utenti WHERE idutente = $id");
if ($check && mysqli_num_rows($check) > 0) {
    $utente = mysqli_fetch_assoc($check);
    if ($utente['chi'] === 'amministratore') {
        mysqli_close($conn);
        header("Location: visualizza.php");
        exit();
    }
}

$query = "UPDATE utenti SET stato = 'diplomato' WHERE idutente = $id";
mysqli_query($conn, $query);

mysqli_close($conn);
header("Location: visualizza.php");
exit();
