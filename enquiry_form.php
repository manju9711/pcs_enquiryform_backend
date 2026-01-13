<?php
// -------------------- CORS --------------------
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

if ($_SERVER["REQUEST_METHOD"] === "OPTIONS") {
  http_response_code(200);
  exit;
}

// -------------------- DB --------------------
include_once __DIR__ . "/database.php";

// -------------------- HELPERS --------------------
function respond($arr) {
  echo json_encode($arr);
  exit;
}

function clean($v) {
  $v = trim($v ?? "");
  $v = strip_tags($v);
  $v = str_replace(["\r", "\n"], " ", $v);
  return $v;
}

// -------------------- METHOD CHECK --------------------
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
  respond(["ok" => false, "message" => "Invalid request"]);
}

// -------------------- INPUT (JSON / FORM) --------------------
$raw  = file_get_contents("php://input");
$data = json_decode($raw, true);
if (!$data) $data = $_POST;

// -------------------- GET DATA --------------------
$fullname = clean($data["fullname"] ?? "");
$college  = clean($data["college"] ?? "");
$dept     = clean($data["dept"] ?? "");
$whatsapp = clean($data["whatsapp"] ?? "");
$looking  = clean($data["looking"] ?? "");
$stack    = clean($data["stack"] ?? "");
$message  = trim($data["message"] ?? "");

$digits = preg_replace("/\D+/", "", $whatsapp);

// -------------------- VALIDATION --------------------
$errors = [];

if ($fullname === "") $errors[] = "Full Name required";
if ($college  === "") $errors[] = "College required";
if ($dept     === "") $errors[] = "Department required";
if ($digits   === "" || strlen($digits) < 10 || strlen($digits) > 13)
  $errors[] = "Valid WhatsApp required";
if ($looking  === "") $errors[] = "Looking for required";
if ($stack    === "") $errors[] = "Tech stack required";
// if ($message  === "") $errors[] = "Message required";

if (!empty($errors)) {
  respond(["ok" => false, "message" => "Validation failed", "errors" => $errors]);
}

// -------------------- DB INSERT --------------------
$stmt = mysqli_prepare($connection, "
  INSERT INTO pcs_enquiries
  (fullname, college, dept, whatsapp, looking_for, tech_stack, message)
  VALUES (?, ?, ?, ?, ?, ?, ?)
");

if (!$stmt) {
  respond(["ok" => false, "message" => "DB prepare failed"]);
}

mysqli_stmt_bind_param(
  $stmt,
  "sssssss",
  $fullname,
  $college,
  $dept,
  $digits,
  $looking,
  $stack,
  $message
);

if (!mysqli_stmt_execute($stmt)) {
  mysqli_stmt_close($stmt);
  respond(["ok" => false, "message" => "DB insert failed"]);
}

mysqli_stmt_close($stmt);

// -------------------- SEND MAIL (mail()) --------------------
$to      = "pcst313@gmail.com";
$subject = "New Project & Training Enquiry";

$body =
"New Enquiry Received\n\n".
"Full Name: $fullname\n".
"College: $college\n".
"Department: $dept\n".
"WhatsApp: $digits\n".
"Looking For: $looking\n".
"Tech Stack: $stack\n".
"Message:\n$message\n";

$headers  = "From: noreply@pcstech.in\r\n";
$headers .= "Reply-To: noreply@pcstech.in\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

if (mail($to, $subject, $body, $headers)) {
  respond([
    "ok" => true,
    "message" => "Submitted successfully! Mail sent ✅"
  ]);
} else {
  respond([
    "ok" => true,
    "message" => "Submitted successfully! (DB saved ✅) but mail failed ❌"
  ]);
}
