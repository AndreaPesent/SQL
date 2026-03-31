<?php
session_start();
include "db.php";
if (!isset($_SESSION['username'])) 
{
    header("Location: LoginApp.php");
    exit();
}
$msg = "";
if (isset($_GET['logout'])) 
{
    session_destroy();
    header("Location: LoginApp.php");
    exit();
}
if (isset($_GET['del'])) 
{
    $del = $_GET['del'];
    $conn->query("DELETE FROM utenti WHERE username='$del'");
    $msg = "Utente eliminato.";
}
if ($_SERVER["REQUEST_METHOD"] == "POST") 
{
    $old = $_POST['old_username'];
    $newPass = trim($_POST['new_password']);

    if ($newPass === "") {
        $msg = "Inserisci una nuova password.";
    } else {
        $conn->query("UPDATE utenti SET password='$newPass' WHERE username='$old'");
        $msg = "Password aggiornata.";
    }
}
$users = $conn->query("SELECT * FROM utenti");
?>
<!DOCTYPE html>
<html lang="it">
<head><meta charset="UTF-8"><title>Gestione Utenti</title></head>
<body>
<h1>Gestione Utenti</h1>
<p>Ciao, <b><?= htmlspecialchars($_SESSION['username']) ?></b> |
<a href="?logout=1">Logout</a></p>

<?php if ($msg): ?><p><b><?= htmlspecialchars($msg) ?></b></p><?php endif; ?>

<h2>Utenti registrati</h2>

<?php if ($users->num_rows == 0): ?>
<p>Nessun utente registrato.</p>
<?php else: ?>
    <?php while ($row = $users->fetch_assoc()): ?>
        <form method="post" style="margin-bottom:10px;">
            <b><?= htmlspecialchars($row['username']) ?></b><br>
            Nuova password:
            <input type="password" name="new_password">
            <input type="hidden" name="old_username" value="<?= htmlspecialchars($row['username']) ?>">
            <input type="submit" value="Aggiorna">
            <a href="?del=<?= urlencode($row['username']) ?>" onclick="return confirm('Eliminare questo utente?')">Elimina</a>
        </form>
    <?php endwhile; ?>
<?php endif; ?>

<p><a href="Registrazione.php">Aggiungi nuovo utente</a></p>
</body>
</html>