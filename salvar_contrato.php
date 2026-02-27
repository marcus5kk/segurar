<?php
session_start();
require_once 'config.php';

if(!isset($_SESSION['usuario_id'])){
    header("Location: index.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $numero = $_POST['numero'];
    $data = $_POST['data'];
    $valor = $_POST['valor'];
    $parcelas = $_POST['parcelas'];
    $plano = $_POST['plano'];

    $stmt = $conn->prepare("INSERT INTO contratos_pf (numero, data_contrato, valor, parcelas, plano) VALUES (:numero, :data, :valor, :parcelas, :plano)");
    
    $stmt->bindParam(':numero', $numero);
    $stmt->bindParam(':data', $data);
    $stmt->bindParam(':valor', $valor);
    $stmt->bindParam(':parcelas', $parcelas);
    $stmt->bindParam(':plano', $plano);

    if($stmt->execute()) {
        header("Location: contratos.php?sucesso=1");
    } else {
        header("Location: contratos.php?erro=1");
    }
    exit;
}
?>