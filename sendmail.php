<?php

require __DIR__ . '/PHPMailer/src/Exception.php';
require __DIR__ . '/PHPMailer/src/PHPMailer.php';
require __DIR__ . '/PHPMailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid request.'
    ]);
    exit;
}

/*
|--------------------------------------------------------------------------
| Configuration
|--------------------------------------------------------------------------
*/

$adminEmail = 'zebrinadrlng@gmail.com';

$smtpEmail    = 'zebrinadrlng@gmail.com';
$smtpPassword = 'wgui lfoj rjks fklu';

/*
|--------------------------------------------------------------------------
| Get Form Data
|--------------------------------------------------------------------------
*/

$name     = trim($_POST['name'] ?? '');
$company  = trim($_POST['company'] ?? '');
$email    = trim($_POST['email'] ?? '');
$phone    = trim($_POST['phone'] ?? '');
$budget   = trim($_POST['budget'] ?? '');
$services = trim($_POST['services'] ?? '');
$message  = trim($_POST['message'] ?? '');
$consent  = $_POST['radio-696'] ?? '';

/*
|--------------------------------------------------------------------------
| Validation
|--------------------------------------------------------------------------
*/

if ($name === '') {
    echo json_encode([
        'success' => false,
        'message' => 'Please enter your name.'
    ]);
    exit;
}

if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode([
        'success' => false,
        'message' => 'Please enter a valid email address.'
    ]);
    exit;
}

if ($phone === '') {
    echo json_encode([
        'success' => false,
        'message' => 'Please enter your phone number.'
    ]);
    exit;
}

if ($message === '') {
    echo json_encode([
        'success' => false,
        'message' => 'Please enter your message.'
    ]);
    exit;
}

if ($consent === '') {
    echo json_encode([
        'success' => false,
        'message' => 'Please accept our policy.'
    ]);
    exit;
}

/*
|--------------------------------------------------------------------------
| Sanitize
|--------------------------------------------------------------------------
*/

$name     = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
$company  = htmlspecialchars($company, ENT_QUOTES, 'UTF-8');
$email    = filter_var($email, FILTER_SANITIZE_EMAIL);
$phone    = htmlspecialchars($phone, ENT_QUOTES, 'UTF-8');
$budget   = htmlspecialchars($budget, ENT_QUOTES, 'UTF-8');
$services = htmlspecialchars($services, ENT_QUOTES, 'UTF-8');
$message  = htmlspecialchars($message, ENT_QUOTES, 'UTF-8');


/*
|--------------------------------------------------------------------------
| 1. SEND EMAIL TO ADMIN
|--------------------------------------------------------------------------
*/

try {

    $adminMail = new PHPMailer(true);

    $adminMail->isSMTP();
    $adminMail->Host       = 'smtp.gmail.com';
    $adminMail->SMTPAuth   = true;
    $adminMail->Username   = $smtpEmail;
    $adminMail->Password   = $smtpPassword;
    $adminMail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $adminMail->Port       = 587;

    $adminMail->setFrom(
        $smtpEmail,
        'Website Enquiry Form'
    );

    $adminMail->addAddress($adminEmail);

    // When admin clicks Reply, it replies to the client
    $adminMail->addReplyTo(
        $email,
        $name
    );

    $adminMail->isHTML(true);

    $adminMail->Subject = 'New Website Enquiry from Surya Design Studio - ' . $name;

    $adminMail->Body = '

        <div style="font-family:Arial,sans-serif;">

            <h2>New Website Enquiry from Surya Design Studio </h2>

            <table cellpadding="10"
                   cellspacing="0"
                   border="1"
                   style="border-collapse:collapse;width:100%;">

                <tr>
                    <td><strong>Name</strong></td>
                    <td>' . $name . '</td>
                </tr>

                <tr>
                    <td><strong>Company</strong></td>
                    <td>' . ($company ?: 'Not provided') . '</td>
                </tr>

                <tr>
                    <td><strong>Email</strong></td>
                    <td>' . $email . '</td>
                </tr>

                <tr>
                    <td><strong>Phone</strong></td>
                    <td>' . $phone . '</td>
                </tr>

                <tr>
                    <td><strong>Budget</strong></td>
                    <td>' . $budget . '</td>
                </tr>

                <tr>
                    <td><strong>Service</strong></td>
                    <td>' . $services . '</td>
                </tr>

                <tr>
                    <td><strong>Message</strong></td>
                    <td>' . nl2br($message) . '</td>
                </tr>

            </table>

        </div>

    ';

    $adminMail->AltBody =
        "New Website Enquiry\n\n" .
        "Name: $name\n" .
        "Company: $company\n" .
        "Email: $email\n" .
        "Phone: $phone\n" .
        "Budget: $budget\n" .
        "Service: $services\n\n" .
        "Message:\n$message";

    $adminMail->send();


    /*
    |--------------------------------------------------------------------------
    | 2. SEND CONFIRMATION EMAIL TO CLIENT
    |--------------------------------------------------------------------------
    */

    $clientMail = new PHPMailer(true);

    $clientMail->isSMTP();
    $clientMail->Host       = 'smtp.gmail.com';
    $clientMail->SMTPAuth   = true;
    $clientMail->Username   = $smtpEmail;
    $clientMail->Password   = $smtpPassword;
    $clientMail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $clientMail->Port       = 587;

    $clientMail->setFrom(
        $smtpEmail,
        'Surya Design Studio'
    );

    $clientMail->addAddress(
        $email,
        $name
    );

    $clientMail->isHTML(true);

    $clientMail->Subject = 'Thank You for Contacting Us';

    $clientMail->Body = '

        <div style="
            font-family:Arial,Helvetica,sans-serif;
            max-width:650px;
            margin:0 auto;
            padding:30px;
            color:#333;
        ">

            <h2 style="margin-bottom:20px;">
                Thank You, ' . $name . '!
            </h2>

            <p>
                Thank you for contacting us.
            </p>

            <p>
                We have successfully received your enquiry.
                Our team will review your requirements and
                get back to you shortly.
            </p>

            <hr style="border:0;border-top:1px solid #ddd;margin:25px 0;">

            <h3>Your Enquiry Details</h3>

            <p>
                <strong>Service:</strong>
                ' . $services . '
            </p>

            <p>
                <strong>Budget:</strong>
                ' . $budget . '
            </p>

            <p>
                <strong>Phone:</strong>
                ' . $phone . '
            </p>

            <p>
                <strong>Your Message:</strong>
            </p>

            <p>
                ' . nl2br($message) . '
            </p>

            <hr style="border:0;border-top:1px solid #ddd;margin:25px 0;">

            <p>
                We appreciate your interest and will contact you soon.
            </p>

            <p>
                Regards,<br>
                <strong>Surya Design Studio</strong>
            </p>

        </div>

    ';

    $clientMail->AltBody =
        "Thank You, $name!\n\n" .
        "We have successfully received your enquiry.\n" .
        "Our team will get back to you shortly.\n\n" .
        "Service: $services\n" .
        "Budget: $budget\n" .
        "Phone: $phone\n\n" .
        "Your Message:\n$message\n\n" .
        "Regards,\n" .
        "Your Company Name";

    $clientMail->send();


    /*
    |--------------------------------------------------------------------------
    | SUCCESS
    |--------------------------------------------------------------------------
    */

    echo json_encode([
        'success' => true,
        'message' => 'Thanks! Your message has been sent successfully. We will get back to you shortly.'
    ]);

    exit;


} catch (Exception $e) {

    /*
    |--------------------------------------------------------------------------
    | ERROR
    |--------------------------------------------------------------------------
    */

    echo json_encode([
        'success' => false,
        'message' => 'Something went wrong while sending your message. Please try again later.'
    ]);

    exit;
}