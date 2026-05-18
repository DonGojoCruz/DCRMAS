<?php
require_once('../php files/db_patient_appointments.php');

// Comprehensive session check
if (!isset($_SESSION['id']) || !isset($_SESSION['username'])) {
    header('location: patLogin.php');
    exit();
}

$firstName = $_SESSION['first_name'] ?? '';
$gender = $_SESSION['gender'] ?? '';
$username = $_SESSION['username'];

// Improved database connection with error handling
try {
    $db = new mysqli('localhost', 'root', '', 'db_system');
    if ($db->connect_error) {
        throw new Exception("Connection failed: " . $db->connect_error);
    }
} catch (Exception $e) {
    // Log the error and show user-friendly message
    error_log($e->getMessage());
    die("We're experiencing technical difficulties. Please try again later.");
}
// Fetch all upcoming appointments with sorting (latest first)
$upcomingQuery = "SELECT * 
                 FROM approved_requests 
                 WHERE username = ? 
                 AND status != 'completed' 
                 AND status != 'Completed'
                 AND status != 'cancelled'
                 ORDER BY STR_TO_DATE(created_at, '%Y-%m-%d') DESC, 
                          STR_TO_DATE(created_at, '%Y-%m-%d %H:%i:%s') DESC";

try {
    $upcomingStmt = $db->prepare($upcomingQuery);
    if (!$upcomingStmt) {
        throw new Exception("Prepare failed: " . $db->error);
    }
    
    $upcomingStmt->bind_param("s", $username);
    if (!$upcomingStmt->execute()) {
        throw new Exception("Execute failed: " . $upcomingStmt->error);
    }
    
    $upcomingResult = $upcomingStmt->get_result();
    $upcomingAppointments = $upcomingResult->fetch_all(MYSQLI_ASSOC);
    
    if (empty($upcomingAppointments)) {
        error_log("No upcoming appointments found for username: " . $username);
    }
} catch (Exception $e) {
    error_log($e->getMessage());
}



// Fetch all approval appointments with sorting (latest first)
$approvalQuery = "SELECT * 
                 FROM appointments 
                 WHERE username = ? 
                 AND status != 'completed' 
                 AND status != 'Completed'
                 AND status != 'cancelled'
                 ORDER BY STR_TO_DATE(created_at, '%Y-%m-%d') DESC, 
                          STR_TO_DATE(created_at, '%Y-%m-%d %H:%i:%s') DESC";
                 
try {
    $previousStmt = $db->prepare($approvalQuery);
    if (!$previousStmt) {
        throw new Exception("Prepare failed: " . $db->error);
    }
    
    $previousStmt->bind_param("s", $username);
    if (!$previousStmt->execute()) {
        throw new Exception("Execute failed: " . $previousStmt->error);
    }
    
    $previousResult = $previousStmt->get_result();
    $previousAppointments = $previousResult->fetch_all(MYSQLI_ASSOC);
    
    if (empty($previousAppointments)) {
        error_log("No previous appointments found for username: " . $username);
    }
} catch (Exception $e) {
    error_log($e->getMessage());
}

// Close statements and connection
$upcomingStmt->close();
$previousStmt->close();
$db->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> <!-- For current_timezone -->
    <link rel="stylesheet" href="patDashboard.css">
    <script src="AdminScript.js" defer></script>
 
</head>
<style>
.logout-confirm-dialog {
    display: none;
    position: fixed;
    z-index: 1000;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.5);
}
 
.logout-dialog-content {
    background-color: #fff;
    margin: 15% auto;
    padding: 20px;
    border-radius: 5px;
    width: 300px;
    text-align: center;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
}
 
.logout-dialog-buttons {
    margin-top: 20px;
}
 
.btn-confirm, .btn-cancel {
    padding: 8px 20px;
    margin: 0 10px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
}
 
.btn-confirm {
    background-color: #ea5455;
    color: white;
}
 
.btn-confirm:hover {
    background-color: #d64849;
}
 
.btn-cancel {
    background-color: #6c757d;
    color: white;
}
 
.btn-cancel:hover {
    background-color: #5a6268;
}
 
.top-header img {
    width: 55px;
    height: 50px;
    margin-right: 10px;
    border-radius: 20%;
}

</style>

<body>
    <!-- Top Header -->
    <div class="top-header">
        <div class="left-section">
            <img src="../receptionist_admin/pfp.jpg" alt="Profile Picture" class="profile-pic">
            <div class="logoDental">CHARMING SMILE<br>DENTAL CLINIC</div>
        </div>
        <div class="user-info">
            <div class='current-datetime'>
                <span id="datetime"></span>
            </div>
            <div class="profile"><i class="fas fa-user-circle"></i></div>
        </div>
    </div>
    
    <div class="main-wrapper">
        <div class="sidebar">
            <ul class="nav">
                <li class="active"><span onclick="window.location.href='patDashboard.php';"><i class="fas fa-tachometer-alt"></i> Dashboard</span></li>
                <li><span onclick="window.location.href='patAppointments.php';"><i class="fas fa-notes-medical"></i> Appointments</span></li>
                <li><span onclick="window.location.href='patCalendar.php';"><i class="fas fa-calendar-alt"></i> Calendar</span></li>
                <li><span onclick="window.location.href='patRecord.php';"><i class="fas fa-user"></i> Patient Account</span></li>
                <!-- <li><span onclick="window.location.href='patPayment.php';"><i class="fas fa-credit-card"></i> Payments</span></li> -->
                <li><span onclick="window.location.href='patPolicy.php';"><i class="fas fa-file-alt"></i> Policy</span></li>
            </ul>
            <ul class="nav logout-nav">
                <li><span onclick="showLogoutDialog();"><i class="fas fa-sign-out-alt"></i> Logout</span></li>
            </ul>
        </div>

        <div class="main-content">
            <div class="user-management">
                <div class="greeting">
                    <h1>Good day,<br>
                        <?php
                        if ($gender == 'Male') {
                            echo "Mr. " . htmlspecialchars($firstName);
                        } elseif ($gender == 'Female') {
                            echo "Ms. " . htmlspecialchars($firstName);
                        } else {
                            echo htmlspecialchars($firstName); // Fallback for other values
                        }
                        ?>
                    </h1>
                </div>

                <div class="appointment-section">
                    <h3>APPROVED APPOINTMENTS</h3>
                    <?php if (!empty($upcomingAppointments)): ?>
                        <?php foreach ($upcomingAppointments as $appointment): ?>
                            <div class="appointment-card">
                                <div class="date-display">
                                    <?php echo date('d M Y', strtotime($appointment['appointment_date'])); ?>
                                </div>
                                <div class="appointment-details">
                                    <div>
                                        <strong>Appointment No.</strong><br>
                                        <?php echo htmlspecialchars($appointment['patient_id']); ?>
                                    </div>
                                    <div>
                                        <strong>Treatment and Price (₱)</strong><br>
                                        <?php echo htmlspecialchars($appointment['treatment']); ?>
                                    </div>
                                    <div>
                                        <strong>Time</strong><br>
                                        <?php echo htmlspecialchars($appointment['appointment_time']); ?>
                                    </div>
                                    <div>
                                        <strong>Dentist</strong><br>
                                        <?php echo htmlspecialchars($appointment['dentist_name']); ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="appointment-card">
                            <div class="appointment-details">
                                <p>No approved appointments.</p>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="appointment-section">
                    <h3>FOR APPROVAL</h3>
                    <?php if (!empty($previousAppointments)): ?>
                        <?php foreach ($previousAppointments as $appointment): ?>
                            <div class="appointment-card">
                                <div class="date-display">
                                    <?php echo date('d M Y', strtotime($appointment['appointment_date'])); ?>
                                </div>
                                <div class="appointment-details">
                                    <div>
                                        <strong>Appointment No.</strong><br>
                                        <?php echo htmlspecialchars($appointment['appointment_id']); ?>
                                    </div>
                                    <div>
                                        <strong>Treatment and Price (₱)</strong><br>
                                        <?php echo htmlspecialchars($appointment['service_name']); ?>
                                    </div>
                                    <div>
                                        <strong>Time</strong><br>
                                        <?php echo htmlspecialchars($appointment['appointment_time']); ?>
                                    </div>
                                    <div>
                                        <strong>Dentist</strong><br>
                                        <?php echo htmlspecialchars($appointment['dentist_name']); ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="appointment-card">
                            <div class="appointment-details">
                                <p>No approval appointments yet.</p>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- <div class="payment-section">
                    <h3>PAYMENTS</h3>
                    <p>No pending payments.</p>
                </div> -->
            </div>
        </div>
    </div>
    <div id="logoutConfirmDialog" class="logout-confirm-dialog" style="display: none;">
        <div class="logout-dialog-content">
            <h3>Confirm Logout</h3>
            <p>Are you sure you want to logout?</p>
            <div class="logout-dialog-buttons">
                <button onclick="logout()" class="btn-confirm">Yes, Logout</button>
                <button onclick="closeLogoutDialog()" class="btn-cancel">Cancel</button>
            </div>
        </div>
    </div>

    <script>
        function fetchCurrentTime() {
            $.ajax({
                url: '../php files/current_timezone.php', // URL of the PHP script
                method: 'GET',
                success: function(data) {
                    $('#datetime').html(data); // Update the HTML with the fetched data
                },
                error: function() {
                    console.error('Error fetching time.');
                }
            });
        }

        // Fetch current time every second (1000 milliseconds)
        setInterval(fetchCurrentTime, 1000);

        // Initial call to display time immediately on page load
        fetchCurrentTime();

        
        document.addEventListener('DOMContentLoaded', function() {
            var dropdownButtons = document.querySelectorAll('.dropdown-btn');

            dropdownButtons.forEach(function(button) {
                button.addEventListener('click', function() {
                    // Toggle active class on the button
                    this.classList.toggle('active');

                    // Find the next sibling dropdown container
                    var dropdownContainer = this.nextElementSibling;

                    // Toggle dropdown visibility
                    if (dropdownContainer.style.display === 'block') {
                        dropdownContainer.style.display = 'none';
                    } else {
                        dropdownContainer.style.display = 'block';
                    }
                });
            });
        });

        // Add this new function for logout confirmation
        function confirmLogout() {
            if (confirm("Are you sure you want to logout?")) {
                window.location.href = 'logout.php';
            }
        }

        function showLogoutDialog() {
            document.getElementById('logoutConfirmDialog').style.display = 'block';
        }

        function closeLogoutDialog() {
            document.getElementById('logoutConfirmDialog').style.display = 'none';
        }

        function logout() {
            window.location.href = 'logout.php';
        }
</script>
</body>
</html>