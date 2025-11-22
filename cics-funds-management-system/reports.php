<?php
require_once 'config.php';
requireLogin();

// Default date range
$start_date = isset($_GET['start_date']) ? $_GET['start_date'] : date('Y-m-01');
$end_date = isset($_GET['end_date']) ? $_GET['end_date'] : date('Y-m-d');
$report_type = isset($_GET['report_type']) ? $_GET['report_type'] : 'summary';

// Get collections in date range
$collections_sql = "SELECT * FROM collections WHERE date BETWEEN '$start_date' AND '$end_date' ORDER BY date ASC";
$collections = $conn->query($collections_sql);
$total_collections = 0;
$collections_data = [];
while ($row = $collections->fetch_assoc()) {
    $collections_data[] = $row;
    $total_collections += $row['amount'];
}

// Get disbursements in date range
$disbursements_sql = "SELECT * FROM disbursements WHERE date BETWEEN '$start_date' AND '$end_date' ORDER BY date ASC";
$disbursements = $conn->query($disbursements_sql);
$total_disbursements = 0;
$disbursements_data = [];
while ($row = $disbursements->fetch_assoc()) {
    $disbursements_data[] = $row;
    $total_disbursements += $row['amount'];
}

$balance = $total_collections - $total_disbursements;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Financial Reports - CICS Funds Management</title>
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
        input[type="date"],
        select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
        }
        .filter-form {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr auto;
            gap: 15px;
            align-items: end;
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
        .btn-print {
            background: #4caf50;
        }
        .btn-print:hover {
            background: #45a049;
        }
        .summary {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .summary-card {
            background: #f9f9f9;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
        }
        .summary-card h3 {
            color: #666;
            font-size: 14px;
            margin-bottom: 10px;
            text-transform: uppercase;
        }
        .summary-card .amount {
            font-size: 28px;
            font-weight: bold;
        }
        .summary-card.collections .amount {
            color: #4caf50;
        }
        .summary-card.disbursements .amount {
            color: #f44336;
        }
        .summary-card.balance .amount {
            color: #2196f3;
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
        @media print {
            .navbar, .filter-form, .btn {
                display: none;
            }
            body {
                background: white;
            }
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h1>Financial Reports</h1>
        <a href="dashboard.php">← Back to Dashboard</a>
    </div>

    <div class="container">
        <div class="card">
            <h2>Generate Report</h2>
            <form method="GET" class="filter-form">
                <div class="form-group">
                    <label>Start Date</label>
                    <input type="date" name="start_date" value="<?php echo $start_date; ?>" required>
                </div>
                <div class="form-group">
                    <label>End Date</label>
                    <input type="date" name="end_date" value="<?php echo $end_date; ?>" required>
                </div>
                <div class="form-group">
                    <label>Report Type</label>
                    <select name="report_type">
                        <option value="summary" <?php echo $report_type == 'summary' ? 'selected' : ''; ?>>Summary</option>
                        <option value="collections" <?php echo $report_type == 'collections' ? 'selected' : ''; ?>>Collections Only</option>
                        <option value="disbursements" <?php echo $report_type == 'disbursements' ? 'selected' : ''; ?>>Disbursements Only</option>
                    </select>
                </div>
                <div>
                    <button type="submit" class="btn">Generate</button>
                    <button type="button" class="btn btn-print" onclick="window.print()">Print</button>
                </div>
            </form>
        </div>

        <div class="summary">
            <div class="summary-card collections">
                <h3>Total Collections</h3>
                <div class="amount">₱<?php echo number_format($total_collections, 2); ?></div>
            </div>
            <div class="summary-card disbursements">
                <h3>Total Disbursements</h3>
                <div class="amount">₱<?php echo number_format($total_disbursements, 2); ?></div>
            </div>
            <div class="summary-card balance">
                <h3>Net Balance</h3>
                <div class="amount">₱<?php echo number_format($balance, 2); ?></div>
            </div>
        </div>

        <?php if ($report_type == 'collections' || $report_type == 'summary'): ?>
        <div class="card">
            <h2>Collections Report (<?php echo date('M d, Y', strtotime($start_date)); ?> - <?php echo date('M d, Y', strtotime($end_date)); ?>)</h2>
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
                    <?php foreach ($collections_data as $row): ?>
                    <tr>
                        <td><?php echo date('M d, Y', strtotime($row['date'])); ?></td>
                        <td><?php echo htmlspecialchars($row['contributor_name']); ?></td>
                        <td>₱<?php echo number_format($row['amount'], 2); ?></td>
                        <td><?php echo htmlspecialchars($row['description']); ?></td>
                    </tr>
                    <?php endforeach; ?>
                    <tr style="font-weight: bold; background: #f9f9f9;">
                        <td colspan="2">TOTAL COLLECTIONS</td>
                        <td>₱<?php echo number_format($total_collections, 2); ?></td>
                        <td></td>
                    </tr>
                </tbody>
            </table>
        </div>
        <?php endif; ?>

        <?php if ($report_type == 'disbursements' || $report_type == 'summary'): ?>
        <div class="card">
            <h2>Disbursements Report (<?php echo date('M d, Y', strtotime($start_date)); ?> - <?php echo date('M d, Y', strtotime($end_date)); ?>)</h2>
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Description</th>
                        <th>Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($disbursements_data as $row): ?>
                    <tr>
                        <td><?php echo date('M d, Y', strtotime($row['date'])); ?></td>
                        <td><?php echo htmlspecialchars($row['expense_description']); ?></td>
                        <td>₱<?php echo number_format($row['amount'], 2); ?></td>
                    </tr>
                    <?php endforeach; ?>
                    <tr style="font-weight: bold; background: #f9f9f9;">
                        <td colspan="2">TOTAL DISBURSEMENTS</td>
                        <td>₱<?php echo number_format($total_disbursements, 2); ?></td>
                    </tr>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</body>
</html>