<?php
require 'db.php';

$info = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $imie = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $wiadomosc = $_POST['message'] ?? '';

    if ($imie && $email && $wiadomosc) {
        $stmt = $pdo->prepare("INSERT INTO kontakt (imie, email, wiadomosc) VALUES (?, ?, ?)");
        $stmt->execute([$imie, $email, $wiadomosc]);
        $info = 'Wiadomość została wysłana!';
    } else {
        $info = 'Wypełnij wszystkie pola.';
    }
}
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Kontakt</title>
</head>
<body>

<h2>Formularz kontaktowy</h2>

<form method="POST">
    <label>Imię i nazwisko:</label><br>
    <input type="text" name="name" required><br><br>

    <label>Email:</label><br>
    <input type="email" name="email" required><br><br>

    <label>Wiadomość:</label><br>
    <textarea name="message" rows="5" required></textarea><br><br>

    <button type="submit">Wyślij</button>
</form>

<p><?= $info ?></p>

</body>
</html>
