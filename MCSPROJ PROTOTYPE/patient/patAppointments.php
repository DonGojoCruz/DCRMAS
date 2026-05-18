<?php

require_once('../php files/db_patient_appointments.php');

// Include database connection
$db = mysqli_connect('localhost', 'root', '', 'db_system');

// Check connection
if (!$db) {
    die("Connection failed: " . mysqli_connect_error());
}

$username = $_SESSION['username']; // Use username if the table uses it as a column

// Fetch all appointments from the approved_requests table
$query = "SELECT id, patient_id, treatment, appointment_time, appointment_date, dentist_name, status
          FROM approved_requests
          WHERE username = ?";
$stmt = mysqli_prepare($db, $query);

if ($stmt) {
    mysqli_stmt_bind_param($stmt, "s", $username); // Bind username as a string
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    // Fetch all rows into an array
    $appointments = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $appointments[] = $row;
    }

    mysqli_stmt_close($stmt);
} else {
    echo "Error preparing the statement: " . mysqli_error($db);
}

// Fetch all rejected appointments
$query_rejected = "SELECT id, patient_id, treatment, appointment_time, appointment_date, dentist_name, status, reason
                   FROM rejected_requests
                   WHERE username = ?";
$stmt_rejected = mysqli_prepare($db, $query_rejected);

if ($stmt_rejected) {
    mysqli_stmt_bind_param($stmt_rejected, "s", $username);
    mysqli_stmt_execute($stmt_rejected);
    $result_rejected = mysqli_stmt_get_result($stmt_rejected);

    // Fetch all rejected appointments
    while ($row = mysqli_fetch_assoc($result_rejected)) {
        // Add a 'status' field to rejected appointments
        $row['status'] = 'rejected';
        $appointments[] = $row; // Merge with the main appointments array
    }

    mysqli_stmt_close($stmt_rejected);
} else {
    echo "Error preparing the statement for rejected requests: " . mysqli_error($db);
}

// Close the database connection
mysqli_close($db);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointments - Charming Smile Dental Clinic</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="patAppointments.css"> 
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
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

.modal {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100vh; /* Full viewport height */
    background-color: rgba(0, 0, 0, 0.5);
    justify-content: center;
    align-items: center;
}

.modal.active {
    display: flex !important; /* Ensures modal appears */
}

.modal-content {
    background: #fff;
    padding: 20px;
    border-radius: 8px;
    width: 400px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    position: relative; /* Ensure it stays within modal */
}
        
.modal-content input, .modal-content select {
    display: block;
    width: 95%;
    padding: 10px;
    margin: 10px 0;
    border: 1px solid #ccc;
    border-radius: 4px;
}
        
.modal-content button {
    padding: 10px;
    background-color: #f8b7b1;
    color: #fff;
    border: none;
    border-radius: 4px;
    cursor: pointer;
}
        
.modal-content button:hover {
    background-color: #f1948a;
}
        
.close-modal {
    background-color: #dc3545;
    margin-top: 10px;
}
        
.close-modal:hover {
    background-color: #c82333;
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
    <!-- Main Wrapper -->
    <div class="main-wrapper">
        <!-- Sidebar -->
        <div class="sidebar">
            <ul class="nav">
                <li><span onclick="window.location.href='patDashboard.php';"><i class="fas fa-tachometer-alt"></i> Dashboard</span></li>
                <li class="active"><span onclick="window.location.href='patAppointments.php';"><i class="fas fa-notes-medical"></i> Appointments</span></li>
                <li><span onclick="window.location.href='patCalendar.php';"><i class="fas fa-calendar-alt"></i> Calendar</span></li>
                <li><span onclick="window.location.href='patRecord.php';"><i class="fas fa-user"></i> Patient Account</span></li>
                <!-- <li><span onclick="window.location.href='patPayment.php';"><i class="fas fa-credit-card"></i> Payments</span></li> -->
                <li><span onclick="window.location.href='patPolicy.php';"><i class="fas fa-file-alt"></i> Policy</span></li>
            </ul>
            <ul class="nav logout-nav">
                <li><span onclick="showLogoutDialog();"><i class="fas fa-sign-out-alt"></i> Logout</span></li>
            </ul>
        </div>    
        <!-- Main Content -->
        <div class="main-content">
            <div class="user-management">
                <div class="appointments-section">
                    <div class="appointments-header">
                        <h2>Appointment Lists</h2>
                    </div>
                    <div class="appointments-tabs">
                        <button class="tab active" data-tab="upcoming">Upcoming</button>
                        <button class="tab" data-tab="rescheduled">Re-scheduled</button>
                        <button class="tab" data-tab="completed">Completed</button>
                        <button class="tab" data-tab="cancelled">Cancelled</button>
                        <button class="tab" data-tab="rejected">Rejected</button>
                    </div>
                    <table>
                    <thead>
                        <tr>
                            <th>Appointment No.</th>
                            <th>Appointment Date</th>
                            <th>Appointment Time</th>
                            <th>Treatment and Price (₱)</th>
                            <th>Dentist</th>
                            <th class="action-column">Action</th>
                            <th class="reason-column" style="display: none;">Feedback</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if (empty($appointments)) {
                            echo '<tr><td colspan="6" style="text-align: center;">No Appointments</td></tr>';
                        } else {
                            foreach ($appointments as $appointment) {
                                $appointmentDateTime = $appointment['appointment_date'] . ' ' . $appointment['appointment_time'];
                                $currentDateTime = date('Y-m-d H:i:s');
                                $appointmentEndTime = date('H:i:s', strtotime($appointment['appointment_time'] . ' +30 minutes'));
                                $appointmentEndDateTime = $appointment['appointment_date'] . ' ' . $appointmentEndTime;

                                $status = 'upcoming';

                                if (strtotime($appointmentEndDateTime) < strtotime($currentDateTime)) {
                                    $status = 'completed';
                                }

                                if (!empty($appointment['status'])) {
                                    $status = strtolower($appointment['status']);
                                }

                                echo '<tr class="appointment-row" data-status="' . $status . '">
                                    <td>' . htmlspecialchars($appointment['patient_id']) . '</td>
                                    <td>' . htmlspecialchars($appointment['appointment_date']) . '</td>
                                    <td>' . htmlspecialchars($appointment['appointment_time']) . '</td>
                                    <td>' . htmlspecialchars($appointment['treatment']) . '</td>
                                    <td>' . htmlspecialchars($appointment['dentist_name']) . '</td>';

                                // Show Action column only for "Upcoming" and "Rescheduled"
                                if ($status === 'upcoming' || $status === 'rescheduled') {
                                    echo '<td class="action-buttons">
                                            <button class="btn-reschedule" 
                                                    data-id="' . $appointment['id'] . '"
                                                    data-date="' . $appointment['appointment_date'] . '"
                                                    data-time="' . $appointment['appointment_time'] . '"
                                                    data-treatment="' . $appointment['treatment'] . '"
                                                    data-dentist="' . $appointment['dentist_name'] . '">
                                                Re-schedule
                                            </button>
                                            <button class="btn-cancel" data-id="' . $appointment['id'] . '">Cancel</button>
                                        </td>';
                                } else {
                                    echo '<td class="action-buttons" style="display: none;"></td>';
                                }

                                // Show Feedback column only for "Rejected"
                                if ($status === 'rejected') {
                                    echo '<td class="reason-column">' . htmlspecialchars($appointment['reason']) . '</td>';
                                } else {
                                    echo '<td class="reason-column" style="display: none;"></td>';
                                }

                                echo '</tr>';
                            }
                        }
                        ?>
                    </tbody>
                    </table>
                </div>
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
    <!-- Reschedule Modal -->
    <div id="rescheduleModal" class="modal">
    <div class="modal-content">
        <h2>Reschedule Appointment</h2>
        <form id="rescheduleForm">
            <!-- Date Selection -->
            <div>
                <label for="appointment_date">Choose a Date:</label>
                <input type="date" id="appointment_date" name="appointment_date" required>
            </div>

            <!-- Time Slot Selection -->
            <div class="time-slot" id="timeSlotsContainer">
                <label for="appointment_time">Choose a time slot:</label>
                <select name="appointment_time" id="appointment_time">
                    <option value="">Select a time slot</option>
                    <!-- Options will be populated by JavaScript -->
                </select>
            </div>
            <!-- Service Selection -->
            <div>
                <label for="service">Choose a Service:</label>
                <select name="service" id="service" onchange="updateSlots()">
                    <option value="">Select a service</option>
                    <?php foreach ($services as $service): ?>
                        <option value="<?php echo htmlspecialchars($service['name']); ?> <?php echo htmlspecialchars($service['rate']); ?>"
                                data-duration="<?php echo htmlspecialchars($service['duration']); ?>">
                            <?php echo htmlspecialchars($service['name']); ?> - <?php echo htmlspecialchars($service['rate']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <!-- Dentist Selection -->
            <div>
                <label for="dentist">Choose a Dentist:</label>
                <select name="dentist" id="dentist">
                    <option value="">Select a dentist</option>
                    <?php foreach ($dentists as $dentist): ?>
                        <option value="<?php echo htmlspecialchars($dentist['name']); ?>">
                            <?php echo htmlspecialchars($dentist['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Buttons -->
            <button type="submit" class="btn-submit">Submit</button>
            <button type="button" class="close-modal">Close</button>
        </form>
    </div>
</div>
    <script>
        function updateSlots() {
    const serviceSelect = document.getElementById('service');
    const timeSelect = document.getElementById('appointment_time');
    const selectedService = serviceSelect.value;

    // Clear existing options
    timeSelect.innerHTML = '<option value="">Select a time slot</option>';

    if (selectedService.includes('Root Canal Treatment')) {
        // Root Canal Treatment - 1.5 hour slots
        const rootCanalSlots = [
            '08:00 AM - 09:30 AM',
            '09:30 AM - 11:00 AM',
            '11:00 AM - 12:30 PM',
            '12:30 PM - 02:00 PM',
            '02:00 PM - 03:30 PM',
            '03:30 PM - 05:00 PM'
        ];

        rootCanalSlots.forEach(timeSlot => {
            const option = document.createElement('option');
            option.value = timeSlot;
            option.textContent = timeSlot;
            timeSelect.appendChild(option);
        });

    } else if (selectedService.includes('Dental Cleaning','Consultation')) {
        // Dental Cleaning - 30 minute slots
        const cleaningSlots = [
            '08:00 AM - 08:30 AM',
            '08:30 AM - 09:00 AM',
            '09:00 AM - 09:30 AM',
            '09:30 AM - 10:00 AM',
            '10:00 AM - 10:30 AM',
            '10:30 AM - 11:00 AM',
            '11:00 AM - 11:30 AM',
            '11:30 AM - 12:00 PM',
            '12:00 PM - 12:30 PM',
            '12:30 PM - 01:00 PM',
            '01:00 PM - 01:30 PM',
            '01:30 PM - 02:00 PM',
            '02:00 PM - 02:30 PM',
            '02:30 PM - 03:00 PM',
            '03:00 PM - 03:30 PM',
            '03:30 PM - 04:00 PM',
            '04:00 PM - 04:30 PM',
            '04:30 PM - 05:00 PM'
        ];

        cleaningSlots.forEach(timeSlot => {
            const option = document.createElement('option');
            option.value = timeSlot;
            option.textContent = timeSlot;
            timeSelect.appendChild(option);
        });
        
    } else if (selectedService.includes('Tooth Filling','Teeth Withening')) {
        // Dental Cleaning - 30 minute slots
        const cleaningSlots = [
            '08:00 AM - 09:00 AM',
            '09:00 AM - 10:00 AM',
            '11:00 AM - 12:00 PM',
            '12:00 PM - 01:00 PM',
            '01:00 PM - 02:00 PM',
            '02:00 PM - 03:00 PM',
            '03:00 PM - 04:00 PM',
            '04:00 PM - 05:00 PM',
        ];

        cleaningSlots.forEach(timeSlot => {
            const option = document.createElement('option');
            option.value = timeSlot;
            option.textContent = timeSlot;
            timeSelect.appendChild(option);
        });
        
    } else if (selectedService.includes('Teeth Whitening')) {
        // Dental Cleaning - 30 minute slots
        const cleaningSlots = [
            '08:00 AM - 09:00 AM',
            '09:00 AM - 10:00 AM',
            '11:00 AM - 12:00 PM',
            '12:00 PM - 01:00 PM',
            '01:00 PM - 02:00 PM',
            '02:00 PM - 03:00 PM',
            '03:00 PM - 04:00 PM',
            '04:00 PM - 05:00 PM',
        ];

        cleaningSlots.forEach(timeSlot => {
            const option = document.createElement('option');
            option.value = timeSlot;
            option.textContent = timeSlot;
            timeSelect.appendChild(option);
        });
        
    } else if (selectedService.includes('Consultation')) {
        // Dental Cleaning - 30 minute slots
        const cleaningSlots = [
            '08:00 AM - 08:30 AM',
            '08:30 AM - 09:00 AM',
            '09:00 AM - 09:30 AM',
            '09:30 AM - 10:00 AM',
            '10:00 AM - 10:30 AM',
            '10:30 AM - 11:00 AM',
            '11:00 AM - 11:30 AM',
            '11:30 AM - 12:00 PM',
            '12:00 PM - 12:30 PM',
            '12:30 PM - 01:00 PM',
            '01:00 PM - 01:30 PM',
            '01:30 PM - 02:00 PM',
            '02:00 PM - 02:30 PM',
            '02:30 PM - 03:00 PM',
            '03:00 PM - 03:30 PM',
            '03:30 PM - 04:00 PM',
            '04:00 PM - 04:30 PM',
            '04:30 PM - 05:00 PM'
        ];

        cleaningSlots.forEach(timeSlot => {
            const option = document.createElement('option');
            option.value = timeSlot;
            option.textContent = timeSlot;
            timeSelect.appendChild(option);
        });

    } else {
        // For other services or no service selected
        timeSelect.innerHTML = '<option value="">Please select a service to see available time slots</option>';
    }
}

// Add event listeners
document.addEventListener('DOMContentLoaded', function() {
    const serviceSelect = document.getElementById('service');
    serviceSelect.addEventListener('change', updateSlots);
    
    // Initialize the time slots
    updateSlots();
    
    // Handle date changes
    const dateInput = document.getElementById('appointment_date');
    dateInput.addEventListener('change', function() {
        // You can add additional logic here to check availability for the selected date
        updateSlots();
    });
});

        document.addEventListener("DOMContentLoaded", function () {
            const modal = document.getElementById("rescheduleModal");
            const rescheduleButtons = document.querySelectorAll(".btn-reschedule");
            const closeButtons = document.querySelectorAll(".close-modal");

            rescheduleButtons.forEach(button => {
                button.addEventListener("click", function () {
                    modal.classList.add("active");

                    // Force reflow to center properly
                    setTimeout(() => {
                        modal.style.display = "flex";
                    }, 10);
                });
            });

            closeButtons.forEach(button => {
                button.addEventListener("click", function () {
                    modal.classList.remove("active");
                    // Hide properly
                    setTimeout(() => {
                        modal.style.display = "none";
                    }, 300);
                });
            });

            // Close modal when clicking outside
            window.addEventListener("click", function (event) {
                if (event.target === modal) {
                    modal.classList.remove("active");
                    setTimeout(() => {
                        modal.style.display = "none";
                    }, 300);
                }
            });
        });

        document.addEventListener("DOMContentLoaded", function () {
            const tabs = document.querySelectorAll(".tab");
            const reasonColumnHeader = document.querySelector(".reason-column");
            const actionColumnHeader = document.querySelector(".action-column");

            tabs.forEach(tab => {
                tab.addEventListener("click", function () {
                    const selectedTab = this.getAttribute("data-tab");

                    // Show "Reason" column only for "Rejected"
                    if (selectedTab === "rejected") {
                        reasonColumnHeader.style.display = "";
                        document.querySelectorAll(".reason-column").forEach(cell => cell.style.display = "");
                    } else {
                        reasonColumnHeader.style.display = "none";
                        document.querySelectorAll(".reason-column").forEach(cell => cell.style.display = "none");
                    }

                    // Show "Action" column only for "Upcoming" and "Rescheduled"
                    if (["upcoming", "rescheduled"].includes(selectedTab)) {
                        actionColumnHeader.style.display = "";
                        document.querySelectorAll(".action-buttons").forEach(cell => cell.style.display = "");
                    } else {
                        actionColumnHeader.style.display = "none";
                        document.querySelectorAll(".action-buttons").forEach(cell => cell.style.display = "none");
                    }
                });
            });
        });

        document.addEventListener("DOMContentLoaded", function () {
            const tabs = document.querySelectorAll(".tab");
            const rows = document.querySelectorAll(".appointment-row");
            const reasonColumnHeader = document.querySelector(".reason-column");

            tabs.forEach(tab => {
                tab.addEventListener("click", function () {
                    const selectedTab = this.getAttribute("data-tab");

                    // Toggle visibility of rows
                    rows.forEach(row => {
                        if (row.getAttribute("data-status") === selectedTab || selectedTab === "all") {
                            row.style.display = "";
                        } else {
                            row.style.display = "none";
                        }
                    });

                    // Show "Reason" column only for the "Rejected" tab
                    if (selectedTab === "rejected") {
                        reasonColumnHeader.style.display = "";
                        document.querySelectorAll(".reason-column").forEach(cell => cell.style.display = "");
                    } else {
                        reasonColumnHeader.style.display = "none";
                        document.querySelectorAll(".reason-column").forEach(cell => cell.style.display = "none");
                    }
                });
            });
        });

        // First implementation (appears around line 191):
        document.addEventListener("DOMContentLoaded", function () {
            // Function to filter appointments
            function filterAppointments(status) {
                const rows = document.querySelectorAll('.appointment-row');
                rows.forEach(row => {
                    const rowStatus = row.getAttribute('data-status').toLowerCase();
                    if (rowStatus === status.toLowerCase()) {
                        row.style.display = 'table-row';
                    } else {
                        row.style.display = 'none';
                    }
                });
            }

            // Add click handlers to tabs
            const tabs = document.querySelectorAll('.appointments-tabs .tab');
            tabs.forEach(tab => {
                tab.addEventListener('click', function () {
                    // Remove active class from all tabs
                    tabs.forEach(t => t.classList.remove('active'));
                    
                    // Add active class to clicked tab
                    this.classList.add('active');
                    
                    // Filter appointments based on tab
                    const status = this.getAttribute('data-tab');
                    filterAppointments(status);
                });
            });

            // Initially filter to show upcoming appointments
            filterAppointments('upcoming');
        });

        $(document).ready(function() {
        // Event listener for the "Cancel" button
        $('.btn-cancel').click(function() {
            var appointmentId = $(this).data('id'); // Get the appointment ID from the button

            // Send AJAX request to update status
            $.ajax({
                url: '../dentist/update_status.php', // Ensure this URL is correct
                type: 'POST',
                data: { id: appointmentId, status: 'cancelled' },
                success: function(response) {
                    console.log(response); // Log the response for debugging
                    location.reload(); // Reload the page to reflect changes
                },
                error: function(xhr, status, error) {
                    console.error('Error updating status:', error); // Log the error for debugging
                    alert('Error updating status');
                }
            });
        });
    });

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