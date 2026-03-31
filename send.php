<?php
// send.php
mb_language("Japanese");
mb_internal_encoding("UTF-8");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect and sanitize form data
    $name = isset($_POST['name']) ? htmlspecialchars($_POST['name'], ENT_QUOTES, 'UTF-8') : '';
    $email = isset($_POST['email']) ? htmlspecialchars($_POST['email'], ENT_QUOTES, 'UTF-8') : '';
    $guests = isset($_POST['guests']) ? htmlspecialchars($_POST['guests'], ENT_QUOTES, 'UTF-8') : '';
    $tour_type = isset($_POST['tour_type']) ? htmlspecialchars($_POST['tour_type'], ENT_QUOTES, 'UTF-8') : '';
    $date_1 = isset($_POST['date_1']) ? htmlspecialchars($_POST['date_1'], ENT_QUOTES, 'UTF-8') : '';
    $date_2 = isset($_POST['date_2']) ? htmlspecialchars($_POST['date_2'], ENT_QUOTES, 'UTF-8') : '';
    $budget = isset($_POST['budget']) ? htmlspecialchars($_POST['budget'], ENT_QUOTES, 'UTF-8') : 'Not specified';
    $vibe = isset($_POST['vibe']) ? htmlspecialchars($_POST['vibe'], ENT_QUOTES, 'UTF-8') : 'Not specified';
    $message = isset($_POST['message']) ? htmlspecialchars($_POST['message'], ENT_QUOTES, 'UTF-8') : '';

    // Validate essential fields
    if (empty($name) || empty($email) || empty($guests) || empty($date_1) || empty($tour_type)) {
        die("Error: Required fields are empty. Please go back and fill out the form.");
    }

    /* -------------------------------------------------------------
     * Admin Email (Sent to the tour host)
     ------------------------------------------------------------- */
    $to_admin = "info@kyotonightlife.example.com"; 
    $admin_subject = "【Reservation Request】New booking from " . $name;
    
    $admin_body = "You have received a new bar hopping reservation request.\n\n";
    $admin_body .= "■ Name: {$name}\n";
    $admin_body .= "■ Email: {$email}\n";
    $admin_body .= "■ Number of People: {$guests} (Max 4)\n";
    $admin_body .= "■ Tour Type: {$tour_type}\n";
    $admin_body .= "■ Preferred Date 1: {$date_1}\n";
    if (!empty($date_2)) {
        $admin_body .= "■ Preferred Date 2: {$date_2}\n";
    }
    $admin_body .= "■ Budget for Food/Drinks (Per Person): {$budget}\n";
    $admin_body .= "■ Alcohol & Vibe Preference: {$vibe}\n";
    $admin_body .= "■ Remarks/Allergies:\n{$message}\n\n";
    $admin_body .= "Please review the schedule and reply to the customer to confirm or deny the request.";

    /* -------------------------------------------------------------
     * User Confirmation Email (Auto-reply)
     ------------------------------------------------------------- */
    $user_subject = "[Kyoto Bar Hopping] We received your request!";
    $user_body = "Hi {$name},\n\n";
    $user_body .= "Thank you for reaching out to us!\n";
    $user_body .= "This is an automated message to confirm that we have received your reservation request.\n\n";
    
    $user_body .= "We will review your requested dates and get back to you within 24 hours to confirm the tour.\n\n";
    
    $user_body .= "--- Your Request Details ---\n";
    $user_body .= "Tour: {$tour_type}\n";
    $user_body .= "Guests: {$guests}\n";
    $user_body .= "Preferred Date: {$date_1}\n";
    $user_body .= "Budget: {$budget}\n";
    $user_body .= "Vibe: {$vibe}\n";
    $user_body .= "---------------------------\n\n";
    
    $user_body .= "Payment will be 'Cash Only' upon meeting the guide. No advance payment is required.\n\n";
    $user_body .= "Best regards,\nKyoto Nightlife Tour Team\n";
    $user_body .= "Website: https://kyotonightlife.example.com";

    // Headers
    // Note: To avoid spam filters, 'From' should ideally be the domain of the server sending the mail.
    $headers_admin = "From: webmaster@kyotonightlife.example.com\r\n";
    $headers_admin .= "Reply-To: {$email}\r\n";

    $headers_user = "From: info@kyotonightlife.example.com\r\n";

    // Send Emails (Assuming native PHP mail() is configured)
    $admin_sent = mb_send_mail($to_admin, $admin_subject, $admin_body, $headers_admin);
    $user_sent = mb_send_mail($email, $user_subject, $user_body, $headers_user);

    if ($admin_sent && $user_sent) {
        $status_msg = "Your request has been sent successfully!";
        $sub_msg = "Please check your inbox for the confirmation email.";
    } else {
        $status_msg = "Something went wrong.";
        $sub_msg = "We couldn't process your request due to a server error. Please try again later.";
    }
} else {
    // If accessed directly without POST
    header("Location: index.html");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Request Sent - Kyoto Bar Hopping</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .result-container {
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            text-align: center;
            background: var(--color-bg);
            padding: 2rem;
        }
        .result-panel {
            max-width: 600px;
            width: 100%;
        }
    </style>
</head>
<body>
    <div class="result-container">
        <div class="glass-panel result-panel">
            <h2 style="font-family: var(--font-display); color: var(--color-accent); margin-bottom: 1rem;"><?php echo $status_msg; ?></h2>
            <p style="color: var(--color-text-muted); font-size: 1.1rem; margin-bottom: 2.5rem;"><?php echo $sub_msg; ?></p>
            <a href="index.html" class="btn-primary">Return to Home</a>
        </div>
    </div>
</body>
</html>
