<?php include "../layouts/navbar.php"; ?>

<script src="https://cdn.tailwindcss.com"></script>

<div class="bg-gray-50 text-gray-800 min-h-screen">
  <!-- Header -->
  <div class="p-6 flex items-center justify-between bg-white shadow-sm">
    <div class="text-xl font-semibold">
      Welcome Back, <span class="font-bold text-black">Spot Owner👋</span>
    </div>
    <div class="flex items-center space-x-4">
      <span class="text-sm">Notifications</span>
      <img src="https://via.placeholder.com/32" alt="profile" class="rounded-full w-8 h-8" />
    </div>
  </div>

  <!-- Breadcrumb -->
  <div class="px-6 mt-4 text-sm text-gray-500">
    My Spot / <span class="text-black font-medium">Library</span>
  </div>

  <!-- Form -->
  <form action="add-library.php" method="POST" enctype="multipart/form-data"
    class="p-6 max-w-6xl mx-auto mt-4 bg-white shadow-sm rounded-xl">

    <!-- Section 1: General Information -->
    <div class="mb-8 pb-6 border-b border-gray-200">
      <h2 class="text-lg font-semibold mb-4 text-gray-700">General Information</h2>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
          <label class="block text-sm font-semibold">Library Name *</label>
          <input type="text" name="spot_name" class="w-full mt-1 p-2 border rounded-lg"
            placeholder="e.g., Urban Turf Ground" required />
        </div>

        <div>
          <label class="block text-sm font-semibold">Location *</label>
          <input type="text" name="location" class="w-full mt-1 p-2 border rounded-lg"
            placeholder="e.g., M.J. College Road near xyz" required />
        </div>

        <div class="md:col-span-2">
          <label class="block text-sm font-semibold">Library Description *</label>
          <textarea class="w-full mt-1 p-2 border rounded-lg" rows="4" name="description"
            placeholder="Describe the location, timings, facilities..." required></textarea>
        </div>

        <div>
          <label class="block text-sm font-semibold">Library Type *</label>
          <select class="w-full mt-1 p-2 border rounded-lg" name="library_type" required>
            <option value="">Select Type</option>
            <option value="Lending">Lending (Take books home)</option>
            <option value="Reading Only">Reading Only (On-premise use)</option>
            <option value="Both">Both</option>
          </select>
        </div>

        <div>
          <label class="block text-sm font-semibold">Reading Rooms or Study Areas *</label>
          <select class="w-full mt-1 p-2 border rounded-lg" name="study_areas" required>
            <option value="">Select Option</option>
            <option value="Yes">Yes</option>
            <option value="No">No</option>
            <option value="Separate Quiet Zone">Yes, with quiet zone</option>
          </select>
        </div>
      </div>
    </div>

    <!-- Section 2: Library Statistics -->
    <div class="mb-8 pb-6 border-b border-gray-200">
      <h2 class="text-lg font-semibold mb-4 text-gray-700">Library Statistics</h2>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
          <label class="block text-sm font-semibold">Total Books</label>
          <input type="text" name="total_books" class="w-full mt-1 p-2 border rounded-lg"
            placeholder="e.g., 500+ Books" />
        </div>
        <div>
          <label class="block text-sm font-semibold">Total Seats</label>
          <input type="text" name="total_seats" class="w-full mt-1 p-2 border rounded-lg"
            placeholder="e.g., 50 Seats" />
        </div>
      </div>
    </div>

    <!-- Section 3: Images -->
    <div class="mb-8 pb-6 border-b border-gray-200">
      <h2 class="text-lg font-semibold mb-4 text-gray-700">Library Images</h2>
      <label class="block text-sm font-semibold mb-2">Upload Images <span class="text-gray-400">(0/5
          images)</span></label>
      <div class="flex space-x-4">
        <!-- 5 custom file upload boxes -->
        <label
          class="w-20 h-20 flex items-center justify-center border-2 border-dashed rounded-md cursor-pointer text-2xl text-gray-400 hover:border-lime-400 transition-colors">
          +
          <input type="file" name="images[]" class="hidden" />
        </label>
        <label
          class="w-20 h-20 flex items-center justify-center border-2 border-dashed rounded-md cursor-pointer text-2xl text-gray-400 hover:border-lime-400 transition-colors">
          +
          <input type="file" name="images[]" class="hidden" />
        </label>
        <label
          class="w-20 h-20 flex items-center justify-center border-2 border-dashed rounded-md cursor-pointer text-2xl text-gray-400 hover:border-lime-400 transition-colors">
          +
          <input type="file" name="images[]" class="hidden" />
        </label>
        <label
          class="w-20 h-20 flex items-center justify-center border-2 border-dashed rounded-md cursor-pointer text-2xl text-gray-400 hover:border-lime-400 transition-colors">
          +
          <input type="file" name="images[]" class="hidden" />
        </label>
        <label
          class="w-20 h-20 flex items-center justify-center border-2 border-dashed rounded-md cursor-pointer text-2xl text-gray-400 hover:border-lime-400 transition-colors">
          +
          <input type="file" name="images[]" class="hidden" />
        </label>
      </div>
    </div>

    <!-- Section 4: Features & Amenities -->
    <div class="mb-8 pb-6 border-b border-gray-200">
      <h2 class="text-lg font-semibold mb-4 text-gray-700">Features & Amenities</h2>

      <!-- Essential Features -->
      <div class="mb-6">
        <h3 class="text-md font-medium mb-3 text-gray-600">Essential Features</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
          <label class="flex items-center space-x-2 p-3 border rounded-lg hover:bg-gray-50 cursor-pointer">
            <input type="checkbox" name="amenities[]" value="Separate Washrooms" class="rounded text-lime-500" />
            <span>Separate Washrooms</span>
          </label>
          <label class="flex items-center space-x-2 p-3 border rounded-lg hover:bg-gray-50 cursor-pointer">
            <input type="checkbox" name="amenities[]" value="Parking" class="rounded text-lime-500" />
            <span>Parking</span>
          </label>
          <label class="flex items-center space-x-2 p-3 border rounded-lg hover:bg-gray-50 cursor-pointer">
            <input type="checkbox" name="amenities[]" value="Purified RO Water" class="rounded text-lime-500" />
            <span>Purified (RO) Water</span>
          </label>
          <label class="flex items-center space-x-2 p-3 border rounded-lg hover:bg-gray-50 cursor-pointer">
            <input type="checkbox" name="amenities[]" value="Cafeteria" class="rounded text-lime-500" />
            <span>Cafeteria</span>
          </label>
          <label class="flex items-center space-x-2 p-3 border rounded-lg hover:bg-gray-50 cursor-pointer">
            <input type="checkbox" name="amenities[]" value="Locker Facility" class="rounded text-lime-500" />
            <span>Locker Facility</span>
          </label>
          <label class="flex items-center space-x-2 p-3 border rounded-lg hover:bg-gray-50 cursor-pointer">
            <input type="checkbox" name="amenities[]" value="Discussion Room" class="rounded text-lime-500" />
            <span>Discussion Room</span>
          </label>
          <label class="flex items-center space-x-2 p-3 border rounded-lg hover:bg-gray-50 cursor-pointer">
            <input type="checkbox" name="amenities[]" value="Newspapers" class="rounded text-lime-500" />
            <span>Newspapers (Marathi & English)</span>
          </label>
          <label class="flex items-center space-x-2 p-3 border rounded-lg hover:bg-gray-50 cursor-pointer">
            <input type="checkbox" name="amenities[]" value="Digital Library" class="rounded text-lime-500" />
            <span>Digital Library</span>
          </label>
          <label class="flex items-center space-x-2 p-3 border rounded-lg hover:bg-gray-50 cursor-pointer">
            <input type="checkbox" name="amenities[]" value="Free WiFi" class="rounded text-lime-500" />
            <span>Free WiFi</span>
          </label>
          <label class="flex items-center space-x-2 p-3 border rounded-lg hover:bg-gray-50 cursor-pointer">
            <input type="checkbox" name="amenities[]" value="Air Conditioning" class="rounded text-lime-500" />
            <span>Air Conditioning</span>
          </label>
          <label class="flex items-center space-x-2 p-3 border rounded-lg hover:bg-gray-50 cursor-pointer">
            <input type="checkbox" name="amenities[]" value="Charging Points" class="rounded text-lime-500" />
            <span>Charging Points</span>
          </label>
          <label class="flex items-center space-x-2 p-3 border rounded-lg hover:bg-gray-50 cursor-pointer">
            <input type="checkbox" name="amenities[]" value="Printing Services" class="rounded text-lime-500" />
            <span>Printing Services</span>
          </label>
        </div>
      </div>

      <!-- Custom Features -->
      <div class="mb-4">
        <h3 class="text-md font-medium mb-3 text-gray-600">Additional Custom Features</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-semibold">Custom Feature 1</label>
            <input type="text" class="w-full mt-1 p-2 border rounded-lg" name="custom_feature1"
              placeholder="e.g., Special Collection" />
          </div>
          <div>
            <label class="block text-sm font-semibold">Custom Feature 2</label>
            <input type="text" class="w-full mt-1 p-2 border rounded-lg" name="custom_feature2"
              placeholder="e.g., Study Groups" />
          </div>
        </div>
      </div>

      <!-- Digital Facilities -->
      <div>
        <h3 class="text-md font-medium mb-3 text-gray-600">Digital Facilities</h3>
        <div class="flex flex-wrap gap-4">
          <label class="flex items-center space-x-2 p-3 border rounded-lg hover:bg-gray-50 cursor-pointer">
            <input type="checkbox" name="digital_facilities[]" value="Computers" class="rounded text-lime-500" />
            <span>Computers</span>
          </label>
          <label class="flex items-center space-x-2 p-3 border rounded-lg hover:bg-gray-50 cursor-pointer">
            <input type="checkbox" name="digital_facilities[]" value="Wi-Fi" class="rounded text-lime-500" />
            <span>Wi-Fi</span>
          </label>
          <label class="flex items-center space-x-2 p-3 border rounded-lg hover:bg-gray-50 cursor-pointer">
            <input type="checkbox" name="digital_facilities[]" value="Digital Books" class="rounded text-lime-500" />
            <span>Digital Books / eLibrary</span>
          </label>
          <label class="flex items-center space-x-2 p-3 border rounded-lg hover:bg-gray-50 cursor-pointer">
            <input type="checkbox" name="digital_facilities[]" value="Scanner" class="rounded text-lime-500" />
            <span>Scanner</span>
          </label>
          <label class="flex items-center space-x-2 p-3 border rounded-lg hover:bg-gray-50 cursor-pointer">
            <input type="checkbox" name="digital_facilities[]" value="Photocopier" class="rounded text-lime-500" />
            <span>Photocopier</span>
          </label>
        </div>
      </div>
    </div>

    <!-- Section 5: Books & Materials -->
    <div class="mb-8 pb-6 border-b border-gray-200">
      <h2 class="text-lg font-semibold mb-4 text-gray-700">Books & Materials</h2>
      <div>
        <label class="block text-sm font-semibold">Types of Books or Materials Available</label>
        <textarea class="w-full mt-1 p-2 border rounded-lg" name="materials_available" rows="3"
          placeholder="e.g., Fiction, Non-fiction, Academic books, Newspapers, Magazines, Journals, eBooks..."></textarea>
      </div>
    </div>

    <!-- Section 6: Pricing & Membership -->
    <div class="mb-8 pb-6 border-b border-gray-200">
      <h2 class="text-lg font-semibold mb-4 text-gray-700">Pricing & Membership</h2>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div>
          <label class="block text-sm font-semibold">Weekly Pass Price (₹)</label>
          <input type="number" class="w-full mt-1 p-2 border rounded-lg" name="weekly_price" placeholder="e.g., 300"
            min="0" />
        </div>
        <div>
          <label class="block text-sm font-semibold">Monthly Pass Price (₹)</label>
          <input type="number" class="w-full mt-1 p-2 border rounded-lg" name="monthly_price" placeholder="e.g., 1000"
            min="0" />
        </div>
        <div>
          <label class="block text-sm font-semibold">Yearly Pass Price (₹)</label>
          <input type="number" class="w-full mt-1 p-2 border rounded-lg" name="yearly_price" placeholder="e.g., 10000"
            min="0" />
        </div>
        <div class="md:col-span-3">
          <label class="block text-sm font-semibold">Membership Plans or Daily Charges</label>
          <textarea class="w-full mt-1 p-2 border rounded-lg" name="membership_plans" rows="3"
            placeholder="e.g., ₹500/month, ₹30/day pass, student discounts..."></textarea>
        </div>
      </div>
    </div>

    <!-- Section 7: Rules & Policies -->
    <div class="mb-8 pb-6 border-b border-gray-200">
      <h2 class="text-lg font-semibold mb-4 text-gray-700">Rules & Policies</h2>
      <div>
        <label class="block text-sm font-semibold">Library Rules (Timings, Conduct, etc.)</label>
        <textarea class="w-full mt-1 p-2 border rounded-lg" name="rules" rows="3"
          placeholder="e.g., Open 9AM–9PM, Silence mandatory, food not allowed..."></textarea>
      </div>
    </div>

    <!-- Section 8: Contact Information -->
    <div class="mb-8 pb-6 border-b border-gray-200">
      <h2 class="text-lg font-semibold mb-4 text-gray-700">Contact Information</h2>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
          <label class="block text-sm font-semibold">Owner Name *</label>
          <input type="text" class="w-full mt-1 p-2 border rounded-lg" name="owner_name"
            placeholder="e.g., Rahul Sharma" required />
        </div>

        <div>
          <label class="block text-sm font-semibold">Contact Number *</label>
          <input type="tel" class="w-full mt-1 p-2 border rounded-lg" name="contact" placeholder="e.g., +91 9876543210"
            required />
        </div>

        <div>
          <label class="block text-sm font-semibold">Email Address *</label>
          <input type="email" class="w-full mt-1 p-2 border rounded-lg" name="email"
            placeholder="e.g., owner@example.com" required />
        </div>
      </div>
    </div>

    <!-- Section 9: Social Media -->
    <div class="mb-8">
      <h2 class="text-lg font-semibold mb-4 text-gray-700">Social Media Links</h2>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
          <label class="block text-sm font-semibold">Facebook URL</label>
          <input type="text" class="w-full mt-1 p-2 border rounded-lg" name="facebook_url"
            placeholder="https://facebook.com/yourlibrary" />
        </div>
        <div>
          <label class="block text-sm font-semibold">Twitter URL</label>
          <input type="text" class="w-full mt-1 p-2 border rounded-lg" name="twitter_url"
            placeholder="https://twitter.com/yourlibrary" />
        </div>
        <div>
          <label class="block text-sm font-semibold">Instagram URL</label>
          <input type="text" class="w-full mt-1 p-2 border rounded-lg" name="instagram_url"
            placeholder="https://instagram.com/yourlibrary" />
        </div>
        <div>
          <label class="block text-sm font-semibold">YouTube URL</label>
          <input type="text" class="w-full mt-1 p-2 border rounded-lg" name="youtube_url"
            placeholder="https://youtube.com/yourlibrary" />
        </div>
      </div>
    </div>

    <!-- Buttons -->
    <div class="flex justify-end space-x-4 pt-4">
      <button type="button"
        class="px-6 py-2 border rounded-lg text-gray-700 hover:bg-gray-100 transition-colors">Cancel</button>
      <button type="submit"
        class="px-6 py-2 bg-lime-400 text-white rounded-lg hover:bg-lime-500 font-semibold transition-colors">Save
        Library</button>
    </div>
  </form>
</div>







<?php
include 'connection.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  // Map form data
  $owner_id = $_SESSION['owner_id'] ?? 0;
  $library_name = $_POST['spot_name'] ?? '';
  $location = $_POST['location'] ?? '';
  $spot_description = $_POST['description'] ?? '';
  $owner_name = $_POST['owner_name'] ?? '';
  $contact_number = $_POST['contact'] ?? '';
  $email_address = $_POST['email'] ?? '';

  // Stats section - Sanitize to integer
  $total_books = isset($_POST['total_books']) ? (int) $_POST['total_books'] : 0;
  $total_seats = isset($_POST['total_seats']) ? (int) $_POST['total_seats'] : 0;

  // Pricing tiers
  $weekly_price = isset($_POST['weekly_price']) && is_numeric($_POST['weekly_price']) ? (float) $_POST['weekly_price'] : 0.0;
  $monthly_price = isset($_POST['monthly_price']) && is_numeric($_POST['monthly_price']) ? (float) $_POST['monthly_price'] : 0.0;
  $yearly_price = isset($_POST['yearly_price']) && is_numeric($_POST['yearly_price']) ? (float) $_POST['yearly_price'] : 0.0;

  // Social media links
  $facebook_url = $_POST['facebook_url'] ?? '';
  $twitter_url = $_POST['twitter_url'] ?? '';
  $instagram_url = $_POST['instagram_url'] ?? '';
  $youtube_url = $_POST['youtube_url'] ?? '';

  // Amenities checkboxes
  $amenities = $_POST['amenities'] ?? [];
  $amenities_string = implode(', ', $amenities);

  // Custom features
  $custom_feature1 = $_POST['custom_feature1'] ?? '';
  $custom_feature2 = $_POST['custom_feature2'] ?? '';

  $types_of_books = $_POST['materials_available'] ?? '';
  $library_type = $_POST['library_type'] ?? '';
  $membership_plans = $_POST['membership_plans'] ?? '';
  $library_rules = $_POST['rules'] ?? '';

  // Study area mapping
  $reading_room_input = $_POST['study_areas'] ?? '';
  $reading_room_available = ($reading_room_input === 'No') ? 0 : 1;

  // Digital facilities
  $digital_facilities = $_POST['digital_facilities'] ?? [];
  $facility_computers = in_array("Computers", $digital_facilities) ? 1 : 0;
  $facility_wifi = in_array("Wi-Fi", $digital_facilities) ? 1 : 0;
  $facility_ebooks = in_array("Digital Books", $digital_facilities) ? 1 : 0;
  $facility_scanner = in_array("Scanner", $digital_facilities) ? 1 : 0;
  $facility_photocopier = in_array("Photocopier", $digital_facilities) ? 1 : 0;

  // Insert query
  $sql = "INSERT INTO libraries (
        owner_id, library_name, location, spot_description, owner_name, contact_number, email_address, 
        total_books, total_seats,
        weekly_price, monthly_price, yearly_price,
        facebook_url, twitter_url, instagram_url, youtube_url,
        amenities, custom_feature1, custom_feature2,
        types_of_books, library_type, membership_plans,
        reading_room_available, library_rules,
        facility_computers, facility_wifi, facility_ebooks, facility_scanner, facility_photocopier
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

  $stmt = $conn->prepare($sql);
  if ($stmt) {
    $stmt->bind_param(
      "issssssiidddssssssssssisiiiii",
      $owner_id,
      $library_name,
      $location,
      $spot_description,
      $owner_name,
      $contact_number,
      $email_address,
      $total_books,
      $total_seats,
      $weekly_price,
      $monthly_price,
      $yearly_price,
      $facebook_url,
      $twitter_url,
      $instagram_url,
      $youtube_url,
      $amenities_string,
      $custom_feature1,
      $custom_feature2,
      $types_of_books,
      $library_type,
      $membership_plans,
      $reading_room_available,
      $library_rules,
      $facility_computers,
      $facility_wifi,
      $facility_ebooks,
      $facility_scanner,
      $facility_photocopier
    );

    if ($stmt->execute()) {
      $library_id = $conn->insert_id;

      // Handle image uploads and insert into image table
      $uploadErrors = [];
      for ($i = 0; $i < 5; $i++) {
        if (isset($_FILES['images']['name'][$i]) && !empty($_FILES['images']['name'][$i])) {
          $imageName = $_FILES['images']['name'][$i];
          $imageTmp = $_FILES['images']['tmp_name'][$i];
          $imageError = $_FILES['images']['error'][$i];

          if ($imageError !== UPLOAD_ERR_OK) {
            $uploadErrors[] = "Error uploading $imageName: Code $imageError";
            error_log("Upload error for $imageName: Code $imageError");
            continue;
          }

          // Use absolute path for reliability
          $targetDir = __DIR__ . "/uploads/library/";

          // Create directory if it doesn't exist
          if (!is_dir($targetDir)) {
            if (!mkdir($targetDir, 0777, true)) {
              $uploadErrors[] = "Failed to create directory: $targetDir";
              error_log("Failed to create directory: $targetDir");
              continue;
            }
          }

          // Check if directory is writable
          if (!is_writable($targetDir)) {
            $uploadErrors[] = "Directory not writable: $targetDir";
            error_log("Directory not writable: $targetDir");
            continue;
          }

          $fileName = time() . '_' . basename($imageName);
          $targetFilePath = $targetDir . $fileName;
          $dbPath = "uploads/library/" . $fileName; // Path to store in DB (relative)

          if (move_uploaded_file($imageTmp, $targetFilePath)) {
            $stmt_img = $conn->prepare("INSERT INTO libraries_images (library_id, image_path) VALUES (?, ?)");
            if ($stmt_img) {
              $stmt_img->bind_param("is", $library_id, $dbPath);
              if (!$stmt_img->execute()) {
                $uploadErrors[] = "DB Error for $imageName: " . $stmt_img->error;
                error_log("DB insert error for $imageName: " . $stmt_img->error);
              }
              $stmt_img->close();
            } else {
              $uploadErrors[] = "DB Prepare Error: " . $conn->error;
              error_log("DB prepare error: " . $conn->error);
            }
          } else {
            $uploadErrors[] = "Failed to move uploaded file: $imageName to $targetFilePath";
            error_log("Failed to move uploaded file: $imageName to $targetFilePath");
          }
        }
      }

      if (empty($uploadErrors)) {
        echo "<script>alert('Library added successfully!'); window.location.href='../includes/index.php';</script>";
      } else {
        $errorMsg = implode("\\n", $uploadErrors);
        echo "<script>alert('Library added with some upload errors:\\n$errorMsg'); window.location.href='../includes/index.php';</script>";
      }
    } else {
      echo "Execute failed: " . $stmt->error;
    }

    $stmt->close();
  } else {
    echo "Prepare failed: " . $conn->error;
  }

  $conn->close();
}
?>
<?php include "../layouts/footer.php"; ?>