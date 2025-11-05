<?php
// Check if form is submitted via POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Sanitize and collect form data
    $name = strip_tags(trim($_POST["name"]));
    $email = filter_var(trim($_POST["email"]), FILTER_SANITIZE_EMAIL);
    $subject = strip_tags(trim($_POST["subject"]));
    $message = trim($_POST["message"]);

    // Check that data is complete
    if (empty($name) || empty($email) || empty($subject) || empty($message) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        http_response_code(400);
        echo "Please fill all fields correctly.";
        exit;
    }

    // Set the recipient email address
    $to = "dekingshustles@gmail.com"; // Change this to your company email
    $email_subject = "New Message from $name - $subject";
    $email_body = "
    You have received a new message from your website contact form.\n\n
    Name: $name\n
    Email: $email\n
    Subject: $subject\n
    Message:\n$message\n";

    // Email headers
    $headers = "From: $name <$email>\r\n";
    $headers .= "Reply-To: $email\r\n";

    // Try to send the email
    if (mail($to, $email_subject, $email_body, $headers)) {
        http_response_code(200);
        echo "Your message has been sent successfully.";
    } else {
        http_response_code(500);
        echo "Sorry, something went wrong and your message could not be sent.";
    }

} else {
    // Not a POST request
    http_response_code(403);
    echo "There was a problem with your submission. Please try again.";
}
?>
