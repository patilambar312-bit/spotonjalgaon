<?php
include 'includes/db_connection.php';
$current_page = 'availability-calendar.php';

// Start session to get owner_id
// session_start(); // Removed redundant session_start() call
if (!isset($_SESSION['owner_id'])) {
    // Redirect to login page if owner_id is not set
    header("Location: login.php");
    exit();
}
$owner_id = $_SESSION['owner_id'];

// Fetch Owner's Spots for Dropdown
$spots = [];
$tables = ['turfs', 'halls', 'gaming_zones', 'libraries'];
foreach ($tables as $table) {
    $nameCol = '';
    if ($table == 'turfs')
        $nameCol = 'turf_name';
    elseif ($table == 'halls')
        $nameCol = 'hall_name';
    elseif ($table == 'gaming_zones')
        $nameCol = 'zone_name';
    elseif ($table == 'libraries')
        $nameCol = 'library_name';

    // Check if the name column exists for the table
    $checkColSql = "SHOW COLUMNS FROM $table LIKE '$nameCol'";
    $colResult = $conn->query($checkColSql);
    if ($colResult && $colResult->num_rows > 0) {
        $sql = "SELECT id, $nameCol as name FROM $table WHERE owner_id = $owner_id";
        $result = $conn->query($sql);
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $row['type'] = $table;
                $spots[] = $row;
            }
        } else {
            // Handle query error
            error_log("Error fetching spots from $table: " . $conn->error);
        }
    } else {
        // Handle case where name column doesn't exist (e.g., for 'libraries' if it uses 'library_name' but the column is different)
        error_log("Column '$nameCol' not found in table '$table'.");
    }
}

// Fetch Confirmed Bookings
$availabilityData = [];
// Assuming 'bookings' table has 'booking_date', 'status', 'owner_id' columns
$sql = "SELECT booking_date, status FROM bookings WHERE owner_id = $owner_id AND (status = 'Confirmed' OR status = 'Completed')";
$result = $conn->query($sql);
if ($result) {
    while ($row = $result->fetch_assoc()) {
        // Format date as YYYY-MM-DD
        $date = date('Y-m-d', strtotime($row['booking_date']));
        $availabilityData[$date] = 'booked'; // Mark as booked if confirmed or completed
    }
} else {
    error_log("Error fetching bookings: " . $conn->error);
}

// Convert to JSON for JS
$availabilityJson = json_encode($availabilityData);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SpotOnJalgaon - Availability Calendar</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        /* Page specific styles */
        .calendar-controls {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .calendar-nav {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .calendar-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: #1e293b;
            min-width: 200px;
            text-align: center;
        }

        .btn-nav {
            background: none;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            padding: 8px 12px;
            cursor: pointer;
            color: #475569;
            transition: all 0.3s;
        }

        .btn-nav:hover {
            background-color: #f8fafc;
            border-color: #94a3b8;
        }

        .spot-selector {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .spot-selector select {
            padding: 8px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            background-color: white;
            color: #475569;
        }

        .calendar-legend {
            display: flex;
            gap: 20px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .legend-item {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.9rem;
            color: #475569;
        }

        .legend-color {
            width: 20px;
            height: 20px;
            border-radius: 4px;
        }

        .legend-available {
            background-color: #d1fae5;
            border: 1px solid #10b981;
        }

        .legend-booked {
            background-color: #fef3c7;
            border: 1px solid #f59e0b;
        }

        .legend-blocked {
            background-color: #fee2e2;
            border: 1px solid #ef4444;
        }

        .calendar-container {
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            overflow: hidden;
        }

        .calendar-header {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            background-color: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
        }

        .calendar-day-header {
            padding: 15px 10px;
            text-align: center;
            font-weight: 600;
            color: #475569;
            font-size: 0.9rem;
        }

        .calendar-grid {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
        }

        .calendar-date {
            min-height: 100px;
            padding: 10px;
            border: 1px solid #e2e8f0;
            background-color: white;
            cursor: pointer;
            transition: all 0.3s;
            position: relative;
            user-select: none;
        }

        .calendar-date:hover {
            background-color: #f8fafc;
        }

        .date-number {
            font-weight: 500;
            margin-bottom: 5px;
            color: #1e293b;
        }

        .date-status {
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 0.8rem;
            margin-top: 5px;
        }

        .status-available {
            background-color: #d1fae5;
            color: #065f46;
        }

        .status-booked {
            background-color: #fef3c7;
            color: #92400e;
        }

        .status-blocked {
            background-color: #fee2e2;
            color: #991b1b;
        }

        .status-other-month {
            background-color: #f8fafc;
            color: #94a3b8;
        }

        .status-other-month .date-number {
            color: #94a3b8;
        }

        .status-actions {
            display: flex;
            gap: 5px;
            margin-top: 8px;
            flex-wrap: wrap;
        }

        .status-btn {
            padding: 3px 6px;
            border: none;
            border-radius: 4px;
            font-size: 0.7rem;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-available {
            background-color: #d1fae5;
            color: #065f46;
        }

        .btn-booked {
            background-color: #fef3c7;
            color: #92400e;
        }

        .btn-blocked {
            background-color: #fee2e2;
            color: #991b1b;
        }

        .status-btn:hover {
            opacity: 0.8;
        }

        .bulk-actions {
            display: flex;
            gap: 15px;
            margin-top: 25px;
            padding-top: 20px;
            border-top: 1px solid #e2e8f0;
            flex-wrap: wrap;
        }

        .btn-bulk {
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn-bulk-available {
            background-color: #d1fae5;
            color: #065f46;
            border: 1px solid #10b981;
        }

        .btn-bulk-blocked {
            background-color: #fee2e2;
            color: #991b1b;
            border: 1px solid #ef4444;
        }

        .btn-bulk:hover {
            transform: translateY(-2px);
        }

        @media (max-width: 768px) {
            .calendar-controls {
                flex-direction: column;
                align-items: flex-start;
            }

            .calendar-date {
                min-height: 80px;
                padding: 5px;
            }

            .date-number {
                font-size: 0.9rem;
            }

            .status-actions {
                flex-direction: column;
            }

            .status-btn {
                padding: 2px 4px;
                font-size: 0.6rem;
            }
        }

        @media (max-width: 480px) {
            .calendar-day-header {
                padding: 10px 5px;
                font-size: 0.8rem;
            }

            .calendar-date {
                min-height: 70px;
            }

            .date-status {
                font-size: 0.7rem;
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
                <!-- Calendar Controls -->
                <div class="calendar-controls">
                    <div class="calendar-nav">
                        <button class="btn-nav" id="prevMonth">
                            <i class="fas fa-chevron-left"></i>
                        </button>
                        <div class="calendar-title" id="calendarTitle"></div>
                        <button class="btn-nav" id="nextMonth">
                            <i class="fas fa-chevron-right"></i>
                        </button>
                    </div>

                    <div class="spot-selector">
                        <label for="spotSelect">Select Spot:</label>
                        <select id="spotSelect">
                            <option value="all">All Spots</option>
                            <?php foreach ($spots as $spot): ?>
                                <option value="<?= $spot['id'] ?>"><?= htmlspecialchars($spot['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <!-- Legend -->
                <div class="calendar-legend">
                    <div class="legend-item">
                        <div class="legend-color legend-available"></div>
                        <span>Available (✓)</span>
                    </div>
                    <div class="legend-item">
                        <div class="legend-color legend-booked"></div>
                        <span>Booked (🔒)</span>
                    </div>
                    <div class="legend-item">
                        <div class="legend-color legend-blocked"></div>
                        <span>Blocked (❌)</span>
                    </div>
                </div>

                <!-- Calendar Grid -->
                <div class="calendar-container">
                    <div class="calendar-header">
                        <div class="calendar-day-header">Sun</div>
                        <div class="calendar-day-header">Mon</div>
                        <div class="calendar-day-header">Tue</div>
                        <div class="calendar-day-header">Wed</div>
                        <div class="calendar-day-header">Thu</div>
                        <div class="calendar-day-header">Fri</div>
                        <div class="calendar-day-header">Sat</div>
                    </div>
                    <div class="calendar-grid" id="calendarGrid">
                        <!-- Calendar dates will be generated by JavaScript -->
                    </div>
                </div>

                <!-- Bulk Actions -->
                <div class="bulk-actions">
                    <button class="btn-bulk btn-bulk-available" id="bulkAvailable">
                        <i class="fas fa-check"></i>
                        Mark Selected as Available
                    </button>
                    <button class="btn-bulk btn-bulk-blocked" id="bulkBlocked">
                        <i class="fas fa-times"></i>
                        Mark Selected as Blocked
                    </button>
                </div>
            </div>
        </main>
    </div>

    <script>
        // Calendar data and state
        let currentDate = new Date();
        let selectedDates = new Set();
        // Inject PHP data into JS
        let availabilityData = <?= $availabilityJson ?>;

        // Initialize calendar
        document.addEventListener('DOMContentLoaded', function () {
            generateCalendar(currentDate);
            setupEventListeners();
        });

        // Generate calendar for given month
        function generateCalendar(date) {
            const calendarGrid = document.getElementById('calendarGrid');
            const calendarTitle = document.getElementById('calendarTitle');

            // Clear previous calendar
            calendarGrid.innerHTML = '';

            // Set calendar title
            calendarTitle.textContent = date.toLocaleString('default', { month: 'long', year: 'numeric' });

            // Get first day of month and number of days
            const firstDay = new Date(date.getFullYear(), date.getMonth(), 1);
            const lastDay = new Date(date.getFullYear(), date.getMonth() + 1, 0);
            const daysInMonth = lastDay.getDate();
            const startingDay = firstDay.getDay();

            // Add days from previous month
            const prevMonthLastDay = new Date(date.getFullYear(), date.getMonth(), 0).getDate();
            for (let i = startingDay - 1; i >= 0; i--) {
                const day = prevMonthLastDay - i;
                const dateKey = formatDateKey(new Date(date.getFullYear(), date.getMonth() - 1, day));
                createDateElement(day, 'other-month', dateKey);
            }

            // Add days from current month
            for (let day = 1; day <= daysInMonth; day++) {
                const dateKey = formatDateKey(new Date(date.getFullYear(), date.getMonth(), day));
                const status = availabilityData[dateKey] || 'available';
                createDateElement(day, status, dateKey);
            }

            // Add days from next month to complete grid
            const totalCells = 42; // 6 rows * 7 days
            const cellsUsed = startingDay + daysInMonth;
            for (let day = 1; day <= totalCells - cellsUsed; day++) {
                const dateKey = formatDateKey(new Date(date.getFullYear(), date.getMonth() + 1, day));
                createDateElement(day, 'other-month', dateKey);
            }
        }

        // Create a date element for the calendar
        function createDateElement(day, status, dateKey) {
            const dateElement = document.createElement('div');
            dateElement.className = `calendar-date status-${status}`;
            dateElement.dataset.date = dateKey;

            // Date number
            const dateNumber = document.createElement('div');
            dateNumber.className = 'date-number';
            dateNumber.textContent = day;
            dateElement.appendChild(dateNumber);

            // Status indicator
            if (status !== 'other-month') {
                const statusIndicator = document.createElement('div');
                statusIndicator.className = 'date-status';

                let statusText = '';
                let statusIcon = '';

                switch (status) {
                    case 'available':
                        statusText = 'Available';
                        statusIcon = '✓';
                        break;
                    case 'booked':
                        statusText = 'Booked';
                        statusIcon = '🔒';
                        break;
                    case 'blocked':
                        statusText = 'Blocked';
                        statusIcon = '❌';
                        break;
                }

                statusIndicator.innerHTML = `<span>${statusIcon} ${statusText}</span>`;
                dateElement.appendChild(statusIndicator);

                // Status action buttons (Only show if not booked, or if we want to allow overriding)
                // For now, let's allow basic toggling for demo, but in real app 'booked' might be immutable here
                const statusActions = document.createElement('div');
                statusActions.className = 'status-actions';

                if (status !== 'available') {
                    const availableBtn = document.createElement('button');
                    availableBtn.className = 'status-btn btn-available';
                    availableBtn.textContent = '✓ Available';
                    availableBtn.onclick = (e) => { e.stopPropagation(); updateDateStatus(dateKey, 'available'); };
                    statusActions.appendChild(availableBtn);
                }

                if (status !== 'booked') {
                    // Only show booked option if we want manual booking, but usually bookings come from users
                    // Keeping it for manual blocking/booking
                    const bookedBtn = document.createElement('button');
                    bookedBtn.className = 'status-btn btn-booked';
                    bookedBtn.textContent = '🔒 Booked';
                    bookedBtn.onclick = (e) => { e.stopPropagation(); updateDateStatus(dateKey, 'booked'); };
                    statusActions.appendChild(bookedBtn);
                }

                if (status !== 'blocked') {
                    const blockedBtn = document.createElement('button');
                    blockedBtn.className = 'status-btn btn-blocked';
                    blockedBtn.textContent = '❌ Blocked';
                    blockedBtn.onclick = (e) => { e.stopPropagation(); updateDateStatus(dateKey, 'blocked'); };
                    statusActions.appendChild(blockedBtn);
                }

                dateElement.appendChild(statusActions);

                // Click to select for bulk actions
                dateElement.addEventListener('click', function (e) {
                    if (!e.target.classList.contains('status-btn')) {
                        this.classList.toggle('selected');
                        if (this.classList.contains('selected')) {
                            selectedDates.add(dateKey);
                        } else {
                            selectedDates.delete(dateKey);
                        }
                    }
                });
            }

            document.getElementById('calendarGrid').appendChild(dateElement);
        }

        // Format date as YYYY-MM-DD for use as key
        function formatDateKey(date) {
            // Adjust for timezone offset to avoid date shifting
            const offset = date.getTimezoneOffset();
            const adjustedDate = new Date(date.getTime() - (offset * 60 * 1000));
            return adjustedDate.toISOString().split('T')[0];
        }

        // Update status for a specific date
        function updateDateStatus(dateKey, status) {
            availabilityData[dateKey] = status;

            // Update the UI
            const dateElement = document.querySelector(`[data-date="${dateKey}"]`);
            if (dateElement) {
                // Remove all status classes
                dateElement.classList.remove('status-available', 'status-booked', 'status-blocked');
                // Add new status class
                dateElement.classList.add(`status-${status}`);

                // Update status text
                const statusIndicator = dateElement.querySelector('.date-status');
                let statusText = '';
                let statusIcon = '';

                switch (status) {
                    case 'available':
                        statusText = 'Available';
                        statusIcon = '✓';
                        break;
                    case 'booked':
                        statusText = 'Booked';
                        statusIcon = '🔒';
                        break;
                    case 'blocked':
                        statusText = 'Blocked';
                        statusIcon = '❌';
                        break;
                }

                statusIndicator.innerHTML = `<span>${statusIcon} ${statusText}</span>`;
            }
        }

        // Set up event listeners
        function setupEventListeners() {
            // Month navigation
            document.getElementById('prevMonth').addEventListener('click', function () {
                currentDate.setMonth(currentDate.getMonth() - 1);
                generateCalendar(currentDate);
            });

            document.getElementById('nextMonth').addEventListener('click', function () {
                currentDate.setMonth(currentDate.getMonth() + 1);
                generateCalendar(currentDate);
            });

            // Spot selector
            document.getElementById('spotSelect').addEventListener('change', function () {
                // In a real app, this would filter the calendar by selected spot
                // For now, we just reload the page with a query param or alert
                // window.location.href = '?spot_id=' + this.value;
                alert(`Calendar view updated for: ${this.options[this.selectedIndex].text}`);
            });

            // Bulk actions
            document.getElementById('bulkAvailable').addEventListener('click', function () {
                if (selectedDates.size === 0) {
                    alert('Please select dates first by clicking on them.');
                    return;
                }

                selectedDates.forEach(dateKey => {
                    updateDateStatus(dateKey, 'available');
                });

                // Clear selection
                document.querySelectorAll('.calendar-date.selected').forEach(el => el.classList.remove('selected'));
                selectedDates.clear();
            });

            document.getElementById('bulkBlocked').addEventListener('click', function () {
                if (selectedDates.size === 0) {
                    alert('Please select dates first by clicking on them.');
                    return;
                }

                selectedDates.forEach(dateKey => {
                    updateDateStatus(dateKey, 'blocked');
                });

                // Clear selection
                document.querySelectorAll('.calendar-date.selected').forEach(el => el.classList.remove('selected'));
                selectedDates.clear();
            });
        }
    </script>
</body>

</html>