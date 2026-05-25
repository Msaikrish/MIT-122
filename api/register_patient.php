<?php
// api/register_patient.php — Save patient registration to DB and send confirmation email
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

require_once __DIR__ . '/../config/database.php';

// Accept both JSON body and form-encoded data
$contentType = $_SERVER['CONTENT_TYPE'] ?? '';
if (strpos($contentType, 'application/json') !== false) {
    $data = json_decode(file_get_contents('php://input'), true);
} else {
    $data = $_POST;
}

$name    = trim($data['name'] ?? '');
$email   = trim($data['email'] ?? '');
$age     = (int)($data['age'] ?? 0);
$gender  = trim($data['gender'] ?? '');
$contact = trim($data['contact'] ?? '');

// Validation
if ($name === '' || $email === '' || $age <= 0) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Name, email, and valid age are required.']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid email address.']);
    exit;
}

// Insert into database
$stmt = mysqli_prepare($conn,
    "INSERT INTO patients (name, email, age, gender, contact) VALUES (?, ?, ?, ?, ?)");
mysqli_stmt_bind_param($stmt, 'ssiss', $name, $email, $age, $gender, $contact);

if (mysqli_stmt_execute($stmt)) {
    $patientId = mysqli_insert_id($conn);

    // Send confirmation email
    $to      = $email;
    $subject = "Registration Confirmed - Medicare Plus Hospital";
    $body    = "Dear $name,\n\n"
             . "Welcome to Medicare Plus Hospital!\n\n"
             . "Your patient registration has been completed successfully.\n\n"
             . "Registration Details:\n"
             . "- Name: $name\n"
             . "- Age: $age\n"
             . "- Gender: $gender\n"
             . "- Contact: $contact\n"
             . "- Patient ID: $patientId\n\n"
             . "You can now book appointments with our specialists.\n\n"
             . "Thank you for choosing Medicare Plus Hospital.\n"
             . "Contact us: +61 2 5550 4321\n";
    $headers = "From: noreply@medicareplus.com\r\n"
             . "Reply-To: info@medicareplus.com\r\n"
             . "X-Mailer: PHP/" . phpversion();

    @mail($to, $subject, $body, $headers);

    echo json_encode([
        'success'    => true,
        'message'    => 'Patient registered successfully!',
        'patient_id' => $patientId
    ]);
} else {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Database error. Please try again.']);
}

mysqli_stmt_close($stmt);
mysqli_close($conn);
