<?php
/**
 * Power Tech Electrical Services Company Limited
 * Backend Form Handler (PHP)
 * 
 * This script handles both Quote Requests and Site Visit requests.
 * It validates input, sanitizes data, and sends an email notification.
 */

// Only allow POST requests
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Configuration
    $to_email = "info@powertechelectrical.com"; // Company email
    $subject_prefix = "Website Inquiry: ";
    
    // Sanitize and validate inputs
    $name = filter_var($_POST['name'], FILTER_SANITIZE_STRING);
    $phone = filter_var($_POST['phone'], FILTER_SANITIZE_STRING);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $type = filter_var($_POST['type'], FILTER_SANITIZE_STRING); // Residential / Commercial
    
    // Check if it's a Quote Request or Site Visit
    if (isset($_POST['service'])) {
        // Quote Request
        $form_type = "Quote Request";
        $service = filter_var($_POST['service'], FILTER_SANITIZE_STRING);
        $location = filter_var($_POST['location'], FILTER_SANITIZE_STRING);
        $description = filter_var($_POST['description'], FILTER_SANITIZE_STRING);
        $contact_method = filter_var($_POST['contact_method'], FILTER_SANITIZE_STRING);
        
        $message_body = "New Quote Request received:\n\n";
        $message_body .= "Name: $name\n";
        $message_body .= "Phone: $phone\n";
        $message_body .= "Email: $email\n";
        $message_body .= "Project Type: $type\n";
        $message_body .= "Service Required: $service\n";
        $message_body .= "Location: $location\n";
        $message_body .= "Preferred Contact: $contact_method\n\n";
        $message_body .= "Description:\n$description\n";
        
    } else {
        // Site Visit Request
        $form_type = "Site Visit Request";
        $date = filter_var($_POST['date'], FILTER_SANITIZE_STRING);
        $time = filter_var($_POST['time'], FILTER_SANITIZE_STRING);
        $notes = filter_var($_POST['notes'], FILTER_SANITIZE_STRING);
        
        $message_body = "New Site Visit Request received:\n\n";
        $message_body .= "Name: $name\n";
        $message_body .= "Phone: $phone\n";
        $message_body .= "Project Type: $type\n";
        $message_body .= "Preferred Date: $date\n";
        $message_body .= "Preferred Time: $time\n\n";
        $message_body .= "Additional Notes:\n$notes\n";
    }

    $subject = $subject_prefix . $form_type;
    $headers = "From: webmaster@powertechelectrical.com\r\n";
    $headers .= "Reply-To: $email\r\n";
    $headers .= "X-Mailer: PHP/" . phpversion();

    // Send email
    if (mail($to_email, $subject, $message_body, $headers)) {
        // Success response
        http_response_code(200);
        echo json_encode(["status" => "success", "message" => "Thank you! Your request has been sent."]);
    } else {
        // Error response
        http_response_code(500);
        echo json_encode(["status" => "error", "message" => "Sorry, there was an error sending your request."]);
    }

} else {
    // Not a POST request
    http_response_code(403);
    echo "Access denied.";
}
?>
