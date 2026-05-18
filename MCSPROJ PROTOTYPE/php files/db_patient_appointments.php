<?php

session_start();

// Database connection
$servername = "localhost"; 
$username = "root"; 
$password = ""; 
$dbname = "db_system"; 

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die(json_encode(['success' => false, 'message' => "Connection failed: " . $conn->connect_error]));
}

// Check if user is logged in
if (!isset($_SESSION['id']) || !$_SESSION['id']) {
    echo json_encode(['success' => false, 'message' => 'User not logged in']);
    exit();
}


// Fetch services from the database
$service_query = "SELECT id, name, duration, rate FROM services";
$service_result = $conn->query($service_query);
if (!$service_result) {
    die(json_encode(['success' => false, 'message' => "Error fetching services: " . $conn->error]));
}
$services = $service_result->fetch_all(MYSQLI_ASSOC);

// Fetch dentists from the database
$dentist_query = "SELECT dentist_id, CONCAT(first_name, ' ', COALESCE(middle_name, ''), ' ', last_name) AS name FROM dentists";
$dentist_result = $conn->query($dentist_query);
if (!$dentist_result) {
    die(json_encode(['success' => false, 'message' => "Error fetching dentists: " . $conn->error]));
}
$dentists = $dentist_result->fetch_all(MYSQLI_ASSOC);

// Fetch user details
$userId = $_SESSION['id'];

$user_query = "SELECT first_name, middle_name, last_name, mobile, email, username FROM users WHERE id = ?";
$stmt = $conn->prepare($user_query);
if (!$stmt) {
    die(json_encode(['success' => false, 'message' => "Error preparing user query: " . $conn->error]));
}
$stmt->bind_param("i", $userId);
if (!$stmt->execute()) {
    die(json_encode(['success' => false, 'message' => "Error executing user query: " . $stmt->error]));
}

$user_result = $stmt->get_result();
if ($user_result->num_rows > 0) {
    $user = $user_result->fetch_assoc();

    $_SESSION['full_name'] = trim($user['first_name'] . ' ' . ($user['middle_name'] ?? '') . ' ' . $user['last_name']);
    $_SESSION['mobile'] = $user['mobile'];
    $_SESSION['email'] = $user['email'];  // Store email in session
    $_SESSION['username'] = $user['username'];
    
} else {
    echo json_encode(['success' => false, 'message' => "No user found with ID: " . $userId]);
    exit();
}
$stmt->close();


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $required_fields = ['dentist', 'service', 'appointment_date', 'appointment_time'];
    $missing_fields = array_filter($required_fields, function($field) {
        return empty($_POST[$field]);
    });

    if (empty($missing_fields)) {
        $patient_name = $_SESSION['full_name'];
        $patient_contact = $_SESSION['mobile'];
        $dentist_name = $_POST['dentist'];
        $service_name = $_POST['service']; 
        $appointment_date = $_POST['appointment_date']; 
        $appointment_time = $_POST['appointment_time'];
        $username = $_SESSION['username']; // ✅ Fetch username from session
        $email = $_SESSION['email']; // ✅ Fetch email from session
        
        
        
        // Debugging log
        error_log("Inserting appointment: $patient_name, $patient_contact, $dentist_name, $service_name, $appointment_date, $appointment_time, $username, $email"); //add ko yung file

        // Prepare and bind SQL statement
        $stmt = $conn->prepare("INSERT INTO appointments (p_name, p_contact, dentist_name, service_name, appointment_date, appointment_time, username, email)
                                VALUES (?, ?, ?, ?, ?, ?, ?, ?)");                                                                                                    //add ko yung file
        if (!$stmt) {
            die(json_encode(['success' => false, 'message' => "Error preparing insert statement: " . $conn->error]));
        }
        $stmt->bind_param("ssssssss", $patient_name, $patient_contact, $dentist_name, $service_name, $appointment_date, $appointment_time, $username, $email);  //add ko yung file
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Appointment recorded successfully.']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error executing query: ' . $stmt->error]);
        }
        
        $stmt->close();
    } else {
        echo json_encode(['success' => false, 'message' => 'Missing required fields: ' . implode(', ', $missing_fields)]);
    }
    exit();
}

$conn->close();
?>