<?php
require_once 'config.php';
requireLogin();

// Get all backups
$backups = $conn->query("SELECT b.*, u.full_name as performed_by_name FROM backups b LEFT JOIN users u ON b.performed_by = u.id ORDER BY b.backup_date DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Backup - CICS Funds Management</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f5f5;
        }
        .navbar {
            background: #667eea;
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .navbar h1 {
            font-size: 24px;
        }
        .navbar a {
            color: white;
            text-decoration: none;
            padding: 8px 15px;
            background: rgba(255,255,255,0.2);
            border-radius: 5px;
        }
        .navbar a:hover {
            background: rgba(255,255,255,0.3);
        }
        .container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }
        .card {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            color: #333;
            font-weight: 500;
        }
        input[type="password"] {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
        }
        .btn {
            padding: 12px 24px;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
        .btn:hover {
            background: #5568d3;
        }
        .btn-danger {
            background: #f44336;
        }
        .btn-danger:hover {
            background: #da190b;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        th {
            background: #f9f9f9;
            font-weight: 600;
            color: #666;
        }
        .success {
            background: #efe;
            color: #2d7a2d;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .error {
            background: #fee;
            color: #c33;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .warning {
            background: #fff3cd;
            color: #856404;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h1>System Backup</h1>
        <a href="dashboard.php">← Back to Dashboard</a>
    </div>

    <div class="container">
        <?php
        if (isset($_SESSION['success'])) {
            echo '<div class="success">' . htmlspecialchars($_SESSION['success']) . '</div>';
            unset($_SESSION['success']);
        }
        if (isset($_SESSION['error'])) {
            echo '<div class="error">' . htmlspecialchars($_SESSION['error']) . '</div>';
            unset($_SESSION['error']);
        }
        ?>

        <div class="card">
            <h2>Create Database Backup</h2>
            <div class="warning">
                <strong>Important:</strong> Creating a backup will save all your financial data. Please confirm your password to proceed.
            </div>
            <form method="POST" action="backup_process.php" onsubmit="return confirm('Are you sure you want to create a backup?');">
                <div class="form-group">
                    <label>Confirm Your Password *</label>
                    <input type="password" name="password" required>
                </div>
                <button type="submit" name="action" value="backup" class="btn">Create Backup</button>
            </form>
        </div>

        <div class="card">
            <h2>Backup History</h2>
            <table>
                <thead>
                    <tr>
                        <th>Backup Date</th>
                        <th>File Name</th>
                        <th>Performed By</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($backups->num_rows > 0): ?>
                        <?php while ($row = $backups->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo date('M d, Y - h:i A', strtotime($row['backup_date'])); ?></td>
                            <td><?php echo htmlspecialchars($row['backup_file']); ?></td>
                            <td><?php echo htmlspecialchars($row['performed_by_name']); ?></td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="3" style="text-align: center; color: #999;">No backups created yet</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>