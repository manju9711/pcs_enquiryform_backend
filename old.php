<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");

include_once __DIR__ . "/database.php";

// ✅ Manual PHPMailer includes (no composer)
require __DIR__ . "/phpmailer/Exception.php";
require __DIR__ . "/phpmailer/PHPMailer.php";
require __DIR__ . "/phpmailer/SMTP.php";

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// ---- CONFIG ----
$TO_EMAIL = "pcst313@gmail.com";        // ✅ Receiver mail
$SUBJECT  = "New Project & Training Enquiry";

// ✅ Sender Gmail (App Password must be enabled)
$SMTP_USER = "manjusivacj@gmail.com";
$SMTP_PASS = "vxxdvloutkxndgbg"; 



function respond($arr) {
  header("Content-Type: application/json; charset=UTF-8");
  echo json_encode($arr);
  exit;
}

function clean($v) {
  $v = trim($v ?? "");
  $v = strip_tags($v);
  $v = str_replace(["\r", "\n"], " ", $v);
  return $v;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
  respond(["ok" => false, "message" => "Invalid request"]);
}

// accept JSON OR form-data
$raw = file_get_contents("php://input");
$data = json_decode($raw, true);
if (!$data) $data = $_POST;

// ---- GET ----
$fullname = clean($data["fullname"] ?? "");
$college  = clean($data["college"] ?? "");
$dept     = clean($data["dept"] ?? "");
$whatsapp = clean($data["whatsapp"] ?? "");
$looking  = clean($data["looking"] ?? "");
$stack    = clean($data["stack"] ?? "");
$message  = trim($data["message"] ?? "");

$digits = preg_replace("/\D+/", "", $whatsapp);

// ---- VALIDATE ----
$errors = [];
if ($fullname === "") $errors[] = "Full Name required";
if ($college  === "") $errors[] = "College required";
if ($dept     === "") $errors[] = "Department required";
if ($digits   === "" || strlen($digits) < 10 || strlen($digits) > 13) $errors[] = "Valid WhatsApp required";
if ($looking  === "") $errors[] = "Looking for required";
if ($stack    === "") $errors[] = "Tech stack required";
if (trim($message) === "") $errors[] = "Message required";

if (!empty($errors)) {
  respond(["ok" => false, "message" => "Validation failed", "errors" => $errors]);
}

// ---- (Optional) DB SAVE ----
// If you don't want DB, remove this block.
$stmt = mysqli_prepare($connection, "
  INSERT INTO pcs_enquiries (fullname, college, dept, whatsapp, looking_for, tech_stack, message)
  VALUES (?, ?, ?, ?, ?, ?, ?)
");
if (!$stmt) {
  respond(["ok"=>false, "message"=>"DB prepare failed", "error"=>mysqli_error($connection)]);
}

mysqli_stmt_bind_param($stmt, "sssssss", $fullname, $college, $dept, $digits, $looking, $stack, $message);

if (!mysqli_stmt_execute($stmt)) {
  mysqli_stmt_close($stmt);
  respond(["ok"=>false, "message"=>"DB insert failed", "error"=>mysqli_error($connection)]);
}
mysqli_stmt_close($stmt);

// ---- SEND MAIL ----


try {
  $mail = new PHPMailer(true);

  // ✅ (Optional) Debug file log - useful
  $mail->SMTPDebug = 2;
  $mail->Debugoutput = function($str, $level) {
    file_put_contents(__DIR__ . "/smtp_debug.log", $str . PHP_EOL, FILE_APPEND);
  };

  $mail->isSMTP();
  $mail->Host       = 'smtp.gmail.com';
  $mail->SMTPAuth   = true;
  $mail->Username   = $SMTP_USER;
  $mail->Password   = $SMTP_PASS;

  // ✅ SSL 465
  $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
  $mail->Port       = 465;

  $mail->CharSet    = 'UTF-8';
  $mail->Encoding   = 'base64';

  // ✅ From must match Gmail
  $mail->setFrom($SMTP_USER, "PCS Enquiry Form");
  $mail->addAddress($TO_EMAIL);

  $mail->Subject = $SUBJECT;
  $mail->isHTML(true);

  $safeMsg = nl2br(htmlspecialchars($message));

  $mail->Body = "
    <h2>New Enquiry Received</h2>
    <p><b>Full Name:</b> {$fullname}</p>
    <p><b>College:</b> {$college}</p>
    <p><b>Department:</b> {$dept}</p>
    <p><b>WhatsApp:</b> +91 {$digits}</p>
    <p><b>Looking For:</b> {$looking}</p>
    <p><b>Tech Stack:</b> {$stack}</p>
    <p><b>Message:</b><br/>{$safeMsg}</p>
  ";

  $mail->AltBody =
    "New Enquiry\n\n".
    "Full Name: {$fullname}\n".
    "College: {$college}\n".
    "Department: {$dept}\n".
    "WhatsApp: +91 {$digits}\n".
    "Looking For: {$looking}\n".
    "Tech Stack: {$stack}\n".
    "Message: {$message}\n";

  $mail->send();

  respond(["ok" => true, "message" => "Submitted successfully! Mail sent ✅"]);

} catch (Exception $e) {
  respond([
    "ok" => true,
    "message" => "Submitted successfully! (DB saved ✅) but mail failed ❌",
    "mailError" => $e->getMessage()
  ]);
}
