<?php
// Enable CORS for cross-origin requests
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Content-Type: application/json; charset=UTF-8");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize and fetch form inputs
    $first_name = htmlspecialchars(trim($_POST['first-name'] ?? ''));
    $last_name = htmlspecialchars(trim($_POST['last-name'] ?? ''));
    $email = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
    $phone = htmlspecialchars(trim($_POST['phone'] ?? ''));
    $service = htmlspecialchars(trim($_POST['service'] ?? ''));
    $message = htmlspecialchars(trim($_POST['message'] ?? ''));

    // Basic validation
    $errors = [];
    
    if (empty($first_name)) $errors[] = "First name is required";
    if (empty($last_name)) $errors[] = "Last name is required";
    if (empty($email)) $errors[] = "Email is required";
    if (empty($service)) $errors[] = "Please select a service";
    if (empty($message)) $errors[] = "Message is required";
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email address";
    }

    // If there are errors, return them
    if (!empty($errors)) {
        echo json_encode([
            "success" => false, 
            "error" => implode(". ", $errors)
        ]);
        exit;
    }

    // Email configuration
    $email_to = "mn385359@gmail.com";  // Replace with your actual email
    $email_subject = "New Contact Form Submission: " . $first_name . " " . $last_name;

    // Create email message
    $email_message = "CONTACT FORM SUBMISSION DETAILS\n";
    $email_message .= "================================\n\n";
    $email_message .= "Name: " . $first_name . " " . $last_name . "\n";
    $email_message .= "Email: " . $email . "\n";
    $email_message .= "Phone: " . ($phone ?: "Not provided") . "\n";
    $email_message .= "Service: " . $service . "\n\n";
    $email_message .= "Message:\n";
    $email_message .= "--------\n";
    $email_message .= $message . "\n\n";
    $email_message .= "Submitted on: " . date("F j, Y, g:i a");

    // Email headers
    $headers = "From: " . $email . "\r\n";
    $headers .= "Reply-To: " . $email . "\r\n";
    $headers .= "X-Mailer: PHP/" . phpversion();
    $headers .= "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

    // Send email
    $mail_sent = mail($email_to, $email_subject, $email_message, $headers);

    // Log for debugging (remove in production)
    file_put_contents('email_log.txt', 
        date("Y-m-d H:i:s") . " - " . 
        ($mail_sent ? "SUCCESS" : "FAILED") . " - " . 
        $email . "\n", 
        FILE_APPEND
    );

    if ($mail_sent) {
        echo json_encode([
            "success" => true,
            "message" => "Thank you! Your message has been sent successfully."
        ]);
    } else {
        echo json_encode([
            "success" => false, 
            "error" => "Unable to send email. Please try again later."
        ]);
    }
} else {
    echo json_encode([
        "success" => false, 
        "error" => "Invalid request method."
    ]);
}
?>