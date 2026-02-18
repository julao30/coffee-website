<?php
session_start();
require 'db.php';

$komunikat = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = $_POST['login'] ?? '';
    $haslo = $_POST['haslo'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM users WHERE login = ?");
    $stmt->execute([$login]);
    $user = $stmt->fetch();

    if ($user && password_verify($haslo, $user['password'])) {
        $_SESSION['user'] = $user['login'];
        header('Location: index.php?page=home');
        exit;
    } else {
        $komunikat = 'Niepoprawny login lub hasło.';
    }
}
?>

<div class="container py-5">
    <h2>Logowanie</h2>

    <form method="POST" class="bg-secondary p-4 rounded">
        <label>Login:</label>
        <input type="text" name="login" class="form-control mb-3" required>

        <label>Hasło:</label>
        <input type="password" name="haslo" class="form-control mb-3" required>

        <button type="submit" class="btn btn-light">Zaloguj</button>
    </form>

    <p class="text-warning mt-3"><?= $komunikat ?></p>
</div>