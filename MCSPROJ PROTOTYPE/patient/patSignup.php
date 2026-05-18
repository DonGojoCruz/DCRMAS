<?php
session_start();
require_once('../php files/db_users.php');

$registration_successful = isset($_SESSION['registration_success']) && $_SESSION['registration_success'];
unset($_SESSION['registration_success']); // Clear the flag after using it
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Signup Page</title>
    <link rel="stylesheet" href="patSignup.css">
    <style>
        .popup {
            display: none;
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background-color: #ffffff;
            border-radius: 8px;
            width: 300px;
            text-align: center;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            z-index: 1000;
            padding: 20px 30px;
            animation: fadeIn 0.5s ease-out;
        }

        .popup .header {
            background-color: #4CAF50;
            border-radius: 8px 8px 0 0;
            padding: 20px 0;
            color: white;
        }

        .popup .header .icon {
            font-size: 50px;
            margin-bottom: 10px;
        }

        .popup .message {
            margin: 20px 0;
            color: #555;
            font-size: 16px;
        }

        .popup .continue-btn {
            display: flex; /* Use flexbox for centering */
            align-items: center; /* Center text vertically */
            justify-content: center; /* Center text horizontally */
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 5px;
            padding: 12px 30px; /* Adjusted padding for better alignment */
            font-size: 16px;
            font-weight: bold;
            text-transform: uppercase;
            cursor: pointer;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            width: fit-content; /* Prevents button from being unnecessarily wide */
            margin: 0 auto; /* Centers the button within its parent container */
        }

        .popup .continue-btn:hover {
            background-color: #45a049;
        }

        .overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 999;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translate(-50%, -60%);
            }
            to {
                opacity: 1;
                transform: translate(-50%, -50%);
            }
        }
    </style>
</head>
<body>
    <div id="overlay" class="overlay"></div>
    <div id="successPopup" class="popup">
        <div class="header">
            <div class="icon">✔</div>
            <div>Success</div>
        </div>
        <div class="message">Congratulations, your account has been successfully created.</div>
        <button class="continue-btn" onclick="closePopup()">Continue</button>
    </div>
        <div class="wrapper">
            <div class="logo-text">
                <img src="pfp.jpg" alt="Logo">
                <div>
                    <h1>CHARMING SMILE</h1>
                    <p>DENTAL CLINIC</p>
                </div>
            </div>
            <p1 class="form-heading">Sign up into your account</p1>
            <form action="patSignup.php" method="post"> 
                <div class="row">
                    <div class="input-group">
                        <label for="first-name">First Name :</label>
                        <input type="text" id="first-name" name="first-name" placeholder="Enter your name.." value="<?php echo isset($firstName) ? htmlspecialchars($firstName) : ''; ?>">
                        <?php if (!empty($errors['first-name'])): ?>
                            <div class="error-message"><?php echo htmlspecialchars($errors['first-name']); ?></div>
                        <?php endif; ?>
                    </div>
                    <div class="input-group">
                        <label for="middle-name">Middle Name :</label>
                        <input type="text" id="middle-name" name="middle-name" placeholder="Enter your name.." value="<?php echo isset($middleName) ? htmlspecialchars($middleName) : ''; ?>">
                    </div>
                    <div class="input-group">
                        <label for="last-name">Last Name :</label>
                        <input type="text" id="last-name" name="last-name" placeholder="Enter your name.." value="<?php echo isset($lastName) ? htmlspecialchars($lastName) : ''; ?>">
                        <?php if (!empty($errors['last-name'])): ?>
                            <div class="error-message"><?php echo htmlspecialchars($errors['last-name']); ?></div>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="row">
                    <div class="input-group">
                        <label for="address">Address:</label>
                        <input type="text" id="address" name="address" placeholder="Enter your address..." value="<?php echo isset($address) ? htmlspecialchars($address) : ''; ?>">
                        <?php if (!empty($errors['address'])): ?>
                            <div class="error-message"><?php echo htmlspecialchars($errors['address']); ?></div>
                        <?php endif; ?>
                    </div>
                    <div class="input-group">
                        <label for="birthdate">Birthdate:</label>
                        <input type="date" id="birthdate" name="birthdate" value="<?php echo isset($birthdate) ? htmlspecialchars($birthdate) : ''; ?>">
                        <?php if (!empty($errors['birthdate'])): ?>
                            <div class="error-message"><?php echo htmlspecialchars($errors['birthdate']); ?></div>
                        <?php endif; ?>
                    </div>
                    <div class="input-group">
                        <label for="gender">Gender:</label>
                        <select id="gender" name="gender">
                            <option value="">Select your gender...</option>
                            <option value="Male" <?php echo (isset($gender) && $gender == 'Male') ? 'selected' : ''; ?>>Male</option>
                            <option value="Female" <?php echo (isset($gender) && $gender == 'Female') ? 'selected' : ''; ?>>Female</option>
                        </select>
                        <?php if (!empty($errors['gender'])): ?>
                            <div class="error-message"><?php echo htmlspecialchars($errors['gender']); ?></div>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="row">
                    <div class="input-group">
                        <label for="mobile">Mobile No. :</label>
                        <input type="text" id="mobile" name="mobile" placeholder="+63- 912 345 6789" value="<?php echo isset($mobile) ? htmlspecialchars($mobile) : ''; ?>">
                        <?php if (!empty($errors['mobile'])): ?>
                            <div class="error-message"><?php echo htmlspecialchars($errors['mobile']); ?></div>
                        <?php endif; ?>
                    </div>
                    <div class="input-group">
                        <label for="email">Email Address:</label>
                        <input type="email" id="email" name="email" placeholder="Enter your email address..." value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>">
                        <?php if (!empty($errors['email'])): ?>
                            <div class="error-message"><?php echo htmlspecialchars($errors['email']); ?></div>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="row">
                    <div class="input-group">
                        <label for="username">Username:</label>
                        <input type="text" id="username" name="username" placeholder="Enter your username" value="<?php echo isset($username) ? htmlspecialchars($username) : ''; ?>">
                        <?php if (!empty($errors['username'])): ?>
                            <div class='error-message'><?php echo htmlspecialchars($errors['username']); ?></div>
                        <?php endif; ?>
                    </div>
                    <div class="input-group">
                        <label for="password">Password :</label>
                        <input type="password" id="password" name="password" placeholder='xxxxxxxxxx'>
                        <?php if (!empty($errors['password'])): ?>
                            <div class='error-message'><?php echo htmlspecialchars($errors['password']); ?></div>
                        <?php endif; ?>
                    </div>
                    <div class='input-group'>
                        <label for='confirm-password'>Confirm Password :</label>
                        <input type='password' id='confirm-password' name='confirm-password' placeholder='xxxxxxxxxx'>
                        <?php if (!empty($errors['confirm-password'])): ?>
                            <div class='error-message'><?php echo htmlspecialchars($errors['confirm-password']); ?></div>
                        <?php endif; ?>
                    </div>
                </div>
                <button type="submit" name="signup">Sign Up</button>
            </form>
        </div>
        <script>
        function closePopup() {
            const popup = document.getElementById('successPopup');
            const overlay = document.getElementById('overlay');
            popup.style.display = 'none';
            overlay.style.display = 'none';
            window.location.href = 'patLogin.php';
        }

        document.addEventListener('DOMContentLoaded', function() {
            <?php if ($registration_successful): ?>
                const popup = document.getElementById('successPopup');
                const overlay = document.getElementById('overlay');
                if (popup && overlay) {
                    popup.style.display = 'block';
                    overlay.style.display = 'block';
                }
            <?php endif; ?>
        });
    </script>
    </body>
</html>