<?php
require_once 'config.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $contributor_name = $conn->real_escape_string($_POST['contributor_name']);
    $amount = floatval($_POST['amount']);
    $date = $conn->real_escape_string($_POST['date']);
    $description = $conn->real_escape_string($_POST['description']);
    $recorded_by = $_SESSION['user_id'];

    $sql = "INSERT INTO collections (contributor_name, amount, date, description, recorded_by) 
            VALUES ('$contributor_name', $amount, '$date', '$description', $recorded_by)";

    if ($conn->query($sql)) {
        $_SESSION['success'] = 'Collection successfully added. Total funds updated.';
    } else {
        $_SESSION['error'] = 'Error adding collection: ' . $conn->error;
    }
    
    header('Location: collections.php');
    exit();
}
?>
