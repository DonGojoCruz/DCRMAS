<?php
session_start();

$username = "";
$email = "";
$usertype = "";
$errors = array();

// Function to validate birthdate
function validateBirthdate($birthdate) {
    if (empty($birthdate)) {
        return "Birthdate is required";
    }
    
    $birthdateObj = DateTime::createFromFormat('Y-m-d', $birthdate);
    if (!$birthdateObj) {
        return "Invalid birthdate format";
    }

    $today = new DateTime();
    $birthdateObj->setTime(0, 0, 0);
    $today->setTime(0, 0, 0);

    if ($birthdateObj > $today) {
        return "Birthdate cannot be in the future";
    }

    $age = $today->diff($birthdateObj)->y;
    if ($age < 5) {
        return "You must be at least 5 years old to register";
    }
    
    return null;
}

// Connect to the database
$db = mysqli_connect('localhost', 'root', '', 'db_system');

if (isset($_POST["signup"])) {
    $firstName = $_POST["first-name"];
    $middleName = $_POST["middle-name"];
    $lastName = $_POST["last-name"];
    $address = $_POST["address"];
    $birthdate = $_POST["birthdate"];
    $gender = $_POST["gender"];
    $mobile = $_POST["mobile"];
    $email = $_POST["email"];
    $username = $_POST["username"];
    $password = $_POST["password"];
    $passwordRepeat = $_POST["confirm-password"];
    $usertype = isset($_POST["usertype"]) ? $_POST["usertype"] : "patient"; // Default to patient if not set

    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    // Validate inputs
    if (empty($firstName)) {
        $errors['first-name'] = "First name is required.";
    }
    
    if (empty($lastName)) {
        $errors['last-name'] = "Last name is required.";
    }
    
    if (empty($address)) {
        $errors['address'] = "Address is required.";
    }
    
    if (empty($mobile)) {
        $errors['mobile'] = "Mobile number is required.";
    } elseif (!preg_match('/^\+?\d{1,3}?[-.\s]?\(?\d{1,4}?\)?[-.\s]?\d{1,4}[-.\s]?\d{1,9}$/', $mobile)) {
        $errors['mobile'] = "Invalid mobile number format."; 
    }

    $birthdateError = validateBirthdate($birthdate);
    if ($birthdateError) {
        $errors['birthdate'] = $birthdateError;
    }

    if (empty($gender)) {
        $errors['gender'] = "Gender selection is required.";
    }

    if (empty($email)) {
        $errors['email'] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Email is not valid.";
    }
    
    if (empty($username)) {
        $errors['username'] = "Username is required.";
    }
    
    if (empty($password)) {
        $errors['password'] = "Password is required.";
    } elseif (strlen($password) < 8) {
        $errors['password'] = "Password must be at least 8 characters long.";
    }
    
    if ($password !== $passwordRepeat) {
        $errors['confirm-password'] = "Passwords do not match.";
    }

    if ($usertype === "employee" && empty($_POST["usertype"])) {
        $errors['usertype'] = "User selection is required.";
    }

    // Check for existing email
    if (count($errors) == 0) {
        $table = ($usertype === "patient") ? "users" : "users_employee";
        $user_check_query_email = "SELECT * FROM $table WHERE email=? LIMIT 1";
        $stmt_email = mysqli_prepare($db, $user_check_query_email);
        
        mysqli_stmt_bind_param($stmt_email, "s", $email);
        mysqli_stmt_execute($stmt_email);
        
        $result_email = mysqli_stmt_get_result($stmt_email);
        
        if (mysqli_fetch_assoc($result_email)) { 
            $errors['email'] = "Email already exists";
        }
        
        mysqli_stmt_close($stmt_email);

        // Check for existing username
        $user_check_query_username = "SELECT * FROM $table WHERE username=? LIMIT 1";
        $stmt_username = mysqli_prepare($db, $user_check_query_username);
        
        mysqli_stmt_bind_param($stmt_username, "s", $username);
        mysqli_stmt_execute($stmt_username);
        
        $result_username = mysqli_stmt_get_result($stmt_username);
        
        if (mysqli_fetch_assoc($result_username)) { 
            $errors['username'] = "Username already exists";
        }
        
        mysqli_stmt_close($stmt_username);
    }

    // Register user if there are no errors
    if (count($errors) == 0) {
        if ($usertype === "patient") {
            $insert_query = "INSERT INTO users (first_name, middle_name, last_name, address, birthdate, gender, mobile, email, username, password, usertype) 
                             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $redirect = 'patSignup.php';
        } else {
            $insert_query = "INSERT INTO users_employee (first_name, middle_name, last_name, address, birthdate, gender, mobile, email, username, password, usertype) 
                             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $redirect = 'index.php';
        }

        $insert_stmt = mysqli_prepare($db, $insert_query);
        mysqli_stmt_bind_param(
            $insert_stmt,
            "sssssssssss",
            $firstName,
            $middleName,
            $lastName,
            $address,
            $birthdate,
            $gender,
            $mobile,
            $email,
            $username,
            $passwordHash,
            $usertype
        );

        if (mysqli_stmt_execute($insert_stmt)) {
            $last_id = mysqli_insert_id($db);

            if ($usertype === 'dentist') {
                $insert_query_dentist = "INSERT INTO dentists (user_id, first_name, middle_name, last_name, email, mobile) 
                                         VALUES (?, ?, ?, ?, ?, ?)";
                $stmt_insert_dentist = mysqli_prepare($db, $insert_query_dentist);
                mysqli_stmt_bind_param($stmt_insert_dentist, "isssss", 
                    $last_id,
                    $firstName,
                    $middleName,
                    $lastName,
                    $email,
                    $mobile);
                
                if (!mysqli_stmt_execute($stmt_insert_dentist)) {
                    echo "Error inserting into dentists table: " . mysqli_error($db);
                }

                mysqli_stmt_close($stmt_insert_dentist);
            } elseif ($usertype === 'clinic_receptionist') {
                $insert_query_receptionist = "INSERT INTO receptionists (user_id, first_name, middle_name, last_name, email, mobile) 
                                              VALUES (?, ?, ?, ?, ?, ?)";
                $stmt_insert_receptionist = mysqli_prepare($db, $insert_query_receptionist);
                mysqli_stmt_bind_param($stmt_insert_receptionist, "isssss", 
                    $last_id,
                    $firstName,
                    $middleName,
                    $lastName,
                    $email,
                    $mobile);
                
                if (!mysqli_stmt_execute($stmt_insert_receptionist)) {
                    echo "Error inserting into receptionists table: " . mysqli_error($db);
                }

                mysqli_stmt_close($stmt_insert_receptionist);
            }

            $_SESSION['registration_success'] = true;
            header("location: $redirect"); 
            exit();
        } else {
            echo "Error creating user: " . mysqli_error($db);
        }

        mysqli_stmt_close($insert_stmt);
    }
}

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($db, $_POST['username']);
    $password = mysqli_real_escape_string($db, $_POST['password']);

    // Validate inputs
    if (empty($username)) {
        $errors['username'] = "Username is required";
    }
    if (empty($password)) {
        $errors['password'] = "Password is required";
    }

    if (count($errors) == 0) {
        // Check both users and users_employee tables
        $sql = "SELECT id, first_name, gender, password, usertype FROM users WHERE username = ?
                UNION
                SELECT id, first_name, gender, password, usertype FROM users_employee WHERE username = ?";
        $stmt_login = mysqli_prepare($db, $sql);
        
        mysqli_stmt_bind_param($stmt_login, "ss", $username, $username);
        mysqli_stmt_execute($stmt_login);
        
        $result_login = mysqli_stmt_get_result($stmt_login);
        if ($user = mysqli_fetch_assoc($result_login)) {
            if (password_verify($password, $user['password'])) {
                $_SESSION['id'] = htmlspecialchars($user['id']);
                $_SESSION['first_name'] = htmlspecialchars($user['first_name']);
                $_SESSION['gender'] = htmlspecialchars($user['gender']);
                $_SESSION['usertype'] = htmlspecialchars($user['usertype']);
                $_SESSION['success'] = "You are now logged in";

                switch ($_SESSION['usertype']) {
                    case 'admin':
                        header('location: ../receptionist_admin/recepDashboard.php');
                        break;
                    case 'dentist':
                        header('location: ../dentist/denDashboard.php');
                        break;
                    case 'clinic_receptionist':
                        header('location: ../receptionist_admin/recepDashboard.php');
                        break;
                    case 'patient':
                        header('location: patDashboard.php');
                        break;
                    default:
                        header('location: defaultDashboard.php');
                        break;
                }
                exit();
            } else {
                array_push($errors, "Invalid username or password.");
            }
        } else {
            array_push($errors, "Invalid username or password.");
        }

        mysqli_stmt_close($stmt_login);
    }
}
?>