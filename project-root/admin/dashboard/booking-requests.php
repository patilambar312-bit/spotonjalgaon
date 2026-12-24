<?php
include 'includes/db_connection.php';
$current_page = 'booking-requests.php';

// Get current owner ID
$owner_id = $_SESSION['owner_id'];

// Handle Booking Actions (Accept/Reject)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && isset($_POST['booking_id'])) {
    $booking_id = intval($_POST['booking_id']);
    $action = $_POST['action'];
    $new_status = '';

    if ($action == 'accept') {
        $new_status = 'Confirmed';
    } elseif ($action == 'reject') {
        $new_status = 'Rejected';
    }

    if ($new_status) {
        $update_sql = "UPDATE bookings SET status = '$new_status' WHERE booking_id = $booking_id AND owner_id = $owner_id";
        $conn->query($update_sql);
    }
}

// Get current tab status filter
$filter_status = isset($_GET['status']) ? $_GET['status'] : 'Pending';

// Map tab names to DB status values
$db_status_condition = "";
if ($filter_status == 'Pending') {
    $db_status_condition = "AND (status = 'Pending' OR status = 'Requested')";
} elseif ($filter_status == 'Approved') {
    $db_status_condition = "AND status = 'Confirmed'";
} elseif ($filter_status == 'Completed') {
    $db_status_condition = "AND status = 'Completed'";
}

// Fetch bookings based on filter
$sql = "SELECT * FROM bookings WHERE owner_id = $owner_id $db_status_condition ORDER BY booking_date DESC, booking_time DESC";
$result = $conn->query($sql);
$bookings = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $bookings[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SpotOnJalgaon - Bookings Management</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        /* Page specific styles */
        .tabs {
            display: flex;
            border-bottom: 1px solid #e2e8f0;
            margin-bottom: 20px;
        }

        .tab {
            padding: 12px 20px;
            cursor: pointer;
            font-weight: 500;
            color: #64748b;
            border-bottom: 2px solid transparent;
            transition: all 0.3s;
            text-decoration: none;
        }

        .tab:hover {
            color: #3b82f6;
        }

        .tab.active {
            color: #3b82f6;
            border-bottom: 2px solid #3b82f6;
        }

        .table-container {
            overflow-x: auto;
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

        .status-paid {
            background-color: #d1fae5;
            color: #065f46;
        }

        .status-pending {
            background-color: #fef3c7;
            color: #92400e;
        }

        .status-rejected {
            background-color: #fee2e2;
            color: #991b1b;
        }

        .action-buttons {
            display: flex;
            gap: 10px;
        }

        .btn-action {
            padding: 8px 15px;
            border-radius: 6px;
            border: none;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-accept {
            background-color: #10b981;
            color: white;
        }

        .btn-reject {
            background-color: #ef4444;
            color: white;
        }

        .btn-action:hover {
            opacity: 0.9;
            transform: translateY(-2px);
        }

        @media (max-width: 768px) {
            .tabs {
                overflow-x: auto;
                white-space: nowrap;
            }

            .tab {
                padding: 10px 15px;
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
                <div class="tabs">
                    <a href="?status=Pending" class="tab <?= $filter_status == 'Pending' ? 'active' : '' ?>">Pending</a>
                    <a href="?status=Approved"
                        class="tab <?= $filter_status == 'Approved' ? 'active' : '' ?>">Approved</a>
                    <a href="?status=Completed"
                        class="tab <?= $filter_status == 'Completed' ? 'active' : '' ?>">Completed</a>
                </div>

                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Customer Name</th>
                                <th>Spot Name</th>
                                <th>Date</th>
                                <th>Time</th>
                                <th>Status</th>
                                <?php if ($filter_status == 'Pending'): ?>
                                    <th>Actions</th>
                                <?php endif; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($bookings)): ?>
                                <tr>
                                    <td colspan="<?= $filter_status == 'Pending' ? 6 : 5 ?>"
                                        style="text-align: center; padding: 30px; color: #64748b;">
                                        No <?= strtolower($filter_status) ?> bookings found.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($bookings as $booking): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($booking['customer_name']) ?></td>
                                        <td><?= htmlspecialchars($booking['spot_type']) ?> (ID: <?= $booking['spot_id'] ?>)</td>
                                        <td><?= date('M d, Y', strtotime($booking['booking_date'])) ?></td>
                                        <td><?= date('h:i A', strtotime($booking['booking_time'])) ?></td>
                                        <td>
                                            <span class="status-badge 
                                                <?php
                                                if ($booking['status'] == 'Confirmed')
                                                    echo 'status-paid';
                                                elseif ($booking['status'] == 'Rejected')
                                                    echo 'status-rejected';
                                                else
                                                    echo 'status-pending';
                                                ?>">
                                                <?= htmlspecialchars($booking['status']) ?>
                                            </span>
                                        </td>
                                        <?php if ($filter_status == 'Pending'): ?>
                                            <td>
                                                <div class="action-buttons">
                                                    <form method="POST" style="display:inline;">
                                                        <input type="hidden" name="booking_id"
                                                            value="<?= $booking['booking_id'] ?>">
                                                        <input type="hidden" name="action" value="accept">
                                                        <button type="submit" class="btn-action btn-accept">Accept</button>
                                                    </form>
                                                    <form method="POST" style="display:inline;">
                                                        <input type="hidden" name="booking_id"
                                                            value="<?= $booking['booking_id'] ?>">
                                                        <input type="hidden" name="action" value="reject">
                                                        <button type="submit" class="btn-action btn-reject"
                                                            onclick="return confirm('Are you sure you want to reject this booking?');">Reject</button>
                                                    </form>
                                                </div>
                                            </td>
                                        <?php endif; ?>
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