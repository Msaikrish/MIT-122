<?php
// api/book_appointment.php — Save appointment booking to DB and send confirmation email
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

$name       = trim($data['name'] ?? '');
$email      = trim($data['email'] ?? '');
$phone      = trim($data['phone'] ?? '');
$department = trim($data['department'] ?? '');
$doctor     = trim($data['doctor'] ?? '');
$date       = trim($data['date'] ?? '');
$notes      = trim($data['message'] ?? $data['notes'] ?? '');

// Validation
if ($name === '' || $email === '' || $date === '') {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Name, email, and date are required.']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid email address.']);
    exit;
}

// Insert into database
$stmt = mysqli_prepare($conn,
    "INSERT INTO appointments (patient_name, patient_email, phone, department, doctor_name, appointment_date, notes) VALUES (?, ?, ?, ?, ?, ?, ?)");
mysqli_stmt_bind_param($stmt, 'sssssss', $name, $email, $phone, $department, $doctor, $date, $notes);

if (mysqli_stmt_execute($stmt)) {
    $appointmentId = mysqli_insert_id($conn);

    // Send confirmation email
    $to      = $email;
    $subject = "Appointment Confirmed - Medicare Plus Hospital";
    $body    = "Dear $name,\n\n"
             . "Your appointment has been booked successfully at Medicare Plus Hospital.\n\n"
             . "Appointment Details:\n"
             . "- Appointment ID: #$appointmentId\n"
             . "- Department: $department\n"
             . "- Doctor: " . ($doctor ?: 'Any Available') . "\n"
             . "- Date: $date\n"
             . "- Notes: " . ($notes ?: 'None') . "\n\n"
             . "Our team will contact you within 24 hours to confirm your booking.\n\n"
             . "If you need to reschedule or cancel, please call us at +61 2 5550 4321.\n\n"
             . "Thank you for choosing Medicare Plus Hospital.\n";
    $headers = "From: noreply@medicareplus.com\r\n"
             . "Reply-To: appointments@medicareplus.com\r\n"
             . "X-Mailer: PHP/" . phpversion();

    @mail($to, $subject, $body, $headers);

    echo json_encode([
        'success'        => true,
        'message'        => 'Appointment booked successfully!',
        'appointment_id' => $appointmentId
    ]);
} else {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Database error. Please try again.']);
}

mysqli_stmt_close($stmt);
mysqli_close($conn);
