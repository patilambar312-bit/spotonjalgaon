<?php
include 'includes/db_connection.php';
$current_page = 'dashboard.php';

// Get current owner ID
$owner_id = $_SESSION['owner_id'];

// 1. Get Total Active Spots (Count from all spot tables)
$total_spots = 0;
$tables = ['turfs', 'halls', 'gaming_zones', 'libraries'];
foreach ($tables as $table) {
  $sql = "SELECT COUNT(*) as count FROM $table WHERE owner_id = $owner_id";
  if ($result = $conn->query($sql)) {
    $row = $result->fetch_assoc();
    $total_spots += $row['count'];
  }
}

// 2. Get New Booking Requests (Pending)
$sql_bookings = "SELECT COUNT(*) as count FROM bookings WHERE owner_id = $owner_id AND status = 'Pending'";
$result_bookings = $conn->query($sql_bookings);
$pending_bookings = 0;
if ($result_bookings) {
  $row = $result_bookings->fetch_assoc();
  $pending_bookings = $row['count'];
}

// 3. Get Recent Bookings
$sql_recent = "SELECT * FROM bookings WHERE owner_id = $owner_id ORDER BY created_at DESC LIMIT 5";
$result_recent = $conn->query($sql_recent);

// 4. Get Earnings (This Month)
$this_month_earnings = 0;
$current_month = date('m');
$current_year_earnings = date('Y');

$tables_with_price_col = [
  'turfs' => 'price_per_hour',
  'gaming_zones' => 'price_per_hour',
  'libraries' => 'price_per_hour',
  'halls' => 'price'
];

foreach ($tables_with_price_col as $table => $price_col) {
  // We join bookings with the spot table using the requested columns based on user feedback
  $sql_earnings = "
    SELECT SUM(t.$price_col) as total
    FROM bookings b
    JOIN $table t ON b.spot_id = t.id
    WHERE b.owner_id = $owner_id 
      AND b.status = 'Confirmed' 
      AND b.spot_type = '$table'
      AND MONTH(b.booking_date) = $current_month
      AND YEAR(b.booking_date) = $current_year_earnings
  ";
  if ($result_earnings = $conn->query($sql_earnings)) {
    $row = $result_earnings->fetch_assoc();
    if ($row['total']) {
      $this_month_earnings += $row['total'];
    }
  }
}

// 5. Get Monthly Booking Counts for Chart
$monthly_bookings = array_fill(1, 12, 0);
$current_year = date('Y');
$sql_chart = "SELECT MONTH(booking_date) as month, COUNT(*) as count 
              FROM bookings 
              WHERE owner_id = $owner_id AND YEAR(booking_date) = $current_year 
              GROUP BY MONTH(booking_date)";
$result_chart = $conn->query($sql_chart);
if ($result_chart) {
  while ($row = $result_chart->fetch_assoc()) {
    $monthly_bookings[$row['month']] = $row['count'];
  }
}
$chart_data = implode(',', array_values($monthly_bookings));
?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>SpotOnJalgaon - Owner Dashboard</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="css/style.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body>
  <div class="app">

    <?php include 'includes/header.php'; ?>
    <?php include 'includes/sidebar.php'; ?>

    <main class="main-content">
      <!-- Top stat cards -->
      <div class="grid-4">
        <div class="card">
          <h4 class="text-muted" style="margin-bottom:10px; font-size:13px;">Total Active Spots</h4>
          <div class="value" style="font-size:20px; font-weight:700;"><?= $total_spots ?></div>
        </div>
        <div class="card">
          <h4 class="text-muted" style="margin-bottom:10px; font-size:13px;">New Booking Requests</h4>
          <div class="value" style="font-size:20px; font-weight:700;"><?= $pending_bookings ?> Pending</div>
        </div>
        <div class="card">
          <h4 class="text-muted" style="margin-bottom:10px; font-size:13px;">Earnings (This Month)</h4>
          <div class="value" style="font-size:20px; font-weight:700;">₹<?= number_format($this_month_earnings) ?></div>
        </div>
        <div class="card">
          <h4 class="text-muted" style="margin-bottom:10px; font-size:13px;">Overall Rating</h4>
          <div class="value" style="font-size:20px; font-weight:700;">⭐ 4.5</div>
        </div>
      </div>

      <div style="display:flex; gap:16px; flex-wrap:wrap;">
        <div style="flex:2; display:flex; flex-direction:column; gap:16px;">

          <div class="card">
            <h4 class="text-muted" style="margin-bottom:10px; font-size:13px;">Bookings Analytics</h4>
            <div class="chart-container" style="position: relative; height: 240px; width:100%">
              <canvas id="bookingsChart"></canvas>
            </div>
          </div>

          <div class="card">
            <h4 class="text-muted" style="margin-bottom:10px; font-size:13px;">Recent Bookings</h4>
            <table style="width:100%; border-collapse:collapse;">
              <thead>
                <tr>
                  <th style="background:#eef2ff; padding:12px; text-align:left; font-size:13px; color:#334155; border-bottom:1px solid #e6eef9;">
                    Customer</th>
                  <th style="background:#eef2ff; padding:12px; text-align:left; font-size:13px; color:#334155; border-bottom:1px solid #e6eef9;">
                    Spot Type</th>
                  <th style="background:#eef2ff; padding:12px; text-align:left; font-size:13px; color:#334155; border-bottom:1px solid #e6eef9;">
                    Date & Time</th>
                  <th style="background:#eef2ff; padding:12px; text-align:left; font-size:13px; color:#334155; border-bottom:1px solid #e6eef9;">
                    Status</th>
                </tr>
              </thead>
              <tbody>
                <?php if ($result_recent && $result_recent->num_rows > 0): ?>
                  <?php while ($row = $result_recent->fetch_assoc()): ?>
                    <tr>
                      <td style="padding:12px; border-bottom:1px solid #f1f5f9; font-size:14px; color:#0f1724;">
                        <?= htmlspecialchars($row['customer_name']) ?>
                      </td>
                      <td style="padding:12px; border-bottom:1px solid #f1f5f9; font-size:14px; color:#0f1724;">
                        <?= htmlspecialchars($row['spot_type']) ?>
                      </td>
                      <td style="padding:12px; border-bottom:1px solid #f1f5f9; font-size:14px; color:#0f1724;">
                        <?= htmlspecialchars($row['booking_date']) ?><br>
                        <span style="font-size:12px; color:#64748b;"><?= htmlspecialchars($row['booking_time']) ?></span>
                      </td>
                      <td style="padding:12px; border-bottom:1px solid #f1f5f9; font-size:14px;">
                        <span class="status-badge status-<?= strtolower($row['status']) == 'pending' ? 'pending' : 'active' ?>">
                          <?= htmlspecialchars($row['status']) ?>
                        </span>
                      </td>
                    </tr>
                  <?php endwhile; ?>
                <?php else: ?>
                  <tr>
                    <td colspan="4" style="padding:12px; text-align:center; color:#64748b;">No recent bookings found.</td>
                  </tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>

        </div>

        <div style="flex:1; display:flex; flex-direction:column; gap:16px;">
          <div class="card">
            <h4 class="text-muted" style="margin-bottom:10px; font-size:13px;">Quick Actions</h4>
            <div style="display:flex; flex-direction:column; gap:8px; margin-top:8px;">
              <a href="add-new-spot.php" class="btn btn-primary" style="justify-content:center;">Add New Spot</a>
              <a href="booking-requests.php" class="btn btn-primary" style="background:#06b6d4; justify-content:center;">Go to Bookings</a>
            </div>
          </div>
        </div>
      </div>

    </main>
  </div>
  <script>
    const ctx = document.getElementById('bookingsChart').getContext('2d');
    const bookingsChart = new Chart(ctx, {
      type: 'line',
      data: {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
        datasets: [{
          label: 'Bookings',
          data: [<?= $chart_data ?>],
          borderColor: '#3b82f6',
          backgroundColor: 'rgba(59, 130, 246, 0.1)',
          borderWidth: 3,
          tension: 0.4,
          fill: true,
          pointBackgroundColor: '#ffffff',
          pointBorderColor: '#3b82f6',
          pointBorderWidth: 2,
          pointRadius: 4,
          pointHoverRadius: 6
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: {
            display: false
          },
          tooltip: {
            backgroundColor: '#1e293b',
            padding: 12,
            titleFont: {
              size: 13
            },
            bodyFont: {
              size: 13
            },
            cornerRadius: 8,
            displayColors: false
          }
        },
        scales: {
          y: {
            beginAtZero: true,
            grid: {
              color: '#f1f5f9',
              borderDash: [5, 5]
            },
            ticks: {
              font: {
                size: 11
              },
              color: '#64748b',
              precision: 0
            },
            border: {
              display: false
            }
          },
          x: {
            grid: {
              display: false
            },
            ticks: {
              font: {
                size: 11
              },
              color: '#64748b'
            },
            border: {
              display: false
            }
          }
        }
      }
    });
  </script>
</body>
</html>