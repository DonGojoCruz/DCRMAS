<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require 'autoload.php'; // Adjust path as needed

// Ensure no other output before JSON
ob_clean();
header('Content-Type: application/json');

try {
    // Database connection
    $conn = new mysqli('localhost', 'root', '', 'db_system');
    
    if ($conn->connect_error) {
        throw new Exception('Database connection failed: ' . $conn->connect_error);
    }

    // Get form data
    $username = $_POST['username'] ?? '';
    $dentist = $_POST['dentist'] ?? '';
    $service = $_POST['service'] ?? '';
    $date = $_POST['date'] ?? '';
    $time = $_POST['time'] ?? '';

    // Retrieve email from users table
    $stmt = $conn->prepare("SELECT email FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        throw new Exception('User not found in database');
    }

    $row = $result->fetch_assoc();
    $userEmail = $row['email'];

    $mail = new PHPMailer(true);
    
    // Server settings
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'don914gojocruz@gmail.com';
    $mail->Password = 'gmuo fiak zznj fxmx';
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;

    // Recipients
    $mail->setFrom('your-clinic@example.com', 'Dental Clinic');
    $mail->addAddress($userEmail); // Use the email from database
    $mail->addCC('dmmy36381@gmail.com'); // Keep the original email as CC

    // Content
    $mail->isHTML(true);
    $mail->Subject = 'Appointment Confirmation';
    $mail->Body = "
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; }
                .container { padding: 20px; }
                .detail { margin: 10px 0; }
            </style>
        </head>
        <body>
            <div class='container'>
                <h2>Appointment Confirmation</h2>
                <div class='detail'><strong>Dentist:</strong> {$dentist}</div>
                <div class='detail'><strong>Service:</strong> {$service}</div>
                <div class='detail'><strong>Date:</strong> {$date}</div>
                <div class='detail'><strong>Time:</strong> {$time}</div>
                <p>Your appointment is currently pending confirmation. We will notify you once it has been confirmed.</p>
                <p>Thank you for choosing Charming Smile Dental Clinic. We look forward to providing you with exceptional care!</p>
            </div>
        </body>
        </html>
    ";

    $mail->send();
    
    // Close database connections
    $stmt->close();
    $conn->close();
    
    die(json_encode(['success' => true]));
    
} catch (Exception $e) {
    if (isset($stmt)) $stmt->close();
    if (isset($conn)) $conn->close();
    
    die(json_encode([
        'success' => false,
        'message' => "Message could not be sent. Error: {$e->getMessage()}"
    ]));
}
?>