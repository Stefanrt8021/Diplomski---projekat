<?php
session_start();
include_once "../config/connection.php";
global $conn;



header('Content-Type: application/json');

if (!isset($_SESSION['user'])) {
    echo json_encode(['status' => 'error', 'message' => 'Niste ulogovani']);
    exit;
}

if (!isset($_POST['adresa_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Nije prosleđen ID adrese']);
    exit;
}

$korisnik_id = $_SESSION['user']->id;
$adresa_id = (int) $_POST['adresa_id'];

// Provera da li adresa pripada korisniku
$sql = "SELECT id FROM adresa WHERE id = :adresa_id AND korisnik_id = :korisnik_id";
$stmt = $conn->prepare($sql);
$stmt->bindParam(':adresa_id', $adresa_id, PDO::PARAM_INT);
$stmt->bindParam(':korisnik_id', $korisnik_id, PDO::PARAM_INT);
$stmt->execute();

if ($stmt->rowCount() !== 1) {
    echo json_encode(['status' => 'error', 'message' => 'Adresa ne postoji ili ne pripada korisniku']);
    exit;
}

try {
    // Resetuj primarnu adresu na 0 za sve korisnikove adrese
    $sqlReset = "UPDATE adresa SET primarna = 0 WHERE korisnik_id = :korisnik_id";
    $stmtReset = $conn->prepare($sqlReset);
    $stmtReset->bindParam(':korisnik_id', $korisnik_id, PDO::PARAM_INT);
    $stmtReset->execute();

    // Postavi novu primarnu adresu
    $sqlUpdate = "UPDATE adresa SET primarna = 1 WHERE id = :adresa_id";
    $stmtUpdate = $conn->prepare($sqlUpdate);
    $stmtUpdate->bindParam(':adresa_id', $adresa_id, PDO::PARAM_INT);
    $stmtUpdate->execute();

    echo json_encode(['status' => 'success', 'message' => 'Primarna adresa uspešno promenjena']);
} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => 'Greška u bazi podataka: ' . $e->getMessage()]);
}