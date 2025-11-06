<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: index.php');
    exit;
}

require_once 'config.php';

// Get employee ID from URL
 $id = isset($_GET['id']) ? $_GET['id'] : '';

if (empty($id)) {
    header('Location: pegawai.php');
    exit;
}

// Delete employee
 $stmt = $pdo->prepare("DELETE FROM pegawai WHERE id = ?");
 $stmt->execute([$id]);

header('Location: pegawai.php');
exit;
?>