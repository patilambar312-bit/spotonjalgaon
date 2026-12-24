<?php
include 'includes/db_connection.php';
$current_page = 'earnings-payments.php';

$owner_id = $_SESSION['owner_id'];
$month_earnings = 0;
$pending_earnings = 0;
$total_earnings = 0;
$current_month = date('Y-m');

// 1. Fetch all spots and their prices to create a lookup
$spot_prices = [];
$tables = ['turfs', 'halls', 'gaming_zones', 'libraries'];

foreach ($tables as $table) {
    $priceCol = ($table == 'halls') ? 'price' : 'price_per_hour';

    // Use table name as key because bookings table stores 'turfs', 'halls', etc. in spot_type column
    $typeKey = $table;

    $sql = "SELECT id, $priceCol as price FROM $table WHERE owner_id = $owner_id";
    $result = $conn->query($sql);
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $spot_prices[$typeKey][$row['id']] = $row['price'];
        }
    }
}

// 2. Fetch Bookings for Earnings Calculation
$earnings_history = [];
$today_date = date('Y-m-d');

// Fetch only Confirmed bookings
$sql = "SELECT * FROM bookings WHERE owner_id = $owner_id AND status = 'Confirmed' ORDER BY booking_date DESC";
$result = $conn->query($sql);

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $spot_type = $row['spot_type'];
        $spot_id = $row['spot_id'];
        $booking_date = $row['booking_date'];

        // Get price from lookup
        $amount = isset($spot_prices[$spot_type][$spot_id]) ? $spot_prices[$spot_type][$spot_id] : 0;

        // If the booking date has passed or is today, it's considered completed/earned
        if ($booking_date <= $today_date) {
            // Released/Completed Earnings
            $total_earnings += $amount;
            if (date('Y-m', strtotime($booking_date)) == $current_month) {
                $month_earnings += $amount;
            }
            $row['payment_status'] = 'Released';
        } else {
            // Pending Earnings (Confirmed but in the future)
            $pending_earnings += $amount;
            $row['payment_status'] = 'Pending';
        }

        // Add to history list
        $row['amount'] = $amount;
        $earnings_history[] = $row;
    }
}

$available_withdrawal = $total_earnings; // Assuming all completed are available
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SpotOnJalgaon - Earnings & Payments</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        /* Page specific styles from static HTML */
        .summary-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .summary-card {
            background: linear-gradient(135deg, #3b82f6, #1e40af);
            color: white;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s;
        }

        .summary-card:hover {
            transform: translateY(-5px);
        }

        .summary-card:nth-child(2) {
            background: linear-gradient(135deg, #10b981, #047857);
        }

        .summary-card:nth-child(3) {
            background: linear-gradient(135deg, #f59e0b, #d97706);
        }

        .card-title {
            font-size: 0.9rem;
            opacity: 0.9;
            margin-bottom: 10px;
        }

        .card-value {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .card-change {
            font-size: 0.85rem;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .positive {
            color: #86efac;
        }

        .negative {
            color: #fca5a5;
        }

        .table-container {
            overflow-x: auto;
            margin-bottom: 25px;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            padding: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }

        th {
            font-weight: 600;
            color: #475569;
            background-color: #f8fafc;
        }

        .status-badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
        }

        .status-released {
            background-color: #d1fae5;
            color: #065f46;
        }

        .status-pending {
            background-color: #fef3c7;
            color: #92400e;
        }

        .status-processing {
            background-color: #dbeafe;
            color: #1e40af;
        }

        @media (max-width: 768px) {
            .summary-cards {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
    <div class="app">
        <?php include 'includes/header.php'; ?>
        <?php include 'includes/sidebar.php'; ?>

        <main class="main-content">
            <div class="content-area">
                <!-- Summary Cards -->
                <div class="summary-cards">
                    <div class="summary-card">
                        <div class="card-title">This Month</div>
                        <div class="card-value">₹<?= number_format($month_earnings) ?></div>
                        <div class="card-change positive">
                            <i class="fas fa-arrow-up"></i>
                            <span>Based on completed bookings</span>
                        </div>
                    </div>
                    <div class="summary-card">
                        <div class="card-title">Total Earnings</div>
                        <div class="card-value">₹<?= number_format($total_earnings) ?></div>
                        <div class="card-change positive">
                            <i class="fas fa-arrow-up"></i>
                            <span>Lifetime earnings</span>
                        </div>
                    </div>
                    <div class="summary-card">
                        <div class="card-title">Pending Payments</div>
                        <div class="card-value">₹<?= number_format($pending_earnings) ?></div>
                        <div class="card-change positive">
                            <i class="fas fa-clock"></i>
                            <span>Awaiting completion</span>
                        </div>
                    </div>
                </div>

                <!-- Payment History Table -->
                <h3 style="margin-bottom: 15px; color: #1e293b;">Payment History</h3>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Booking ID</th>
                                <th>Spot</th>
                                <th>Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($earnings_history)): ?>
                                <tr>
                                    <td colspan="4" style="text-align: center; padding: 30px; color: #64748b;">
                                        No payment history found.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($earnings_history as $payment): ?>
                                    <tr>
                                        <td><?= date('d M Y', strtotime($payment['booking_date'])) ?></td>
                                        <td>#BK<?= str_pad($payment['booking_id'], 4, '0', STR_PAD_LEFT) ?></td>
                                        <td><?= htmlspecialchars(ucwords(str_replace('_', ' ', $payment['spot_type']))) ?></td>
                                        <td>₹<?= number_format($payment['amount']) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</body>

</html>