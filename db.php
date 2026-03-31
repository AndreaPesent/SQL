<?php
$conn = new mysqli("localhost", "root", "", "TabellaUtenti");

if ($conn->connect_error) {
    die("Errore connessione: " . $conn->connect_error);
}
?>