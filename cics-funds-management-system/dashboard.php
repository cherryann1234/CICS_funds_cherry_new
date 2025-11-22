<?php
require_once 'config.php';
requireLogin();

// Get total collections
$collections_sql = "SELECT SUM(amount) as total FROM collections";
$collections_result = $conn->query($collections_sql);
$total_collections = $collections_result->fetch_assoc()['total'] ?? 0;

// Get total disbursements
$disbursements_sql = "SELECT SUM(amount) as total FROM disbursements";
$disbursements_result = $conn->query($disbursements_sql);
$total_disbursements = $disbursements_result->fetch_assoc()['total'] ?? 0;

// Calculate balance
$balance = $total_collections - $total_disbursements;

// Get recent transactions
$recent_collections = $conn->query("SELECT * FROM collections ORDER BY date DESC LIMIT 5");
$recent_disbursements = $conn->query("SELECT * FROM disbursements ORDER BY date DESC LIMIT 5");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - CICS Funds Management</title>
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
        .navbar .user-info {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        .navbar a {
            color: white;
            text-decoration: none;
            padding: 8px 15px;
            background: rgba(255,255,255,0.2);
            border-radius: 5px;
            transition: background 0.3s;
        }
        .navbar a:hover {
            background: rgba(255,255,255,0.3);
        }
        .container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .stat-card h3 {
            color: #666;
            font-size: 14px;
            margin-bottom: 10px;
            text-transform: uppercase;
        }
        .stat-card .amount {
            font-size: 32px;
            font-weight: bold;
            color: #333;
        }
        .stat-card.collections .amount {
            color: #4caf50;
        }
        .stat-card.disbursements .amount {
            color: #f44336;
        }
        .stat-card.balance .amount {
            color: #2196f3;
        }
        .menu {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .menu-item {
            background: white;
            padding: 30px;
            border-radius: 10px;
            text-align: center;
            text-decoration: none;
            color: #333;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            transition: transform 0.3s, box-shadow 0.3s;
        }
        .menu-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.15);
        }
        .menu-item .icon {
            font-size: 48px;
            margin-bottom: 10px;
        }
        .menu-item h3 {
            margin-top: 10px;
            color: #667eea;
        }
        .recent {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        .recent h2 {
            margin-bottom: 20px;
            color: #333;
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
    </style>
</head>
<body>
    <div class="navbar">
        <h1>CICS Funds Management System</h1>
        <div class="user-info">
            <span>Welcome, <?php echo htmlspecialchars($_SESSION['full_name']); ?></span>
            <a href="logout.php">Logout</a>
        </div>
    </div>

    <div class="container">
        <?php
        if (isset($_SESSION['success'])) {
            echo '<div class="success">' . htmlspecialchars($_SESSION['success']) . '</div>';
            unset($_SESSION['success']);
        }
        ?>

        <div class="stats">
            <div class="stat-card collections">
                <h3>Total Collections</h3>
                <div class="amount">₱<?php echo number_format($total_collections, 2); ?></div>
            </div>
            <div class="stat-card disbursements">
                <h3>Total Disbursements</h3>
                <div class="amount">₱<?php echo number_format($total_disbursements, 2); ?></div>
            </div>
            <div class="stat-card balance">
                <h3>Current Balance</h3>
                <div class="amount">₱<?php echo number_format($balance, 2); ?></div>
            </div>
        </div>

        <div class="menu">
            <a href="collections.php" class="menu-item">
                <div class="icon">📥</div>
                <h3>Collections</h3>
                <p>Record money collected</p>
            </a>
            <a href="disbursements.php" class="menu-item">
                <div class="icon">📤</div>
                <h3>Disbursements</h3>
                <p>Record money spent</p>
            </a>
            <a href="reports.php" class="menu-item">
                <div class="icon">📊</div>
                <h3>Reports</h3>
                <p>Generate financial reports</p>
            </a>
            <a href="backup.php" class="menu-item">
                <div class="icon">💾</div>
                <h3>Backup</h3>
                <p>Backup system data</p>
            </a>
        </div>

        <div class="recent">
            <h2>Recent Collections</h2>
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Contributor</th>
                        <th>Amount</th>
                        <th>Description</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $recent_collections->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo date('M d, Y', strtotime($row['date'])); ?></td>
                        <td><?php echo htmlspecialchars($row['contributor_name']); ?></td>
                        <td>₱<?php echo number_format($row['amount'], 2); ?></td>
                        <td><?php echo htmlspecialchars($row['description']); ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <div class="recent">
            <h2>Recent Disbursements</h2>
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Description</th>
                        <th>Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $recent_disbursements->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo date('M d, Y', strtotime($row['date'])); ?></td>
                        <td><?php echo htmlspecialchars($row['expense_description']); ?></td>
                        <td>₱<?php echo number_format($row['amount'], 2); ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>