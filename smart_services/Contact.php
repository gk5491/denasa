<?php
// Get data from form
$name = htmlspecialchars(strip_tags($_POST['name']));
$email = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);
$phone = htmlspecialchars(strip_tags($_POST['phone']));
$subject = htmlspecialchars(strip_tags($_POST['subject']));
$message = htmlspecialchars(strip_tags($_POST['message']));

// Recipient email
$to = "priyankakaranjewar567@gmail.com";

// Message formatting
$txt = "Name: " . $name . "\r\n" .
       "Email: " . $email . "\r\n" .
       "Phone: " . $phone . "\r\n" .
       "Message: " . $message;

// Headers
$headers = "From: noreply@yoursite.com\r\n" .
           "Reply-To: " . $email . "\r\n" .
           "X-Mailer: PHP/" . phpversion();

// Check if email is valid and send mail
if ($email) {
    if (mail($to, $subject, $txt, $headers)) {
        echo "Message Sent Successfully";
    } else {
        echo "Error Sending Message. Please Try Again.";
    }
} else {
    echo "Invalid Email Address.";
}
?>
