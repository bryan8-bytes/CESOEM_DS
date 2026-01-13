<?php
require_once '../config/db.php';
$db = new DB();
$conn = $db->connect();

$id = $_GET['id'];
$stmt = $conn->prepare("DELETE FROM testimonios WHERE id = ?");
$stmt->execute([$id]);

header('Location: listar.php');
