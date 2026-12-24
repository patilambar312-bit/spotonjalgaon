<?php session_start(); ?>
<?php include "../layouts/navbar.php"; ?>

<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
  .section-card {
    transition: all 0.3s ease;
    border: 1px solid #e5e7eb;
  }

  .section-card:hover {
    box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
  }

  .section-header {
    border-bottom: 1px solid #e5e7eb;
    padding-bottom: 0.75rem;
    margin-bottom: 1rem;
  }

  .file-upload-preview {
    display: none;
    max-width: 100%;
    max-height: 100%;
    object-fit: cover;
  }

  .error-message {
    color: #ef4444;
    font-size: 0.875rem;
    margin-top: 0.25rem;
  }

  .success-message {
    color: #10b981;
    font-size: 0.875rem;
    margin-top: 0.25rem;
  }

  .checkbox-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    gap: 12px;
  }
</style>
<div class="bg-gray-50 text-gray-800">
  <!-- Header -->
  <div class="p-6 flex items-center justify-between bg-white shadow-sm">
    <div class="text-xl font-semibold">
      Welcome Back, <span class="font-bold text-black">Spot Owner👋</span>
    </div>
    <div class="flex items-center space-x-4">
      <span class="text-sm relative">
        <i class="fas fa-bell"></i>
        <span
          class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full w-5 h-5 flex items-center justify-center text-xs">3</span>
      </span>
      <img src="https://via.placeholder.com/32" alt="profile" class="rounded-full w-8 h-8" />
    </div>
  </div>

  <!-- Breadcrumb -->
  <div class="px-6 mt-4 text-sm text-gray-500">
    <a href="#" class="hover:text-lime-600">My Spot</a> / <span class="text-black font-medium">Turf</span>
  </div>

  <!-- Form -->
  <form id="turfForm" action="add-turf.php" method="POST" enctype="multipart/form-data"
    class="p-6 max-w-6xl mx-auto mt-4 space-y-6">

    <!-- General Information Section -->
    <div class="bg-white rounded-xl shadow-sm p-6 section-card">
      <div class="section-header">
        <h2 class="text-lg font-semibold text-gray-800 flex items-center">
          <i class="fas fa-info-circle text-lime-500 mr-2"></i>
          General Information
        </h2>
        <p class="text-sm text-gray-500 mt-1">Basic details about your turf</p>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
          <label class="block text-sm font-semibold mb-1">Turf Name <span class="text-red-500">*</span></label>
          <input type="text" name="spot_name"
            class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-lime-400 focus:border-transparent"
            placeholder="e.g., Urban Turf Ground" required />
          <div class="error-message" id="spot_name_error"></div>
        </div>

        <div>
          <label class="block text-sm font-semibold mb-1">Owner Name <span class="text-red-500">*</span></label>
          <input type="text" name="owner_name"
            class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-lime-400 focus:border-transparent"
            placeholder="e.g., Rahul Sharma" required />
          <div class="error-message" id="owner_name_error"></div>
        </div>

        <div class="md:col-span-2">
          <label class="block text-sm font-semibold mb-1">Location <span class="text-red-500">*</span></label>
          <input type="text" name="location"
            class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-lime-400 focus:border-transparent"
            placeholder="e.g., 123 Sports Street, City, State, Pincode" required />
          <div class="error-message" id="location_error"></div>
        </div>

        <div class="md:col-span-2">
          <label class="block text-sm font-semibold mb-1">Spot Description <span class="text-red-500">*</span></label>
          <textarea
            class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-lime-400 focus:border-transparent"
            rows="4" name="description" placeholder="Describe the location, timings, facilities..." required></textarea>
          <div class="error-message" id="description_error"></div>
        </div>
      </div>
    </div>

    <!-- Contact Information Section -->
    <div class="bg-white rounded-xl shadow-sm p-6 section-card">
      <div class="section-header">
        <h2 class="text-lg font-semibold text-gray-800 flex items-center">
          <i class="fas fa-address-book text-lime-500 mr-2"></i>
          Contact Information
        </h2>
        <p class="text-sm text-gray-500 mt-1">How customers can reach you</p>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
          <label class="block text-sm font-semibold mb-1">Contact Number <span class="text-red-500">*</span></label>
          <input type="tel" name="contact"
            class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-lime-400 focus:border-transparent"
            placeholder="e.g., +91 9876543210" required />
          <div class="error-message" id="contact_error"></div>
        </div>

        <div>
          <label class="block text-sm font-semibold mb-1">Email Address <span class="text-red-500">*</span></label>
          <input type="email" name="email"
            class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-lime-400 focus:border-transparent"
            placeholder="e.g., owner@example.com" required />
          <div class="error-message" id="email_error"></div>
        </div>

        <div class="md:col-span-2">
          <label class="block text-sm font-semibold mb-2">Social Media Links</label>
          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="relative">
              <i class="fab fa-facebook absolute left-3 top-3.5 text-blue-600"></i>
              <input type="url" name="facebook_url"
                class="w-full pl-10 p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-lime-400 focus:border-transparent"
                placeholder="Facebook URL" />
            </div>
            <div class="relative">
              <i class="fab fa-instagram absolute left-3 top-3.5 text-pink-600"></i>
              <input type="url" name="instagram_url"
                class="w-full pl-10 p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-lime-400 focus:border-transparent"
                placeholder="Instagram URL" />
            </div>
            <div class="relative">
              <i class="fab fa-twitter absolute left-3 top-3.5 text-blue-400"></i>
              <input type="url" name="twitter_url"
                class="w-full pl-10 p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-lime-400 focus:border-transparent"
                placeholder="Twitter URL" />
            </div>
            <div class="relative">
              <i class="fas fa-globe absolute left-3 top-3.5 text-gray-600"></i>
              <input type="url" name="website_url"
                class="w-full pl-10 p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-lime-400 focus:border-transparent"
                placeholder="Website URL" />
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Turf Details Section -->
    <div class="bg-white rounded-xl shadow-sm p-6 section-card">
      <div class="section-header">
        <h2 class="text-lg font-semibold text-gray-800 flex items-center">
          <i class="fas fa-ruler-combined text-lime-500 mr-2"></i>
          Turf Details
        </h2>
        <p class="text-sm text-gray-500 mt-1">Specifications and capabilities</p>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
          <label class="block text-sm font-semibold mb-1">Turf Dimensions & Surface Type <span
              class="text-red-500">*</span></label>
          <textarea
            class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-lime-400 focus:border-transparent"
            rows="2" name="turf_dimensions" placeholder="e.g., 100x50 ft, artificial grass" required></textarea>
          <div class="error-message" id="turf_dimensions_error"></div>
        </div>

        <div>
          <label class="block text-sm font-semibold mb-1">Available Time Slots <span
              class="text-red-500">*</span></label>
          <textarea
            class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-lime-400 focus:border-transparent"
            rows="2" name="time_slots" placeholder="e.g., 6 AM – 10 AM, 4 PM – 10 PM" required></textarea>
          <div class="error-message" id="time_slots_error"></div>
        </div>

        <div>
          <label class="block text-sm font-semibold mb-1">Is There Lighting for Night Games? <span
              class="text-red-500">*</span></label>
          <select
            class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-lime-400 focus:border-transparent"
            name="night_lighting" required>
            <option value="">Select Option</option>
            <option value="Yes">Yes</option>
            <option value="No">No</option>
          </select>
          <div class="error-message" id="night_lighting_error"></div>
        </div>

        <div>
          <label class="block text-sm font-semibold mb-1">What Sports Are Allowed? <span
              class="text-red-500">*</span></label>
          <div class="space-y-2 mt-2 p-3 border border-gray-300 rounded-lg">
            <label class="flex items-center"><input type="checkbox" name="sports[]" value="Football"
                class="mr-2 rounded text-lime-500 focus:ring-lime-400" /> Football</label>
            <label class="flex items-center"><input type="checkbox" name="sports[]" value="Cricket"
                class="mr-2 rounded text-lime-500 focus:ring-lime-400" /> Cricket</label>
            <label class="flex items-center"><input type="checkbox" name="sports[]" value="Hockey"
                class="mr-2 rounded text-lime-500 focus:ring-lime-400" /> Hockey</label>
            <label class="flex items-center"><input type="checkbox" name="sports[]" value="Box Cricket"
                class="mr-2 rounded text-lime-500 focus:ring-lime-400" /> Box Cricket</label>
            <label class="flex items-center"><input type="checkbox" name="sports[]" value="Other"
                class="mr-2 rounded text-lime-500 focus:ring-lime-400" /> Other</label>
          </div>
          <div class="error-message" id="sports_error"></div>
        </div>
      </div>
    </div>

    <!-- Features & Amenities Section -->
    <div class="bg-white rounded-xl shadow-sm p-6 section-card">
      <div class="section-header">
        <h2 class="text-lg font-semibold text-gray-800 flex items-center">
          <i class="fas fa-star text-lime-500 mr-2"></i>
          Features & Amenities
        </h2>
        <p class="text-sm text-gray-500 mt-1">What makes your turf special - just check the boxes!</p>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <!-- Key Features -->
        <div>
          <label class="block text-sm font-semibold mb-4 text-gray-700">Premium Features <span
              class="text-red-500">*</span></label>
          <div class="checkbox-grid">
            <label class="flex items-center space-x-2 p-2 hover:bg-gray-50 rounded">
              <input type="checkbox" name="features[]" value="Floodlights"
                class="rounded text-lime-500 focus:ring-lime-400" />
              <span class="text-sm">Floodlights</span>
            </label>
            <label class="flex items-center space-x-2 p-2 hover:bg-gray-50 rounded">
              <input type="checkbox" name="features[]" value="Water Coolers"
                class="rounded text-lime-500 focus:ring-lime-400" />
              <span class="text-sm">Water Coolers</span>
            </label>
            <label class="flex items-center space-x-2 p-2 hover:bg-gray-50 rounded">
              <input type="checkbox" name="features[]" value="Free Wi-Fi"
                class="rounded text-lime-500 focus:ring-lime-400" />
              <span class="text-sm">Free Wi-Fi</span>
            </label>
            <label class="flex items-center space-x-2 p-2 hover:bg-gray-50 rounded">
              <input type="checkbox" name="features[]" value="Ample Parking"
                class="rounded text-lime-500 focus:ring-lime-400" />
              <span class="text-sm">Ample Parking</span>
            </label>
            <label class="flex items-center space-x-2 p-2 hover:bg-gray-50 rounded">
              <input type="checkbox" name="features[]" value="First Aid Kit"
                class="rounded text-lime-500 focus:ring-lime-400" />
              <span class="text-sm">First Aid Kit</span>
            </label>
            <label class="flex items-center space-x-2 p-2 hover:bg-gray-50 rounded">
              <input type="checkbox" name="features[]" value="Seating Area"
                class="rounded text-lime-500 focus:ring-lime-400" />
              <span class="text-sm">Seating Area</span>
            </label>
            <label class="flex items-center space-x-2 p-2 hover:bg-gray-50 rounded">
              <input type="checkbox" name="features[]" value="Scoreboard"
                class="rounded text-lime-500 focus:ring-lime-400" />
              <span class="text-sm">Scoreboard</span>
            </label>
            <label class="flex items-center space-x-2 p-2 hover:bg-gray-50 rounded">
              <input type="checkbox" name="features[]" value="Security"
                class="rounded text-lime-500 focus:ring-lime-400" />
              <span class="text-sm">Security</span>
            </label>
          </div>
          <div class="error-message" id="features_error"></div>
        </div>

        <!-- Amenities -->
        <div>
          <label class="block text-sm font-semibold mb-4 text-gray-700">Additional Amenities</label>
          <div class="checkbox-grid">
            <label class="flex items-center space-x-2 p-2 hover:bg-gray-50 rounded">
              <input type="checkbox" name="amenities[]" value="Changing Rooms"
                class="rounded text-lime-500 focus:ring-lime-400" />
              <span class="text-sm">Changing Rooms</span>
            </label>
            <label class="flex items-center space-x-2 p-2 hover:bg-gray-50 rounded">
              <input type="checkbox" name="amenities[]" value="Shower Facilities"
                class="rounded text-lime-500 focus:ring-lime-400" />
              <span class="text-sm">Shower Facilities</span>
            </label>
            <label class="flex items-center space-x-2 p-2 hover:bg-gray-50 rounded">
              <input type="checkbox" name="amenities[]" value="Food & Beverages"
                class="rounded text-lime-500 focus:ring-lime-400" />
              <span class="text-sm">Food & Beverages</span>
            </label>
            <label class="flex items-center space-x-2 p-2 hover:bg-gray-50 rounded">
              <input type="checkbox" name="amenities[]" value="Equipment Rental"
                class="rounded text-lime-500 focus:ring-lime-400" />
              <span class="text-sm">Equipment Rental</span>
            </label>
            <label class="flex items-center space-x-2 p-2 hover:bg-gray-50 rounded">
              <input type="checkbox" name="amenities[]" value="Coaching/Training"
                class="rounded text-lime-500 focus:ring-lime-400" />
              <span class="text-sm">Coaching/Training</span>
            </label>
            <label class="flex items-center space-x-2 p-2 hover:bg-gray-50 rounded">
              <input type="checkbox" name="amenities[]" value="Locker Facility"
                class="rounded text-lime-500 focus:ring-lime-400" />
              <span class="text-sm">Locker Facility</span>
            </label>
            <label class="flex items-center space-x-2 p-2 hover:bg-gray-50 rounded">
              <input type="checkbox" name="amenities[]" value="Washrooms"
                class="rounded text-lime-500 focus:ring-lime-400" />
              <span class="text-sm">Washrooms</span>
            </label>
            <label class="flex items-center space-x-2 p-2 hover:bg-gray-50 rounded">
              <input type="checkbox" name="amenities[]" value="Drinking Water"
                class="rounded text-lime-500 focus:ring-lime-400" />
              <span class="text-sm">Drinking Water</span>
            </label>
          </div>
        </div>
      </div>

      <!-- Custom Feature Input -->
      <div class="mt-6">
        <label class="block text-sm font-semibold mb-2 text-gray-700">Additional Features (Optional)</label>
        <input type="text" name="custom_feature"
          class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-lime-400 focus:border-transparent"
          placeholder="Add any other special feature not listed above..." />
      </div>
    </div>

    <!-- Pricing & Stats Section -->
    <div class="bg-white rounded-xl shadow-sm p-6 section-card">
      <div class="section-header">
        <h2 class="text-lg font-semibold text-gray-800 flex items-center">
          <i class="fas fa-rupee-sign text-lime-500 mr-2"></i>
          Pricing & Statistics
        </h2>
        <p class="text-sm text-gray-500 mt-1">Costs and performance metrics</p>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
          <label class="block text-sm font-semibold mb-2">Pricing (₹) <span class="text-red-500">*</span></label>
          <div class="space-y-4">
            <div>
              <label class="block text-xs text-gray-500 mb-1">Price per Hour</label>
              <input type="number" name="price_per_hour"
                class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-lime-400 focus:border-transparent"
                placeholder="e.g., 500" min="0" required />
              <div class="error-message" id="price_per_hour_error"></div>
            </div>
            <div>
              <label class="block text-xs text-gray-500 mb-1">Membership Price (Monthly)</label>
              <input type="number" name="membership_price"
                class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-lime-400 focus:border-transparent"
                placeholder="e.g., 3000" min="0" />
            </div>
            <div>
              <label class="block text-xs text-gray-500 mb-1">Tournament Hosting Price</label>
              <input type="number" name="tournament_price"
                class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-lime-400 focus:border-transparent"
                placeholder="e.g., 10000" min="0" />
            </div>
          </div>
        </div>

        <div>
          <label class="block text-sm font-semibold mb-2">Statistics</label>
          <div class="space-y-4">
            <div>
              <label class="block text-xs text-gray-500 mb-1">Matches Hosted</label>
              <input type="number" name="matches_hosted"
                class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-lime-400 focus:border-transparent"
                placeholder="e.g., 150" min="0" />
            </div>
            <div>
              <label class="block text-xs text-gray-500 mb-1">Happy Players</label>
              <input type="number" name="happy_players"
                class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-lime-400 focus:border-transparent"
                placeholder="e.g., 2500" min="0" />
            </div>
            <div>
              <label class="block text-xs text-gray-500 mb-1">Rating (0-5)</label>
              <input type="number" step="0.1" min="0" max="5" name="rating"
                class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-lime-400 focus:border-transparent"
                placeholder="e.g., 4.5" />
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Media & Rules Section -->
    <div class="bg-white rounded-xl shadow-sm p-6 section-card">
      <div class="section-header">
        <h2 class="text-lg font-semibold text-gray-800 flex items-center">
          <i class="fas fa-images text-lime-500 mr-2"></i>
          Media & Rules
        </h2>
        <p class="text-sm text-gray-500 mt-1">Visuals and guidelines for customers</p>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
          <label class="block text-sm font-semibold mb-2">Spot Images <span class="text-gray-400 font-normal">(0/5
              images)</span></label>
          <div class="flex flex-wrap gap-4">
            <!-- 5 custom file upload boxes with preview -->
            <label
              class="w-24 h-24 flex flex-col items-center justify-center border-2 border-dashed border-gray-300 rounded-lg cursor-pointer text-gray-400 hover:border-lime-400 hover:text-lime-500 transition-colors relative">
              <span class="text-2xl upload-icon">+</span>
              <img class="file-upload-preview rounded-lg absolute inset-0 w-full h-full" />
              <span class="text-xs mt-1 z-10 bg-white px-1">Image 1</span>
              <input type="file" name="images[]" class="hidden" accept="image/*" onchange="previewImage(this)" />
            </label>
            <label
              class="w-24 h-24 flex flex-col items-center justify-center border-2 border-dashed border-gray-300 rounded-lg cursor-pointer text-gray-400 hover:border-lime-400 hover:text-lime-500 transition-colors relative">
              <span class="text-2xl upload-icon">+</span>
              <img class="file-upload-preview rounded-lg absolute inset-0 w-full h-full" />
              <span class="text-xs mt-1 z-10 bg-white px-1">Image 2</span>
              <input type="file" name="images[]" class="hidden" accept="image/*" onchange="previewImage(this)" />
            </label>
            <label
              class="w-24 h-24 flex flex-col items-center justify-center border-2 border-dashed border-gray-300 rounded-lg cursor-pointer text-gray-400 hover:border-lime-400 hover:text-lime-500 transition-colors relative">
              <span class="text-2xl upload-icon">+</span>
              <img class="file-upload-preview rounded-lg absolute inset-0 w-full h-full" />
              <span class="text-xs mt-1 z-10 bg-white px-1">Image 3</span>
              <input type="file" name="images[]" class="hidden" accept="image/*" onchange="previewImage(this)" />
            </label>
            <label
              class="w-24 h-24 flex flex-col items-center justify-center border-2 border-dashed border-gray-300 rounded-lg cursor-pointer text-gray-400 hover:border-lime-400 hover:text-lime-500 transition-colors relative">
              <span class="text-2xl upload-icon">+</span>
              <img class="file-upload-preview rounded-lg absolute inset-0 w-full h-full" />
              <span class="text-xs mt-1 z-10 bg-white px-1">Image 4</span>
              <input type="file" name="images[]" class="hidden" accept="image/*" onchange="previewImage(this)" />
            </label>
            <label
              class="w-24 h-24 flex flex-col items-center justify-center border-2 border-dashed border-gray-300 rounded-lg cursor-pointer text-gray-400 hover:border-lime-400 hover:text-lime-500 transition-colors relative">
              <span class="text-2xl upload-icon">+</span>
              <img class="file-upload-preview rounded-lg absolute inset-0 w-full h-full" />
              <span class="text-xs mt-1 z-10 bg-white px-1">Image 5</span>
              <input type="file" name="images[]" class="hidden" accept="image/*" onchange="previewImage(this)" />
            </label>
          </div>
          <div class="text-xs text-gray-500 mt-2">Recommended: High-quality images of your turf (JPEG, PNG, max 5MB
            each)</div>
        </div>

        <div>
          <label class="block text-sm font-semibold mb-1">Turf Rules <span class="text-red-500">*</span></label>
          <textarea
            class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-lime-400 focus:border-transparent"
            rows="6" name="turf_rules"
            placeholder="e.g., No metal studs allowed, be on time, no smoking or food on turf..." required></textarea>
          <div class="error-message" id="turf_rules_error"></div>
        </div>
      </div>
    </div>

    <!-- Action Buttons -->
    <div class="flex justify-between items-center pt-4 border-t border-gray-200">
      <div class="text-sm text-gray-500">
        <span class="text-red-500">*</span> indicates required fields
      </div>
      <div class="flex space-x-4">
        <button type="button"
          class="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 font-medium transition-colors">
          <i class="fas fa-times mr-2"></i>Cancel
        </button>
        <button type="submit"
          class="px-6 py-3 bg-lime-500 text-white rounded-lg hover:bg-lime-600 font-semibold transition-colors shadow-sm flex items-center">
          <i class="fas fa-save mr-2"></i>Save Turf Information
        </button>
      </div>
    </div>
  </form>

  <script>
    // Image preview functionality
    function previewImage(input) {
      const parent = input.parentElement;
      const preview = parent.querySelector('.file-upload-preview');
      const uploadIcon = parent.querySelector('.upload-icon');

      if (input.files && input.files[0]) {
        const reader = new FileReader();

        reader.onload = function (e) {
          preview.src = e.target.result;
          preview.style.display = 'block';
          uploadIcon.style.display = 'none';
        }

        reader.readAsDataURL(input.files[0]);
      }
    }

    // Form validation
    document.getElementById('turfForm').addEventListener('submit', function (e) {
      let valid = true;

      // Clear previous errors
      document.querySelectorAll('.error-message').forEach(el => {
        el.textContent = '';
      });

      // Validate required fields
      const requiredFields = [
        'spot_name', 'owner_name', 'location', 'description', 'contact', 'email',
        'turf_dimensions', 'time_slots', 'night_lighting', 'price_per_hour', 'turf_rules'
      ];

      requiredFields.forEach(fieldName => {
        const field = document.querySelector(`[name="${fieldName}"]`);
        if (!field.value.trim()) {
          document.getElementById(`${fieldName}_error`).textContent = 'This field is required';
          valid = false;
        }
      });

      // Validate sports selection
      const sportsCheckboxes = document.querySelectorAll('input[name="sports[]"]:checked');
      if (sportsCheckboxes.length === 0) {
        document.getElementById('sports_error').textContent = 'Please select at least one sport';
        valid = false;
      }

      // Validate features selection
      const featuresCheckboxes = document.querySelectorAll('input[name="features[]"]:checked');
      if (featuresCheckboxes.length === 0) {
        document.getElementById('features_error').textContent = 'Please select at least one feature';
        valid = false;
      }

      // Validate email format
      const emailField = document.querySelector('input[name="email"]');
      const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
      if (emailField.value && !emailRegex.test(emailField.value)) {
        document.getElementById('email_error').textContent = 'Please enter a valid email address';
        valid = false;
      }

      // Validate phone number (basic validation)
      const phoneField = document.querySelector('input[name="contact"]');
      const phoneRegex = /^[\+]?[0-9\s\-\(\)]{10,}$/;
      if (phoneField.value && !phoneRegex.test(phoneField.value)) {
        document.getElementById('contact_error').textContent = 'Please enter a valid phone number';
        valid = false;
      }

      if (!valid) {
        e.preventDefault();
        // Scroll to first error
        const firstError = document.querySelector('.error-message:not(:empty)');
        if (firstError) {
          firstError.closest('.section-card').scrollIntoView({
            behavior: 'smooth',
            block: 'center'
          });
        }
      }
    });

    // Add real-time validation for some fields
    document.querySelector('input[name="email"]').addEventListener('blur', function () {
      const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
      if (this.value && !emailRegex.test(this.value)) {
        document.getElementById('email_error').textContent = 'Please enter a valid email address';
      } else {
        document.getElementById('email_error').textContent = '';
      }
    });

    document.querySelector('input[name="contact"]').addEventListener('blur', function () {
      const phoneRegex = /^[\+]?[0-9\s\-\(\)]{10,}$/;
      if (this.value && !phoneRegex.test(this.value)) {
        document.getElementById('contact_error').textContent = 'Please enter a valid phone number';
      } else {
        document.getElementById('contact_error').textContent = '';
      }
    });
  </script>
</div>
<?php include "../layouts/footer.php"; ?>










<?php
include 'connection.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  // Collect form values
  $owner_id = $_SESSION['owner_id'] ?? 1;
  $turf_name = $_POST['spot_name'] ?? '';
  $location = $_POST['location'] ?? '';
  $spot_description = $_POST['description'] ?? '';
  $owner_name = $_POST['owner_name'] ?? '';
  $contact_number = $_POST['contact'] ?? '';
  $email_address = $_POST['email'] ?? '';
  $price_per_hour = (float) ($_POST['price_per_hour'] ?? 0.0);
  $membership_price = (float) ($_POST['membership_price'] ?? 0.0);
  $tournament_price = (float) ($_POST['tournament_price'] ?? 0.0);
  $matches_hosted = (int) ($_POST['matches_hosted'] ?? 0);
  $happy_players = (int) ($_POST['happy_players'] ?? 0);
  $rating = (float) ($_POST['rating'] ?? 0.0);
  $facebook_url = $_POST['facebook_url'] ?? '';
  $instagram_url = $_POST['instagram_url'] ?? '';
  $twitter_url = $_POST['twitter_url'] ?? '';
  $website_url = $_POST['website_url'] ?? '';

  // FIXED: Proper handling of checkbox arrays
  $features = isset($_POST['features']) && is_array($_POST['features']) ? $_POST['features'] : [];
  $amenities = isset($_POST['amenities']) && is_array($_POST['amenities']) ? $_POST['amenities'] : [];
  $custom_feature = $_POST['custom_feature'] ?? '';

  $lighting_night_games = (int) (($_POST['night_lighting'] ?? '') === 'Yes' ? 1 : 0);

  // FIXED: Ensure $_POST['sports'] is an array
  $sports = isset($_POST['sports']) && is_array($_POST['sports']) ? $_POST['sports'] : [];
  $sport_football = (int) (in_array("Football", $sports) ? 1 : 0);
  $sport_cricket = (int) (in_array("Cricket", $sports) ? 1 : 0);
  $sport_hockey = (int) (in_array("Hockey", $sports) ? 1 : 0);
  $sport_box_cricket = (int) (in_array("Box Cricket", $sports) ? 1 : 0);
  $sport_other = (int) (in_array("Other", $sports) ? 1 : 0);

  $available_time_slots = $_POST['time_slots'] ?? '';
  $turf_dimensions_surface = $_POST['turf_dimensions'] ?? '';
  $turf_rules = $_POST['turf_rules'] ?? '';

  // Convert features and amenities to comma-separated strings
  $features_string = !empty($features) ? implode(', ', $features) : '';
  $amenities_string = !empty($amenities) ? implode(', ', $amenities) : '';

  // Add custom feature if provided
  if (!empty($custom_feature) && trim($custom_feature) !== '') {
    if (!empty($features_string)) {
      $features_string .= ', ' . $custom_feature;
    } else {
      $features_string = $custom_feature;
    }
  }

  // Debug: Check what's being stored (remove this after testing)
  error_log("Features: " . print_r($features, true));
  error_log("Amenities: " . print_r($amenities, true));
  error_log("Features String: " . $features_string);
  error_log("Amenities String: " . $amenities_string);

  // SQL Insert
  $sql = "INSERT INTO turfs (
        owner_id, turf_name, location, spot_description, owner_name, contact_number, email_address, 
        price_per_hour, membership_price, tournament_price,
        matches_hosted, happy_players, rating,
        facebook_url, instagram_url, twitter_url, website_url,
        features, amenities,
        lighting_night_games,
        sport_football, sport_cricket, sport_hockey, sport_box_cricket, sport_other,
        available_time_slots, turf_dimensions_surface, turf_rules
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

  $stmt = $conn->prepare($sql);
  if ($stmt) {
    $stmt->bind_param(
      "issssssdddiidsssssiiiiiiisss", // 29 characters for 29 variables
      $owner_id,
      $turf_name,
      $location,
      $spot_description,
      $owner_name,
      $contact_number,
      $email_address,
      $price_per_hour,
      $membership_price,
      $tournament_price,
      $matches_hosted,
      $happy_players,
      $rating,
      $facebook_url,
      $instagram_url,
      $twitter_url,
      $website_url,
      $features_string,
      $amenities_string,
      $lighting_night_games,
      $sport_football,
      $sport_cricket,
      $sport_hockey,
      $sport_box_cricket,
      $sport_other,
      $available_time_slots,
      $turf_dimensions_surface,
      $turf_rules
    );

    if ($stmt->execute()) {
      $turf_id = $conn->insert_id;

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
          $targetDir = __DIR__ . "/uploads/turf/";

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
          $dbPath = "uploads/turf/" . $fileName; // Path to store in DB (relative)

          if (move_uploaded_file($imageTmp, $targetFilePath)) {
            $stmt_img = $conn->prepare("INSERT INTO turf_images (turf_id, image_path) VALUES (?, ?)");
            if ($stmt_img) {
              $stmt_img->bind_param("is", $turf_id, $dbPath);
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
        echo "<script>alert('Turf added successfully'); window.location.href='../includes/index.php';</script>";
      } else {
        $errorMsg = implode("\\n", $uploadErrors);
        echo "<script>alert('Turf added with some upload errors:\\n$errorMsg'); window.location.href='../includes/index.php';</script>";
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