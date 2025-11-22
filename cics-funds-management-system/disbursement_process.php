<?php
require_once 'config.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $expense_description = $conn->real_escape_string($_POST['expense_description']);
    $amount = floatval($_POST['amount']);
    $date = $conn->real_escape_string($_POST['date']);
    $recorded_by = $_SESSION['user_id'];

    $sql = "INSERT INTO disbursements (expense_description, amount, date, recorded_by) 
            VALUES ('$expense_description', $amount, '$date', $recorded_by)";

    if ($conn->query($sql)) {
        $_SESSION['success'] = 'Disbursement successfully recorded. Balance updated.';
    } else {
        $_SESSION['error'] = 'Error recording disbursement: ' . $conn->error;
    }
    
    header('Location: disbursements.php');
    exit();
}
?>