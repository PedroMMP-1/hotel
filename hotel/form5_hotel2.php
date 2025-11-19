<?php
session_start();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reserva</title>
    <link rel="stylesheet" href="style2.css">
</head>
<body>
    <div class="container">
        <h2>Reserva</h2>

        <p><strong>Nome:</strong> <?= htmlspecialchars($_SESSION["nome"] ?? "") ?></p>
        <p><strong>Pessoas:</strong> <?= htmlspecialchars($_SESSION["pessoas"] ?? "") ?></p>
        <p><strong>Quartos:</strong> <?= htmlspecialchars($_SESSION["tipo"] ?? "") ?></p>
        <p><strong>Dias:</strong> <?= htmlspecialchars($_SESSION["dias"] ?? "") ?></p>
        <p><strong>Data:</strong> <?= htmlspecialchars($_SESSION["data"] ?? "") ?></p>

        <a href="form5_hotel1.php">Voltar</a>
    </div>
</body>
</html>
