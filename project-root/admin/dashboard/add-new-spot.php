<?php
include 'includes/db_connection.php';
$current_page = 'add-new-spot.php';

$success_message = '';
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get owner ID from session
    $owner_id = $_SESSION['owner_id'];
    $owner_name = $_SESSION['owner_name'] ?? 'Unknown Owner'; // Fallback if not set

    // Get form data
    $spot_name = $conn->real_escape_string($_POST['spot_name']);
    $category = $conn->real_escape_string($_POST['category']);
    $location = $conn->real_escape_string($_POST['location']);
    $price = $conn->real_escape_string($_POST['price']);
    $description = $conn->real_escape_string($_POST['description'] ?? '');
    $contact = $conn->real_escape_string($_POST['contact'] ?? '');

    // Basic validation
    if (empty($spot_name) || empty($category) || empty($location) || empty($price)) {
        $error_message = "Please fill in all required fields.";
    } else {
        $sql = "";

        // Determine table and query based on category
        switch ($category) {
            case 'turf':
                $sql = "INSERT INTO turfs (owner_id, turf_name, locationn, price_per_hour, spot_description, owner_name, contact_number) 
                        VALUES ('$owner_id', '$spot_name', '$location', '$price', '$description', '$owner_name', '$contact')";
                break;
            case 'hall':
                $sql = "INSERT INTO halls (owner_id, hall_name, locationn, price, spot_description, owner_name, contact_number) 
                        VALUES ('$owner_id', '$spot_name', '$location', '$price', '$description', '$owner_name', '$contact')";
                break;
            case 'game-zone':
                $sql = "INSERT INTO gaming_zones (owner_id, zone_name, locationn, price_per_hour, spot_description, owner_name, contact_number) 
                        VALUES ('$owner_id', '$spot_name', '$location', '$price', '$description', '$owner_name', '$contact')";
                break;
            case 'library':
                $sql = "INSERT INTO libraries (owner_id, library_name, locationn, price_per_hour, spot_description, owner_name, contact_number) 
                        VALUES ('$owner_id', '$spot_name', '$location', '$price', '$description', '$owner_name', '$contact')";
                break;
            default:
                $error_message = "Invalid category selected.";
                break;
        }

        if (!empty($sql)) {
            if ($conn->query($sql) === TRUE) {
                $success_message = "Spot added successfully!";
            } else {
                $error_message = "Error: " . $sql . "<br>" . $conn->error;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SpotOnJalgaon - Add New Spot</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        /* Page specific styles */
        .form-section {
            margin-bottom: 30px;
            padding-bottom: 25px;
            border-bottom: 1px solid #e2e8f0;
        }

        .form-section:last-of-type {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }

        .section-title {
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 20px;
            color: #1e293b;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .section-title i {
            color: #3b82f6;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #475569;
        }

        .input-group {
            display: flex;
            gap: 10px;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s;
        }

        input:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .btn-map {
            background-color: #f8fafc;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            padding: 0 15px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
            white-space: nowrap;
        }

        .btn-map:hover {
            background-color: #e2e8f0;
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 15px;
            margin-top: 30px;
        }

        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 8px;
        }

        .alert-success {
            background-color: #d1fae5;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }

        .alert-error {
            background-color: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }
    </style>
</head>

<body>
    <div class="app">
        <?php include 'includes/header.php'; ?>
        <?php include 'includes/sidebar.php'; ?>

        <main class="main-content">
            <div class="page-header">
                <h2 class="page-title">Add New Spot</h2>
            </div>

            <div class="content-area">
                <?php if ($success_message): ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i> <?= $success_message ?>
                    </div>
                <?php endif; ?>

                <?php if ($error_message): ?>
                    <div class="alert alert-error">
                        <i class="fas fa-exclamation-circle"></i> <?= $error_message ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="" class="card">
                    <!-- Basic Information -->
                    <div class="form-section">
                        <h3 class="section-title">
                            <i class="fas fa-info-circle"></i>
                            Basic Information
                        </h3>

                        <div class="form-group">
                            <label for="spot-name">Spot Name *</label>
                            <input type="text" id="spot-name" name="spot_name" placeholder="Enter spot name" required>
                        </div>

                        <div class="form-group">
                            <label for="category">Category *</label>
                            <select id="category" name="category" required>
                                <option value="">Select category</option>
                                <option value="turf">Turf / Sports</option>
                                <option value="hall">Event Hall</option>
                                <option value="game-zone">Game Zone</option>
                                <option value="library">Library</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="location">Location *</label>
                            <div class="input-group">
                                <input type="text" id="location" name="location" placeholder="Enter location" required>
                                <button type="button" class="btn-map">
                                    <i class="fas fa-map-marker-alt"></i>
                                    Map
                                </button>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="price">Price per Hour (₹) *</label>
                            <input type="number" id="price" name="price" placeholder="Enter price per hour" required>
                        </div>

                        <div class="form-group">
                            <label for="contact">Contact Number</label>
                            <input type="text" id="contact" name="contact" placeholder="Enter contact number">
                        </div>

                        <div class="form-group">
                            <label for="description">Description</label>
                            <textarea id="description" name="description" rows="4"
                                placeholder="Enter spot description"></textarea>
                        </div>
                    </div>

                    <!-- Form Actions -->
                    <div class="form-actions">
                        <button type="reset" class="btn btn-reset"
                            style="background:#f8fafc; border:1px solid #cbd5e1; color:#475569;">Reset</button>
                        <button type="submit" class="btn btn-primary">Save Spot</button>
                    </div>
                </form>
            </div>
        </main>
    </div>

    <script>
        // Map button functionality
        document.querySelector('.btn-map').addEventListener('click', function () {
            alert('Map integration would open here to select location coordinates.');
        });
    </script>
</body>

</html>