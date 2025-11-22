<?php
require_once 'config.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'backup') {
    $password = $_POST['password'];
    $user_id = $_SESSION['user_id'];
    
    // Verify password
    $user_sql = "SELECT password FROM users WHERE id = $user_id";
    $user_result = $conn->query($user_sql);
    $user = $user_result->fetch_assoc();
    
    if (!password_verify($password, $user['password'])) {
        $_SESSION['error'] = 'Invalid password. Backup cancelled.';
        header('Location: backup.php');
        exit();
    }
    
    // Create backup
    $backup_file = 'cics_backup_' . date('Y-m-d_H-i-s') . '.sql';
    $backup_path = 'backups/';
    
    // Create backups directory if it doesn't exist
    if (!file_exists($backup_path)) {
        mkdir($backup_path, 0777, true);
    }
    
    // Database backup command
    $command = "mysqldump --user=" . DB_USER . " --password=" . DB_PASS . " --host=" . DB_HOST . " " . DB_NAME . " > " . $backup_path . $backup_file;
    
    // Execute backup
    system($command, $output);
    
    // Record backup in database
    $sql = "INSERT INTO backups (backup_file, performed_by) VALUES ('$backup_file', $user_id)";
    
    if ($conn->query($sql)) {
        $_SESSION['success'] = 'Backup completed successfully. File saved as: ' . $backup_file;
    } else {
        $_SESSION['error'] = 'Backup created but failed to record in database.';
    }
    
    header('Location: backup.php');
    exit();
}
?>