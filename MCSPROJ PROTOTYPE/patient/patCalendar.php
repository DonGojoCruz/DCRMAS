<?php

session_start();

// Verify user is logged in
if (!isset($_SESSION['username'])) {
    // Redirect to login page or handle the error
    header('Location: patlogin.php');
    exit;
}

    require_once('../php files/db_patient_appointments.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointments - Charming Smile Dental Clinic</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="patAppointments.css"> 
    <script src="AdminScript.js" defer></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>

select {
    width: 100%;
    padding: 10px;
    margin: 10px 0;
    border: 1px solid #ccc;
    border-radius: 5px;
    background-color: #fff;
    font-size: 16px;
    color: #333;
    cursor: pointer;
    transition: border-color 0.3s ease, box-shadow 0.3s ease;
}

/* Hover and focus effects for dropdowns */
select:hover,
select:focus {
    border-color: #007BFF;
    box-shadow: 0 0 8px rgba(0, 123, 255, 0.3);
    outline: none;
}

/* Styles for the dropdown options */
select option {
    padding: 10px;
    background-color: #fff;
    color: #333;
}

/* Styles for the Submit button */
#submit {
    width: 15%;
    padding: 12px;
    margin: 20px auto 0 auto; /* Centers the button horizontally */
    display: block; /* Ensures margin auto works */
    background-color: #da9393;
    color: white;
    border: none;
    border-radius: 5px;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
    transition: background-color 0.3s ease, transform 0.2s ease;
}


/* Hover effect for the Submit button */
#submit:hover {
    background-color: #d99e9e;
    transform: scale(1.02);
}

/* Active effect for the Submit button */
#submit:active {
    background-color: #004080;
    transform: scale(0.98);
}

/* Styles for the labels */
label {
    display: block;
    margin-top: 10px;
    font-size: 16px;
    font-weight: bold;
    color: #333;
}

.month-selector select {
    width: auto;
    margin-right: 10px;
}

/* Styles for the time slot dropdown */
#timeSlotsContainer select {
    width: 100%;
    margin-top: 10px;
}

        h2 {
            margin-bottom: 20px;
        }

        /* Month and Year Selector Styling */
        .month-selector {
            margin-bottom: 20px;
            display: flex;
            align-items: center;
        }

        /* Calendar Styling */
        #calendar {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 10px;
            margin-top: 20px;
        }

        .day {
            width: 80px; /* Adjusted width for smaller containers */
            height: 80px; /* Adjusted height for smaller containers */
            display: flex;
            margin-left: 24%;
            justify-content: center;
            align-items: center;
            cursor: pointer;
            border-radius: 8px;
            transition: background-color 0.3s ease, transform 0.2s ease;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            font-size: 18px; /* Slightly larger font for better visibility */
        }

        .day:hover {
            transform: scale(1.05); /* Slight zoom effect on hover */
        }

        .available {
            background-color: #90ee90; /* Light green for available dates */
        }

        .unavailable {
            background-color: #ffcccb; /* Light red for unavailable dates */
            cursor: not-allowed; /* Change cursor to indicate unavailability */
        }

        .selected {
            border: 2px solid #007BFF; /* Blue border for selected date */
            box-shadow: 0 4px 8px rgba(0, 123, 255, 0.3);
        }

        /* Time Slot Styling */
        .time-slot {
            margin-top: 20px;
        }

        .time-slot button {
            margin-right: 10px;
            padding: 10px 15px;
            border-radius: 5px;
            border: none;
            cursor: pointer;
            transition: background-color 0.3s ease, transform 0.2s ease;
        }

        .time-slot button.available {
            background-color: #90ee90; /* Light green for available times */
        }

        .time-slot button.unavailable {
            background-color: #ffcccb; /* Light red for unavailable times */
        }

        .time-slot button:hover {
            transform: scale(1.05); /* Slight zoom effect on hover */
        }

      /* Day Labels Styling */
      .day-labels {
          display: grid;
          grid-template-columns: repeat(7, 1fr);
          text-align: center;
          margin-bottom: -10px; /* Adjust spacing between labels and calendar */
          font-weight: bold; 
          color:#007BFF;
      }
      
      /* Summary section */
        #summary {
        background-color: #FFE4E1;
        padding: 2rem;
        border-radius: 8px;
        margin: 2rem 0;
        }

        #summary h3 {
        color: #8B4513;
        margin-top: 0;
        margin-bottom: 1.5rem;
        font-size: 1.5rem;
        }

        #summary p {
        margin: 0.75rem 0;
        color: #A0522D;
        font-size: 1.1rem;
        }

        #summary span {
        font-weight: 600;
        color: #8B4513;
        }
      /* Next Button Styling */
      .next-button {
          margin-top: 20px;
          padding: 10px 15px;
          border-radius: 5px;
          border: none;
          background-color: #007BFF; /* Blue background for the button */
          color: white; 
          cursor:pointer
      }
      .next-button:hover{
          opacity:.8
      }
      
      /* Modal Styles */
      .modal {
          display:none; 
          position:absolute; 
          z-index :1000; 
          left :50%; 
          top :50%; 
          transform :translate(-50%,-50%); 
          width :300px; 
          padding :20px; 
          background-color:white; 
          box-shadow :0px 4px 8px rgba(0,0,0,0.2); 
          border-radius :5px
      }
      .modal.active{
          display:block
      }
      .modal-header{
          font-weight:bold
      }
      .modal-footer{
          text-align:right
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

    .custom-popup {
    display: none;
    position: fixed;
    z-index: 1000;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.5);
}

.custom-popup-content {
    background-color: #fff;
    margin: 15% auto;
    padding: 20px;
    border: 1px solid #888;
    width: 80%;
    max-width: 400px;
    text-align: center;
    border-radius: 10px;
}

.close-popup {
    color: #aaa;
    float: right;
    font-size: 28px;
    font-weight: bold;
    cursor: pointer;
}

.close-popup:hover {
    color: #000;
}

.color-legend {
    display: flex;
    gap: 15px;
    margin-top: 10px;
    font-size: 16px;
}

.legend-item {
    display: flex;
    align-items: center;
    gap: 5px;
}

.legend-box {
    width: 20px;
    height: 20px;
    display: inline-block;
    border-radius: 4px;
}

.unavailable {
    background-color: #f8a8a8; /* Match the pink color */
    border: 1px solid #d87373;
}

.available {
    background-color: #90ee90; /* Match the green color */
    border: 1px solid #4caf50;
}

    </style>
</head>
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
                <li><span onclick="window.location.href='patAppointments.php';"><i class="fas fa-notes-medical"></i> Appointments</span></li>
                <li class="active"><span onclick="window.location.href='patCalendar.php';"><i class="fas fa-calendar-alt"></i> Calendar</span></li>
                <li><span onclick="window.location.href='patRecord.php';"><i class="fas fa-user"></i> Patient Account</span></li>
                <!-- <li><span onclick="window.location.href='patPayment.php';"><i class="fas fa-credit-card"></i> Payments</span></li> -->
                <li><span onclick="window.location.href='patPolicy.php';"><i class="fas fa-file-alt"></i> Policy</span></li>
            </ul>
            <ul class="nav logout-nav">
                <li><span onclick="showLogoutDialog();"><i class="fas fa-sign-out-alt"></i> Logout</span></li>
            </ul>
        </div>    

    <div class="main-content">
        <div>
            <label for="dentist">Choose a Dentist (Required Field):</label>
            <select name="dentist" id="dentist">
                <option value="">Select a dentist</option>
                <?php foreach ($dentists as $dentist): ?>
                    <option value="<?php echo htmlspecialchars($dentist['name']); ?>">
                        <?php echo htmlspecialchars($dentist['name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <label for="service">Choose a Service (Required Field):</label>
        <select name="service" id="service" onchange="updateSlots()">
            <option value="">Select a service</option>
            <?php foreach ($services as $service): ?>
                <option value="<?php echo htmlspecialchars($service['name']); ?> <?php echo htmlspecialchars($service['rate']); ?>" data-duration="<?php echo htmlspecialchars($service['duration']); ?>">
                    <?php echo htmlspecialchars($service['name']); ?> - <?php echo htmlspecialchars($service['rate']); ?>
                </option>
            <?php endforeach; ?>
        </select>

        <h2>Select Date</h2>
        
        <div class="month-selector">
          <label for="yearSelect">Choose a year:</label>
          <select id="yearSelect">
              <option value="2025">2025</option> 
          </select>

          <label for="monthSelect">Choose a month:</label>
          <select id="monthSelect"></select>
            <div class="color-legend">
                <span class="legend-item">
                    <span class="legend-box unavailable"></span> Unavailable Days
                </span>
                <span class="legend-item">
                    <span class="legend-box available"></span> Available Days
                </span>
            </div>
      </div>
      
      <!-- Day Labels -->
      <div class="day-labels">
          <span>Sun</span>
          <span>Mon</span>
          <span>Tue</span>
          <span>Wed</span>
          <span>Thu</span>
          <span>Fri</span>
          <span>Sat</span>
      </div>

      <div id="calendar"></div>
      <br>
      <div class="time-slot" id="timeSlotsContainer" style="display:none;">
          <h3>Select a Time Slot:</h3>
          <label for="appointment_time">Choose a time slot:</label>
            <select name="appointment_time" id="appointment_time">
                <option value="">Select a time slot</option>
            <!-- Options will be populated by JavaScript -->
            </select>
      </div>
      
        <form id="appointmentForm" method="POST" action="patCalendar.php">
            <div id="summary" style="display:none;">
                <h3>Summary of Your Selection</h3>
                <!-- Changed to include the value properly in the input -->
                <input type="hidden" id="username" name="username" value="<?php echo htmlspecialchars($_SESSION['username'] ?? ''); ?>">
                <p><strong>Dentist:</strong> <span id="dentistSummary"></span></p>
                <p><strong>Service:</strong> <span id="serviceSummary"></span></p>
                <p><strong>Date:</strong> <span id="dateSummary"></span></p>
                <p><strong>Time:</strong> <span id="timeSummary"></span></p>
            </div>
            <button type="submit" id="submit">Submit</button>
        </form>
    </div>

    <!-- Modal for unavailable time slot -->
    <div class="modal" id="unavailableModal">
       <div class="modal-header">
           Time Slot Unavailable
       </div>
       <div class="modal-body">
           The selected time slot is not available. Please choose another time.
       </div>
       <div class="modal-footer">
           <button id="closeModalButton">Close</button>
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
    <div id="popupModal" class="custom-popup">
        <div class="custom-popup-content">
            <span id="closePopup" class="close-popup">&times;</span>
            <p id="popupMessage"></p>
        </div>
    </div>
    <!-- JavaScript to handle month/year selection and date/time selection -->
    <script>
        document.getElementById('appointmentForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Changed to use .value instead of .textContent for input element
            const username = document.getElementById('username').value;
            const dentist = document.getElementById('dentistSummary').textContent;
            const service = document.getElementById('serviceSummary').textContent;
            const date = document.getElementById('dateSummary').textContent;
            const time = document.getElementById('timeSummary').textContent;
        
            // Add validation
            if (!username) {
                console.error('Username not found');
                alert('Error: Username not found. Please try logging in again.');
                return;
            }
        
            const formData = new FormData();
            formData.append('username', username);
            formData.append('dentist', dentist);
            formData.append('service', service);
            formData.append('date', date);
            formData.append('time', time);
        
            // Add debug logging
            console.log('Sending data:', {
                username,
                dentist,
                service,
                date,
                time
            });
        
            fetch('send_email.php', {
                method: 'POST',
                body: formData
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                return response.text();
            })
            .then(text => {
                console.log('Raw response:', text);
                try {
                    return JSON.parse(text);
                } catch (e) {
                    console.error('JSON parsing error:', e);
                    throw new Error('Invalid JSON response from server');
                }
            })
            .then(data => {
                if (data.success) {
                    document.getElementById('appointmentForm').submit();
                } else {
                    throw new Error(data.message || 'Unknown error occurred');
                }
            })
            .catch(error => {
                console.error('Error:', error);
            });
        });

      const daysContainer = document.getElementById('calendar');
      const monthSelect = document.getElementById('monthSelect');
      const yearSelect = document.getElementById('yearSelect');
      const service = document.getElementById('service');
      const appointment_time = document.getElementById('appointment_time');
      const selectedInfo = document.getElementById('selectedInfo');
      const displayDateTime = document.getElementById('displayDateTime');
      const nextButton = document.getElementById('nextButton');
    

      // Modal elements
      const unavailableModal = document.getElementById('unavailableModal');
      const closeModalButton = document.getElementById('closeModalButton');

      // Populate the month dropdown with only the months of the year
      function populateMonths() {
          const months = ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"];
          
          for (let i = 0; i <= months.length - 1; i++) { // All months
              const option = document.createElement('option');
              option.value = i; // Month index
              option.textContent = months[i];
              monthSelect.appendChild(option);
          }
      }
        // Add the event listener for service change
        document.getElementById('service').addEventListener('change', updateSlots);
      // Automatically load calendar when month or year is selected
      function loadCalendar() {
          const selectedMonth = parseInt(monthSelect.value);
          const selectedYear = parseInt(yearSelect.value);
          loadCalendarDays(selectedYear, selectedMonth);
      }

      monthSelect.addEventListener('change', loadCalendar);
      yearSelect.addEventListener('change', loadCalendar);

      function loadCalendarDays(year, month) {
          // Clear previous days
          daysContainer.innerHTML = '';

           // Get today's date
           const today = new Date();
           today.setDate(today.getDate() - 1);
           
           // Get the number of days in the selected month
           const daysInMonth = new Date(year, month + 1, 0).getDate();

           // Get the first day of the month to determine alignment
           const firstDayOfWeek = new Date(year, month, 1).getDay(); // Get day of week (0-6)

           // Generate empty divs for days before the first day of the month (if any)
           for (let i = 0; i < firstDayOfWeek; i++) {
               const emptyDiv = document.createElement('div');
               daysContainer.appendChild(emptyDiv); // Empty space before first day
           }

           // Generate day elements
           for (let day = 1; day <= daysInMonth; day++) {
               const date = new Date(year, month, day);

               // Check if the date is before today
               if (date < today) {
                   const dayDiv = document.createElement('div');
                   dayDiv.classList.add('day', 'unavailable'); // Mark previous dates as unavailable
                   dayDiv.dataset.date = `${year}-${month + 1}-${day}`;
                   dayDiv.textContent = day;

                   daysContainer.appendChild(dayDiv); // Add to calendar as unavailable

               } else { // For today and future dates
                   const dayDiv = document.createElement('div');
                   dayDiv.classList.add('day', 'available'); // Assuming all future days are available
                   dayDiv.dataset.date = `${year}-${month + 1}-${day}`;
                   dayDiv.textContent = day;

                   // Add click event to each day
                   dayDiv.addEventListener('click', function() {
                       if (!this.classList.contains('unavailable')) { // Only allow selection if it's not unavailable
                           // Remove selected class from all days
                           const allDays = document.querySelectorAll('.day');
                           allDays.forEach(d => d.classList.remove('selected'));
                           
                           // Add selected class to the clicked day
                           this.classList.add('selected');

                           // Show time slots if the day is available
                           timeSlotsContainer.style.display = 'block';
                           nextButton.style.display = 'block'; // Show next button when a date is selected
                       }
                   });

                   daysContainer.appendChild(dayDiv); // Add to calendar as available
               }
           }
       }

        const start_time = '08:00'; // Using 24-hour format for clarity
        const end_time = '17:00'; // Using 24-hour format for clarity

        function getAvailableTimeSlots(startTime, endTime, duration) {
        const slots = [];
        let currentTime = new Date(`1970-01-01T${startTime}:00`);
        const endTimeDate = new Date(`1970-01-01T${endTime}:00`);

        while (currentTime < endTimeDate) {
            let nextTime = new Date(currentTime.getTime() + duration * 60000);
            if (nextTime <= endTimeDate) {
                // Format the time slot
                slots.push(`${currentTime.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' })} - ${nextTime.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' })}`);
            }
            currentTime = nextTime; // Move to the next time slot
        }
        return slots; // Return the array of available time slots
        }


    function updateSlots() {
        const serviceSelect = document.getElementById('service');
        const appointmentSelect = document.getElementById('appointment_time');
        const selectedOption = serviceSelect.options[serviceSelect.selectedIndex];

        if (!selectedOption.value) {
            // If no service is selected, clear the appointment time slots
            appointmentSelect.innerHTML = '<option value="">Select a time slot</option>';
            return;
        }

        const duration = parseInt(selectedOption.getAttribute('data-duration'));
        
        // Debugging log
        console.log("Selected Duration:", duration);

        // Clear existing options
        appointmentSelect.innerHTML = '<option value="">Select a time slot</option>';

        // Get available slots
        const availableSlots = getAvailableTimeSlots(start_time, end_time, duration);
        
        // Debugging log for available slots
        console.log("Available Slots:", availableSlots);

        // Populate appointment time slots
        availableSlots.forEach(slot => {
            const option = document.createElement('option');
            option.value = slot;
            option.textContent = slot;
            appointmentSelect.appendChild(option);
        });
    }
       
       //real-time date and time for top-header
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

      
       // Load initial calendar for year only (2025)
       populateMonths();
       loadCalendarDays(2025, new Date().getMonth()); // Load calendar for year only

        document.getElementById('dentist').addEventListener('change', updateSummary);
        document.getElementById('service').addEventListener('change', updateSummary);
        document.getElementById('appointment_time').addEventListener('change', updateSummary);

        // Event listener for selecting a date
        document.addEventListener('click', function (e) {
            if (e.target.classList.contains('day')) {
                const allDays = document.querySelectorAll('.day');
                allDays.forEach(day => day.classList.remove('selected'));
                e.target.classList.add('selected');
                updateSummary();
            }
        });

        function updateSummary() {
            const dentist = document.getElementById('dentist').value || 'Not selected';
            const service = document.getElementById('service').options[document.getElementById('service').selectedIndex].text || 'Not selected';
            const date = document.querySelector('.day.selected') ? document.querySelector('.day.selected').dataset.date : 'Not selected';
            const time = document.getElementById('appointment_time').value || 'Not selected';

            document.getElementById('dentistSummary').innerText = dentist;
            document.getElementById('serviceSummary').innerText = service;
            document.getElementById('dateSummary').innerText = date;
            document.getElementById('timeSummary').innerText = time;

            // Show summary only if all fields are selected
            if (dentist !== 'Not selected' && service !== 'Not selected' && date !== 'Not selected' && time !== 'Not selected') {
                document.getElementById('summary').style.display = 'block';
            } else {
                document.getElementById('summary').style.display = 'none';
            }
        }
                
        document.getElementById('appointmentForm').addEventListener('submit', function(event) {
            event.preventDefault();
        
            const selectedDentist = document.getElementById('dentist').value;
            const selectedService = document.getElementById('service').value;
            const selectedDate = document.querySelector('.day.selected') ? document.querySelector('.day.selected').dataset.date : null;
            const selectedTime = document.getElementById('appointment_time').value;
        
            if (!selectedDentist || !selectedService || !selectedDate || !selectedTime) {
                displayPopupMessage("Please select all appointment details before submitting.", false);
                return;
            }
        
            const formData = new FormData(this);
            formData.append('dentist', selectedDentist);
            formData.append('service', selectedService);
            formData.append('appointment_date', selectedDate);
            formData.append('appointment_time', selectedTime);
        
            fetch('patCalendar.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.text())
            .then(data => {
                console.log(data);
                displayPopupMessage("Appointment booked successfully! You’ll be emailed once the appointment approves or rejects.", true);
            })
            .catch(error => {
                console.error('Error:', error);
                displayPopupMessage("Error booking appointment. Please try again.", false);
            });
        });
        
        // Function to display the pop-up message
        function displayPopupMessage(message, isSuccess) {
            const popupModal = document.getElementById('popupModal');
            const popupMessage = document.getElementById('popupMessage');
            popupMessage.textContent = message;
            popupModal.style.display = 'block';
        
            // Close the pop-up when the close button is clicked
            document.getElementById('closePopup').onclick = function() {
                popupModal.style.display = 'none';
                if (isSuccess) {
                    window.location.href = 'patDashboard.php';
                }
            };
        
            // Close the pop-up when clicking outside the modal
            window.onclick = function(event) {
                if (event.target === popupModal) {
                    popupModal.style.display = 'none';
                    if (isSuccess) {
                        window.location.href = 'patDashboard.php';
                    }
                }
            };
        }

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

    <!-- Modal for unavailable time slot -->
    <div class="modal" id="unavailableModal">
       <div class="modal-header">
           Time Slot Unavailable
       </div>
       <div class="modal-body">
           The selected time slot is not available. Please choose another time.
       </div>
       <div class="modal-footer">
           <button id="closeModalButton">Close</button>
       </div>
   </div>

</body>
</html>
