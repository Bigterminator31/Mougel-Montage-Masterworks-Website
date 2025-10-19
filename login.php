<?php
session_start();

// Définir un mot de passe pour accéder à l'administration
$adminPassword = '@Bigterminator3';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['password'] ?? '';

    if ($password === $adminPassword) {
        // Mot de passe correct, démarrer une session
        $_SESSION['logged_in'] = true;
        header('Location: admin.html'); // Rediriger vers la page admin
        exit;
    } else {
        // Mot de passe incorrect
        $error = 'Mot de passe incorrect !';
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion Admin</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .error { color: red; }
    </style>
</head>
<body>
    <h1>Connexion à l'administration</h1>
    <form method="POST" action="login.php">
        <label for="password">Mot de passe :</label><br>
        <input type="password" id="password" name="password" required>
        <button type="submit">Se connecter</button>
    </form>
    <?php if (isset($error)): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
</body>
</html>
