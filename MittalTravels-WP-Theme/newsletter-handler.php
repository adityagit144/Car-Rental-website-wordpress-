<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['subscriber_email'])) {
    $email = filter_var(trim($_POST['subscriber_email']), FILTER_VALIDATE_EMAIL);
    if ($email) {
        $to = 'your@email.com'; // Change to your real address
        $subject = 'New Newsletter Subscription';
        $message = "New subscriber: $email";
        $headers = "From: no-reply@yourdomain.com";
        mail($to, $subject, $message, $headers);
        // Show thank you, or redirect
        echo "<h3>Thank you for subscribing!</h3>";
    } else {
        echo "<h3>Invalid email address. Please try again.</h3>";
    }
} else {
    echo "<h3>Invalid request.</h3>";
}
?>

