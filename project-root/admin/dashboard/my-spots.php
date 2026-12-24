<?php
include 'includes/db_connection.php';
$current_page = 'my-spots.php';

// Get current owner ID
// Session is started in db_connection.php
$owner_id = $_SESSION['owner_id'];

// Handle Spot Actions (Disable/Enable)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && isset($_POST['spot_id']) && isset($_POST['table'])) {
    $spot_id = intval($_POST['spot_id']);
    $table = $conn->real_escape_string($_POST['table']);
    $action = $_POST['action'];
    $new_status = '';

    // Validate table name to prevent SQL injection
    $allowed_tables = ['turfs', 'halls', 'gaming_zones', 'libraries'];
    if (in_array($table, $allowed_tables)) {
        if ($action == 'disable') {
            $new_status = 'Inactive';
        } elseif ($action == 'enable') {
            $new_status = 'Active';
        }

        if ($new_status) {
            $update_sql = "UPDATE $table SET status = '$new_status' WHERE id = $spot_id AND owner_id = $owner_id";
            $conn->query($update_sql);
        }
    }
}

$spots = [];

// Helper function to fetch spots
function fetchSpots($conn, $table, $nameCol, $type, $owner_id)
{
    $fetched_spots = [];
    // Handle price column name difference
    $priceCol = ($table == 'halls') ? 'price' : 'price_per_hour';

    // Fetch real status
    $sql = "SELECT id, $nameCol as name, location as location, $priceCol as price, status FROM $table WHERE owner_id = $owner_id";

    $result = $conn->query($sql);
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $row['type'] = $type;
            $row['table'] = $table; // Store table name for actions
            // Add random rating for demo purposes since it's not in DB yet
            $row['rating'] = number_format(4.0 + (rand(0, 10) / 10), 1);
            $row['reviews'] = rand(10, 200);
            $fetched_spots[] = $row;
        }
    }
    return $fetched_spots;
}

// Fetch from all tables
$spots = array_merge($spots, fetchSpots($conn, 'turfs', 'turf_name', 'Turf', $owner_id));
$spots = array_merge($spots, fetchSpots($conn, 'halls', 'hall_name', 'Hall', $owner_id));
$spots = array_merge($spots, fetchSpots($conn, 'gaming_zones', 'zone_name', 'Gaming Zone', $owner_id));
$spots = array_merge($spots, fetchSpots($conn, 'libraries', 'library_name', 'Library', $owner_id));
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SpotOnJalgaon - My Spots</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        /* Page specific styles */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .page-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: #1e293b;
        }

        .btn-add {
            background-color: #10b981;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 500;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
            text-decoration: none;
        }

        .btn-add:hover {
            background-color: #059669;
            transform: translateY(-2px);
        }

        .spots-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 25px;
        }

        .spot-card {
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            overflow: hidden;
            transition: all 0.3s;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            background: #fff;
        }

        .spot-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 15px rgba(0, 0, 0, 0.1);
        }

        .spot-image {
            height: 180px;
            background-color: #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #94a3b8;
            position: relative;
            overflow: hidden;
        }

        .spot-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .spot-image .placeholder {
            font-size: 3rem;
        }

        .spot-status {
            position: absolute;
            top: 10px;
            right: 10px;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
        }

        .status-active {
            background-color: #d1fae5;
            color: #065f46;
        }

        .status-inactive {
            background-color: #fef3c7;
            color: #92400e;
        }

        .spot-details {
            padding: 20px;
        }

        .spot-name {
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 8px;
            color: #1e293b;
        }

        .spot-info {
            display: flex;
            flex-direction: column;
            gap: 8px;
            margin-bottom: 15px;
        }

        .spot-info-item {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #64748b;
            font-size: 0.9rem;
        }

        .spot-info-item i {
            width: 16px;
            color: #94a3b8;
        }

        .spot-price {
            font-size: 1.1rem;
            font-weight: 600;
            color: #10b981;
            margin-bottom: 15px;
        }

        .spot-actions {
            display: flex;
            gap: 10px;
        }

        .btn-action {
            flex: 1;
            padding: 8px 12px;
            border-radius: 6px;
            border: none;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
        }

        .btn-edit {
            background-color: #3b82f6;
            color: white;
        }

        .btn-view {
            background-color: #e2e8f0;
            color: #475569;
        }

        .btn-disable {
            background-color: #fef3c7;
            color: #92400e;
        }

        .btn-enable {
            background-color: #d1fae5;
            color: #065f46;
        }

        .btn-action:hover {
            opacity: 0.9;
            transform: translateY(-2px);
        }

        @media (max-width: 768px) {
            .page-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }

            .spots-grid {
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
                <div class="page-header">
                    <h3 class="page-title">Manage Your Spots</h3>
                    <a href="add-new-spot.php" class="btn-add">
                        <i class="fas fa-plus"></i>
                        Add New Spot
                    </a>
                </div>

                <div class="spots-grid">
                    <?php if (empty($spots)): ?>
                        <div style="grid-column: 1/-1; text-align: center; padding: 40px; color: #64748b;">
                            <i class="fas fa-map-marker-alt"
                                style="font-size: 3rem; margin-bottom: 15px; color: #cbd5e1;"></i>
                            <p>No spots found. Click "Add New Spot" to get started!</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($spots as $spot): ?>
                            <div class="spot-card">
                                <div class="spot-image">
                                    <div class="placeholder">
                                        <?php
                                        $icon = 'fa-map-marker-alt';
                                        if ($spot['type'] == 'Turf')
                                            $icon = 'fa-futbol';
                                        elseif ($spot['type'] == 'Hall')
                                            $icon = 'fa-building';
                                        elseif ($spot['type'] == 'Gaming Zone')
                                            $icon = 'fa-gamepad';
                                        elseif ($spot['type'] == 'Library')
                                            $icon = 'fa-book';
                                        ?>
                                        <i class="fas <?= $icon ?>"></i>
                                    </div>
                                    <span
                                        class="spot-status <?= $spot['status'] == 'Active' ? 'status-active' : 'status-inactive' ?>">
                                        <?= htmlspecialchars($spot['status']) ?>
                                    </span>
                                </div>
                                <div class="spot-details">
                                    <h4 class="spot-name"><?= htmlspecialchars($spot['name']) ?></h4>
                                    <div class="spot-info">
                                        <div class="spot-info-item">
                                            <i class="fas fa-tag"></i>
                                            <span><?= htmlspecialchars($spot['type']) ?></span>
                                        </div>
                                        <div class="spot-info-item">
                                            <i class="fas fa-map-marker-alt"></i>
                                            <span><?= htmlspecialchars($spot['location']) ?></span>
                                        </div>
                                        <div class="spot-info-item">
                                            <i class="fas fa-star"></i>
                                            <span>Rating: <?= $spot['rating'] ?> (<?= $spot['reviews'] ?> reviews)</span>
                                        </div>
                                    </div>
                                    <div class="spot-price">
                                        ₹<?= htmlspecialchars($spot['price']) ?><?= $spot['type'] == 'Hall' ? '' : '/hr' ?>
                                    </div>
                                    <div class="spot-actions">
                                        <button class="btn-action btn-edit" onclick="alert('Edit functionality coming soon!')">
                                            <i class="fas fa-edit"></i> Edit
                                        </button>

                                        <form method="POST" style="flex:1; display:flex;">
                                            <input type="hidden" name="spot_id" value="<?= $spot['id'] ?>">
                                            <input type="hidden" name="table" value="<?= $spot['table'] ?>">
                                            <?php if ($spot['status'] == 'Active'): ?>
                                                <input type="hidden" name="action" value="disable">
                                                <button type="submit" class="btn-action btn-disable"
                                                    onclick="return confirm('Disable this spot?');">
                                                    <i class="fas fa-ban"></i> Disable
                                                </button>
                                            <?php else: ?>
                                                <input type="hidden" name="action" value="enable">
                                                <button type="submit" class="btn-action btn-enable"
                                                    onclick="return confirm('Enable this spot?');">
                                                    <i class="fas fa-check"></i> Enable
                                                </button>
                                            <?php endif; ?>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>
</body>

</html>