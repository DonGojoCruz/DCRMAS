<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMS</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="adminStyles.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        .user-management {
            padding: 2rem;
        }
        
        .user-management h2 {
            color: #8B4513;
            margin-bottom: 2rem;
            font-size: 1.8rem;
        }
        
        .sms-description {
            display: flex;
            justify-content: center; /* Centers horizontally */
            margin-bottom: 30px;
            background: white;
            padding: 2rem;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            width: 95%;
            margin: auto; /* Ensures the container itself is centered in the parent */
        }

        .sms-description h4 {
            font-size: 32px; /* Reduce the font size */
            margin: 0; /* Remove extra margin around the text */
            line-height: 1.2; /* Adjust line height for better compactness */
            color: #965757;
        }

        .form-container {
            display: flex;
            justify-content: center;
            width: 100%;
        }
        
        .form-box {
            margin-top: 30px;
            background: white;
            padding: 2rem;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 600px;
        }
        
        .form-box h3 {
            color: #965757;
            margin-bottom: 1.5rem;
            font-size: 1.4rem;
            text-align: center;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-group label {
            display: block;
            color: #8B4513;
            margin-bottom: 0.5rem;
            font-weight: 500;
        }
        
        .form-group select,
        .form-group input,
        .form-group textarea {
            width: 95%;
            padding: 0.75rem;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 1rem;
        }
        
        .form-group textarea {
            resize: vertical;
            min-height: 100px;
        }

        form {
            display: flex;
            flex-direction: column;
        }   
    
        .send-btn {
            display: flex;
            margin-top: 1rem;
            align-self: center;
            background: #007bff;
            color: white;
            padding: 0.75rem 2rem;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 1rem;
            justify-content: center;
        }
        
        .send-btn:hover {
            background: #0056b3;
        }
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
            justify-content: center;
            align-items: center;
            z-index: 1000;
        }

        .modal-content {
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .modal-content button {
            margin-top: 20px;
            padding: 10px 30px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }

        .modal-content button:hover {
            background-color: #45a049;
        }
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

</head>
<body>
    <!-- Top Header -->
    <div class="top-header">
        <div class="left-section">
            <img src="pfp.jpg" alt="Profile Picture" class="profile-pic">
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
                <li><span onclick="window.location.href='recepDashboard.php';"><i class="fas fa-tachometer-alt"></i> Dashboard</span></li>
                <li><span onclick="window.location.href='recepManagement.php';"><i class="fas fa-users"></i> User Management</span></li>
                <li><span onclick="window.location.href='recepCalendar.php';"><i class="fas fa-calendar-alt"></i> Calendar</span></li>
                <li><span onclick="window.location.href='denRequest.php';"><i class="fas fa-notes-medical"></i> Request Approval</span></li>
                <!-- <li><span onclick="window.location.href='#';"><i class="fas fa-file-alt"></i>Services</span></li> -->
                <li><span onclick="window.location.href='recepPayment.php';"><i class="fas fa-credit-card"></i> Payments</span></li>
                <li class="active"><span onclick="window.location.href='recepSMS.php';"><i class="fa-solid fa-envelope"></i></i> Email</span></li>
                <li><span onclick="window.location.href='recepPolicy.php';"><i class="fas fa-file-alt"></i> Policy</span></li>
            </ul>
            <ul class="nav logout-nav">
                <li><span onclick="showLogoutDialog();"><i class="fas fa-sign-out-alt"></i> Logout</span></li>
            </ul>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <div class="sms-description">
                <h4>Manage Email - Email Settings</h4>
            </div>
                <div class="form-container">
                    <div class="form-box">
                        <h3>Send Appointment Reminder</h3>
                        
                        <form id="smsForm" method="POST">
                            <div class="form-group">
                                <label>Patient's Email:</label>
                                <input type="text" name="number" id="number" placeholder="charming@gmail.com" required>
                            </div>
                            <div class="form-group">
                                <label>Message:</label>
                                <textarea name="message" id="message" rows="4">Good Day Nicole, this is a reminder for your dental check-up appointment on 2024-09-24 at 1:00 PM.</textarea>
                            </div>
                            <button type="submit" class="send-btn">Send Email</button>
                        </form>
                        <!-- Success Modal -->
                        <div id="successModal" class="modal">
                            <div class="modal-content">
                                <i class="fas fa-check-circle" style="color: #4CAF50; font-size: 50px; margin-bottom: 20px;"></i>
                                <h2>Success!</h2>
                                <p>Email has been sent successfully.</p>
                                <button onclick="closeModal()">OK</button>
                            </div>
                        </div>
                    </div>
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
    <script>
        $(document).ready(function() {
            $('#smsForm').on('submit', function(e) {
                e.preventDefault(); // Prevent the default form submission
        
                $.ajax({
                    url: '../email.php', // URL to the PHP script
                    type: 'POST',
                    data: $(this).serialize(), // Serialize form data
                    success: function(response) {
                        // Show success modal
                        $('#successModal').css('display', 'flex');
        
                        // Auto-reload the page after 3 seconds (3000 milliseconds)
                        setTimeout(function() {
                            location.reload(); // Reload the page
                        }, 3000); // Adjust the delay as needed
                    },
                    error: function(xhr, status, error) {
                        alert('Error sending SMS: ' + error); // Show error message
                    }
                });
            });
        });
        
        // Function to close the success modal
        function closeModal() {
            $('#successModal').css('display', 'none');
        }
        
        // Close modal when clicking outside
        $(window).click(function(event) {
            var modal = $('#successModal')[0];
            if (event.target == modal) {
                closeModal();
            }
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

        // Toggle password visibility
        function togglePassword(element) {
            const passwordSpan = element.previousElementSibling;
            const password = passwordSpan.getAttribute('data-password');
            
            if (passwordSpan.textContent === '********') {
                passwordSpan.textContent = password;
                element.classList.remove('fa-eye');
                element.classList.add('fa-eye-slash');
            } else {
                passwordSpan.textContent = '********';
                element.classList.remove('fa-eye-slash');
                element.classList.add('fa-eye');
            }
        }

        // Open Edit Modal
        function openEditModal(button) {
            const row = button.closest('tr');
            document.getElementById('editUsername').value = row.cells[1].textContent;
            document.getElementById('editPassword').value = row.cells[2].querySelector('.password').getAttribute('data-password');
            document.getElementById('editUserType').value = row.cells[4].textContent;

            // Store a reference to the row for later use
            document.getElementById('editModal').dataset.currentRow = row.rowIndex;

            document.getElementById('editModal').style.display = 'block';
        }

        // Close Edit Modal
        function closeEditModal() {
            document.getElementById('editModal').style.display = 'none';
        }

        // Save Edited User Data
        function saveEdit() {
            const username = document.getElementById('editUsername').value;
            const password = document.getElementById('editPassword').value;
            const userType = document.getElementById('editUserType').value;

            // Get the row index stored in the modal's dataset
            const rowIndex = document.getElementById('editModal').dataset.currentRow;
            const row = document.getElementById('userTable').rows[rowIndex];

            // Update the values in the selected row
            row.cells[1].textContent = username;
            row.cells[2].querySelector('.password').setAttribute('data-password', password);
            row.cells[4].textContent = userType;

            closeEditModal();
        }

        // Dummy functions for other actions
        function disableUser(button) {
            const row = button.closest('tr');
            row.cells[1].textContent += ' (Disabled)';
            button.disabled = true; // Disable button after use
        }

        function archiveUser(button) {
            const row = button.closest('tr');
            row.style.display = 'none'; // Hide the row after archiving
            alert('User archived: ' + row.cells[1].textContent);
        }

        function confirmLogout() {
            if (confirm("Are you sure you want to logout?")) {
                    window.location.href = '../dentist/logout.php';
                }
            }

            function showLogoutDialog() {
                document.getElementById('logoutConfirmDialog').style.display = 'block';
            }

            function closeLogoutDialog() {
                document.getElementById('logoutConfirmDialog').style.display = 'none';
            }

            function logout() {
                window.location.href = '../dentist/logout.php';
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