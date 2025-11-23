<?php
// PHP Mail - mail()
// The mail() function is used to send emails.

$to = "recipient@example.com";
$subject = "Test Email";
// wordwrap() function to ensure lines do not exceed 70 characters
$message = wordwrap("Hello, this is a test email.", 70);
$headers = "From: sender@example.com";
if (mail($to, $subject, $message, $headers)) {
    echo "Email sent successfully.";
} else {
    echo "Email sending failed.";
}

// Note: The mail() function may not work in local development environments without proper configuration.
// Make sure to configure your PHP installation and mail server settings for sending emails.

// MailHog is a popular tool for testing email sending in local development environments.
// It captures outgoing emails and provides a web interface to view them.
