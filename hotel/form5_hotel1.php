<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $_SESSION["nome"] = $_POST["nome"] ?? "";
    $_SESSION["pessoas"] = $_POST["pessoas"] ?? "";
    $_SESSION["tipo"] = $_POST["tipo"] ?? "";
    $_SESSION["dias"] = $_POST["dias"] ?? "";
    $_SESSION["data"] = $_POST["data"] ?? "";

    header("Location: form5_hotel2.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Reserva de Hotel</title>
</head>
<body>


<div class="fundo"></div>


<div class="topo"> 
    <h2>Reserva de Hotel</h2>
</div>


<div class="corpo">
    <form action="#" method="post">

        <div class="campo">
            <label>Nome:</label>
            <input type="text" name="nome" placeholder="Digite seu nome" required>
        </div>

        <div class="campo">
            <label>Pessoas:</label>
            <input type="number" name="pessoas" placeholder="Número de pessoas" required>
        </div>

        <div class="campo">
            <label>Tipo de quarto:</label>
            <select name="tipo">
                <option value="Standard">Standard - R$100,00</option>
                <option value="Luxo">Luxo - R$200,00</option>
                <option value="Master">Master - R$300,00</option>
            </select>
        </div>

        <div class="campo">
            <label>Dias:</label>
            <input type="number" name="dias" placeholder="Quantos dias?" required>
        </div>

        <div class="campo">
            <label>Data:</label>
            <input type="date" name="data" required>
        </div>

        <button type="submit">Enviar</button>
    </form>
</div>

</body>
</html>
