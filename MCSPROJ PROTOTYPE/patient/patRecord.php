<?php
session_start();
include '../php files/config.php';

if (!isset($_SESSION['id'])) {
    header('location: patLogin.php');
    exit();
}

$id = $_SESSION['id'];

// Debugging: Check if the database connection is valid
if (!$db) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Initialize variables with default values
$firstName = $middleName = $lastName = $email = $gender = $birthdate = $mobile = $address = '';
$treatment = $appointment_time = $appointment_date = $dentist_name = ''; // Initialize appointment-related variables

// Query 1: Fetch user details from the `users` table
$query1 = "SELECT first_name, middle_name, last_name, email, gender, birthdate, mobile, address FROM users WHERE id = ?";
$stmt1 = mysqli_prepare($db, $query1);
if (!$stmt1) {
    die("Failed to prepare statement: " . mysqli_error($db));
}

// Bind parameters for Query 1
if (!mysqli_stmt_bind_param($stmt1, "i", $id)) {
    die("Failed to bind parameters: " . mysqli_stmt_error($stmt1));
}

// Execute Query 1
if (!mysqli_stmt_execute($stmt1)) {
    die("Failed to execute statement: " . mysqli_stmt_error($stmt1));
}

// Get result for Query 1
$result1 = mysqli_stmt_get_result($stmt1);

if ($user = mysqli_fetch_assoc($result1)) {
    $firstName = htmlspecialchars($user['first_name']);
    $middleName = htmlspecialchars($user['middle_name']);
    $lastName = htmlspecialchars($user['last_name']);
    $email = htmlspecialchars($user['email']);
    $gender = htmlspecialchars($user['gender']);
    $birthdate = htmlspecialchars($user['birthdate']);
    $mobile = htmlspecialchars($user['mobile']);
    $address = htmlspecialchars($user['address']);
} else {
    echo "No user found.";
}

// Close the first statement
mysqli_stmt_close($stmt1);

// Query 2: Fetch appointment details from the `approved_requests` table
$query2 = "SELECT treatment, appointment_time, appointment_date, dentist_name FROM approved_requests WHERE username = ?";
$stmt2 = mysqli_prepare($db, $query2);
if (!$stmt2) {
    die("Failed to prepare statement: " . mysqli_error($db));
}

// Bind parameters for Query 2
if (!mysqli_stmt_bind_param($stmt2, "s", $email)) { // Assuming `username` in `approved_requests` is the same as `email` in `users`
    die("Failed to bind parameters: " . mysqli_stmt_error($stmt2));
}

// Execute Query 2
if (!mysqli_stmt_execute($stmt2)) {
    die("Failed to execute statement: " . mysqli_stmt_error($stmt2));
}

// Get result for Query 2
$result2 = mysqli_stmt_get_result($stmt2);

if ($appointment = mysqli_fetch_assoc($result2)) {
    $treatment = htmlspecialchars($appointment['treatment']);
    $appointment_time = htmlspecialchars($appointment['appointment_time']);
    $appointment_date = htmlspecialchars($appointment['appointment_date']);
    $dentist_name = htmlspecialchars($appointment['dentist_name']);
} else {
    // No appointment found, but variables are already initialized with empty strings
}

// Close the second statement
mysqli_stmt_close($stmt2);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Charming Smile Dental Clinic</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="patRecord.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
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
                <li><span onclick="window.location.href='patDashboard.php';"><i class="fas fa-tachometer-alt"></i> Dashboard</span></li>
                <li><span onclick="window.location.href='patAppointments.php';"><i class="fas fa-notes-medical"></i> Appointments</span></li>
                <li><span onclick="window.location.href='patCalendar.php';"><i class="fas fa-calendar-alt"></i> Calendar</span></li>
                <li class="active"><span onclick="window.location.href='patRecord.php';"><i class="fas fa-user"></i> Patient Account</span></li>
                <!-- <li><span onclick="window.location.href='patPayment.php';"><i class="fas fa-credit-card"></i> Payments</span></li> -->
                <li><span onclick="window.location.href='patPolicy.php';"><i class="fas fa-file-alt"></i> Policy</span></li>
            </ul>
            <ul class="nav logout-nav">
                <li><span onclick="showLogoutDialog();"><i class="fas fa-sign-out-alt"></i> Logout</span></li>
            </ul>
        </div>

        <div class="main-content">
            <div class="patient-details">
                <div class="patient-header">
                    <div class="patient-avatar">
                        <i class="fas fa-user-circle fa-3x"></i>
                    </div>
                    <div class="patient-info">
                        <h3><?php echo "$firstName $middleName $lastName"; ?></h3>
                        <p><?php echo $email; ?></p>
                    </div>
                </div>
                <div class="patient-info-grid">
                    <div><strong>Gender:</strong> <?php echo $gender; ?></div>
                    <div><strong>Birthdate:</strong> <?php echo $birthdate; ?></div>
                    <div><strong>Phone no.:</strong> <?php echo $mobile; ?></div>
                    <div><strong>Address:</strong> <?php echo $address; ?></div>
                </div>
                <!-- <div class="appointment-card">
                    <p><strong>Treatment:</strong> <?php echo !empty($treatment) ? $treatment : 'No treatment scheduled'; ?></p>
                    <p><strong>Dentist:</strong> <?php echo !empty($dentist_name) ? $dentist_name : 'No dentist assigned'; ?></p>
                    <p><strong>Date:</strong> <?php echo !empty($appointment_date) ? $appointment_date : 'No date scheduled'; ?></p>
                    <p><strong>Time:</strong> <?php echo !empty($appointment_time) ? $appointment_time : 'No time scheduled'; ?></p>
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
                url: '../php files/current_timezone.php',
                method: 'GET',
                success: function(data) {
                    $('#datetime').html(data);
                },
                error: function() {
                    console.error('Error fetching time.');
                }
            });
        }

        setInterval(fetchCurrentTime, 1000);
        fetchCurrentTime();

        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.dropdown-btn').forEach(function (button) {
                button.addEventListener('click', function () {
                    const dropdownContainer = this.nextElementSibling;
                    const isDisplayed = dropdownContainer.style.display === 'block';
                    dropdownContainer.style.display = isDisplayed ? 'none' : 'block';
                    this.classList.toggle('active', !isDisplayed);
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

            // Close modal if user clicks outside of it
            window.onclick = function(event) {
                var logoutDialog = document.getElementById('logoutConfirmDialog');
                if (event.target == logoutDialog) {
                    closeLogoutDialog();
                }
            }
    </script>
</body>
</html>
