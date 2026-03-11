<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

// --- DEBUGGING START --- (Keep these for now, they are very helpful!)
error_log("--- mail.php START (AJAX No Data Debug) ---");
error_log("Request Method: " . ($_SERVER['REQUEST_METHOD'] ?? 'N/A'));
error_log("Content-Type Header: " . ($_SERVER['CONTENT_TYPE'] ?? 'Not Set'));

$raw_post_data = file_get_contents('php://input');
error_log("Raw POST Data: " . ($raw_post_data ? $raw_post_data : 'EMPTY (No data in raw input stream)'));

$manually_parsed_post = [];
if (!empty($raw_post_data) && strpos(($_SERVER['CONTENT_TYPE'] ?? ''), 'application/x-www-form-urlencoded') !== false) {
    parse_str($raw_post_data, $manually_parsed_post);
    error_log("Manually Parsed POST Data from raw input: " . print_r($manually_parsed_post, true));
} else if (!empty($raw_post_data) && strpos(($_SERVER['CONTENT_TYPE'] ?? ''), 'application/json') !== false) {
    $manually_parsed_post = json_decode($raw_post_data, true);
    error_log("Manually Parsed JSON Data from raw input: " . print_r($manually_parsed_post, true));
}

error_log("Original \$_POST Array: " . print_r($_POST, true));

$source_post_data = !empty($_POST) ? $_POST : $manually_parsed_post;

// --- DEBUGGING END ---


// Define your website's domain(s)
$allowed_domains = [
    'houseofpublisher.com',
    'www.houseofpublisher.com',
];

// Check if the request method is POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(403);
    echo "Access Denied.";
    exit;
}

// Check the HTTP_REFERER
$referer = $_SERVER['HTTP_REFERER'] ?? '';
$is_valid_referer = false;

if ($referer) {
    $referer_parts = parse_url($referer);
    if (isset($referer_parts['host']) && in_array($referer_parts['host'], $allowed_domains)) {
        $is_valid_referer = true;
    }
}

if (!$is_valid_referer) {
    http_response_code(403);
    echo "Access Denied. Request origin not recognized.";
    exit;
}

// --- FIELD MAPPING FOR COMMON NAME VARIATIONS ---
// Maps logical field names to possible POST field name variations
$field_mappings = [
    'name' => ['name', 'fname', 'full_name', 'fullname', 'first_name', 'firstname'],
    'email' => ['email', 'femail', 'email_address', 'emailaddress', 'user_email'],
    'phone' => ['phone', 'number', 'fphone', 'phone_number', 'phonenumber', 'contact_phone', 'mobile'],
    'message' => ['message', 'msg', 'fmessage', 'comment', 'comments', 'description', 'inquiry'],
    'subject' => ['subject', 'service', 'service_required', 'service_needed', 'topic'],
    'coupon' => ['coupon', 'promo_code', 'promocode', 'discount_code'],
    'form_name' => ['form-name', 'form_name', 'form_type', 'form-type'],
];

// --- HELPER FUNCTION: Extract field value by name variations ---
function getFieldValue($data, $fieldName, $mappings) {
    if (isset($mappings[$fieldName])) {
        foreach ($mappings[$fieldName] as $variation) {
            // Check for both hyphenated and underscore versions
            if (isset($data[$variation])) {
                return $data[$variation];
            }
            // Try replacing underscores with hyphens and vice versa
            $alt_variation = str_replace('_', '-', $variation);
            if ($alt_variation !== $variation && isset($data[$alt_variation])) {
                return $data[$alt_variation];
            }
        }
    }
    // Fallback: check if the fieldName itself exists
    if (isset($data[$fieldName])) {
        return $data[$fieldName];
    }
    return '';
}

// --- EXTRACT PRIMARY FIELDS USING MAPPINGS ---
$name = getFieldValue($source_post_data, 'name', $field_mappings);
$email = getFieldValue($source_post_data, 'email', $field_mappings);
$phone = getFieldValue($source_post_data, 'phone', $field_mappings);
$message = getFieldValue($source_post_data, 'message', $field_mappings);
$subject = getFieldValue($source_post_data, 'subject', $field_mappings);
$coupon = getFieldValue($source_post_data, 'coupon', $field_mappings);
$formNameIdentifier = getFieldValue($source_post_data, 'form_name', $field_mappings);

// Fallback if form name not found
if (empty($formNameIdentifier)) {
    $formNameIdentifier = 'Unknown Form';
}

// --- FIELDS TO EXCLUDE FROM DYNAMIC CAPTURE ---
// (already handled above or not needed in email)
$excluded_fields = [
    'name', 'fname', 'full_name', 'fullname', 'first_name', 'firstname',
    'email', 'femail', 'email_address', 'emailaddress', 'user_email',
    'phone', 'number', 'fphone', 'phone_number', 'phonenumber', 'contact_phone', 'mobile',
    'message', 'msg', 'fmessage', 'comment', 'comments', 'description', 'inquiry',
    'subject', 'service', 'service_required', 'service_needed', 'topic',
    'coupon', 'promo_code', 'promocode', 'discount_code',
    'form-name', 'form_name', 'form_type', 'form-type',
    // Add system fields that shouldn't be displayed
    'recaptcha', 'g-recaptcha-response', 'csrf_token', '_token'
];

// --- CAPTURE ALL REMAINING FIELDS DYNAMICALLY ---
// This makes the form handler work with ANY new fields added to forms
$additional_fields = [];
foreach ($source_post_data as $key => $value) {
    // Skip excluded fields and empty values
    if (in_array($key, $excluded_fields) || in_array(str_replace('-', '_', $key), $excluded_fields)) {
        continue;
    }
    
    // Skip empty values
    if (empty($value) || (is_string($value) && strlen(trim($value)) === 0)) {
        continue;
    }
    
    // Handle arrays (checkboxes with multiple values)
    if (is_array($value)) {
        $sanitized_values = array_map(function($v) {
            return htmlspecialchars(strip_tags(trim($v)));
        }, $value);
        $additional_fields[$key] = implode(', ', $sanitized_values);
    } else {
        // Sanitize and store the value
        $additional_fields[$key] = htmlspecialchars(strip_tags(trim($value)));
    }
}

// DYNAMIC IP AND GEOLOCATION - ALWAYS FETCHED BY PHP
$dynamic_user_ip = $_SERVER['REMOTE_ADDR'] ?? 'N/A'; // Get the client's IP address

$dynamic_user_city = '';
$dynamic_user_region = '';
$dynamic_user_country = '';

// Only attempt geolocation if we have a valid IP address
if ($dynamic_user_ip !== 'N/A' && filter_var($dynamic_user_ip, FILTER_VALIDATE_IP)) {
    $ip_to_lookup = $dynamic_user_ip;

    $api_url = "http://ip-api.com/json/" . $ip_to_lookup;
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $api_url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 3);
    curl_setopt($ch, CURLOPT_USERAGENT, 'PHP-Mailer-Script/1.0');
    
    $json_data = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curl_error = curl_error($ch);
    curl_close($ch);

    if ($json_data && $http_code == 200) {
        $ip_data = json_decode($json_data, true);
        if (isset($ip_data['status']) && $ip_data['status'] === 'success') {
            $dynamic_user_city = $ip_data['city'] ?? '';
            $dynamic_user_region = $ip_data['regionName'] ?? '';
            $dynamic_user_country = $ip_data['country'] ?? '';
        } else {
            error_log("Geolocation API response status not success for IP: " . $ip_to_lookup . " Response: " . $json_data);
        }
    } else {
        error_log("Geolocation API call failed for IP: " . $ip_to_lookup . " HTTP Code: " . $http_code . " cURL Error: " . $curl_error . " Response: " . $json_data);
    }
}


// Initialize PHPMailer
$mail = new PHPMailer(true);

try {
    //Server settings
    // $mail->SMTPDebug = SMTP::DEBUG_SERVER; // Uncomment this line for debugging SMTP issues
    $mail->isSMTP();
    $mail->Host = 'smtp.hostinger.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'Test@houseofpublisher.com';
    $mail->Password = 'RwgRoi6?';
    $mail->Port = 587;
    $mail->SMTPSecure = 'tls';    

    //Recipients
    $mail->setFrom('Test@houseofpublisher.com');
    $mail->addAddress('Test@houseofpublisher.com');

    // Content
    $mail->isHTML(true);
    $mail->Subject = 'House Of Publisher - New Lead from ' . htmlspecialchars($formNameIdentifier);

    // Build the email body conditionally
    $bodyContent = '';
    
    // Add the form identifier at the top
    $bodyContent .= "<h3>New Lead from: " . htmlspecialchars($formNameIdentifier) . "</h3>";
    $bodyContent .= "<hr>";

    // --- PRIMARY FIELDS (Always shown if populated) ---
    if (!empty($name)) {
        $bodyContent .= "<p><strong>Name:</strong> " . htmlspecialchars($name) . "</p>";
    }
    if (!empty($email)) {
        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $bodyContent .= "<p><strong>Email:</strong> " . htmlspecialchars($email) . "</p>";
        } else {
            $bodyContent .= "<p><strong>Email (Invalid Format):</strong> " . htmlspecialchars($email) . "</p>";
        }
    }
    if (!empty($phone)) {
        $bodyContent .= "<p><strong>Phone:</strong> " . htmlspecialchars($phone) . "</p>";
    }
    if (!empty($subject)) {
        $bodyContent .= "<p><strong>Subject/Service:</strong> " . htmlspecialchars($subject) . "</p>";
    }
    if (!empty($message)) {
        $bodyContent .= "<p><strong>Message:</strong> " . htmlspecialchars($message) . "</p>";
    }
    if (!empty($coupon)) {
        $bodyContent .= "<p><strong>Coupon/Promo:</strong> " . htmlspecialchars($coupon) . "</p>";
    }

    // --- ADDITIONAL FIELDS (Dynamic - from any form on any page) ---
    if (!empty($additional_fields)) {
        $bodyContent .= "<hr>";
        $bodyContent .= "<h4>Additional Information:</h4>";
        
        foreach ($additional_fields as $field_key => $field_value) {
            // Format field name: convert hyphens and underscores to spaces, capitalize
            $field_label = str_replace(['-', '_'], ' ', $field_key);
            $field_label = ucwords($field_label);
            
            // Check if value looks like a URL and make it a clickable link
            if (filter_var($field_value, FILTER_VALIDATE_URL)) {
                $bodyContent .= "<p><strong>" . htmlspecialchars($field_label) . ":</strong> <a href=\"" . htmlspecialchars($field_value) . "\">" . htmlspecialchars($field_value) . "</a></p>";
            } else {
                $bodyContent .= "<p><strong>" . htmlspecialchars($field_label) . ":</strong> " . htmlspecialchars($field_value) . "</p>";
            }
        }
    }


    // --- Location and IP Information (NOW ALWAYS DYNAMICALLY FETCHED) ---
    $bodyContent .= "<hr>";
    $bodyContent .= "<p><strong>Submitted From Page:</strong> " . ($is_valid_referer ? htmlspecialchars($referer) : 'Direct/Unknown') . "</p>";
    
    if (!empty($dynamic_user_ip)) {
        $bodyContent .= "<p><strong>User IP:</strong> " . htmlspecialchars($dynamic_user_ip) . "</p>";
    }
    
    // Combine city, region, country for display
    $location_parts = [];
    if (!empty($dynamic_user_city)) $location_parts[] = htmlspecialchars($dynamic_user_city);
    if (!empty($dynamic_user_region)) $location_parts[] = htmlspecialchars($dynamic_user_region);
    if (!empty($dynamic_user_country)) $location_parts[] = htmlspecialchars($dynamic_user_country);

    if (!empty($location_parts)) {
        $bodyContent .= "<p><strong>User Location:</strong> " . implode(', ', $location_parts) . "</p>";
    }


    $mail->Body = $bodyContent;

    $mail->send();
    header('Location: thank-you.php');
    exit;

} catch (Exception $e) {
    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
    error_log("Mailer Error (mail.php): " . $mail->ErrorInfo);
}
?>