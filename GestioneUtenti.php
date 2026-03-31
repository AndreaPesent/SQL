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
    $new = trim($_POST['new_username']);
    $newPass = trim($_POST['new_password']);
    if ($new === "") 
    {
        $msg = "Username non valido.";
    } 
    else 
    {
        if ($old !== $new) {
            $conn->query("DELETE FROM utenti WHERE username='$old'");
        }
        if ($newPass !== "") 
        {
            $conn->query("INSERT INTO utenti (username, password) VALUES ('$new', '$newPass')");
        } 
        else 
        {
            $res = $conn->query("SELECT password FROM utenti WHERE username='$old'");
            $row = $res->fetch_assoc();
            $pass = $row['password'];
            $conn->query("INSERT INTO utenti (username, password) VALUES ('$new', '$pass')");
        }
        $msg = "Utente aggiornato.";
    }
}
$users = $conn->query("SELECT * FROM utenti");
?>
<!DOCTYPE html>
<html lang="it">
<head><meta charset="UTF-8"><title>Gestione Utenti</title></head>
<body>
<h1>Gestione Utenti</h1>
<p>Benvenuto, <b><?= htmlspecialchars($_SESSION['username']) ?></b> | 
<a href="?logout=1">Logout</a></p>
<p><b><?= htmlspecialchars($msg) ?></b></p>
<?php if ($users->num_rows == 0): ?>
<p>Nessun utente registrato.</p>
<?php else: ?>
<table border="1" cellpadding="5">
<tr><th>Username</th><th>Nuova Password</th><th>Azioni</th></tr>

<?php while ($row = $users->fetch_assoc()): ?>
<tr>
<form method="post">
    <input type="hidden" name="old_username" value="<?= htmlspecialchars($row['username']) ?>">
    <td><input type="text" name="new_username" value="<?= htmlspecialchars($row['username']) ?>" required></td>
    <td><input type="password" name="new_password"></td>
    <td>
        <input type="submit" value="Modifica">
        <a href="?del=<?= urlencode($row['username']) ?>" onclick="return confirm('Eliminare questo utente?')">Elimina</a>
    </td>
</form>
</tr>
<?php endwhile; ?>
</table>
<?php endif; ?>
<p><a href="Registrazione.php">Aggiungi nuovo utente</a></p>
</body>
</html>