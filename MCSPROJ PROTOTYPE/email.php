<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require 'patient/autoload.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $phoneNumber = $_POST['number'];
    $message = $_POST['message'];

    // Validate inputs
    if (empty($phoneNumber) || empty($message)) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid input.']);
        exit;
    }

    // Send email using PHPMailer
    $mail = new PHPMailer(true);

    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com'; // Your SMTP server
        $mail->SMTPAuth = true;
        $mail->Username = 'don914gojocruz@gmail.com'; // Your email address
        $mail->Password = 'gmuo fiak zznj fxmx'; // Your email password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        // Recipients
        $mail->setFrom('charmingsmiledc@gmail.com', 'Charming Smile Dental Clinic');
        $mail->addAddress($phoneNumber); // Replace with the recipient's email

        // Content
        $mail->isHTML(true);
        $mail->Subject = 'Charming Smile Dental Clinic';
        $mail->Body = "
            <h1>Appointment Reminder</h1>
            <p>$message</p>
            <p>We look forward to seeing you and ensuring your dental health is in excellent condition. If you have any questions, please don’t hesitate to contact us at our clinic 0915-123-4567 or message us at our email address: charmingsmiledc@gmail.com</p>
            <p>Thank you for trusting us with your care.</p>
            <p>Best regards,</p>
            <p>Charming Smile Dental Clinic</p>
        ";

        $mail->send();
        echo json_encode(['status' => 'success', 'message' => 'Email sent successfully.']);
    } catch (Exception $e) {
        echo json_encode(['status' => 'error', 'message' => 'Email could not be sent. Error: ' . $mail->ErrorInfo]);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method.']);
}
?>