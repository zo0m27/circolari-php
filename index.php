<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Circolari Scolastiche</title>
    <link rel="stylesheet" href="stile.css">
</head>
<body>

<div class="landing-hero">
    <div class="landing-logo">
        <img src="img/logo.svg" width="80" height="80" alt="Logo">
    </div>
    <h1 class="landing-titolo">Circolari Scolastiche</h1>
    <p class="landing-sottotitolo">
        Il portale interno per la pubblicazione e la consultazione delle circolari scolastiche.
        Accedi con le tue credenziali per visualizzare i documenti a te destinati.
    </p>
    <button class="landing-btn" onclick="apriModal()">Accedi al Portale</button>
    <p class="landing-footer">Per registrare nuovi utenti contatta l'amministratore.</p>
</div>

<div class="modal-overlay" id="modalLogin">
    <div class="modal-box">
        <button class="modal-chiudi" onclick="chiudiModal()">&times;</button>
        <h2>
            <img src="img/logo.svg" width="24" height="24" alt="" style="vertical-align:middle;margin-right:6px;">
            Accesso
        </h2>
        <?php
        if (isset($_GET['errore'])) {
            echo '<p class="msg msg-errore">Email o password non corretti, oppure account non attivo.</p>';
        }
        ?>
        <form method="post" action="login.php">
            <div class="form-group">
                <label for="email">Email *</label>
                <input type="email" id="email" name="email" required autofocus placeholder="nome@scuola.it">
            </div>
            <div class="form-group">
                <label for="password">Password *</label>
                <input type="password" id="password" name="password" required placeholder="••••••••">
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primario" style="width:100%">Entra</button>
            </div>
        </form>
    </div>
</div>

<script>
function apriModal() {
    document.getElementById('modalLogin').classList.add('aperto');
}
function chiudiModal() {
    document.getElementById('modalLogin').classList.remove('aperto');
}
document.getElementById('modalLogin').addEventListener('click', function(e) {
    if (e.target === this) chiudiModal();
});
if (window.location.search.indexOf('errore=1') !== -1) {
    apriModal();
}
</script>

</body>
</html>
