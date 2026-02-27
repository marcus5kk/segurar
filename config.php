<?php
$host = "localhost";
$db_name = "plano814_painel";
$username = "plano814_painel";
$password = "TG962900$";

try {
    $conn = new PDO("mysql:host={$host};dbname={$db_name}", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $exception) {
    echo "Erro na conexão: " . $exception->getMessage();
}
?>