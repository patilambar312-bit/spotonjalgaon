<?php session_start(); ?>
<?php include "../layouts/navbar.php"; ?>


<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
    .feature-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        gap: 12px;
    }

    .custom-checkbox {
        display: flex;
        align-items: center;
        gap: 8px;
        cursor: pointer;
        padding: 8px 12px;
        border-radius: 6px;
        transition: all 0.2s;
    }

    .custom-checkbox:hover {
        background-color: #f3f4f6;
    }
 
    .custom-checkbox input[type="checkbox"] {
        width: 18px;
        height: 18px;
        accent-color: #10b981;
    }

    .section-card {
        background: white;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        padding: 20px;
        margin-bottom: 20px;
    }

    .section-title {
        font-size: 1.25rem;
        font-weight: 600;
        color: #1f2937;
        margin-bottom: 16px;
        padding-bottom: 8px;
        border-bottom: 2px solid #e5e7eb;
    }

    .required:after {
        content: " *";
        color: #ef4444;
    }

    .file-upload-box {
        width: 120px;
        height: 120px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        border: 2px dashed #d1d5db;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.3s;
    }

    .file-upload-box:hover {
        border-color: #10b981;
        background-color: #f0fdf4;
    }

    .amenity-icon {
        width: 24px;
        height: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: #ecfdf5;
        border-radius: 6px;
        color: #10b981;
    }
</style>
<div class="bg-gray-50 text-gray-800">
    <div class="max-w-6xl mx-auto p-6">
        <!-- Header -->
        <!-- <div class="flex justify-between items-center mb-8">
            <h1 class="text-2xl font-bold text-gray-800">Marriage Hall Management</h1>
            <div class="flex items-center space-x-4">
                <div class="relative">
                    <i class="fas fa-bell text-gray-500 text-xl"></i>
                    <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full w-4 h-4 flex items-center justify-center">3</span>
                </div>
                <div class="flex items-center space-x-2">
                    <img src="https://ui-avatars.com/api/?name=Spot+Owner&background=10b981&color=fff" alt="Spot Owner" class="w-8 h-8 rounded-full">
                    <span class="font-medium">Spot Owner</span>
                </div>
            </div>
        </div> -->

        <!-- Breadcrumb -->
        <div class="text-sm text-gray-500 mb-6">
            <span>My Spot</span> / <span class="text-gray-800 font-medium">Marriage-Hall</span>
        </div>

        <!-- Form -->
        <form action="add-marriageHall.php" method="POST" enctype="multipart/form-data">
            <!-- General Information Section -->
            <div class="section-card">
                <h2 class="section-title">General Information</h2>

                <div class="mb-6">
                    <label class="block text-sm font-semibold mb-2 required">Marriage Hall</label>
                    <input type="text" name="spot_name"
                        class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-200 focus:border-green-500"
                        placeholder="e.g., Urban Turf Ground" required>
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-semibold mb-2 required">Spot Location</label>
                    <input type="text" name="location"
                        class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-200 focus:border-green-500"
                        placeholder="e.g., MG Road, Pune or 123 ABC Street, Delhi" required>
                </div>

                <div>
                    <label class="block text-sm font-semibold mb-2 required">Spot Description</label>
                    <textarea name="description" rows="4"
                        class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-200 focus:border-green-500"
                        placeholder="Describe the location, timings, facilities..." required></textarea>
                </div>
            </div>

            <!-- Hall Images Section -->
            <div class="section-card">
                <h2 class="section-title">Hall Images</h2>

                <div class="mb-4">
                    <label class="block text-sm font-semibold mb-2">Spot Images <span class="text-gray-500">(0/5
                            images)</span></label>
                    <div class="flex space-x-4">
                        <!-- 5 custom file upload boxes -->
                        <label class="file-upload-box">
                            <i class="fas fa-plus text-gray-400 text-xl mb-2"></i>
                            <span class="text-xs text-gray-500">Add Image</span>
                            <input type="file" name="images[]" class="hidden" accept="image/*" />
                        </label>
                        <label class="file-upload-box">
                            <i class="fas fa-plus text-gray-400 text-xl mb-2"></i>
                            <span class="text-xs text-gray-500">Add Image</span>
                            <input type="file" name="images[]" class="hidden" accept="image/*" />
                        </label>
                        <label class="file-upload-box">
                            <i class="fas fa-plus text-gray-400 text-xl mb-2"></i>
                            <span class="text-xs text-gray-500">Add Image</span>
                            <input type="file" name="images[]" class="hidden" accept="image/*" />
                        </label>
                        <label class="file-upload-box">
                            <i class="fas fa-plus text-gray-400 text-xl mb-2"></i>
                            <span class="text-xs text-gray-500">Add Image</span>
                            <input type="file" name="images[]" class="hidden" accept="image/*" />
                        </label>
                        <label class="file-upload-box">
                            <i class="fas fa-plus text-gray-400 text-xl mb-2"></i>
                            <span class="text-xs text-gray-500">Add Image</span>
                            <input type="file" name="images[]" class="hidden" accept="image/*" />
                        </label>
                    </div>
                </div>
            </div>

            <!-- Features & Amenities Section -->
            <div class="section-card">
                <h2 class="section-title">Features & Amenities</h2>

                <!-- Premium Amenities -->
                <div class="mb-8">
                    <h3 class="text-lg font-semibold mb-4 text-gray-700">Premium Amenities</h3>
                    <div class="feature-grid">
                        <label class="custom-checkbox">
                            <input type="checkbox" name="amenities[]" value="Central AC">
                            <div class="amenity-icon">
                                <i class="fas fa-snowflake text-xs"></i>
                            </div>
                            <span>Central AC</span>
                        </label>
                        <label class="custom-checkbox">
                            <input type="checkbox" name="amenities[]" value="Valet Parking">
                            <div class="amenity-icon">
                                <i class="fas fa-parking text-xs"></i>
                            </div>
                            <span>Valet Parking</span>
                        </label>
                        <label class="custom-checkbox">
                            <input type="checkbox" name="amenities[]" value="In-house Catering">
                            <div class="amenity-icon">
                                <i class="fas fa-utensils text-xs"></i>
                            </div>
                            <span>In-house Catering</span>
                        </label>
                        <label class="custom-checkbox">
                            <input type="checkbox" name="amenities[]" value="Bridal Suite">
                            <div class="amenity-icon">
                                <i class="fas fa-crown text-xs"></i>
                            </div>
                            <span>Bridal Suite</span>
                        </label>
                        <label class="custom-checkbox">
                            <input type="checkbox" name="amenities[]" value="Sound System">
                            <div class="amenity-icon">
                                <i class="fas fa-volume-up text-xs"></i>
                            </div>
                            <span>Sound System</span>
                        </label>
                        <label class="custom-checkbox">
                            <input type="checkbox" name="amenities[]" value="Photo Booth">
                            <div class="amenity-icon">
                                <i class="fas fa-camera text-xs"></i>
                            </div>
                            <span>Photo Booth</span>
                        </label>
                        <label class="custom-checkbox">
                            <input type="checkbox" name="amenities[]" value="Stage Lighting">
                            <div class="amenity-icon">
                                <i class="fas fa-lightbulb text-xs"></i>
                            </div>
                            <span>Stage Lighting</span>
                        </label>
                        <label class="custom-checkbox">
                            <input type="checkbox" name="amenities[]" value="Free Wi-Fi">
                            <div class="amenity-icon">
                                <i class="fas fa-wifi text-xs"></i>
                            </div>
                            <span>Free Wi-Fi</span>
                        </label>
                    </div>
                </div>

                <!-- Additional Services -->
                <div class="mb-6">
                    <h3 class="text-lg font-semibold mb-4 text-gray-700">Additional Services</h3>
                    <div class="feature-grid">
                        <label class="custom-checkbox">
                            <input type="checkbox" name="additional_services[]" value="Professional Photography">
                            <div class="amenity-icon">
                                <i class="fas fa-camera-retro text-xs"></i>
                            </div>
                            <span>Professional Photography</span>
                        </label>
                        <label class="custom-checkbox">
                            <input type="checkbox" name="additional_services[]" value="Customized Catering">
                            <div class="amenity-icon">
                                <i class="fas fa-concierge-bell text-xs"></i>
                            </div>
                            <span>Customized Catering</span>
                        </label>
                        <label class="custom-checkbox">
                            <input type="checkbox" name="additional_services[]" value="DJ & Live Music">
                            <div class="amenity-icon">
                                <i class="fas fa-music text-xs"></i>
                            </div>
                            <span>DJ & Live Music</span>
                        </label>
                        <label class="custom-checkbox">
                            <input type="checkbox" name="additional_services[]" value="Wedding Decorators">
                            <div class="amenity-icon">
                                <i class="fas fa-palette text-xs"></i>
                            </div>
                            <span>Wedding Decorators</span>
                        </label>
                        <label class="custom-checkbox">
                            <input type="checkbox" name="additional_services[]" value="Valet Parking Service">
                            <div class="amenity-icon">
                                <i class="fas fa-car text-xs"></i>
                            </div>
                            <span>Valet Parking</span>
                        </label>
                        <label class="custom-checkbox">
                            <input type="checkbox" name="additional_services[]" value="Bridal Suite Service">
                            <div class="amenity-icon">
                                <i class="fas fa-bed text-xs"></i>
                            </div>
                            <span>Bridal Suite</span>
                        </label>
                    </div>
                </div>

                <!-- Custom Features -->
                <div>
                    <h3 class="text-lg font-semibold mb-4 text-gray-700">Custom Features</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold mb-2">Custom Feature 1</label>
                            <input type="text" name="custom_feature1"
                                class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-200 focus:border-green-500"
                                placeholder="e.g., Special Lighting">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold mb-2">Custom Feature 2</label>
                            <input type="text" name="custom_feature2"
                                class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-200 focus:border-green-500"
                                placeholder="e.g., Garden Area">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Capacity & Owner Information Section -->
            <div class="section-card">
                <h2 class="section-title">Capacity & Owner Information</h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold mb-2 required">Hall Capacity (number of
                            people)</label>
                        <input type="number" name="capacity"
                            class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-200 focus:border-green-500"
                            placeholder="e.g., 200" required>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold mb-2 required">Owner Name</label>
                        <input type="text" name="owner_name"
                            class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-200 focus:border-green-500"
                            placeholder="e.g., Rahul Sharma" required>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold mb-2 required">Contact Number</label>
                        <input type="tel" name="contact"
                            class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-200 focus:border-green-500"
                            placeholder="e.g., +91 9876543210" required>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold mb-2 required">Email Address</label>
                        <input type="email" name="email"
                            class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-200 focus:border-green-500"
                            placeholder="e.g., owner@example.com" required>
                    </div>
                </div>
            </div>

            <!-- Pricing & Services Section -->
            <div class="section-card">
                <h2 class="section-title">Pricing & Services</h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="block text-sm font-semibold mb-2 required">Price (per day)</label>
                        <input type="number" name="price"
                            class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-200 focus:border-green-500"
                            placeholder="e.g., 1000" required>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold mb-2">What's Included in the Price?</label>
                        <textarea name="inclusions" rows="3"
                            class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-200 focus:border-green-500"
                            placeholder="e.g., Tables, chairs, lighting..."></textarea>
                    </div>
                </div>
            </div>

            <!-- Stats Section -->
            <div class="section-card">
                <h2 class="section-title">Stats</h2>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-sm font-semibold mb-2">Weddings Hosted</label>
                        <input type="number" name="weddings_hosted"
                            class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-200 focus:border-green-500"
                            placeholder="e.g., 150">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold mb-2">Happy Couples</label>
                        <input type="number" name="happy_couples"
                            class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-200 focus:border-green-500"
                            placeholder="e.g., 145">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold mb-2">Rating</label>
                        <input type="number" step="0.1" min="0" max="5" name="rating"
                            class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-200 focus:border-green-500"
                            placeholder="e.g., 4.5">
                    </div>
                </div>
            </div>

            <!-- Pricing Packages Section -->
            <div class="section-card">
                <h2 class="section-title">Pricing Packages</h2>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-sm font-semibold mb-2">Basic Package Price</label>
                        <input type="number" name="basic_price"
                            class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-200 focus:border-green-500"
                            placeholder="e.g., 5000">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold mb-2">Standard Package Price</label>
                        <input type="number" name="standard_price"
                            class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-200 focus:border-green-500"
                            placeholder="e.g., 8000">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold mb-2">Luxury Package Price</label>
                        <input type="number" name="luxury_price"
                            class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-200 focus:border-green-500"
                            placeholder="e.g., 12000">
                    </div>
                </div>
            </div>

            <!-- Venue Policies Section -->
            <div class="section-card">
                <h2 class="section-title">Venue Policies</h2>

                <div>
                    <label class="block text-sm font-semibold mb-2">Venue Policies</label>
                    <textarea name="policies" rows="4"
                        class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-200 focus:border-green-500"
                        placeholder="List your venue policies and rules..."></textarea>
                </div>
            </div>

            <!-- Social Media Section -->
            <div class="section-card">
                <h2 class="section-title">Social Media</h2>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-sm font-semibold mb-2">Facebook</label>
                        <input type="url" name="facebook"
                            class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-200 focus:border-green-500"
                            placeholder="Facebook URL">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold mb-2">Instagram</label>
                        <input type="url" name="instagram"
                            class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-200 focus:border-green-500"
                            placeholder="Instagram URL">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold mb-2">Website</label>
                        <input type="url" name="website"
                            class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-200 focus:border-green-500"
                            placeholder="Website URL">
                    </div>
                </div>
            </div>

            <!-- Form Buttons -->
            <div class="flex justify-end space-x-4 mt-8">
                <button type="button"
                    class="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors font-medium">Cancel</button>
                <button type="submit"
                    class="px-6 py-3 bg-green-500 text-white rounded-lg hover:bg-green-600 transition-colors font-medium">Save
                    Hall</button>
            </div>
        </form>
    </div>

    <script>
        // File upload preview functionality
        document.querySelectorAll('input[type="file"]').forEach(input => {
            input.addEventListener('change', function (e) {
                const file = e.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    const parent = input.parentElement;

                    reader.onload = function (e) {
                        // Remove existing preview if any
                        const existingImg = parent.querySelector('img');
                        if (existingImg) existingImg.remove();

                        // Hide the icon/text
                        const icon = parent.querySelector('i');
                        const text = parent.querySelector('span');
                        if (icon) icon.style.display = 'none';
                        if (text) text.style.display = 'none';

                        // Create image element
                        const img = document.createElement('img');
                        img.src = e.target.result;
                        img.className = "w-full h-full object-cover rounded-lg absolute inset-0";

                        // Ensure parent has relative positioning
                        parent.style.position = 'relative'; // force relative just in case class is missing
                        parent.classList.add('relative');

                        // Append image
                        parent.appendChild(img);
                    };
                    reader.readAsDataURL(file);
                }
            });
        });
    </script>
</div>
<?php include "../layouts/footer.php"; ?>

<?php
// Database configuration
include 'connection.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // 0. Get Owner ID from session
    $owner_id = $_SESSION['owner_id'] ?? 1; // Default to 1 for testing if session not set, or handle error

    // 1. Collect basic form values
    $hall_name = $_POST['spot_name'] ?? '';
    $location = $_POST['location'] ?? '';
    $description = $_POST['description'] ?? '';
    $capacity = isset($_POST['capacity']) && is_numeric($_POST['capacity']) ? (int) $_POST['capacity'] : 0;
    $owner_name = $_POST['owner_name'] ?? '';
    $contact_number = $_POST['contact'] ?? '';
    $email_address = $_POST['email'] ?? '';
    $price = isset($_POST['price']) && is_numeric($_POST['price']) ? (float) $_POST['price'] : 0;
    $inclusions = $_POST['inclusions'] ?? '';

    // 2. Stats section
    $weddings_hosted = isset($_POST['weddings_hosted']) && is_numeric($_POST['weddings_hosted']) ? (int) $_POST['weddings_hosted'] : 0;
    $happy_couples = isset($_POST['happy_couples']) && is_numeric($_POST['happy_couples']) ? (int) $_POST['happy_couples'] : 0;
    $rating = isset($_POST['rating']) && is_numeric($_POST['rating']) ? (float) $_POST['rating'] : 0;

    // 3. Pricing packages
    $basic_price = isset($_POST['basic_price']) && is_numeric($_POST['basic_price']) ? (float) $_POST['basic_price'] : 0;
    $standard_price = isset($_POST['standard_price']) && is_numeric($_POST['standard_price']) ? (float) $_POST['standard_price'] : 0;
    $luxury_price = isset($_POST['luxury_price']) && is_numeric($_POST['luxury_price']) ? (float) $_POST['luxury_price'] : 0;

    // 4. Venue policies
    $policies = $_POST['policies'] ?? '';

    // 5. Social media
    $facebook = $_POST['facebook'] ?? '';
    $instagram = $_POST['instagram'] ?? '';
    $website = $_POST['website'] ?? '';

    // 6. Custom features
    $custom_feature1 = $_POST['custom_feature1'] ?? '';
    $custom_feature2 = $_POST['custom_feature2'] ?? '';

    // 7. Handle amenities (convert array to comma-separated string)
    $amenities = isset($_POST['amenities']) ? implode(', ', $_POST['amenities']) : '';

    // 8. Handle additional services (convert array to comma-separated string)
    $additional_services = isset($_POST['additional_services']) ? implode(', ', $_POST['additional_services']) : '';

    // 9. Prepare SQL statement for main hall data
    $sql = "INSERT INTO halls (
        owner_id, hall_name, location, description, capacity, owner_name, contact_number, 
        email_address, price, inclusions, weddings_hosted, happy_couples, rating,
        basic_price, standard_price, luxury_price, policies, facebook, instagram, 
        website, amenities, additional_services, custom_feature1, custom_feature2
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    if ($stmt) {
        // Bind parameters
        $stmt->bind_param(
            "isssisssdsiiidddssssssss",
            $owner_id,
            $hall_name,
            $location,
            $description,
            $capacity,
            $owner_name,
            $contact_number,
            $email_address,
            $price,
            $inclusions,
            $weddings_hosted,
            $happy_couples,
            $rating,
            $basic_price,
            $standard_price,
            $luxury_price,
            $policies,
            $facebook,
            $instagram,
            $website,
            $amenities,
            $additional_services,
            $custom_feature1,
            $custom_feature2
        );

        // Execute the statement
        if ($stmt->execute()) {
            $hall_id = $conn->insert_id;

            // DEBUG LOGGING
            $logFile = __DIR__ . '/debug_marriage_upload.txt';
            $logData = "--- New Submission " . date('Y-m-d H:i:s') . " ---\n";
            $logData .= "Hall ID: " . $hall_id . "\n";
            $logData .= "FILES array: " . print_r($_FILES, true) . "\n";
            file_put_contents($logFile, $logData, FILE_APPEND);

            // 10. Handle image uploads
            $uploadErrors = [];
            if (isset($_FILES['images'])) {
                $targetDir = str_replace('\\', '/', __DIR__) . "/uploads/marriage_halls/";

                // Create directory if it doesn't exist
                if (!file_exists($targetDir)) {
                    if (!mkdir($targetDir, 0777, true)) {
                        $msg = "Failed to create directory: $targetDir";
                        $uploadErrors[] = $msg;
                        file_put_contents($logFile, "  $msg\n", FILE_APPEND);
                    }
                }

                if (empty($uploadErrors)) {
                    for ($i = 0; $i < count($_FILES['images']['name']); $i++) {
                        $imageName = $_FILES['images']['name'][$i];
                        $imageTmp = $_FILES['images']['tmp_name'][$i];
                        $imageError = $_FILES['images']['error'][$i];

                        if (!empty($imageName)) {
                            file_put_contents($logFile, "Processing file index $i: $imageName\n", FILE_APPEND);

                            if ($imageError === UPLOAD_ERR_OK) {
                                $file_name = time() . '_' . $i . '_' . basename($imageName);
                                $target_path = $targetDir . $file_name;
                                $db_path = "uploads/marriage_halls/" . $file_name;

                                file_put_contents($logFile, "  Target Path: $target_path\n", FILE_APPEND);

                                if (move_uploaded_file($imageTmp, $target_path)) {
                                    file_put_contents($logFile, "  File moved successfully.\n", FILE_APPEND);

                                    // Insert image path into database
                                    // Make sure table name is halls_images
                                    $image_sql = "INSERT INTO halls_images (hall_id, image_path) VALUES (?, ?)";
                                    $image_stmt = $conn->prepare($image_sql);
                                    if ($image_stmt) {
                                        $image_stmt->bind_param("is", $hall_id, $db_path);
                                        if (!$image_stmt->execute()) {
                                            $msg = "DB Error for image $file_name: " . $image_stmt->error;
                                            $uploadErrors[] = $msg;
                                            file_put_contents($logFile, "  $msg\n", FILE_APPEND);
                                        } else {
                                            file_put_contents($logFile, "  DB Insert Success. ID: " . $image_stmt->insert_id . "\n", FILE_APPEND);
                                        }
                                        $image_stmt->close();
                                    } else {
                                        $msg = "DB Prepare Error for image: " . $conn->error;
                                        $uploadErrors[] = $msg;
                                        file_put_contents($logFile, "  $msg\n", FILE_APPEND);
                                    }
                                } else {
                                    $msg = "Failed to move file: $imageName";
                                    $uploadErrors[] = $msg;
                                    file_put_contents($logFile, "  $msg\n", FILE_APPEND);
                                }
                            } else {
                                $msg = "Upload error for file $imageName code: $imageError";
                                $uploadErrors[] = $msg;
                                file_put_contents($logFile, "  $msg\n", FILE_APPEND);
                            }
                        }
                    }
                }
            } else {
                file_put_contents($logFile, "FILES['images'] missing\n", FILE_APPEND);
            }

            if (empty($uploadErrors)) {
                echo "<script>
                    alert('Marriage hall added successfully!');
                    window.location.href = '../includes/index.php';
                </script>";
            } else {
                $errorMsg = implode("\\n", $uploadErrors);
                echo "<script>
                    alert('Marriage hall added with some errors:\\n$errorMsg');
                    window.location.href = '../includes/index.php';
                </script>";
            }

        } else {
            echo "<script>alert('Error: " . $stmt->error . "');</script>";
        }

        $stmt->close();
    } else {
        echo "<script>alert('Prepare failed: " . $conn->error . "');</script>";
    }

    $conn->close();
}
?>