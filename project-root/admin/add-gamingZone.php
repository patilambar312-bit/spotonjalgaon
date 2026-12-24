<?php session_start(); ?>
<?php include "../layouts/navbar.php"; ?>

<style>
    .section-divider {
        border-top: 1px solid #e5e7eb;
        margin: 2.5rem 0;
    }

    .form-card {
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
    }

    .image-upload-box {
        border: 2px dashed #d1d5db;
        transition: all 0.3s ease;
        position: relative;
        /* Needed for absolute positioning of preview image */
        overflow: hidden;
        /* Ensures image stays within rounded corners */
    }

    .image-upload-box:hover {
        border-color: #10b981;
        background-color: #f9fafb;
    }

    .section-header {
        display: flex;
        align-items: center;
        margin-bottom: 0.5rem;
    }

    .section-number {
        background-color: #10b981;
        color: white;
        border-radius: 50%;
        width: 24px;
        height: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.75rem;
        margin-right: 0.75rem;
    }

    .checkbox-card {
        transition: all 0.2s ease;
        border: 2px solid #e5e7eb;
    }

    .checkbox-card:hover {
        border-color: #10b981;
        transform: translateY(-2px);
    }

    .checkbox-card.selected {
        border-color: #10b981;
        background-color: #f0fdf4;
    }
</style>
<div class="bg-gray-50 min-h-screen">
    <!-- Header -->
    <div class="bg-white shadow-sm">
        <div class="max-w-6xl mx-auto px-4 py-4 flex justify-between items-center">
            <div>
                <h1 class="text-xl font-semibold text-gray-800">Welcome Back, <span class="font-bold text-black">Spot
                        Owner</span> 👋</h1>
            </div>
            <div class="flex items-center space-x-4">
                <div class="relative">
                    <i class="far fa-bell text-gray-600 text-lg"></i>
                    <span
                        class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full h-4 w-4 flex items-center justify-center">3</span>
                </div>
                <div class="flex items-center space-x-2">
                    <img src="https://ui-avatars.com/api/?name=Spot+Owner&background=10b981&color=fff" alt="Profile"
                        class="w-8 h-8 rounded-full">
                    <span class="text-sm font-medium">Spot Owner</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Breadcrumb -->
    <div class="max-w-6xl mx-auto px-4 py-4">
        <nav class="text-sm text-gray-500">
            <span class="hover:text-gray-700 cursor-pointer">My Spot</span> / <span
                class="text-black font-medium">Gaming Zone</span>
        </nav>
    </div>

    <!-- Main Form -->
    <div class="max-w-6xl mx-auto px-4 pb-8">
        <form action="add-gamingZone.php" method="POST" enctype="multipart/form-data"
            class="bg-white form-card rounded-xl p-8">

            <!-- General Information Section -->
            <div class="mb-10">
                <div class="section-header">
                    <div class="section-number">1</div>
                    <h2 class="text-lg font-semibold text-gray-800">General Information</h2>
                </div>
                <p class="text-sm text-gray-500 mb-6 ml-9">Basic details about your gaming zone</p>

                <div class="space-y-6 ml-9">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Gaming Zone Name *</label>
                        <input type="text" name="spot_name"
                            class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                            placeholder="e.g., Urban Turf Ground" required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Owner Name *</label>
                        <input type="text" name="owner_name"
                            class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                            placeholder="e.g., Rahul Sharma" required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Spot Description *</label>
                        <textarea name="description" rows="4"
                            class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                            placeholder="Describe the location, timings, facilities..." required></textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Spot Images <span
                                class="text-gray-400">(0/5 images)</span></label>
                        <div class="flex space-x-4 mt-2">
                            <label
                                class="image-upload-box w-20 h-20 flex items-center justify-center rounded-lg cursor-pointer text-2xl text-gray-400">
                                <i class="fas fa-plus"></i>
                                <input type="file" name="images[]" class="hidden" accept="image/*">
                            </label>
                            <label
                                class="image-upload-box w-20 h-20 flex items-center justify-center rounded-lg cursor-pointer text-2xl text-gray-400">
                                <i class="fas fa-plus"></i>
                                <input type="file" name="images[]" class="hidden" accept="image/*">
                            </label>
                            <label
                                class="image-upload-box w-20 h-20 flex items-center justify-center rounded-lg cursor-pointer text-2xl text-gray-400">
                                <i class="fas fa-plus"></i>
                                <input type="file" name="images[]" class="hidden" accept="image/*">
                            </label>
                            <label
                                class="image-upload-box w-20 h-20 flex items-center justify-center rounded-lg cursor-pointer text-2xl text-gray-400">
                                <i class="fas fa-plus"></i>
                                <input type="file" name="images[]" class="hidden" accept="image/*">
                            </label>
                            <label
                                class="image-upload-box w-20 h-20 flex items-center justify-center rounded-lg cursor-pointer text-2xl text-gray-400">
                                <i class="fas fa-plus"></i>
                                <input type="file" name="images[]" class="hidden" accept="image/*">
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="section-divider"></div>

            <!-- Contact Information Section -->
            <div class="mb-10">
                <div class="section-header">
                    <div class="section-number">2</div>
                    <h2 class="text-lg font-semibold text-gray-800">Contact Information</h2>
                </div>
                <p class="text-sm text-gray-500 mb-6 ml-9">How customers can reach you</p>

                <div class="space-y-6 ml-9">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Contact Number *</label>
                            <input type="tel" name="contact"
                                class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                                placeholder="e.g., +91 9876543210" required>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Email Address *</label>
                            <input type="email" name="email"
                                class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                                placeholder="e.g., owner@example.com" required>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-4">Social Media Links</label>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <div class="flex items-center mb-2">
                                    <div class="section-number bg-blue-600 text-xs">1</div>
                                    <label class="text-xs text-gray-500">Facebook URL</label>
                                </div>
                                <input type="url" name="facebook_url"
                                    class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                                    placeholder="https://facebook.com/yourpage">
                            </div>
                            <div>
                                <div class="flex items-center mb-2">
                                    <div class="section-number bg-pink-500 text-xs">2</div>
                                    <label class="text-xs text-gray-500">Instagram URL</label>
                                </div>
                                <input type="url" name="instagram_url"
                                    class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                                    placeholder="https://instagram.com/yourpage">
                            </div>
                            <div>
                                <div class="flex items-center mb-2">
                                    <div class="section-number bg-blue-400 text-xs">3</div>
                                    <label class="text-xs text-gray-500">Twitter URL</label>
                                </div>
                                <input type="url" name="twitter_url"
                                    class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                                    placeholder="https://twitter.com/yourpage">
                            </div>
                            <div>
                                <div class="flex items-center mb-2">
                                    <div class="section-number bg-gray-600 text-xs">4</div>
                                    <label class="text-xs text-gray-500">Website URL</label>
                                </div>
                                <input type="url" name="website_url"
                                    class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                                    placeholder="https://yourwebsite.com">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="section-divider"></div>

            <!-- Stats Section -->
            <div class="mb-10">
                <div class="section-header">
                    <div class="section-number">3</div>
                    <h2 class="text-lg font-semibold text-gray-800">Zone Statistics</h2>
                </div>
                <p class="text-sm text-gray-500 mb-6 ml-9">Key metrics about your gaming zone</p>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 ml-9">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Gaming Stations Count</label>
                        <input type="number" name="station_count"
                            class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                            placeholder="e.g., 20">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Total Games Available</label>
                        <input type="number" name="total_games"
                            class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                            placeholder="e.g., 50">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Current Rating (1-5)</label>
                        <input type="number" name="rating" min="1" max="5" step="0.1"
                            class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                            placeholder="e.g., 4.5">
                    </div>
                </div>
            </div>

            <div class="section-divider"></div>

            <!-- Features & Amenities Section -->
            <div class="mb-10">
                <div class="section-header">
                    <div class="section-number">4</div>
                    <h2 class="text-lg font-semibold text-gray-800">Features & Amenities</h2>
                </div>
                <p class="text-sm text-gray-500 mb-6 ml-9">What makes your gaming zone special</p>

                <div class="space-y-6 ml-9">
                    <!-- Gaming Facilities -->
                    <div>
                        <h3 class="text-md font-medium text-gray-700 mb-4">Gaming Facilities</h3>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                            <label
                                class="checkbox-card p-4 rounded-lg cursor-pointer flex flex-col items-center justify-center text-center">
                                <input type="checkbox" name="amenities[]" value="High-End PCs" class="hidden">
                                <i class="fas fa-desktop text-2xl text-blue-500 mb-2"></i>
                                <span class="text-sm font-medium">High-End PCs</span>
                            </label>

                            <label
                                class="checkbox-card p-4 rounded-lg cursor-pointer flex flex-col items-center justify-center text-center">
                                <input type="checkbox" name="amenities[]" value="VR Experience" class="hidden">
                                <i class="fas fa-vr-cardboard text-2xl text-purple-500 mb-2"></i>
                                <span class="text-sm font-medium">VR Experience</span>
                            </label>

                            <label
                                class="checkbox-card p-4 rounded-lg cursor-pointer flex flex-col items-center justify-center text-center">
                                <input type="checkbox" name="amenities[]" value="Console Gaming" class="hidden">
                                <i class="fas fa-gamepad text-2xl text-green-500 mb-2"></i>
                                <span class="text-sm font-medium">Console Gaming</span>
                            </label>

                            <label
                                class="checkbox-card p-4 rounded-lg cursor-pointer flex flex-col items-center justify-center text-center">
                                <input type="checkbox" name="amenities[]" value="Tournaments" class="hidden">
                                <i class="fas fa-trophy text-2xl text-yellow-500 mb-2"></i>
                                <span class="text-sm font-medium">Tournaments</span>
                            </label>
                        </div>
                    </div>

                    <!-- Infrastructure -->
                    <div>
                        <h3 class="text-md font-medium text-gray-700 mb-4">Infrastructure</h3>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                            <label
                                class="checkbox-card p-4 rounded-lg cursor-pointer flex flex-col items-center justify-center text-center">
                                <input type="checkbox" name="amenities[]" value="High-Speed Internet" class="hidden">
                                <i class="fas fa-wifi text-2xl text-indigo-500 mb-2"></i>
                                <span class="text-sm font-medium">High-Speed Internet</span>
                            </label>

                            <label
                                class="checkbox-card p-4 rounded-lg cursor-pointer flex flex-col items-center justify-center text-center">
                                <input type="checkbox" name="amenities[]" value="Snack Bar" class="hidden">
                                <i class="fas fa-utensils text-2xl text-red-500 mb-2"></i>
                                <span class="text-sm font-medium">Snack Bar</span>
                            </label>

                            <label
                                class="checkbox-card p-4 rounded-lg cursor-pointer flex flex-col items-center justify-center text-center">
                                <input type="checkbox" name="amenities[]" value="Comfort Seating" class="hidden">
                                <i class="fas fa-couch text-2xl text-orange-500 mb-2"></i>
                                <span class="text-sm font-medium">Comfort Seating</span>
                            </label>

                            <label
                                class="checkbox-card p-4 rounded-lg cursor-pointer flex flex-col items-center justify-center text-center">
                                <input type="checkbox" name="amenities[]" value="AC Environment" class="hidden">
                                <i class="fas fa-snowflake text-2xl text-cyan-500 mb-2"></i>
                                <span class="text-sm font-medium">AC Environment</span>
                            </label>
                        </div>
                    </div>

                    <!-- Additional Services -->
                    <div>
                        <h3 class="text-md font-medium text-gray-700 mb-4">Additional Services</h3>
                        <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                            <label
                                class="checkbox-card p-4 rounded-lg cursor-pointer flex flex-col items-center justify-center text-center">
                                <input type="checkbox" name="amenities[]" value="Food & Beverages" class="hidden">
                                <i class="fas fa-pizza-slice text-2xl text-red-400 mb-2"></i>
                                <span class="text-sm font-medium">Food & Beverages</span>
                            </label>

                            <label
                                class="checkbox-card p-4 rounded-lg cursor-pointer flex flex-col items-center justify-center text-center">
                                <input type="checkbox" name="amenities[]" value="Weekly Tournaments" class="hidden">
                                <i class="fas fa-calendar-week text-2xl text-green-400 mb-2"></i>
                                <span class="text-sm font-medium">Weekly Tournaments</span>
                            </label>

                            <label
                                class="checkbox-card p-4 rounded-lg cursor-pointer flex flex-col items-center justify-center text-center">
                                <input type="checkbox" name="amenities[]" value="Gaming Communities" class="hidden">
                                <i class="fas fa-users text-2xl text-blue-400 mb-2"></i>
                                <span class="text-sm font-medium">Gaming Communities</span>
                            </label>

                            <label
                                class="checkbox-card p-4 rounded-lg cursor-pointer flex flex-col items-center justify-center text-center">
                                <input type="checkbox" name="amenities[]" value="Coaching Sessions" class="hidden">
                                <i class="fas fa-chalkboard-teacher text-2xl text-purple-400 mb-2"></i>
                                <span class="text-sm font-medium">Coaching Sessions</span>
                            </label>

                            <label
                                class="checkbox-card p-4 rounded-lg cursor-pointer flex flex-col items-center justify-center text-center">
                                <input type="checkbox" name="amenities[]" value="Birthday Parties" class="hidden">
                                <i class="fas fa-birthday-cake text-2xl text-pink-400 mb-2"></i>
                                <span class="text-sm font-medium">Birthday Parties</span>
                            </label>

                            <label
                                class="checkbox-card p-4 rounded-lg cursor-pointer flex flex-col items-center justify-center text-center">
                                <input type="checkbox" name="amenities[]" value="LAN Parties" class="hidden">
                                <i class="fas fa-network-wired text-2xl text-gray-500 mb-2"></i>
                                <span class="text-sm font-medium">LAN Parties</span>
                            </label>
                        </div>
                    </div>

                    <!-- Other Features -->
                    <div>
                        <h3 class="text-md font-medium text-gray-700 mb-4">Other Features</h3>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                            <label
                                class="checkbox-card p-4 rounded-lg cursor-pointer flex flex-col items-center justify-center text-center">
                                <input type="checkbox" name="amenities[]" value="Free WiFi" class="hidden">
                                <i class="fas fa-wifi text-2xl text-blue-500 mb-2"></i>
                                <span class="text-sm font-medium">Free WiFi</span>
                            </label>

                            <label
                                class="checkbox-card p-4 rounded-lg cursor-pointer flex flex-col items-center justify-center text-center">
                                <input type="checkbox" name="amenities[]" value="Flood Lights" class="hidden">
                                <i class="fas fa-lightbulb text-2xl text-yellow-500 mb-2"></i>
                                <span class="text-sm font-medium">Flood Lights</span>
                            </label>

                            <label
                                class="checkbox-card p-4 rounded-lg cursor-pointer flex flex-col items-center justify-center text-center">
                                <input type="checkbox" name="amenities[]" value="Locker Facility" class="hidden">
                                <i class="fas fa-lock text-2xl text-gray-600 mb-2"></i>
                                <span class="text-sm font-medium">Locker Facility</span>
                            </label>

                            <label
                                class="checkbox-card p-4 rounded-lg cursor-pointer flex flex-col items-center justify-center text-center">
                                <input type="checkbox" name="amenities[]" value="Parking" class="hidden">
                                <i class="fas fa-parking text-2xl text-green-600 mb-2"></i>
                                <span class="text-sm font-medium">Parking</span>
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="section-divider"></div>

            <!-- Games Section -->
            <div class="mb-10">
                <div class="section-header">
                    <div class="section-number">5</div>
                    <h2 class="text-lg font-semibold text-gray-800">Games Information</h2>
                </div>
                <p class="text-sm text-gray-500 mb-6 ml-9">Details about the games you offer</p>

                <div class="space-y-6 ml-9">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Types of Games Available</label>
                            <div class="space-y-3 bg-gray-50 p-4 rounded-lg">
                                <label class="flex items-center">
                                    <input type="checkbox" name="game_types[]" value="Console Gaming (PS5/Xbox)"
                                        class="rounded text-green-500 focus:ring-green-500">
                                    <span class="ml-2 text-sm">Console Gaming (PS5/Xbox)</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" name="game_types[]" value="VR Gaming"
                                        class="rounded text-green-500 focus:ring-green-500">
                                    <span class="ml-2 text-sm">VR Gaming</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" name="game_types[]" value="Arcade Games"
                                        class="rounded text-green-500 focus:ring-green-500">
                                    <span class="ml-2 text-sm">Arcade Games</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" name="game_types[]" value="PC Gaming"
                                        class="rounded text-green-500 focus:ring-green-500">
                                    <span class="ml-2 text-sm">PC Gaming</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" name="game_types[]" value="Board Games"
                                        class="rounded text-green-500 focus:ring-green-500">
                                    <span class="ml-2 text-sm">Board Games</span>
                                </label>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Popular Games List</label>
                            <textarea name="popular_games" rows="4"
                                class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                                placeholder="List popular games available, e.g., Call of Duty, FIFA, GTA V, Valorant, Minecraft..."></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="section-divider"></div>

            <!-- Pricing Section -->
            <div class="mb-10">
                <div class="section-header">
                    <div class="section-number">6</div>
                    <h2 class="text-lg font-semibold text-gray-800">Pricing Information</h2>
                </div>
                <p class="text-sm text-gray-500 mb-6 ml-9">Set your pricing structure</p>

                <div class="space-y-6 ml-9">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Price per Hour (₹)</label>
                            <input type="number" name="price"
                                class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                                placeholder="e.g., 500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Day Pass Price (₹)</label>
                            <input type="number" name="day_pass_price"
                                class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                                placeholder="e.g., 1500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Monthly Membership Price
                                (₹)</label>
                            <input type="number" name="monthly_price"
                                class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                                placeholder="e.g., 5000">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Charges and Time Limits
                            Details</label>
                        <textarea name="game_charges" rows="2"
                            class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                            placeholder="e.g., ₹200/hour for console games, ₹500/hour for VR, unlimited time with package..."></textarea>
                    </div>
                </div>
            </div>

            <div class="section-divider"></div>

            <!-- Operating Information -->
            <div class="mb-10">
                <div class="section-header">
                    <div class="section-number">7</div>
                    <h2 class="text-lg font-semibold text-gray-800">Operating Information</h2>
                </div>
                <p class="text-sm text-gray-500 mb-6 ml-9">When and how you operate</p>

                <div class="space-y-6 ml-9">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Operating Hours</label>
                            <textarea name="operating_hours" rows="2"
                                class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                                placeholder="e.g., 10 AM – 11 PM, open on weekends and holidays..."></textarea>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Safety Measures & Age
                                Restrictions</label>
                            <textarea name="safety_measures" rows="2"
                                class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                                placeholder="e.g., Sanitized equipment, adult supervision for under 12, age 18+ for VR games..."></textarea>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Location</label>
                        <input type="text" name="location"
                            class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                            placeholder="e.g., M.J. College Road near xyz">
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex justify-end space-x-4 pt-4">
                <button type="button"
                    class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition duration-150">Cancel</button>
                <button type="submit"
                    class="px-6 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600 font-medium transition duration-150 flex items-center">
                    <i class="fas fa-save mr-2"></i> Save Changes
                </button>
            </div>
        </form>
    </div>

    <script>
        // Simple image upload preview
        document.querySelectorAll('input[type="file"]').forEach(input => {
            input.addEventListener('change', function () {
                if (this.files && this.files[0]) {
                    const reader = new FileReader();
                    const label = this.parentElement;

                    reader.onload = function (e) {
                        // Create image element
                        const img = document.createElement('img');
                        img.src = e.target.result;
                        img.className = "w-full h-full object-cover rounded-lg absolute inset-0 z-10";

                        // Ensure label has relative positioning for absolute image
                        label.classList.add('relative');

                        // Remove existing icon if present
                        const icon = label.querySelector('i');
                        if (icon) icon.style.display = 'none';

                        // Remove existing image if present
                        const existingImg = label.querySelector('img');
                        if (existingImg) existingImg.remove();

                        // Append new image
                        label.appendChild(img);
                    }

                    reader.readAsDataURL(this.files[0]);
                }
            });
        });

        // Checkbox card selection
        document.querySelectorAll('.checkbox-card').forEach(card => {
            const checkbox = card.querySelector('input[type="checkbox"]');

            card.addEventListener('click', () => {
                checkbox.checked = !checkbox.checked;
                if (checkbox.checked) {
                    card.classList.add('selected');
                } else {
                    card.classList.remove('selected');
                }
            });
        });
    </script>
    <?php include "../layouts/footer.php"; ?>

    <?php
    include 'connection.php';

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        // Map form data
        $owner_id = $_SESSION['owner_id'] ?? 0;
        $zone_name = $_POST['spot_name'] ?? '';
        $location = $_POST['location'] ?? '';
        $spot_description = $_POST['description'] ?? '';
        $owner_name = $_POST['owner_name'] ?? '';
        $contact_number = $_POST['contact'] ?? '';
        $email_address = $_POST['email'] ?? '';

        // Stats
        $station_count = isset($_POST['station_count']) ? (int) $_POST['station_count'] : 0;
        $total_games = isset($_POST['total_games']) ? (int) $_POST['total_games'] : 0;
        $rating = isset($_POST['rating']) ? (float) $_POST['rating'] : 0.0;

        // Pricing
        $price_per_hour = isset($_POST['price']) ? (float) $_POST['price'] : 0.0;
        $day_pass_price = isset($_POST['day_pass_price']) ? (float) $_POST['day_pass_price'] : 0.0;
        $monthly_price = isset($_POST['monthly_price']) ? (float) $_POST['monthly_price'] : 0.0;

        // Social Media
        $facebook_url = $_POST['facebook_url'] ?? '';
        $instagram_url = $_POST['instagram_url'] ?? '';
        $twitter_url = $_POST['twitter_url'] ?? '';
        $website_url = $_POST['website_url'] ?? '';

        // Lists and Arrays
        $popular_games = $_POST['popular_games'] ?? '';
        $amenities = $_POST['amenities'] ?? [];
        $amenities_string = implode(', ', $amenities);

        $food_beverages_available = in_array("Food & Beverages", $amenities) ? 1 : 0;

        $operating_hours = $_POST['operating_hours'] ?? '';
        $safety_measures = $_POST['safety_measures'] ?? '';
        $charges_and_time_limits = $_POST['game_charges'] ?? '';

        // Game Types
        $game_types = $_POST['game_types'] ?? [];
        $game_console = in_array("Console Gaming (PS5/Xbox)", $game_types) ? 1 : 0;
        $game_vr = in_array("VR Gaming", $game_types) ? 1 : 0;
        $game_arcade = in_array("Arcade Games", $game_types) ? 1 : 0;
        $game_pc = in_array("PC Gaming", $game_types) ? 1 : 0;
        $game_board = in_array("Board Games", $game_types) ? 1 : 0;

        // Insert Query
        $sql = "INSERT INTO gaming_zones (
        owner_id, zone_name, spot_description, owner_name, contact_number, email_address,
        price_per_hour,location,
        station_count, total_games, rating,
        day_pass_price, monthly_price,
        facebook_url, instagram_url, twitter_url, website_url,
        popular_games, amenities, food_beverages_available,
        operating_hours, safety_measures, charges_and_time_limits,
        game_console, game_vr, game_arcade, game_pc, game_board
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);
        if ($stmt) {
            $stmt->bind_param(
                "isssssdsiidddsssssiisssiiiii",
                $owner_id,
                $zone_name,
                $spot_description,
                $owner_name,
                $contact_number,
                $email_address,
                $price_per_hour,
                $location,
                $station_count,
                $total_games,
                $rating,
                $day_pass_price,
                $monthly_price,
                $facebook_url,
                $instagram_url,
                $twitter_url,
                $website_url,
                $popular_games,
                $amenities_string,
                $food_beverages_available,
                $operating_hours,
                $safety_measures,
                $charges_and_time_limits,
                $game_console,
                $game_vr,
                $game_arcade,
                $game_pc,
                $game_board
            );


            if ($stmt->execute()) {
                $gaming_zone_id = $conn->insert_id;

                // Handle image uploads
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

                        // Explicitly define and check target directory
                        $targetDir = str_replace('\\', '/', __DIR__) . "/uploads/gaming/";

                        if (!file_exists($targetDir)) {
                            if (!mkdir($targetDir, 0777, true)) {
                                $uploadErrors[] = "Failed to create directory: $targetDir";
                                error_log("Failed to create directory: $targetDir");
                                continue;
                            }
                        }

                        if (!is_writable($targetDir)) {
                            $uploadErrors[] = "Directory not writable: $targetDir";
                            error_log("Directory not writable: $targetDir");
                            continue;
                        }

                        // Generate unique filename
                        $newFileName = time() . '_' . $i . '_' . basename($imageName);
                        $targetPath = $targetDir . $newFileName;
                        $dbPath = "uploads/gaming/" . $newFileName;

                        if (move_uploaded_file($imageTmp, $targetPath)) {
                            $stmt_img = $conn->prepare("INSERT INTO gaming_zone_images (gaming_zone_id, image_path) VALUES (?, ?)");
                            if ($stmt_img) {
                                $stmt_img->bind_param("is", $gaming_zone_id, $dbPath);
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
                            $uploadErrors[] = "Failed to move uploaded file: $imageName to $targetPath";
                            error_log("Failed to move uploaded file: $imageName to $targetPath");
                        }
                    }
                }

                if (empty($uploadErrors)) {
                    echo "<script>alert('Gaming Zone added successfully!'); window.location.href='../includes/index.php';</script>";
                } else {
                    $errorMsg = implode("\\n", $uploadErrors);
                    echo "<script>alert('Gaming Zone added with some upload errors:\\n$errorMsg'); window.location.href='../includes/index.php';</script>";
                }
            } else {
                echo "Execute failed: " . $stmt->error;
            }

            $stmt->close();
            $conn->close();
        }
    }
    ?>