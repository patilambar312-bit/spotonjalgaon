<?php
include 'includes/db_connection.php';
$current_page = 'profile-settings.php';

// Get current owner ID
$owner_id = $_SESSION['owner_id'];

// Handle Form Submission
$success_msg = "";
$error_msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $conn->real_escape_string($_POST['owner_name']);
    $email = $conn->real_escape_string($_POST['email']);
    // Business name and contact are not in owner_signup table currently, so we won't update them in DB yet.

    $update_sql = "UPDATE owner_signup SET username = '$username', email = '$email' WHERE Id = $owner_id";

    if ($conn->query($update_sql) === TRUE) {
        $success_msg = "Profile updated successfully!";
        // Update session name if changed
        $_SESSION['owner_name'] = $username;
    } else {
        $error_msg = "Error updating profile: " . $conn->error;
    }
}

// Fetch Owner Details
$sql = "SELECT * FROM owner_signup WHERE Id = $owner_id";
$result = $conn->query($sql);
$owner = $result->fetch_assoc();

// Default values if not found (should not happen if logged in)
$owner_name = $owner['username'] ?? 'Owner';
$owner_email = $owner['email'] ?? '';
// Business and contact are placeholders as they are not in DB
$business_name = "SpotOn Owner";
$contact_number = "";

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SpotOnJalgaon - Profile Settings</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        /* Page specific styles */
        .content-area {
            max-width: 700px;
            margin: 0 auto;
        }

        .profile-header {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid #e2e8f0;
        }

        .profile-avatar {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background-color: #3b82f6;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 2rem;
            font-weight: bold;
            position: relative;
            overflow: hidden;
        }

        .profile-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .profile-info h3 {
            font-size: 1.5rem;
            margin-bottom: 5px;
            color: #1e293b;
        }

        .profile-info p {
            color: #64748b;
            font-size: 0.95rem;
        }

        .form-section {
            margin-bottom: 30px;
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

        input {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s;
        }

        input:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .input-hint {
            font-size: 0.85rem;
            color: #64748b;
            margin-top: 5px;
        }

        .photo-upload-container {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-top: 10px;
        }

        .photo-preview {
            width: 120px;
            height: 120px;
            border-radius: 8px;
            border: 2px dashed #cbd5e1;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            background-color: #f8fafc;
        }

        .photo-preview img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .photo-preview .placeholder {
            text-align: center;
            color: #94a3b8;
        }

        .photo-preview .placeholder i {
            font-size: 2rem;
            margin-bottom: 8px;
            display: block;
        }

        .upload-actions {
            flex: 1;
        }

        .btn-upload {
            background-color: #f8fafc;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            padding: 10px 15px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
            font-weight: 500;
            color: #475569;
        }

        .btn-upload:hover {
            background-color: #e2e8f0;
        }

        .btn-remove {
            background: none;
            border: none;
            color: #ef4444;
            cursor: pointer;
            font-size: 0.9rem;
            margin-top: 10px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            transition: all 0.3s;
        }

        .btn-remove:hover {
            color: #dc2626;
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 15px;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e2e8f0;
        }

        .btn {
            padding: 12px 25px;
            border-radius: 8px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s;
            border: none;
            font-size: 1rem;
        }

        .btn-cancel {
            background-color: #f8fafc;
            color: #475569;
            border: 1px solid #cbd5e1;
        }

        .btn-cancel:hover {
            background-color: #e2e8f0;
        }

        .btn-save {
            background-color: #10b981;
            color: white;
        }

        .btn-save:hover {
            background-color: #059669;
            transform: translateY(-2px);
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

        @media (max-width: 768px) {
            .profile-header {
                flex-direction: column;
                text-align: center;
            }

            .photo-upload-container {
                flex-direction: column;
                text-align: center;
            }

            .form-actions {
                flex-direction: column;
            }

            .btn {
                width: 100%;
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

                <?php if ($success_msg): ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i> <?= $success_msg ?>
                    </div>
                <?php endif; ?>

                <?php if ($error_msg): ?>
                    <div class="alert alert-error">
                        <i class="fas fa-exclamation-circle"></i> <?= $error_msg ?>
                    </div>
                <?php endif; ?>

                <div class="profile-header">
                    <div class="profile-avatar" id="profileAvatar">
                        <div class="placeholder"><?= strtoupper(substr($owner_name, 0, 1)) ?></div>
                    </div>
                    <div class="profile-info">
                        <h3><?= htmlspecialchars($owner_name) ?></h3>
                        <p>Manage your personal information and account settings.</p>
                    </div>
                </div>

                <form method="POST" action="" id="profileForm">
                    <!-- Personal Information -->
                    <div class="form-section">
                        <h3 class="section-title">
                            <i class="fas fa-user"></i>
                            Personal Information
                        </h3>

                        <div class="form-group">
                            <label for="owner-name">Full Name *</label>
                            <input type="text" id="owner-name" name="owner_name"
                                value="<?= htmlspecialchars($owner_name) ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="email">Email Address *</label>
                            <input type="email" id="email" name="email" value="<?= htmlspecialchars($owner_email) ?>"
                                required>
                        </div>

                        <div class="form-group">
                            <label for="contact-number">Contact Number</label>
                            <input type="text" id="contact-number" name="contact_number"
                                value="<?= htmlspecialchars($contact_number) ?>" placeholder="Not stored in DB yet">
                        </div>
                    </div>

                    <!-- Business Information -->
                    <div class="form-section">
                        <h3 class="section-title">
                            <i class="fas fa-building"></i>
                            Business Information
                        </h3>

                        <div class="form-group">
                            <label for="business-name">Business Name</label>
                            <input type="text" id="business-name" name="business_name"
                                value="<?= htmlspecialchars($business_name) ?>" placeholder="Not stored in DB yet">
                        </div>
                    </div>

                    <!-- Form Actions -->
                    <div class="form-actions">
                        <button type="button" class="btn btn-cancel" id="cancelBtn">Cancel</button>
                        <button type="submit" class="btn btn-save">Save Changes</button>
                    </div>
                </form>
            </div>
        </main>
    </div>

    <script>
        // Cancel button functionality
        document.getElementById('cancelBtn').addEventListener('click', function () {
            if (confirm('Are you sure you want to cancel? Any unsaved changes will be lost.')) {
                window.location.reload();
            }
        });
    </script>
</body>

</html>