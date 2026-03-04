<?php
// contact-handler.php

// Include PHPMailer or any mailing library (make sure to handle installation via Composer or similar)
// use PHPMailer\PHPMailer\PHPMailer;

// Function to send email
function sendEmail($to, $subject, $message) {
    // Your mail configuration here
    $mail = new PHPMailer();
    // Configure PHPMailer settings
    \ntry {
        // Server settings
        $mail->isSMTP();
        $mail->Host = 'smtp.example.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'your_email@example.com';
        $mail->Password = 'your_password';
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        // Recipients
        $mail->setFrom('from@example.com', 'Mailer');
        $mail->addAddress($to);

        // Content
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $message;

        $mail->send();
        return true;
    } catch (Exception $e) {
        return false;
    }
}

// Function to validate form data
function validateFormData($data) {
    // Basic validation (You can enhance this)
    return !empty($data['name']) && !empty($data['email']) && filter_var($data['email'], FILTER_VALIDATE_EMAIL);
}

// Function for SPAM protection
function isSpam($data) {
    // Implement your SPAM protection logic here (e.g., check honeypot, timestamps)
    return false; // Placeholder
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Collect data
    $data = $_POST;

    if (validateFormData($data) && !isSpam($data)) {
        $to = 'recipient@example.com';
        $subject = 'New Contact Form Submission';
        $message = '<h1>Contact Form Submission</h1><p>Name: ' . htmlspecialchars($data['name']) . '</p><p>Email: ' . htmlspecialchars($data['email']) . '</p><p>Message: ' . nl2br(htmlspecialchars($data['message'])) . '</p>';

        if (sendEmail($to, $subject, $message)) {
            echo 'Message sent successfully.';
        } else {
            echo 'Message could not be sent.';
        }
    } else {
        echo 'Invalid form submission.';
    }
}
?>
